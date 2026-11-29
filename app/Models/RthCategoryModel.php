<?php

namespace App\Models;

use CodeIgniter\Model;

class RthCategoryModel extends Model
{
    protected $table            = 'rth_categories';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['nama_kategori', 'slug', 'deskripsi'];
}

