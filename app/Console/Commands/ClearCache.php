<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

use Illuminate\Support\Facades\Log;
class ClearCache extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cache:clear-daily';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clear the cache daily';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        // Clear the application cache
        Artisan::call('cache:clear');
        Log::info('Cache cleared.');

        // Clear the route cache
        Artisan::call('route:clear');
        Log::info('Route cache cleared.');

        // Clear the config cache
        Artisan::call('config:clear');
        Log::info('Config cache cleared.');

        // Optionally, clear the view cache
        Artisan::call('view:clear');
        Log::info('View cache cleared.');

        $this->info('Cache cleared successfully.');
    }
}
