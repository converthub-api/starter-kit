<?php

namespace App\Livewire;

use App\Models\Conversion;
use App\Services\ConversionService;
use App\Services\FormatService;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Log;

/**
 * FileConverter Livewire Component
 *
 * Handles the file conversion workflow with a 3-step process:
 * 1. File selection via drag & drop or click
 * 2. Target format selection with search and categories
 * 3. Conversion processing and download
 *
 * @package App\Livewire
 */
class FileConverter extends Component
{
    use WithFileUploads;

    /**
     * File properties
     */
    public $file;                    // The uploaded file object
    public $fileName = '';           // Original filename
    public $fileSize = 0;            // File size in bytes
    public $maxFileSize = 0;        // Max file size allowed (from config)
    public $fileSizeFormatted = '';  // Human-readable file size (e.g., "2.5 MB")
    public $maxFileSizeFormatted = ''; // Human-readable max file size (e.g., "50 MB")
    public $sourceFormat = '';       // Source file format/extension
    public $targetFormat = '';       // Selected target format for conversion
    public $availableFormats = [];   // List of formats this file can be converted to
    public $formatsByCategory = [];  // Formats grouped by type (image, document, etc.)
    public $formatSearch = '';       // Search query for format dropdown
    public $showFormatDropdown = false; // Toggle state for format dropdown

    /**
     * UI State Management
     */
    public $currentStep = 1;         // Workflow step: 1=Select File, 2=Choose Format, 3=Convert/Download
    public $isProcessing = false;    // True when conversion is in progress
    public $conversionCompleted = false; // True when conversion finishes successfully
    public $conversionFailed = false;    // True when conversion fails
    public $downloadUrl = '';        // URL to download converted file
    public $jobId = '';              // ConvertHub API job ID for tracking

    /**
     * Error Handling
     */
    public $error = '';              // General error messages
    public $validationError = '';    // File validation error messages

    /**
     * Progress Tracking
     */
    public $progress = 0;            // Conversion progress percentage (0-100)
    public $progressMessage = 'Preparing conversion...'; // Current status message

    /**
     * Database
     */
    public $conversionId = null;     // ID of the Conversion model record

    /**
     * Validation rules for the conversion process
     */
    protected $rules = [
        'fileName' => 'required|string|max:255',
        'fileSize' => 'required|numeric|min:1|max:52428800', // 50MB max for direct upload
        'sourceFormat' => 'required|string|max:10',
        'targetFormat' => 'required|string|max:10|different:sourceFormat',
    ];

    /**
     * Custom validation messages
     */
    protected $messages = [
        'targetFormat.different' => 'Please select a different format than the source.',
        'fileSize.max' => 'File size must not exceed 50MB.',
    ];

    /**
     * Initialize component state when it's first loaded
     */
    public function mount()
    {
        $this->resetState();

        $this->maxFileSize = config('services.converthub.max_file_size'); // get max file size from config
        $this->maxFileSizeFormatted = $this->formatFileSize($this->maxFileSize);
    }

    /**
     * Reset all component properties to their initial state
     * Used when starting a new conversion or after completion
     */
    public function resetState()
    {
        $this->reset([
            'file',
            'fileName',
            'fileSize',
            'fileSizeFormatted',
            'sourceFormat',
            'targetFormat',
            'availableFormats',
            'formatsByCategory',
            'formatSearch',
            'showFormatDropdown',
            'currentStep',
            'isProcessing',
            'conversionCompleted',
            'conversionFailed',
            'downloadUrl',
            'jobId',
            'error',
            'validationError',
            'progress',
            'progressMessage',
            'conversionId'
        ]);

        $this->currentStep = 1;
    }

