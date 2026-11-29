<?php

namespace App\Models;

use CodeIgniter\Model;

class RthPhotoModel extends Model
{
    protected $table            = 'rth_photos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $updatedField     = '';
    protected $allowedFields    = [
        'rth_id',
        'file_path',
        'storage_driver',
        'keterangan',
        'is_cover',
    ];
}

