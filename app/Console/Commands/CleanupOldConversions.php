<?php

namespace App\Console\Commands;

use App\Models\Conversion;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

/**
 * Command to clean up old conversions for privacy compliance
 * Deletes conversion records older than 24 hours and removes associated files from S3
 *
 * @package App\Console\Commands
 */
class CleanupOldConversions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'conversions:cleanup
                            {--hours=24 : Number of hours to keep conversions}
                            {--dry-run : Show what would be deleted without actually deleting}
                            {--force : Skip confirmation prompt}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean up old conversion records and their associated files for privacy compliance';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(): int
    {
        $hours = (int) $this->option('hours');
        $dryRun = $this->option('dry-run');
        $force = $this->option('force');

        // Calculate cutoff time
        $cutoffTime = Carbon::now()->subHours($hours);

        $this->info("🔍 Searching for conversions older than {$hours} hours...");

        if ($dryRun) {
            $this->warn('DRY RUN MODE - No actual deletions will occur');
        }

        // Get old conversions
        $oldConversions = Conversion::where('created_at', '<', $cutoffTime)
            ->get();

        if ($oldConversions->isEmpty()) {
            $this->info('✅ No old conversions found. Nothing to clean up.');
            return Command::SUCCESS;
        }

        $this->info("Found {$oldConversions->count()} conversion(s) to clean up.");

        // Show summary table
        $this->table(
            ['ID', 'Filename', 'Format', 'Status', 'Created At', 'Age'],
            $oldConversions->map(function ($conversion) {
                return [
                    $conversion->id,
                    $conversion->filename,
                    "{$conversion->source_format} → {$conversion->target_format}",
                    $conversion->status,
                    $conversion->created_at->format('Y-m-d H:i:s'),
                    $conversion->created_at->diffForHumans(),
                ];
            })
        );

        // Confirm deletion unless forced or dry run
        if (!$force && !$dryRun) {
            if (!$this->confirm('Do you want to proceed with deletion?')) {
                $this->info('Operation cancelled.');
                return Command::SUCCESS;
            }
        }

        // Process each conversion
        $deletedCount = 0;
        $s3DeletedCount = 0;
        $errors = [];

        foreach ($oldConversions as $conversion) {
            try {
                // Check for S3 file deletion if configured
                $s3Deleted = false;
                if ($this->shouldDeleteFromS3() && $conversion->download_url) {
                    $s3Deleted = $this->deleteFromS3($conversion, $dryRun);
                    if ($s3Deleted) {
                        $s3DeletedCount++;
                    }
                }

                // Delete database record
                if (!$dryRun) {
                    $conversion->delete();
                    $this->line("  ✓ Deleted conversion #{$conversion->id} - {$conversion->filename}");
                } else {
                    $this->line("  [DRY RUN] Would delete conversion #{$conversion->id} - {$conversion->filename}");
                }

                $deletedCount++;

            } catch (\Exception $e) {
                $errors[] = "Failed to process conversion #{$conversion->id}: {$e->getMessage()}";
                Log::error('Conversion cleanup error', [
                    'conversion_id' => $conversion->id,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
            }
        }

        // Show results
        $this->newLine();
        if ($dryRun) {
            $this->info("🔍 DRY RUN COMPLETE");
            $this->info("Would have deleted:");
            $this->line("  • {$deletedCount} conversion record(s)");
            if ($this->shouldDeleteFromS3()) {
                $this->line("  • {$s3DeletedCount} S3 file(s)");
            }
        } else {
            $this->info("🎯 CLEANUP COMPLETE");
            $this->line("  • Deleted {$deletedCount} conversion record(s)");
            if ($this->shouldDeleteFromS3()) {
                $this->line("  • Deleted {$s3DeletedCount} S3 file(s)");
            }
        }

        // Show errors if any
        if (!empty($errors)) {
            $this->newLine();
            $this->error('⚠️ The following errors occurred:');
            foreach ($errors as $error) {
                $this->line("  • {$error}");
            }
        }

        return Command::SUCCESS;
    }

    /**
     * Check if S3 deletion should be attempted
     *
     * @return bool
     */
    private function shouldDeleteFromS3(): bool
    {
        // Check if S3 is configured
        $defaultDisk = config('filesystems.default');
        $diskConfig = config("filesystems.disks.{$defaultDisk}");

        return $diskConfig && $diskConfig['driver'] === 's3';
    }

    /**
     * Delete file from S3 bucket
     *
     * @param Conversion $conversion
     * @param bool $dryRun
     * @return bool
     */
    private function deleteFromS3(Conversion $conversion, bool $dryRun): bool
    {
        try {
            // Parse the download URL to extract the S3 key
            $s3Key = $this->extractS3Key($conversion->download_url);

            if (!$s3Key) {
                $this->warn("    ⚠️ Could not extract S3 key from URL: {$conversion->download_url}");
                return false;
            }

            if ($dryRun) {
                $this->line("    [DRY RUN] Would delete S3 file: {$s3Key}");
                return true;
            }

            // Check if file exists in S3
            if (Storage::exists($s3Key)) {
                // Delete the file
                Storage::delete($s3Key);
                $this->line("    ✓ Deleted S3 file: {$s3Key}");

                // Log the deletion
                Log::info('S3 file deleted', [
                    'conversion_id' => $conversion->id,
                    's3_key' => $s3Key,
                    'original_url' => $conversion->download_url
                ]);

                return true;
            } else {
                $this->line("    ℹ️ S3 file not found (may already be deleted): {$s3Key}");
                return false;
            }

        } catch (\Exception $e) {
            $this->error("    ✗ Failed to delete S3 file: {$e->getMessage()}");
            Log::error('S3 deletion failed', [
                'conversion_id' => $conversion->id,
                'error' => $e->getMessage(),
                'url' => $conversion->download_url
            ]);
            return false;
        }
    }

    /**
     * Extract S3 key from download URL
     * Handles various URL formats:
     * - AWS S3: https://bucket.s3.region.amazonaws.com/path/to/file
     * - AWS S3: https://s3.region.amazonaws.com/bucket/path/to/file
     * - AWS S3: https://bucket.s3.amazonaws.com/path/to/file
     * - Cloudflare R2: https://bucket.account.r2.cloudflarestorage.com/path/to/file
     * - Cloudflare R2 custom domain: https://custom-domain.com/path/to/file
     * - CloudFront/Custom domains: https://cdn.example.com/path/to/file
     * - ConvertHub URLs (external - won't be deleted)
     *
     * @param string|null $url
     * @return string|null
     */
    private function extractS3Key(?string $url): ?string
    {
        if (!$url) {
            return null;
        }

        // Check if it's a ConvertHub URL (external service)
        if (str_contains($url, 'converthub.com') || str_contains($url, 'converthub.')) {
            $this->line("    ℹ️ Skipping external ConvertHub URL");
            return null;
        }

        // Parse the URL
        $parsed = parse_url($url);
        if (!$parsed || !isset($parsed['host'], $parsed['path'])) {
            return null;
        }

        $host = $parsed['host'];
        $path = ltrim($parsed['path'], '/');

        // Get configured storage driver and settings
        $defaultDisk = config('filesystems.default');
        $diskConfig = config("filesystems.disks.{$defaultDisk}");
        $driver = $diskConfig['driver'] ?? null;
        $configuredBucket = $diskConfig['bucket'] ?? null;
        $endpoint = $diskConfig['endpoint'] ?? null;

        // Check if using Cloudflare R2 (has endpoint configured)
        $isR2 = $endpoint && str_contains($endpoint, 'r2.cloudflarestorage.com');

        // Pattern 1: AWS S3 - bucket.s3.region.amazonaws.com/path/to/file
        // Pattern 2: AWS S3 - bucket.s3.amazonaws.com/path/to/file
        if (preg_match('/^([^.]+)\.s3(\.[^.]+)?\.amazonaws\.com$/', $host, $matches)) {
            $bucket = $matches[1];

            // Verify it matches our configured bucket
            if ($configuredBucket && $bucket !== $configuredBucket) {
                $this->warn("    ⚠️ URL bucket '{$bucket}' doesn't match configured bucket '{$configuredBucket}'");
                return null;
            }

            $this->line("    ✓ Detected AWS S3 URL format");
            return $path;
        }

        // Pattern 3: AWS S3 - s3.region.amazonaws.com/bucket/path/to/file
        // Pattern 4: AWS S3 - s3.amazonaws.com/bucket/path/to/file
        if (preg_match('/^s3(\.[^.]+)?\.amazonaws\.com$/', $host)) {
            $pathParts = explode('/', $path, 2);
            if (count($pathParts) !== 2) {
                return null;
            }

            [$bucket, $key] = $pathParts;

            // Verify it matches our configured bucket
            if ($configuredBucket && $bucket !== $configuredBucket) {
                $this->warn("    ⚠️ URL bucket '{$bucket}' doesn't match configured bucket '{$configuredBucket}'");
                return null;
            }

            $this->line("    ✓ Detected AWS S3 URL format (path-style)");
            return $key;
        }

        // Pattern 5: Cloudflare R2 - bucket.account.r2.cloudflarestorage.com/path/to/file
        if (preg_match('/^([^.]+)\..*\.r2\.cloudflarestorage\.com$/', $host, $matches)) {
            $bucket = $matches[1];

            // Verify it matches our configured bucket if we're using R2
            if ($isR2 && $configuredBucket && $bucket !== $configuredBucket) {
                $this->warn("    ⚠️ URL bucket '{$bucket}' doesn't match configured bucket '{$configuredBucket}'");
                return null;
            }

            $this->line("    ✓ Detected Cloudflare R2 URL format");
            return $path;
        }

        // Pattern 6: Custom domain or CloudFront distribution
        // For custom domains, we check if this might be our storage domain
        // This could be:
        // - CloudFront distribution
        // - Cloudflare R2 custom domain
        // - Any custom domain pointing to S3/R2

        // Check if we have a custom URL configured
        $customUrl = $diskConfig['url'] ?? null;
        if ($customUrl) {
            $customHost = parse_url($customUrl, PHP_URL_HOST);

            // If the URL host matches our configured custom domain
            if ($customHost === $host) {
                $this->line("    ✓ Detected configured custom domain: {$host}");
                return $path;
            }
        }

        // Check if this might be a Cloudflare R2 custom domain
        // R2 custom domains typically don't have special patterns, so we need to be careful
        if ($isR2) {
            // For R2 with custom domains, the path IS the key
            $this->line("    ✓ Treating as Cloudflare R2 custom domain: {$host}");
            return $path;
        }

        // For any other custom domain (CDN, proxy, etc.)
        // We'll attempt to use the path as the key if it looks like a file
        if (preg_match('/\.[a-zA-Z0-9]{2,5}$/', $path)) {
            $this->line("    ⚠️ Treating as custom domain (best guess): {$host}");
            $this->line("    → Using path as S3 key: {$path}");
            return $path;
        }

        // Last resort: check if S3 key was stored in metadata
        if (isset($conversion->metadata['s3_key'])) {
            $this->line("    ✓ Using S3 key from metadata");
            return $conversion->metadata['s3_key'];
        }

        $this->line("    ℹ️ Could not determine S3 key from URL: {$url}");
        $this->line("    → Host: {$host}, Path: {$path}");
        return null;
    }
}