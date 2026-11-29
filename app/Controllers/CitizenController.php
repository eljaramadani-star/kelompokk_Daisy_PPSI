<?php

namespace App\Controllers;

use App\Models\AuditLogModel;
use App\Models\ReportAttachmentModel;
use App\Models\ReportModel;
use App\Models\RthModel;
use App\Services\AuditService;
use App\Services\UploadService;

class CitizenController extends BaseController
{
    public function dashboard(): string
    {
        $userId      = (int) $this->session->get('user_id');
        $reportModel = new ReportModel();
        $rthModel    = new RthModel();

        $myReports     = $reportModel->getFilteredList([], $userId);
        $statusSummary = $reportModel->getStatusSummary($userId);

        $total     = count($myReports);
        $menunggu  = $statusSummary['Menunggu Verifikasi'] + $statusSummary['Dalam Verifikasi'];
        $ditangani = $statusSummary['Terverifikasi'] + $statusSummary['Ditugaskan'] + $statusSummary['Dalam Penanganan'] + $statusSummary['Menunggu Pemeriksaan Hasil'];
        $selesai   = $statusSummary['Selesai'];
        $ditolak   = $statusSummary['Ditolak'];

        // Monthly activity (last 6 months)
        $monthlyLabels = [];
        $monthlyCounts = [];
        for ($i = 5; $i >= 0; $i--) {
            $ym              = date('Y-m', strtotime("-{$i} months"));
            $monthlyLabels[] = date('M Y', strtotime("-{$i} months"));
            $monthlyCounts[$ym] = 0;
        }
        foreach ($myReports as $r) {
            $ym = substr((string) $r['created_at'], 0, 7);
            if (isset($monthlyCounts[$ym])) {
                $monthlyCounts[$ym]++;
            }
        }

        // Recent timeline items for user's reports
        $db         = \Config\Database::connect();
        $activities = $db->table('report_status_history h')
            ->select('h.*, r.nomor_laporan, u.name AS actor_name')
            ->join('reports r', 'r.id = h.report_id')
            ->join('users u', 'u.id = h.changed_by', 'left')
            ->where('r.user_id', $userId)
            ->orderBy('h.changed_at', 'DESC')
            ->limit(6)
            ->get()
            ->getResultArray();

        $rthCards = array_slice($rthModel->getPublicList(), 0, 3);

        return view('citizen/dashboard', [
            'title'         => 'UrbanGreen — Dashboard Masyarakat',
            'activeNav'     => 'dashboard',
            'kpis'          => [
                'total'     => $total,
                'menunggu'  => $menunggu,
                'ditangani' => $ditangani,
                'selesai'   => $selesai,
                'ditolak'   => $ditolak,
            ],
            'statusSummary' => $statusSummary,
            'monthlyLabels' => $monthlyLabels,
            'monthlyValues' => array_values($monthlyCounts),
            'recentReports' => array_slice($myReports, 0, 5),
            'activities'    => $activities,
            'rthCards'      => $rthCards,
        ]);
    }

    public function createReportForm(): string
    {
        $rthModel    = new RthModel();
        $rths        = $rthModel->getPublicList();
        $selectedRth = (int) ($this->request->getGet('rth_id') ?: 0);

        return view('citizen/buat_laporan', [
            'title'       => 'UrbanGreen — Laporkan Kondisi RTH',
            'activeNav'   => 'buat_laporan',
            'rths'        => $rths,
            'selectedRth' => $selectedRth,
            'categories'  => ReportModel::CATEGORIES,
        ]);
    }

