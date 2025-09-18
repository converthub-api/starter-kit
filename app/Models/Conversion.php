<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Conversion extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'filename',
        'source_format',
        'target_format',
        'status',
        'job_id',
        'download_url',
        'converted_filename',
        'file_size',
        'converted_file_size',
        'error_message',
        'error_code',
        'metadata',
        'options',
        'started_at',
        'completed_at',
        'expires_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'metadata' => 'array',
        'options' => 'array',
        'file_size' => 'integer',
        'converted_file_size' => 'integer',
        'processing_time' => 'integer',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    /**
     * Status constants
     */
    const STATUS_PENDING = 'pending';
    const STATUS_PROCESSING = 'processing';
    const STATUS_COMPLETED = 'completed';
    const STATUS_FAILED = 'failed';
    const STATUS_CANCELLED = 'cancelled';

    /**
     * Get all possible statuses
     */
    public static function getStatuses(): array
    {
        return [
            self::STATUS_PENDING,
            self::STATUS_PROCESSING,
            self::STATUS_COMPLETED,
            self::STATUS_FAILED,
            self::STATUS_CANCELLED,
        ];
    }

    /**
     * Scope a query to only include pending conversions.
     */
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    /**
     * Scope a query to only include processing conversions.
     */
    public function scopeProcessing($query)
    {
        return $query->where('status', self::STATUS_PROCESSING);
    }

    /**
     * Scope a query to only include completed conversions.
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', self::STATUS_COMPLETED);
    }

    /**
     * Scope a query to only include failed conversions.
     */
    public function scopeFailed($query)
    {
        return $query->where('status', self::STATUS_FAILED);
    }

    /**
     * Scope a query to only include recent conversions.
     */
    public function scopeRecent($query, int $days = 7)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    /**
     * Check if the conversion is pending
     */
    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Check if the conversion is processing
     */
    public function isProcessing(): bool
    {
        return $this->status === self::STATUS_PROCESSING;
    }

    /**
     * Check if the conversion is completed
     */
    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    /**
     * Check if the conversion failed
     */
    public function isFailed(): bool
    {
        return $this->status === self::STATUS_FAILED;
    }

    /**
     * Check if the conversion was cancelled
     */
    public function isCancelled(): bool
    {
        return $this->status === self::STATUS_CANCELLED;
    }

    /**
     * Check if the conversion is complete (alias for isCompleted)
     */
    public function isComplete(): bool
    {
        return $this->isCompleted();
    }

    /**
     * Check if the conversion is in progress (pending or processing)
     */
    public function isInProgress(): bool
    {
        return in_array($this->status, [self::STATUS_PENDING, self::STATUS_PROCESSING]);
    }

    /**
     * Check if the conversion has expired
     */
    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    /**
     * Get the processing time in seconds
     */
    public function getProcessingTime(): ?int
    {
        if (!$this->started_at || !$this->completed_at) {
            return null;
        }

        return $this->completed_at->diffInSeconds($this->started_at);
    }

    /**
     * Get formatted file size
     */
    public function getFormattedFileSize(): string
    {
        return $this->formatBytes($this->file_size ?? 0);
    }

    /**
     * Get formatted converted file size
     */
    public function getFormattedConvertedFileSize(): string
    {
        return $this->formatBytes($this->converted_file_size ?? 0);
    }


    /**
     * Scope for conversions older than specified days
     */
    public function scopeOlderThan($query, int $days)
    {
        return $query->where('created_at', '<', now()->subDays($days));
    }

    /**
     * Check if download is available
     */
    public function isDownloadable(): bool
    {
        return $this->isCompleted() &&
               !$this->isExpired() &&
               !empty($this->download_url);
    }

    /**
     * Mark conversion as processing
     */
    public function markAsProcessing(string $jobId): bool
    {
        return $this->update([
            'status' => self::STATUS_PROCESSING,
            'job_id' => $jobId,
            'started_at' => now(),
        ]);
    }

    /**
     * Mark conversion as completed
     */
    public function markAsCompleted(array $data): bool
    {
        $updateData = [
            'status' => self::STATUS_COMPLETED,
            'completed_at' => now(),
        ];

        if (isset($data['download_url'])) {
            $updateData['download_url'] = $data['download_url'];
        }

        if (isset($data['converted_filename'])) {
            $updateData['converted_filename'] = $data['converted_filename'];
        }

        if (isset($data['converted_file_size'])) {
            $updateData['converted_file_size'] = $data['converted_file_size'];
        }

        if (isset($data['expires_at'])) {
            $updateData['expires_at'] = $data['expires_at'];
        }

        return $this->update($updateData);
    }

    /**
     * Mark conversion as failed
     */
    public function markAsFailed(string $errorMessage, ?string $errorCode = null): bool
    {
        $updateData = [
            'status' => self::STATUS_FAILED,
            'error_message' => $errorMessage,
            'completed_at' => now(),
        ];

        if ($errorCode) {
            $updateData['error_code'] = $errorCode;
        }

        return $this->update($updateData);
    }

    /**
     * Mark conversion as cancelled
     */
    public function markAsCancelled(): bool
    {
        return $this->update([
            'status' => self::STATUS_CANCELLED,
            'completed_at' => now(),
        ]);
    }

    /**
     * Format bytes to human readable size
     */
    private function formatBytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);

        $bytes /= pow(1024, $pow);

        return round($bytes, $precision) . ' ' . $units[$pow];
    }

    /**
     * Get status badge color for UI
     */
    public function getStatusColor(): string
    {
        return match($this->status) {
            self::STATUS_PENDING => 'gray',
            self::STATUS_PROCESSING => 'blue',
            self::STATUS_COMPLETED => 'green',
            self::STATUS_FAILED => 'red',
            self::STATUS_CANCELLED => 'yellow',
            default => 'gray',
        };
    }

    /**
     * Get conversion format display string
     */
    public function getConversionFormat(): string
    {
        return strtoupper($this->source_format) . ' → ' . strtoupper($this->target_format);
    }

    /**
     * Update from API response
     */
    public function updateFromApiResponse(array $response): bool
    {
        $updateData = [];

        // Update status based on API response
        if (isset($response['status'])) {
            $statusMap = [
                'pending' => self::STATUS_PENDING,
                'queued' => self::STATUS_PENDING,
                'processing' => self::STATUS_PROCESSING,
                'completed' => self::STATUS_COMPLETED,
                'failed' => self::STATUS_FAILED,
                'error' => self::STATUS_FAILED,
            ];

            $updateData['status'] = $statusMap[$response['status']] ?? $this->status;
        }

        // Update download URL if completed
        if (isset($response['result']['download_url'])) {
            $updateData['download_url'] = $response['result']['download_url'];
        }

        // Update file sizes
        if (isset($response['result']['file_size'])) {
            $updateData['converted_file_size'] = $response['result']['file_size'];
        }

        // Update expiry time
        if (isset($response['result']['expires_at'])) {
            $updateData['expires_at'] = $response['result']['expires_at'];
        }

        // Update error information
        if (isset($response['error'])) {
            $updateData['error_message'] = $response['error']['message'] ?? 'Unknown error';
            $updateData['error_code'] = $response['error']['code'] ?? null;
        }

        // Update timestamps
        if ($updateData['status'] === self::STATUS_COMPLETED ||
            $updateData['status'] === self::STATUS_FAILED) {
            $updateData['completed_at'] = now();
        }

        if ($updateData['status'] === self::STATUS_PROCESSING && !$this->started_at) {
            $updateData['started_at'] = now();
        }

        return $this->update($updateData);
    }
}
