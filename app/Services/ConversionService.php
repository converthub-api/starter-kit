<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\UploadedFile;

class ConversionService
{
    protected string $apiUrl;
    protected string $apiKey;
    protected PendingRequest $client;

    public function __construct()
    {
        $this->apiUrl = config('services.converthub.api_url', 'https://api.converthub.com/v2');
        $this->apiKey = config('services.converthub.api_key', '');

        $this->client = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->apiKey,
        ])->baseUrl($this->apiUrl);
    }

    /**
     * Submit a file for conversion (max 50MB for direct upload)
     */
    public function convertFile(
        UploadedFile $file,
        string $targetFormat,
        ?string $outputFilename = null,
        ?array $options = null,
        ?array $metadata = null,
        ?string $webhookUrl = null
    ): array {
        $data = [
            'file' => $file,
            'target_format' => $targetFormat,
        ];

        if ($outputFilename) {
            $data['output_filename'] = $outputFilename;
        }

        if ($options) {
            foreach ($options as $key => $value) {
                $data["options[$key]"] = $value;
            }
        }

        if ($metadata) {
            foreach ($metadata as $key => $value) {
                $data["metadata[$key]"] = $value;
            }
        }

        if ($webhookUrl) {
            $data['webhook_url'] = $webhookUrl;
        }

        $response = $this->client->asMultipart()->post('/convert', $this->buildMultipartData($data));

        return $this->handleResponse($response);
    }

    /**
     * Convert a file from URL
     */
    public function convertFromUrl(
        string $fileUrl,
        string $targetFormat,
        ?string $outputFilename = null,
        ?array $options = null,
        ?array $metadata = null,
        ?string $webhookUrl = null
    ): array {
        $data = [
            'file_url' => $fileUrl,
            'target_format' => $targetFormat,
        ];

        if ($outputFilename) {
            $data['output_filename'] = $outputFilename;
        }

        if ($options) {
            $data['options'] = $options;
        }

        if ($metadata) {
            $data['metadata'] = $metadata;
        }

        if ($webhookUrl) {
            $data['webhook_url'] = $webhookUrl;
        }

        $response = $this->client->post('/convert-url', $data);

        return $this->handleResponse($response);
    }

    /**
     * Get job status
     */
    public function getJobStatus(string $jobId): array
    {
        $response = $this->client->get("/jobs/{$jobId}");

        return $this->handleResponse($response);
    }

    /**
     * Cancel a conversion job
     */
    public function cancelJob(string $jobId): array
    {
        $response = $this->client->delete("/jobs/{$jobId}");

        return $this->handleResponse($response);
    }

    /**
     * Delete conversion file (permanently remove before 24h expiry)
     */
    public function destroyConversionFile(string $jobId): array
    {
        $response = $this->client->delete("/jobs/{$jobId}/destroy");

        return $this->handleResponse($response);
    }

    /**
     * Get download URL for completed conversion
     */
    public function getDownloadUrl(string $jobId): array
    {
        $response = $this->client->get("/jobs/{$jobId}/download");

        return $this->handleResponse($response);
    }

    /**
     * List all supported formats
     */
    public function getSupportedFormats(): array
    {
        $response = $this->client->get('/formats');

        return $this->handleResponse($response);
    }

    /**
     * List all supported conversion formats and conversion map
     */
    public function getSupportedConversions(): array
    {
        $response = $this->client->get('/formats/supported-conversions');

        return $this->handleResponse($response);
    }

    /**
     * Get possible conversions for a specific format
     */
    public function getFormatConversions(string $format): array
    {
        $response = $this->client->get("/formats/{$format}/conversions");

        return $this->handleResponse($response);
    }

    /**
     * Check if a specific conversion is supported
     */
    public function checkConversionSupport(string $sourceFormat, string $targetFormat): array
    {
        $response = $this->client->get("/formats/{$sourceFormat}/to/{$targetFormat}");

        return $this->handleResponse($response);
    }

    /**
     * Initialize chunked upload for large files
     */
    public function initChunkedUpload(
        string $filename,
        int $fileSize,
        int $totalChunks,
        string $targetFormat,
        ?string $webhookUrl = null,
        ?array $options = null,
        ?array $metadata = null
    ): array {
        $data = [
            'filename' => $filename,
            'file_size' => $fileSize,
            'total_chunks' => $totalChunks,
            'target_format' => $targetFormat,
        ];

        if ($webhookUrl) {
            $data['webhook_url'] = $webhookUrl;
        }

        if ($options) {
            $data['options'] = $options;
        }

        if ($metadata) {
            $data['metadata'] = $metadata;
        }

        $response = $this->client->post('/upload/init', $data);

        return $this->handleResponse($response);
    }

    /**
     * Upload a chunk
     */
    public function uploadChunk(string $sessionId, int $chunkIndex, $chunkData): array
    {
        $response = $this->client->attach(
            'chunk',
            $chunkData,
            'chunk'
        )->post("/upload/{$sessionId}/chunks/{$chunkIndex}");

        return $this->handleResponse($response);
    }

    /**
     * Complete chunked upload and start conversion
     */
    public function completeChunkedUpload(string $sessionId): array
    {
        $response = $this->client->post("/upload/{$sessionId}/complete");

        return $this->handleResponse($response);
    }

    /**
     * Check API health
     */
    public function checkHealth(): array
    {
        $response = $this->client->get('/health');

        return $this->handleResponse($response);
    }

    /**
     * Poll for job completion with configurable timeout and interval
     */
    public function waitForCompletion(string $jobId, int $maxAttempts = 30, int $intervalSeconds = 2): array
    {
        $attempts = 0;

        while ($attempts < $maxAttempts) {
            $status = $this->getJobStatus($jobId);

            if (!$status['success']) {
                return $status;
            }

            if ($status['status'] === 'completed' || $status['status'] === 'failed') {
                return $status;
            }

            $attempts++;
            if ($attempts < $maxAttempts) {
                sleep($intervalSeconds);
            }
        }

        return [
            'success' => false,
            'error' => [
                'code' => 'TIMEOUT',
                'message' => 'Timeout waiting for conversion to complete'
            ]
        ];
    }

    /**
     * Handle chunked file upload
     */
    public function uploadLargeFile(
        string $filePath,
        string $targetFormat,
        int $chunkSize = 5242880, // 5MB default
        ?string $webhookUrl = null,
        ?array $options = null,
        ?array $metadata = null
    ): array {
        if (!file_exists($filePath)) {
            return [
                'success' => false,
                'error' => [
                    'code' => 'FILE_NOT_FOUND',
                    'message' => 'File not found'
                ]
            ];
        }

        $fileSize = filesize($filePath);
        $totalChunks = ceil($fileSize / $chunkSize);
        $filename = basename($filePath);

        // Initialize chunked upload
        $initResult = $this->initChunkedUpload(
            $filename,
            $fileSize,
            $totalChunks,
            $targetFormat,
            $webhookUrl,
            $options,
            $metadata
        );

        if (!$initResult['success']) {
            return $initResult;
        }

        $sessionId = $initResult['session_id'];

        // Upload chunks
        $handle = fopen($filePath, 'rb');
        if (!$handle) {
            return [
                'success' => false,
                'error' => [
                    'code' => 'FILE_READ_ERROR',
                    'message' => 'Could not read file'
                ]
            ];
        }

        for ($i = 0; $i < $totalChunks; $i++) {
            $chunkData = fread($handle, $chunkSize);

            $uploadResult = $this->uploadChunk($sessionId, $i, $chunkData);

            if (!$uploadResult['success']) {
                fclose($handle);
                return $uploadResult;
            }
        }

        fclose($handle);

        // Complete upload and start conversion
        return $this->completeChunkedUpload($sessionId);
    }

    /**
     * Download converted file to local path
     */
    public function downloadConvertedFile(string $jobId, string $savePath): bool
    {
        $downloadInfo = $this->getDownloadUrl($jobId);

        if (!$downloadInfo['success']) {
            return false;
        }

        $downloadUrl = $downloadInfo['download_url'];

        try {
            $response = Http::get($downloadUrl);

            if ($response->successful()) {
                file_put_contents($savePath, $response->body());
                return true;
            }
        } catch (\Exception $e) {
            return false;
        }

        return false;
    }

    /**
     * Convert file and wait for result
     */
    public function convertAndWait(
        UploadedFile $file,
        string $targetFormat,
        ?string $outputFilename = null,
        ?array $options = null,
        ?array $metadata = null
    ): array {
        // Submit conversion
        $result = $this->convertFile($file, $targetFormat, $outputFilename, $options, $metadata);

        if (!$result['success']) {
            return $result;
        }

        // Check if already completed (cached result)
        if ($result['status'] === 'completed') {
            return $result;
        }

        // Wait for completion
        return $this->waitForCompletion($result['job_id']);
    }

    /**
     * Get rate limit information from response headers
     */
    public function getRateLimitInfo(Response $response): array
    {
        return [
            'limit' => $response->header('X-RateLimit-Limit'),
            'remaining' => $response->header('X-RateLimit-Remaining'),
            'reset' => $response->header('X-RateLimit-Reset'),
            'retry_after' => $response->header('Retry-After'),
        ];
    }

    /**
     * Handle API response
     */
    protected function handleResponse(Response $response): array
    {
        $data = $response->json() ?? [];

        // Add rate limit info if available
        if ($response->hasHeader('X-RateLimit-Limit')) {
            $data['rate_limit'] = $this->getRateLimitInfo($response);
        }

        // Handle different HTTP status codes
        if ($response->successful()) {
            if (!isset($data['success'])) {
                $data['success'] = true;
            }
            return $data;
        }

        // Error response
        if (!isset($data['success'])) {
            $data['success'] = false;
        }

        // Add HTTP status for error handling
        $data['http_status'] = $response->status();

        return $data;
    }

    /**
     * Build multipart data for file upload
     */
    protected function buildMultipartData(array $data): array
    {
        $multipart = [];

        foreach ($data as $name => $value) {
            if ($value instanceof UploadedFile) {
                $multipart[] = [
                    'name' => $name,
                    'contents' => fopen($value->getRealPath(), 'r'),
                    'filename' => $value->getClientOriginalName(),
                ];
            } else {
                $multipart[] = [
                    'name' => $name,
                    'contents' => $value,
                ];
            }
        }

        return $multipart;
    }

    /**
     * Check if API key is configured
     */
    public function hasApiKey(): bool
    {
        return !empty($this->apiKey);
    }

    /**
     * Set API key dynamically
     */
    public function setApiKey(string $apiKey): self
    {
        $this->apiKey = $apiKey;
        $this->client = Http::withHeaders([
            'Authorization' => 'Bearer ' . $apiKey,
        ])->baseUrl($this->apiUrl);

        return $this;
    }

    /**
     * Set webhook URL for all conversions
     */
    protected ?string $defaultWebhookUrl = null;

    public function setDefaultWebhookUrl(string $url): self
    {
        $this->defaultWebhookUrl = $url;
        return $this;
    }
}
