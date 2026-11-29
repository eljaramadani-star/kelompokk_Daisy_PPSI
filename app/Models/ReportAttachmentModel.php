<?php

namespace App\Models;

use CodeIgniter\Model;

class ReportAttachmentModel extends Model
{
    protected $table            = 'report_attachments';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $updatedField     = '';
    protected $allowedFields    = [
        'report_id',
        'uploaded_by',
        'file_path',
        'storage_driver',
        'original_name',
        'mime_type',
        'file_size',
        'jenis_bukti',
    ];
}

