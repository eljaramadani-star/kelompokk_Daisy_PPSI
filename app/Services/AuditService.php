<?php

namespace App\Services;

use App\Models\AuditLogModel;

class AuditService
{
    private AuditLogModel $auditModel;

    public function __construct(?AuditLogModel $auditModel = null)
    {
        $this->auditModel = $auditModel ?? new AuditLogModel();
    }

    public function log(
        int $actorId,
        string $aksi,
        ?int $reportId = null,
        ?string $statusSebelum = null,
        ?string $statusSesudah = null,
        ?string $catatan = null,
        array $metadata = []
    ): bool {
        return (bool) $this->auditModel->insert([
            'report_id'      => $reportId,
            'changed_by'     => $actorId,
            'aksi'           => $aksi,
            'status_sebelum' => $statusSebelum,
            'status_sesudah' => $statusSesudah,
            'catatan'        => $catatan,
            'metadata_json'  => $metadata !== [] ? json_encode($metadata, JSON_UNESCAPED_UNICODE) : null,
            'changed_at'     => date('Y-m-d H:i:s'),
        ]);
    }
}

