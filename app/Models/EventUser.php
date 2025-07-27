<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EventUser extends Model
{
    /** @use HasFactory<\Database\Factories\EventUserFactory> */
    use HasFactory;
    use SoftDeletes;

    protected $guarded = [
        'id',
    ];
}
