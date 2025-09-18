<?php

namespace App\Console\Commands;

use App\Services\ConversionService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class FetchConversionFormats extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'converthub:fetch-formats
                            {--force : Force fetch even if cache is recent}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fetch supported conversion formats from ConvertHub API and store them locally';

    /**
     * Execute the console command.
     */
    public function handle(ConversionService $conversionService): int
    {
        $this->info('Fetching conversion formats from ConvertHub API...');

        // Check if API key is configured
        if (!$conversionService->hasApiKey()) {
            $this->error('ConvertHub API key is not configured. Please set CONVERTHUB_API_KEY in your .env file.');
            return Command::FAILURE;
        }

        // Check if we should skip (if file exists and is recent, unless --force is used)
        if (!$this->option('force') && $this->isCacheRecent()) {
            $this->info('Format cache is still fresh (less than 30 minutes old). Use --force to refresh anyway.');
            return Command::SUCCESS;
        }

        try {
            // Fetch all supported formats
            $this->info('Fetching supported formats...');

            $formatsResponse = $conversionService->getSupportedConversions();

            if (!$formatsResponse['success']) {
                $this->error('Failed to fetch supported formats: ' . ($formatsResponse['error']['message'] ?? 'Unknown error'));
                return Command::FAILURE;
            }

            $this->info('Found ' . (count($formatsResponse['formats']) ?? 0) . ' supported formats');

            // Fetch conversions for each format
            $formatConversions = [];
            $formats = $formatsResponse['formats'] ?? [];
            $formatsByType = [];

            // Full mode: Fetch all individual conversions (slower but complete)
            $progressBar = $this->output->createProgressBar(count($formats));
            $progressBar->setFormat('verbose');
            $progressBar->start();

            foreach ($formats as $extension => $format) {

                $progressBar->advance();

                // Group formats by type for easier dropdown generation
                $type = $format['type'] ?? 'other';
                if (!isset($formatsByType[$type])) {
                    $formatsByType[$type] = [];
                }
                $formatsByType[$type][$extension] = $format;

                $formatConversions[$extension] = [
                    'extension' => $extension,
                    'mime_type' => $format['mime'] ?? null,
                    'type' => $format['type'] ?? null,
                    'available_conversions' => [
                        $formatsResponse['conversion_map'][$extension] ?? []
                    ]
                ];
            }

            $progressBar->finish();
            $this->newLine();

            // Prepare the data structure
            $data = [
                'last_updated' => now()->toIso8601String(),
                'total_formats' => $formatsResponse['total_formats'] ?? 0,
                'formats_by_type' => $formatsByType,
                'format_conversions' => $formatConversions,
                'conversion_matrix' => $formatsResponse['conversion_map'] ?? [],
            ];

            // Store in multiple locations for different use cases
            $this->storeFormatsData($data);

            $this->info('✓ Successfully fetched and stored conversion formats');
            $this->info('  - Total formats: ' . count($formatConversions));
            $this->info('  - Total conversion pairs: ' . $this->countConversionPairs($formatsResponse['conversion_map']));
            $this->table(
                ['Type', 'Format Count'],
                $this->getFormatStats($formatsByType)
            );

            return Command::SUCCESS;

        } catch (\Exception $e) {
            $this->error('An error occurred: ' . $e->getMessage());
            Log::error('FetchConversionFormats command failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return Command::FAILURE;
        }
    }

    /**
     * Check if the cache file is recent (less than 30 minutes old)
     */
    private function isCacheRecent(): bool
    {
        $path = 'converthub/formats.json';

        if (!Storage::disk('local')->exists($path)) {
            return false;
        }

        $lastModified = Storage::disk('local')->lastModified($path);
        $thirtyMinutesAgo = now()->subMinutes(30)->timestamp;

        return $lastModified > $thirtyMinutesAgo;
    }

    /**
     * Count total conversion pairs
     */
    private function countConversionPairs(array $formatConversions): int
    {
        $total = 0;

        foreach ($formatConversions as $extension => $formats) {
            $total += count($formats ?? []);
        }

        return $total;
    }


    /**
     * Store formats data in multiple locations
     */
    private function storeFormatsData(array $data): void
    {
        // Store main formats file
        Storage::disk('local')->put(
            'converthub/formats.json',
            json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
        );

        // Store simplified conversion matrix for quick frontend use
        Storage::disk('local')->put(
            'converthub/conversion-matrix.json',
            json_encode($data['conversion_matrix'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
        );

        // Store formats by type for dropdown generation
        Storage::disk('local')->put(
            'converthub/formats-by-type.json',
            json_encode($data['formats_by_type'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
        );

    }

    /**
     * Get format statistics for display
     */
    private function getFormatStats(array $formats): array
    {
        $stats = [];
        foreach ($formats as $type => $typeFormats) {
            $stats[] = [ucfirst($type), count($typeFormats)];
        }
        return $stats;
    }
}