    /**
     * Validate the selected file and prepare format options
     * Called from JavaScript when a file is selected
     *
     * @param string $fileName The name of the selected file
     * @param int $fileSize File size in bytes
     * @param string $fileType MIME type of the file
     */
    public function validateFile($fileName, $fileSize, $fileType)
    {
        try {
            // Store file info
            $this->fileName = $fileName;
            $this->fileSize = $fileSize;
            $this->fileSizeFormatted = $this->formatFileSize($fileSize);

            // Extract format from filename
            $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            $this->sourceFormat = $extension;

            // Validate file size (50MB max for direct upload)
            if ($fileSize > $this->maxFileSize) {
                $this->validationError = 'File size exceeds '.$this->maxFileSizeFormatted.' limit. Please use a smaller file.';
                return;
            }

            // Check if format is supported using FormatService
            $formatService = app(FormatService::class);

            if (!$formatService->isFormatSupported($extension)) {
                $this->validationError = "File format '{$extension}' is not supported.";
                return;
            }

            // Get available target formats
            $targetFormats = $formatService->getAvailableTargetFormats($extension);

            if (empty($targetFormats)) {
                $this->validationError = "No conversion options available for '{$extension}' files.";
                return;
            }

            // Get suggested formats (prioritized)
            $suggestedFormats = $formatService->getSuggestedTargetFormats($extension);

            // Group formats by type for better UI organization
            $this->formatsByCategory = $this->groupFormatsByType($targetFormats, $formatService);
            $this->availableFormats = $suggestedFormats;

            // Clear any previous errors
            $this->validationError = '';
            $this->error = '';

            // Move to format selection step
            $this->currentStep = 2;

        } catch (\Exception $e) {
            Log::error('File validation error', ['error' => $e->getMessage()]);
            $this->validationError = 'An error occurred while validating the file.';
        }
    }

    /**
     * Group available formats by their type (image, document, video, etc.)
     * Used to organize the format dropdown into categories
     *
     * @param array $formats List of format extensions
     * @param FormatService $formatService Service to get format metadata
     * @return array Formats grouped by type
     */
    private function groupFormatsByType($formats, $formatService)
    {
        $grouped = [
            'document' => [],
            'ebook' => [],
            'image' => [],
            'video' => [],
            'audio' => [],
            'archive' => [],
            'font' => [],
            'other' => []
        ];

        foreach ($formats as $format) {
            // Get the format type from the service
            $type = $formatService->getFormatType($format) ?? 'other';

            // Add to appropriate category or 'other' if category doesn't exist
            if (!isset($grouped[$type])) {
                $grouped['other'][] = $format;
            } else {
                $grouped[$type][] = $format;
            }
        }

        // Remove empty categories
        return array_filter($grouped, fn($formats) => !empty($formats));
    }

    /**
     * Select the target format for conversion
     *
     * @param string $format The selected target format
     */
    public function selectTargetFormat($format)
    {
        $this->targetFormat = $format;
        $this->error = '';
        $this->showFormatDropdown = false;
        $this->formatSearch = '';
    }

    /**
     * Toggle the format dropdown visibility
     */
    public function toggleFormatDropdown()
    {
        $this->showFormatDropdown = !$this->showFormatDropdown;
        if (!$this->showFormatDropdown) {
            $this->formatSearch = '';
        }
    }

    /**
     * Filter formats based on search query
     * Used in the format dropdown to show only matching formats
     *
     * @return array Filtered formats grouped by category
     */
    public function getFilteredFormats()
    {
        // Return all formats if no search query
        if (empty($this->formatSearch)) {
            return $this->formatsByCategory;
        }

        $search = strtolower($this->formatSearch);
        $filtered = [];

        // Filter formats in each category
        foreach ($this->formatsByCategory as $category => $formats) {
            $matchingFormats = array_filter($formats, function($format) use ($search) {
                return str_contains(strtolower($format), $search);
            });

            // Only include categories with matching formats
            if (!empty($matchingFormats)) {
                $filtered[$category] = array_values($matchingFormats);
            }
        }

        return $filtered;
    }

