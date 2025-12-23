<?php

namespace App\Models;

use CodeIgniter\Model;

class Contact extends Model
{
    protected $table            = 'contacts';
    protected $primaryKey       = 'id';
    
    protected $allowedFields = [
        'name',
        'email',
        'phone',
        'subject',
        'slug',
        'message',
        'is_read' 
    ];
    protected $useTimestamps = true;
}
