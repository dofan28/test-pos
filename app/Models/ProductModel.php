<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'name',
        'category',
        'type_formula',
        'unit',
        'price',     
        'deskripsi'
    ];
    protected $useTimestamps = true;
}
