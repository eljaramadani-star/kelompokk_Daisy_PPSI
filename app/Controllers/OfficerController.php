<?php

namespace App\Controllers;

use App\Models\ReportAttachmentModel;
use App\Models\ReportModel;
use App\Models\WorkUpdateModel;
use App\Services\AuditService;
use App\Services\UploadService;

class OfficerController extends BaseController
{
    public function index(): string
    {
        $officerId   = (int) $this->session->get('user_id');
        $reportModel = new ReportModel();

        $statusFilter = (string) ($this->request->getGet('status') ?: 'all');
        $selectedId   = (int) ($this->request->getGet('task') ?: 0);

        $tasks = $reportModel->getFilteredList([
            'status' => $statusFilter,
        ], null, $officerId);

        $selectedTask = null;
        if ($selectedId > 0) {
            foreach ($tasks as $t) {
                if ((int) $t['id'] === $selectedId) {
                    $selectedTask = $reportModel->getDetailFull($selectedId);
                    break;
                }
            }
        }
        if (! $selectedTask && $tasks !== []) {
            $selectedTask = $reportModel->getDetailFull((int) $tasks[0]['id']);
        }

        $counts = [
            'total'       => count($tasks),
            'ditugaskan'  => 0,
            'penanganan'  => 0,
            'pemeriksaan' => 0,
            'selesai'     => 0,
        ];
        foreach ($reportModel->getFilteredList([], null, $officerId) as $allTask) {
            match ($allTask['status']) {
                'Ditugaskan'                 => $counts['ditugaskan']++,
                'Dalam Penanganan'           => $counts['penanganan']++,
                'Menunggu Pemeriksaan Hasil' => $counts['pemeriksaan']++,
                'Selesai'                    => $counts['selesai']++,
                default                      => null,
            };
        }

        return view('officer/tugas', [
            'title'        => 'UrbanGreen — Portal Petugas Lapangan',
            'activeNav'    => 'petugas_tugas',
            'tasks'        => $tasks,
            'selectedTask' => $selectedTask,
            'statusFilter' => $statusFilter,
            'counts'       => $counts,
        ]);
    }

    public function submitUpdate(int $reportId)
    {
        $officerId   = (int) $this->session->get('user_id');
        $reportModel = new ReportModel();
        $report      = $reportModel->getDetailFull($reportId);

        if (! $report || (int) ($report['officer_id'] ?? 0) !== $officerId) {
            return redirect()->to('/petugas/tugas')->with('error', 'Tugas tidak ditemukan atau bukan tanggung jawab Anda.');
        }

        if (! in_array($report['status'], ['Ditugaskan', 'Dalam Penanganan', 'Menunggu Pemeriksaan Hasil'], true)) {
            return redirect()->to('/petugas/tugas?task=' . $reportId)->with('error', 'Status laporan saat ini tidak dapat diperbarui oleh petugas.');
        }

        $rules = [
            'status_pekerjaan' => 'required|in_list[Dalam Penanganan,Menunggu Pemeriksaan Hasil]',
            'catatan'          => 'required|min_length[10]|max_length[2000]',
        ];
        $messages = [
            'status_pekerjaan' => ['required' => 'Pilih status pekerjaan.', 'in_list' => 'Status pekerjaan tidak valid.'],
            'catatan'          => [
                'required'   => 'Catatan progres wajib diisi.',
                'min_length' => 'Catatan progres minimal 10 karakter.',
            ],
        ];
        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $newStatus = (string) $this->request->getPost('status_pekerjaan');
        $file      = $this->request->getFile('foto_tindak_lanjut');

        // Mandatory follow-up photo when submitting work result for admin review
        if ($newStatus === 'Menunggu Pemeriksaan Hasil' && (! $file || ! $file->isValid())) {
            return redirect()->back()->withInput()->with('errors', [
                'foto_tindak_lanjut' => 'Foto hasil tindak lanjut wajib dilampirkan sebelum diajukan ke admin.',
            ]);
        }

        $attachmentId  = null;
        $uploadService = new UploadService();
        $uploaded      = null;

        if ($file && $file->isValid()) {
            $uploaded = $uploadService->uploadImage($file, 'followups');
            if (! $uploaded['ok']) {
                return redirect()->back()->withInput()->with('errors', [
                    'foto_tindak_lanjut' => $uploaded['error'] ?? 'Gagal mengunggah foto tindak lanjut.',
                ]);
            }
        }

        $db = \Config\Database::connect();
        $db->transStart();

        if ($uploaded !== null) {
            $attModel     = new ReportAttachmentModel();
            $attachmentId = (int) $attModel->insert([
                'report_id'      => $reportId,
                'uploaded_by'    => $officerId,
                'file_path'      => $uploaded['path'],
                'storage_driver' => $uploaded['driver'],
                'original_name'  => $uploaded['original_name'],
                'mime_type'      => $uploaded['mime'],
                'file_size'      => $uploaded['size'],
                'jenis_bukti'    => $newStatus === 'Menunggu Pemeriksaan Hasil' ? 'tindak_lanjut' : 'progres',
            ]);
        }

        $catatan = trim((string) $this->request->getPost('catatan'));
        (new WorkUpdateModel())->insert([
            'report_id'        => $reportId,
            'officer_id'       => $officerId,
            'catatan'          => $catatan,
            'status_pekerjaan' => $newStatus,
            'attachment_id'    => $attachmentId,
        ]);

        $oldStatus = $report['status'];
        $reportModel->update($reportId, ['status' => $newStatus]);

        (new AuditService())->log(
            $officerId,
            'officer_update',
            $reportId,
            $oldStatus,
            $newStatus,
            $catatan
        );

        $db->transComplete();

        if (! $db->transStatus()) {
            if ($uploaded !== null) {
                $uploadService->deleteFile($uploaded['path'], $uploaded['driver']);
            }

            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan pembaruan tugas.');
        }

        return redirect()->to('/petugas/tugas?task=' . $reportId)
            ->with('success', 'Progres tugas ' . $report['nomor_laporan'] . ' berhasil dikirim (' . $newStatus . ').');
    }
}

