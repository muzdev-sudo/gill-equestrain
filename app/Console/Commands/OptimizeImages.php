<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\ImageOptimizer\OptimizerChainFactory;
use Illuminate\Support\Facades\File;

class OptimizeImages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'images:optimize {path=public/images : The directory path relative to base_path}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Compress and optimize all images in a given directory.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $dirPath = base_path($this->argument('path'));

        if (!File::exists($dirPath)) {
            $this->error("Directory does not exist: {$dirPath}");
            return Command::FAILURE;
        }

        $optimizerChain = OptimizerChainFactory::create();
        $files = File::allFiles($dirPath);

        $this->info("Found " . count($files) . " files. Starting optimization...");

        $optimizedCount = 0;
        $totalSavedBytes = 0;

        $bar = $this->output->createProgressBar(count($files));
        $bar->start();

        foreach ($files as $file) {
            $extension = strtolower($file->getExtension());

            // Only optimize supported image formats
            if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'])) {
                $originalSize = $file->getSize();
                $filePath = $file->getRealPath();

                try {
                    $optimizerChain->optimize($filePath);
                    clearstatcache(); // Clear cache to get new filesize

                    $newSize = filesize($filePath);

                    if ($newSize < $originalSize) {
                        $saved = $originalSize - $newSize;
                        $totalSavedBytes += $saved;
                        $optimizedCount++;
                    }
                } catch (\Exception $e) {
                    $this->warn("\nFailed to optimize {$file->getFilename()}: " . $e->getMessage());
                }
            }
            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        $savedMb = number_format($totalSavedBytes / 1048576, 2);

        $this->info("Optimization Complete!");
        $this->info("Optimized $optimizedCount images.");
        $this->info("Total Space Saved: {$savedMb} MB");

        return Command::SUCCESS;
    }
}
