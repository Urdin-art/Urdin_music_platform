<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Song extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'album',
        'duration',
        'mp3_path',
        'jpg_path',
        'mp4_path',
        'png_path',
        'vtt_path',
    ];
}
