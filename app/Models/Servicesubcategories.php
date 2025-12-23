<?php

namespace App\Models;

use CodeIgniter\Model;

class Servicesubcategories extends Model
{
    protected $table            = 'services_subcategories';
    protected $primaryKey       = 'id';
    protected $allowedFields  = ['category_id','name', 'slug', 'image'];
}
