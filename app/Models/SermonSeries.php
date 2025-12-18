<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SermonSeries extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'image',
        'start_date',
        'end_date',
        'sort_order',
        'is_active',
    ];
    public function sermons()
    {
        return $this->hasMany(Sermon::class, 'series_id');
    }
}
