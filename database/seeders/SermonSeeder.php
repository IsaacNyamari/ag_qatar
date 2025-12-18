<?php
// database/seeders/SermonSeeder.php

namespace Database\Seeders;

use App\Models\Sermon;
use App\Models\SermonSeries;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Carbon\Carbon;

class SermonSeeder extends Seeder
{
    public function run(): void
    {
        // Get or create a speaker user
        $speaker = User::first();
        
        if (!$speaker) {
            // Create a user if none exists
            $speaker = User::create([
                'name' => 'Pastor John',
                'email' => 'pastor@church.com',
                'password' => bcrypt('password123'),
                'email_verified_at' => now(),
            ]);
        }

        // Create one sermon series
        $series = SermonSeries::create([
            'title' => 'Foundations of Faith',
            'slug' => 'foundations-of-faith',
            'description' => 'Basic teachings for new believers',
            'image' => 'https://images.unsplash.com/photo-1509023464722-18d996393ca8?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'start_date' => Carbon::now()->subMonth(),
            'end_date' => Carbon::now()->addMonth(),
            'sort_order' => 1,
            'is_active' => true,
        ]);

        // Create sermon 1
        Sermon::create([
            'title' => 'What is Faith?',
            'slug' => 'what-is-faith',
            'description' => 'Understanding the meaning of biblical faith',
            'scripture' => 'Hebrews 11:1',
            'book' => 'Hebrews',
            'chapter' => 11,
            'verse_start' => 1,
            'verse_end' => 1,
            'speaker_id' => $speaker->id,
            'series_id' => $series->id,
            'audio_file' => 'sermon-1.mp3',
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'thumbnail' => 'https://images.unsplash.com/photo-1541557435984-1c79685a082b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'duration' => 1800, // 30 minutes
            'views' => 150,
            'downloads' => 50,
            'notes_file' => null,
            'is_published' => true,
            'is_featured' => true,
            'preached_at' => Carbon::now()->subWeek(),
            // Remove user_id if not in table
        ]);

        // Create sermon 2
        Sermon::create([
            'title' => 'The Power of Prayer',
            'slug' => 'power-of-prayer',
            'description' => 'How prayer transforms our lives',
            'scripture' => 'Philippians 4:6-7',
            'book' => 'Philippians',
            'chapter' => 4,
            'verse_start' => 6,
            'verse_end' => 7,
            'speaker_id' => $speaker->id,
            'series_id' => $series->id,
            'audio_file' => 'sermon-2.mp3',
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'thumbnail' => 'https://images.unsplash.com/photo-1511895426328-dc8714191300?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'duration' => 2100, // 35 minutes
            'views' => 200,
            'downloads' => 75,
            'notes_file' => null,
            'is_published' => true,
            'is_featured' => false,
            'preached_at' => Carbon::now(),
            // Remove user_id if not in table
        ]);

        $this->command->info('✅ Created 1 sermon series with 2 sermons');
    }
}