    /**
     * Start the file conversion process
     * This method handles the entire conversion workflow:
     * 1. Validates inputs
     * 2. Creates database record
     * 3. Uploads file to ConvertHub API
     * 4. Initiates conversion
     * 5. Starts polling for status
     */
    public function startConversion()
    {
        // Validate all required inputs
        $this->validate();

        // Ensure file is uploaded
        if (!$this->file) {
            $this->error = 'Please select a file first.';
            return;
        }

        try {
            // Update UI to show processing state
            $this->isProcessing = true;
            $this->progress = 10;
            $this->progressMessage = 'Uploading file...';
            $this->currentStep = 3;

            // Create database record to track conversion
            $conversion = Conversion::create([
                'filename' => $this->fileName,
                'source_format' => $this->sourceFormat,
                'target_format' => $this->targetFormat,
                'status' => Conversion::STATUS_PENDING,
                'file_size' => $this->fileSize,
                'metadata' => [
                    'uploaded_at' => now()->toIso8601String(),
                ]
            ]);

            $this->conversionId = $conversion->id;

            // Get ConversionService instance (uses API credentials from config/services.php)
            $conversionService = app(ConversionService::class);

            // Update progress
            $this->progress = 30;
            $this->progressMessage = 'Submitting conversion request...';

            // Generate output filename with new extension
            $outputFilename = pathinfo($this->fileName, PATHINFO_FILENAME) . '.' . $this->targetFormat;

            // Submit file to ConvertHub API for conversion
            $result = $conversionService->convertFile(
                $this->file,
                $this->targetFormat,
                $outputFilename,
                null, // options (can be used for format-specific settings)
                ['conversion_id' => $conversion->id] // metadata for tracking
            );

            // Check if API call was successful
            if (!$result['success']) {
                throw new \Exception($result['error']['message'] ?? 'Conversion failed');
            }

            // Store job ID for status tracking
            $this->jobId = $result['job_id'];
            $conversion->markAsProcessing($this->jobId);

            // Update progress
            $this->progress = 50;
            $this->progressMessage = 'Converting file...';

            // Check if conversion is already complete (cached or instant conversion)
            if ($result['status'] === 'completed') {
                $this->handleConversionSuccess($result, $conversion);
                return;
            }

            // Start polling for conversion status
            $this->pollConversionStatus();

        } catch (\Exception $e) {
            // Log the error for debugging
            Log::error('Conversion error', [
                'error' => $e->getMessage(),
                'file' => $this->fileName
            ]);

            // Update UI with error state
            $this->handleConversionError($e->getMessage());

            // Update database record if it was created
            if (isset($conversion)) {
                $conversion->markAsFailed($e->getMessage());
            }
        }
    }

    /**
     * Poll the ConvertHub API for conversion status
     * Called repeatedly until conversion completes or fails
     * Frontend JavaScript handles the 2-second delay between polls
     */
    public function pollConversionStatus()
    {
        // Exit if no job to poll or conversion stopped
        if (!$this->jobId || !$this->isProcessing) {
            return;
        }

        try {
            // Get current status from API
            $conversionService = app(ConversionService::class);
            $status = $conversionService->getJobStatus($this->jobId);

            // Check if API call was successful
            if (!$status['success']) {
                throw new \Exception($status['error']['message'] ?? 'Failed to get status');
            }

            // Update progress bar based on status
            if ($status['status'] === 'processing') {
                $this->progress = min(90, $this->progress + 10);
                $this->progressMessage = 'Processing conversion...';
            }

            // Handle successful completion
            if ($status['status'] === 'completed') {
                $conversion = Conversion::find($this->conversionId);
                $this->handleConversionSuccess($status, $conversion);
                return;
            }

            // Handle failure
            if ($status['status'] === 'failed' || $status['status'] === 'error') {
                $errorMessage = $status['error']['message'] ?? 'Conversion failed';
                $this->handleConversionError($errorMessage);

                // Update database record
                if ($this->conversionId) {
                    $conversion = Conversion::find($this->conversionId);
                    $conversion?->markAsFailed($errorMessage, $status['error']['code'] ?? null);
                }
                return;
            }

            // Continue polling (JavaScript will call this again after 2 seconds)
            $this->dispatch('poll-conversion-status');

        } catch (\Exception $e) {
            // Log polling errors
            Log::error('Status polling error', [
                'error' => $e->getMessage(),
                'job_id' => $this->jobId
            ]);

            $this->handleConversionError($e->getMessage());
        }
    }

