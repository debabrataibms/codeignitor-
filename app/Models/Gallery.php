<?php

namespace App\Models;

use CodeIgniter\Model;

class Gallery extends Model
{
    protected $table            = 'gallery';
    protected $primaryKey       = 'id';
    protected $allowedFields = [
        'title',
        'type',
        'image_file',
        'video_url',
        'slug',
        'created_at',
    ];
}