    public function storeReport()
    {
        $userId = (int) $this->session->get('user_id');

        $rules = [
            'rth_choice' => 'required',
            'kategori'   => 'required|in_list[' . implode(',', ReportModel::CATEGORIES) . ']',
            'deskripsi'  => 'required|min_length[20]|max_length[2000]',
            'latitude'   => 'required|decimal|greater_than_equal_to[-90]|less_than_equal_to[90]',
            'longitude'  => 'required|decimal|greater_than_equal_to[-180]|less_than_equal_to[180]',
            'confirm'    => 'required',
        ];

        $rthChoice = (string) $this->request->getPost('rth_choice');
        if ($rthChoice === 'general') {
            $rules['lokasi_umum'] = 'required|min_length[5]|max_length[200]';
        }

        $messages = [
            'rth_choice' => ['required' => 'Pilih lokasi RTH atau titik lokasi umum.'],
            'lokasi_umum' => [
                'required'   => 'Tuliskan keterangan titik lokasi umum jika RTH belum terdaftar.',
                'min_length' => 'Keterangan lokasi umum minimal 5 karakter.',
            ],
            'kategori' => [
                'required' => 'Kategori laporan wajib dipilih.',
                'in_list'  => 'Kategori laporan tidak valid.',
            ],
            'deskripsi' => [
                'required'   => 'Deskripsi masalah wajib diisi.',
                'min_length' => 'Deskripsi masalah minimal 20 karakter agar pengelola dapat memverifikasi dengan jelas.',
            ],
            'latitude'  => ['required' => 'Koordinat latitude wajib ditentukan.'],
            'longitude' => ['required' => 'Koordinat longitude wajib ditentukan.'],
            'confirm'   => ['required' => 'Harap centang pernyataan konfirmasi sebelum mengirim laporan.'],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('foto_bukti');
        if (! $file || ! $file->isValid()) {
            return redirect()->back()->withInput()->with('errors', [
                'foto_bukti' => 'Minimal satu foto bukti kondisi wajib dilampirkan (JPG, JPEG, PNG, atau WEBP maksimal 5 MB).',
            ]);
        }

        $uploadService = new UploadService();
        $upload        = $uploadService->uploadImage($file, 'reports');
        if (! $upload['ok']) {
            return redirect()->back()->withInput()->with('errors', [
                'foto_bukti' => $upload['error'] ?? 'Gagal mengunggah foto bukti.',
            ]);
        }

        $rthId      = null;
        $lokasiUmum = null;
        if ($rthChoice !== 'general') {
            $rth = (new RthModel())->find((int) $rthChoice);
            if (! $rth || $rth['status_data'] === 'nonaktif') {
                $uploadService->deleteFile($upload['path'], $upload['driver']);

                return redirect()->back()->withInput()->with('error', 'Lokasi RTH yang dipilih tidak tersedia.');
            }
            $rthId = (int) $rth['id'];
        } else {
            $lokasiUmum = trim((string) $this->request->getPost('lokasi_umum'));
        }

        $reportModel     = new ReportModel();
        $attachmentModel = new ReportAttachmentModel();
        $auditService    = new AuditService();

        $db = \Config\Database::connect();
        $db->transStart();

        $ticketNo = $reportModel->generateTicketNumber();
        $reportId = (int) $reportModel->insert([
            'nomor_laporan' => $ticketNo,
            'user_id'       => $userId,
            'rth_id'        => $rthId,
            'lokasi_umum'   => $lokasiUmum,
            'kategori'      => (string) $this->request->getPost('kategori'),
            'deskripsi'     => trim((string) $this->request->getPost('deskripsi')),
            'latitude'      => (float) $this->request->getPost('latitude'),
            'longitude'     => (float) $this->request->getPost('longitude'),
            'prioritas'     => null,
            'status'        => 'Menunggu Verifikasi',
        ]);

        $attachmentModel->insert([
            'report_id'      => $reportId,
            'uploaded_by'    => $userId,
            'file_path'      => $upload['path'],
            'storage_driver' => $upload['driver'],
            'original_name'  => $upload['original_name'],
            'mime_type'      => $upload['mime'],
            'file_size'      => $upload['size'],
            'jenis_bukti'    => 'awal',
        ]);

        $auditService->log(
            $userId,
            'create_report',
            $reportId,
            null,
            'Menunggu Verifikasi',
            'Laporan dikirim oleh pelapor (' . $ticketNo . ').'
        );

        $db->transComplete();

        if (! $db->transStatus()) {
            $uploadService->deleteFile($upload['path'], $upload['driver']);

            return redirect()->back()->withInput()->with('error', 'Terjadi gangguan saat menyimpan laporan. Data belum tersimpan, silakan coba lagi.');
        }

        return redirect()->to('/laporan/' . $reportId)
            ->with('report_created', true)
            ->with('success', 'Laporan berhasil dikirim dengan nomor ' . $ticketNo . '.');
    }

    public function history(): string
    {
        $userId      = (int) $this->session->get('user_id');
        $reportModel = new ReportModel();

        $filters = [
            'q'      => (string) $this->request->getGet('q'),
            'status' => (string) ($this->request->getGet('status') ?: 'all'),
        ];

        $reports = $reportModel->getFilteredList($filters, $userId);

        return view('citizen/riwayat_laporan', [
            'title'     => 'UrbanGreen — Riwayat Laporan Saya',
            'activeNav' => 'riwayat',
            'reports'   => $reports,
            'filters'   => $filters,
            'statuses'  => ReportModel::STATUSES,
        ]);
    }

    public function detail(int $id): string
    {
        $userId      = (int) $this->session->get('user_id');
        $userRole    = (string) $this->session->get('user_role');
        $reportModel = new ReportModel();
        $report      = $reportModel->getDetailFull($id);

        if (! $report) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Laporan tidak ditemukan.');
        }

        $isOwner           = (int) $report['user_id'] === $userId;
        $isAssignedOfficer = $userRole === 'petugas' && (int) ($report['officer_id'] ?? 0) === $userId;
        $isAdmin           = $userRole === 'admin';

        if (! $isOwner && ! $isAssignedOfficer && ! $isAdmin) {
            return service('response')
                ->setStatusCode(403)
                ->setBody(view('errors/html/error_403', ['role' => $userRole]));
        }

        return view('citizen/detail_laporan', [
            'title'          => 'UrbanGreen — Detail & Tracking Laporan ' . $report['nomor_laporan'],
            'activeNav'      => 'riwayat',
            'report'         => $report,
            'isAdmin'        => $isAdmin,
            'reportCreated'  => (bool) $this->session->getFlashdata('report_created'),
        ]);
    }
}