    /**
     * Handle successful conversion completion
     * Updates UI state and stores download information
     *
     * @param array $result API response with conversion results
     * @param Conversion|null $conversion Database record to update
     */
    private function handleConversionSuccess($result, $conversion = null)
    {
        // Update UI to show completion
        $this->progress = 100;
        $this->progressMessage = 'Conversion completed!';
        $this->isProcessing = false;
        $this->conversionCompleted = true;

        // Extract download URL from various possible response formats
        if (isset($result['result']['download_url'])) {
            $this->downloadUrl = $result['result']['download_url'];
        } elseif (isset($result['download_url'])) {
            $this->downloadUrl = $result['download_url'];
        } else {
            // Fetch download URL separately if not in response
            try {
                $conversionService = app(ConversionService::class);
                $downloadInfo = $conversionService->getDownloadUrl($this->jobId);
                if ($downloadInfo['success']) {
                    $this->downloadUrl = $downloadInfo['download_url'];
                }
            } catch (\Exception $e) {
                Log::error('Failed to get download URL', ['error' => $e->getMessage()]);
            }
        }

        // Update database record with conversion results
        if ($conversion) {
            $conversion->markAsCompleted([
                'download_url' => $this->downloadUrl,
                'converted_filename' => $result['result']['filename'] ?? null,
                'converted_file_size' => $result['result']['file_size'] ?? null,
                'expires_at' => isset($result['result']['expires_at'])
                    ? \Carbon\Carbon::parse($result['result']['expires_at'])
                    : now()->addHours(24), // Default 24 hour expiration
            ]);
        }

        // Notify frontend of completion
        $this->dispatch('conversion-completed');
    }

    /**
     * Handle conversion failure
     * Updates UI to show error state
     *
     * @param string $errorMessage Error message to display
     */
    private function handleConversionError($errorMessage)
    {
        // Update UI state to show error
        $this->isProcessing = false;
        $this->conversionFailed = true;
        $this->error = $errorMessage;

        // Notify frontend of failure
        $this->dispatch('conversion-failed', error: $errorMessage);
    }

    /**
     * Trigger file download
     * Redirects user to the download URL and tracks the download event
     *
     * @return \Illuminate\Http\RedirectResponse|null
     */
    public function downloadFile()
    {
        if ($this->downloadUrl) {
            // Track download event in database
            if ($this->conversionId) {
                $conversion = Conversion::find($this->conversionId);
                if ($conversion) {
                    // Add download timestamp to metadata
                    $conversion->update([
                        'metadata' => array_merge($conversion->metadata ?? [], [
                            'downloaded_at' => now()->toIso8601String()
                        ])
                    ]);
                }
            }

            // Redirect user to download URL (external ConvertHub URL)
            return redirect()->away($this->downloadUrl);
        }
    }

    /**
     * Start a new conversion
     * Resets all state and notifies frontend to clear file input
     */
    public function startNewConversion()
    {
        $this->resetState();
        $this->dispatch('reset-file-input');
    }

    /**
     * Format file size in human-readable format
     * Converts bytes to KB, MB, GB as appropriate
     *
     * @param int $bytes File size in bytes
     * @return string Formatted file size (e.g., "2.5 MB")
     */
    private function formatFileSize($bytes)
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);
        return round($bytes, 2) . ' ' . $units[$pow];
    }

    /**
     * Render the Livewire component view
     *
     * @return \Illuminate\View\View
     */
    public function render()
    {
        return view('livewire.file-converter');
    }
}
