<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @method static latest()
 * @method static findOrFail($id)
 */
class Pdf extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'description',
        'file',
        'cover_image',
        'header_image',
        'youtube_link',
        'instagram_link'
    ];}
