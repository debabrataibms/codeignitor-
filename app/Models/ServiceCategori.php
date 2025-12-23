<?php

namespace App\Models;

use CodeIgniter\Model;

class ServiceCategori extends Model
{
    protected $table            = 'services_categories';
    protected $primaryKey       = 'id';

    protected $allowedFields = [
        'name',
        'image',
        'slug',
        'status',
        'created_at',
    ]; 

    protected $useTimestamps = true;
}
