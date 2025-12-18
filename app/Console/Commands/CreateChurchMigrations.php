<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class CreateChurchMigrations extends Command
{
    protected $signature = 'church:migrations';
    protected $description = 'Create all church website migrations';

    public function handle()
    {
        $this->info('Creating church website migrations...');
        
        $migrations = [
            'profiles',
            'events',
            'event_registrations',
            'sermons',
            'sermon_series',
            'ministries',
            'ministry_members',
            'donations',
            'staff',
            'testimonials',
            'service_times',
            'contact_messages',
            'prayer_requests',
            'church_settings',
            'galleries',
            'gallery_items'
        ];

        foreach ($migrations as $migration) {
            Artisan::call('make:migration', [
                'name' => "create_{$migration}_table",
                '--create' => $migration
            ]);
            
            $this->info("Created migration for {$migration}");
        }

        $this->info('All migrations created successfully!');
        $this->info('Run: php artisan migrate');
    }
}