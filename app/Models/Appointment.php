<?php

namespace App\Models;

use CodeIgniter\Model;

class Appointment extends Model
{
    protected $table            = 'appointments';
    protected $primaryKey       = 'id';
    
    protected $allowedFields =[
        'name',
        'email',
        'subject',
        'slug',
        'message',
        'phone',
        'date',
        'is_read'

    ];
    protected $useTimestamps = true;
}
