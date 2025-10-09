<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Activities extends Model
{
    use HasFactory;
// In your Activity.php model:
    protected $attributes = [
        'youtube_link' => null,
        'instagram_link' => null,
    ];

// Also make sure these fields are fillable:
    protected $fillable = ['title', 'file_path', 'cover_image', 'header_image', 'description', 'youtube_link', 'instagram_link'];




}

