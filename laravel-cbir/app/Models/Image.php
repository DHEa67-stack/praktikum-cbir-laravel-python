<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Image;
use App\Services\CbirService;
use Exception;
use Illuminate\Http\Request;

class Image extends Model
{
    // Kolom yang boleh diisi melalui create() atau update()
    protected $fillable = [
        'name',
        'description',
        'image_path',
        'features',
    ];

    // Mengubah JSON menjadi array PHP secara otomatis
    protected function casts(): array
    {
        return [
            'features' => 'array',
        ];
    }
}
