<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChurchSettings extends Model
{
    protected $fillable = [
        'key',
        'value',
        'group',
        'description'
    ];
}
