<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class ClearLogFiles extends Command
{
    protected $signature = 'logs:clear';
    protected $description = 'Clear log files, keeping only the entries from the last 3 days';

    public function handle()
    {
        // Define the number of days to keep
        $daysToKeep = 3;
        $thresholdDate = Carbon::now()->subDays($daysToKeep);
        
        Log::info('Starting log file cleanup process.');

        // Get all log files in the storage/logs directory
        $files = File::files(storage_path('logs'));
        Log::info('Found ' . count($files) . ' log files.');

        foreach ($files as $file) {
            $filePath = $file->getRealPath();
            $fileContent = File::get($filePath);

            // Filter log entries by date
            $filteredLines = [];
            $fileLines = explode("\n", $fileContent);

            foreach ($fileLines as $line) {
                // Match log entry timestamps
                if (preg_match('/\[(.*?)\] (local\.(ERROR|INFO|DEBUG)):/', $line, $matches)) {
                    // Extract the timestamp and log level
                    $logDate = Carbon::createFromFormat('Y-m-d H:i:s', $matches[1]);

                    if ($logDate->greaterThanOrEqualTo($thresholdDate)) {
                        // Add recent log entries to the filtered list
                        $filteredLines[] = $line;
                    }
                }
            }

            // If filtered lines are empty, delete the file
            if (empty($filteredLines)) {
                File::delete($filePath);
                $this->info("Deleted: {$file->getFilename()}");
                Log::info('Deleted log file: ' . $file->getFilename());
            } else {
                // Otherwise, rewrite the file with only recent logs
                File::put($filePath, implode("\n", $filteredLines));
                $this->info("Updated: {$file->getFilename()}");
                Log::info('Updated log file: ' . $file->getFilename());
            }
        }

        Log::info('Log file cleanup process completed.');
    }
}
