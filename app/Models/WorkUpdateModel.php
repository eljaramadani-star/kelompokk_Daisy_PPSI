<?php

namespace App\Models;

use CodeIgniter\Model;

class WorkUpdateModel extends Model
{
    protected $table            = 'work_updates';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $updatedField     = '';
    protected $allowedFields    = [
        'report_id',
        'officer_id',
        'catatan',
        'status_pekerjaan',
        'attachment_id',
    ];
}

