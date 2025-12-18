<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sermon extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'scripture',
        'scripture_text',
        'speaker_id',
        'series_id',
        'audio_file',
        'video_file',
        'video_url',
        'thumbnail',
        'duration',
        'views',
        'downloads',
        'notes_file',
        'published_at',
        'is_published',
        'is_featured',
        'preached_at',
        'book',
        'chapter',
        'verse_start',
        'verse_end',
        'language',
        'type',
        'sort_order'
    ];

    public function series(): BelongsTo
    {
        return $this->belongsTo(SermonSeries::class, 'series_id');
    }
}
