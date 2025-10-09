<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewsEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'image',
        'paragraph',
        'youtube_link',
        'podcast_link',
        'download_file',
        'browse_link'
    ];
}
