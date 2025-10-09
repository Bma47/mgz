<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PdfActivity extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'cover_image',
        'file_path',
        'description',

    ];
}
