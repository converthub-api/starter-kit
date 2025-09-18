<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class FormatService
{
    private ?array $formatsData = null;
    private ?array $conversionMatrix = null;

    /**
     * Get all formats data
     */
    public function getFormatsData(): ?array
    {
        if ($this->formatsData === null) {
            $this->loadFormatsData();
        }

        return $this->formatsData;
    }

    /**
     * Get conversion matrix
     */
    public function getConversionMatrix(): array
    {
        if ($this->conversionMatrix === null) {
            $this->loadConversionMatrix();
        }

        return $this->conversionMatrix ?? [];
    }

    /**
     * Check if a conversion is supported
     */
    public function isConversionSupported(string $sourceFormat, string $targetFormat): bool
    {
        $matrix = $this->getConversionMatrix();

        $sourceFormat = strtolower($sourceFormat);
        $targetFormat = strtolower($targetFormat);

        return isset($matrix[$sourceFormat]) && in_array($targetFormat, $matrix[$sourceFormat]);
    }

    /**
     * Get available target formats for a source format
     */
    public function getAvailableTargetFormats(string $sourceFormat): array
    {
        $matrix = $this->getConversionMatrix();
        $sourceFormat = strtolower($sourceFormat);

        return $matrix[$sourceFormat] ?? [];
    }

    /**
     * Get all supported source formats
     */
    public function getSupportedSourceFormats(): array
    {
        $matrix = $this->getConversionMatrix();
        return array_keys($matrix);
    }

    /**
     * Get format information
     */
    public function getFormatInfo(string $format): ?array
    {
        $data = $this->getFormatsData();
        $format = strtolower($format);

        if (!$data || !isset($data['format_conversions'][$format])) {
            return null;
        }

        return $data['format_conversions'][$format];
    }

    /**
     * Get formats by type (image, document, audio, video)
     */
    public function getFormatsByType(?string $type = null): array
    {
        $data = $this->getFormatsData();

        if (!$data) {
            return [];
        }

        $formats = $data['formats_by_type'] ?? [];

        if ($type) {
            return $formats[$type] ?? [];
        }

        return $formats;
    }

    /**
     * Get MIME type for a format
     */
    public function getMimeType(string $format): ?string
    {
        $info = $this->getFormatInfo($format);
        return $info['mime_type'] ?? null;
    }

    /**
     * Get format type (image, document, audio, video)
     */
    public function getFormatType(string $format): ?string
    {
        $info = $this->getFormatInfo($format);

        return $info['type'] ?? null;
    }

    /**
     * Validate file format is supported
     */
    public function isFormatSupported(string $format): bool
    {
        $format = strtolower($format);
        $formats = $this->getSupportedSourceFormats();

        return in_array($format, $formats);
    }

    /**
     * Get suggested target formats for a source format
     */
    public function getSuggestedTargetFormats(string $sourceFormat): array
    {
        $available = $this->getAvailableTargetFormats($sourceFormat);
        $type = $this->getFormatType($sourceFormat);

        // Prioritize common formats based on type
        $priorities = [
            'image' => ['jpg', 'png', 'webp', 'pdf'],
            'document' => ['pdf', 'docx', 'txt', 'html'],
            'audio' => ['mp3', 'wav', 'ogg', 'm4a'],
            'video' => ['mp4', 'webm', 'avi', 'mov'],
        ];

        $suggested = [];
        $priorityFormats = $priorities[$type] ?? [];

        // Add priority formats first
        foreach ($priorityFormats as $format) {
            if (in_array($format, $available)) {
                $suggested[] = $format;
            }
        }

        // Add remaining formats
        foreach ($available as $format) {
            if (!in_array($format, $suggested)) {
                $suggested[] = $format;
            }
        }

        return $suggested;
    }

    /**
     * Check if formats data exists and is recent
     */
    public function hasRecentFormatsData(): bool
    {
        $path = 'converthub/formats.json';
        if (!Storage::disk('local')->exists($path)) {
            return false;
        }

        $lastModified = Storage::disk('local')->lastModified($path);
        $oneHourAgo = now()->subHour()->timestamp;

        return $lastModified > $oneHourAgo;
    }

    /**
     * Get last update time of formats data
     */
    public function getLastUpdateTime(): ?string
    {
        $data = $this->getFormatsData();
        return $data['last_updated'] ?? null;
    }

    /**
     * Clear cached formats data
     */
    public function clearCache(): void
    {
        $this->formatsData = null;
        $this->conversionMatrix = null;
        Cache::forget('converthub_formats_data');
        Cache::forget('converthub_conversion_matrix');
    }

    /**
     * Load formats data from storage
     */
    private function loadFormatsData(): void
    {
        // Try to get from cache first
        $this->formatsData = Cache::remember('converthub_formats_data', 300, function () {
            $path = 'converthub/formats.json';
            if (Storage::disk('local')->exists($path)) {
                $content = Storage::disk('local')->get($path);
                return json_decode($content, true);
            }
            return null;
        });
    }

    /**
     * Load conversion matrix from storage
     */
    private function loadConversionMatrix(): void
    {
        // Try to get from cache first
        $this->conversionMatrix = Cache::remember('converthub_conversion_matrix', 300, function () {
            $path = 'converthub/conversion-matrix.json';
            if (Storage::disk('local')->exists($path)) {
                $content = Storage::disk('local')->get($path);
                return json_decode($content, true);
            }
            return [];
        });
    }

    /**
     * Get file extension from filename
     */
    public function getFileExtension(string $filename): string
    {
        return strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    }

    /**
     * Validate file can be converted to target format
     */
    public function validateConversion(string $sourceFile, string $targetFormat): array
    {
        $sourceFormat = $this->getFileExtension($sourceFile);

        if (!$this->isFormatSupported($sourceFormat)) {
            return [
                'valid' => false,
                'error' => "Source format '{$sourceFormat}' is not supported"
            ];
        }

        if (!$this->isConversionSupported($sourceFormat, $targetFormat)) {
            return [
                'valid' => false,
                'error' => "Conversion from '{$sourceFormat}' to '{$targetFormat}' is not supported"
            ];
        }

        return [
            'valid' => true,
            'source_format' => $sourceFormat,
            'target_format' => $targetFormat,
            'source_type' => $this->getFormatType($sourceFormat),
            'target_type' => $this->getFormatType($targetFormat),
        ];
    }
}
