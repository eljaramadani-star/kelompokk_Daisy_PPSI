<?php

namespace App\Controllers;

use App\Models\AuditLogModel;
use App\Models\FacilityModel;
use App\Models\ReportAssignmentModel;
use App\Models\ReportModel;
use App\Models\RthCategoryModel;
use App\Models\RthModel;
use App\Models\RthPhotoModel;
use App\Models\UserModel;
use App\Services\AuditService;
use App\Services\UploadService;

class AdminController extends BaseController
{
    public function dashboard(): string
    {
        $rthModel    = new RthModel();
        $reportModel = new ReportModel();
        $assignModel = new ReportAssignmentModel();
        $auditModel  = new AuditLogModel();

        $allRths         = $rthModel->getAdminList();
        $statusSummary   = $reportModel->getStatusSummary();
        $prioritySummary = $reportModel->getPrioritySummary();

        $totalRth       = count(array_filter($allRths, static fn (array $r): bool => $r['status_data'] !== 'nonaktif'));
        $totalLaporan   = array_sum($statusSummary);
        $antreanVerif   = $statusSummary['Menunggu Verifikasi'] + $statusSummary['Dalam Verifikasi'];
        $terverifikasi  = $statusSummary['Terverifikasi'];
        $tugasAktif     = $statusSummary['Ditugaskan'] + $statusSummary['Dalam Penanganan'] + $statusSummary['Menunggu Pemeriksaan Hasil'];
        $selesai        = $statusSummary['Selesai'];

        $recentReports     = $reportModel->getFilteredList(['limit' => 5]);
        $activeAssignments = $assignModel->getActiveAssignments();
        $latestLogs        = $auditModel->getFilteredLogs(['limit' => 6]);

        return view('admin/dashboard', [
            'title'             => 'UrbanGreen — Dashboard Pengelola',
            'activeNav'         => 'admin_dashboard',
            'kpis'              => [
                'total_rth'      => $totalRth,
                'total_laporan'  => $totalLaporan,
                'antrean_verif'  => $antreanVerif,
                'terverifikasi'  => $terverifikasi,
                'tugas_aktif'    => $tugasAktif,
                'selesai'        => $selesai,
            ],
            'statusSummary'     => $statusSummary,
            'prioritySummary'   => $prioritySummary,
            'recentReports'     => $recentReports,
            'activeAssignments' => array_slice($activeAssignments, 0, 5),
            'latestLogs'        => $latestLogs,
        ]);
    }

    // ------------------------------------------------------------------
    // 11. Manajemen Data RTH
    // ------------------------------------------------------------------
    public function rthIndex(): string
    {
        $rthModel   = new RthModel();
        $catModel   = new RthCategoryModel();
        $facModel   = new FacilityModel();

        $filters = [
            'q'         => (string) $this->request->getGet('q'),
            'kecamatan' => (string) ($this->request->getGet('kecamatan') ?: 'all'),
            'kondisi'   => (string) ($this->request->getGet('kondisi') ?: 'all'),
        ];

        $editId  = (int) ($this->request->getGet('edit') ?: 0);
        $editRth = $editId > 0 ? $rthModel->getDetailWithRelations($editId) : null;

        return view('admin/rth_index', [
            'title'      => 'UrbanGreen — Manajemen Data RTH',
            'activeNav'  => 'admin_rth',
            'rths'       => $rthModel->getAdminList($filters),
            'categories' => $catModel->orderBy('nama_kategori', 'ASC')->findAll(),
            'facilities' => $facModel->orderBy('nama_fasilitas', 'ASC')->findAll(),
            'kecamatans' => $rthModel->getKecamatanOptions(),
            'filters'    => $filters,
            'editRth'    => $editRth,
        ]);
    }

    public function rthStore()
    {
        $rules = [
            'nama'        => 'required|min_length[3]|max_length[160]',
            'alamat'      => 'required|min_length[5]|max_length[255]',
            'kecamatan'   => 'required|max_length[100]',
            'deskripsi'   => 'required|min_length[10]',
            'kondisi'     => 'required|in_list[Baik,Sedang,Buruk]',
            'status_data' => 'required|in_list[terverifikasi,perlu_validasi,sementara,nonaktif]',
            'latitude'    => 'permit_empty|decimal|greater_than_equal_to[-90]|less_than_equal_to[90]',
            'longitude'   => 'permit_empty|decimal|greater_than_equal_to[-180]|less_than_equal_to[180]',
            'luas_m2'     => 'permit_empty|decimal|greater_than_equal_to[0]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $rthModel  = new RthModel();
        $nama      = trim((string) $this->request->getPost('nama'));
        $baseSlug  = url_title($nama, '-', true) ?: 'rth-' . time();
        $slug      = $baseSlug;
        $counter   = 1;
        while ($rthModel->where('slug', $slug)->first()) {
            $slug = $baseSlug . '-' . (++$counter);
        }

        $coverPath   = '/assets/images/hero-park.svg';
        $coverDriver = 'local';
        $file        = $this->request->getFile('cover_photo');
        if ($file && $file->isValid()) {
            $upload = (new UploadService())->uploadImage($file, 'rth');
            if (! $upload['ok']) {
                return redirect()->back()->withInput()->with('error', $upload['error']);
            }
            $coverPath   = $upload['path'];
            $coverDriver = $upload['driver'];
        }

        $lat = $this->request->getPost('latitude');
        $lng = $this->request->getPost('longitude');
        $luas = $this->request->getPost('luas_m2');

        $rthId = (int) $rthModel->insert([
            'category_id' => $this->request->getPost('category_id') ? (int) $this->request->getPost('category_id') : null,
            'nama'        => $nama,
            'slug'        => $slug,
            'alamat'      => trim((string) $this->request->getPost('alamat')),
            'kecamatan'   => trim((string) $this->request->getPost('kecamatan')),
            'kelurahan'   => trim((string) $this->request->getPost('kelurahan')) ?: null,
            'deskripsi'   => trim((string) $this->request->getPost('deskripsi')),
            'latitude'    => ($lat !== null && $lat !== '') ? (float) $lat : null,
            'longitude'   => ($lng !== null && $lng !== '') ? (float) $lng : null,
            'luas_m2'     => ($luas !== null && $luas !== '') ? (float) $luas : null,
            'kondisi'     => (string) $this->request->getPost('kondisi'),
            'status_data' => (string) $this->request->getPost('status_data'),
            'is_demo'     => $this->request->getPost('is_demo') ? 1 : 0,
            'cover_photo' => $coverPath,
        ]);

        $facIds = (array) ($this->request->getPost('facilities') ?? []);
        $rthModel->syncFacilities($rthId, $facIds);

        (new RthPhotoModel())->insert([
            'rth_id'         => $rthId,
            'file_path'      => $coverPath,
            'storage_driver' => $coverDriver,
            'keterangan'     => $nama,
            'is_cover'       => 1,
        ]);

        (new AuditService())->log(
            (int) $this->session->get('user_id'),
            'rth_create',
            null,
            null,
            (string) $this->request->getPost('status_data'),
            'Menambahkan data RTH: ' . $nama
        );

        return redirect()->to('/admin/rth')->with('success', 'Data RTH "' . $nama . '" berhasil ditambahkan.');
    }

    public function rthUpdate(int $id)
    {
        $rthModel = new RthModel();
        $existing = $rthModel->find($id);
        if (! $existing) {
            return redirect()->to('/admin/rth')->with('error', 'Data RTH tidak ditemukan.');
        }

        $rules = [
            'nama'        => 'required|min_length[3]|max_length[160]',
            'alamat'      => 'required|min_length[5]|max_length[255]',
            'kecamatan'   => 'required|max_length[100]',
            'deskripsi'   => 'required|min_length[10]',
            'kondisi'     => 'required|in_list[Baik,Sedang,Buruk]',
            'status_data' => 'required|in_list[terverifikasi,perlu_validasi,sementara,nonaktif]',
            'latitude'    => 'permit_empty|decimal|greater_than_equal_to[-90]|less_than_equal_to[90]',
            'longitude'   => 'permit_empty|decimal|greater_than_equal_to[-180]|less_than_equal_to[180]',
            'luas_m2'     => 'permit_empty|decimal|greater_than_equal_to[0]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $coverPath = $existing['cover_photo'];
        $file      = $this->request->getFile('cover_photo');
        if ($file && $file->isValid()) {
            $upload = (new UploadService())->uploadImage($file, 'rth');
            if (! $upload['ok']) {
                return redirect()->back()->withInput()->with('error', $upload['error']);
            }
            $coverPath = $upload['path'];
            (new RthPhotoModel())->insert([
                'rth_id'         => $id,
                'file_path'      => $coverPath,
                'storage_driver' => $upload['driver'],
                'keterangan'     => trim((string) $this->request->getPost('nama')),
                'is_cover'       => 1,
            ]);
        }

        $lat  = $this->request->getPost('latitude');
        $lng  = $this->request->getPost('longitude');
        $luas = $this->request->getPost('luas_m2');
        $nama = trim((string) $this->request->getPost('nama'));

        $rthModel->update($id, [
            'category_id' => $this->request->getPost('category_id') ? (int) $this->request->getPost('category_id') : null,
            'nama'        => $nama,
            'alamat'      => trim((string) $this->request->getPost('alamat')),
            'kecamatan'   => trim((string) $this->request->getPost('kecamatan')),
            'kelurahan'   => trim((string) $this->request->getPost('kelurahan')) ?: null,
            'deskripsi'   => trim((string) $this->request->getPost('deskripsi')),
            'latitude'    => ($lat !== null && $lat !== '') ? (float) $lat : null,
            'longitude'   => ($lng !== null && $lng !== '') ? (float) $lng : null,
            'luas_m2'     => ($luas !== null && $luas !== '') ? (float) $luas : null,
            'kondisi'     => (string) $this->request->getPost('kondisi'),
            'status_data' => (string) $this->request->getPost('status_data'),
            'is_demo'     => $this->request->getPost('is_demo') ? 1 : 0,
            'cover_photo' => $coverPath,
        ]);

        $facIds = (array) ($this->request->getPost('facilities') ?? []);
        $rthModel->syncFacilities($id, $facIds);

        (new AuditService())->log(
            (int) $this->session->get('user_id'),
            'rth_update',
            null,
            $existing['status_data'],
            (string) $this->request->getPost('status_data'),
            'Memperbarui data RTH: ' . $nama
        );

        return redirect()->to('/admin/rth')->with('success', 'Data RTH "' . $nama . '" berhasil diperbarui.');
    }

    public function rthToggleStatus(int $id)
    {
        $rthModel = new RthModel();
        $rth      = $rthModel->find($id);
        if (! $rth) {
            return redirect()->to('/admin/rth')->with('error', 'Data RTH tidak ditemukan.');
        }

        $oldStatus = $rth['status_data'];
        $newStatus = $oldStatus === 'nonaktif' ? 'terverifikasi' : 'nonaktif';

        $rthModel->update($id, ['status_data' => $newStatus]);

        (new AuditService())->log(
            (int) $this->session->get('user_id'),
            $newStatus === 'nonaktif' ? 'rth_deactivate' : 'rth_activate',
            null,
            $oldStatus,
            $newStatus,
            ($newStatus === 'nonaktif' ? 'Menonaktifkan RTH: ' : 'Mengaktifkan kembali RTH: ') . $rth['nama']
        );

        return redirect()->to('/admin/rth')->with('success', 'Status RTH "' . $rth['nama'] . '" diubah menjadi ' . $newStatus . '.');
    }

    // ------------------------------------------------------------------
    // 12. Verifikasi Laporan
    // ------------------------------------------------------------------
    public function verifyIndex(): string
    {
        $reportModel = new ReportModel();
        $filters     = [
            'status'    => (string) ($this->request->getGet('status') ?: 'all'),
            'kategori'  => (string) ($this->request->getGet('kategori') ?: 'all'),
            'prioritas' => (string) ($this->request->getGet('prioritas') ?: 'all'),
        ];

        $reports = $reportModel->getFilteredList($filters);
        if ($filters['status'] === 'all') {
            // Prioritize verification queue items at the top
            usort($reports, static function (array $a, array $b): int {
                $order = ['Menunggu Verifikasi' => 1, 'Dalam Verifikasi' => 2, 'Terverifikasi' => 3, 'Ditolak' => 4];
                $oa    = $order[$a['status']] ?? 5;
                $ob    = $order[$b['status']] ?? 5;

                return $oa <=> $ob;
            });
        }

        $selectedId = (int) ($this->request->getGet('id') ?: 0);
        $selected   = null;
        if ($selectedId > 0) {
            $selected = $reportModel->getDetailFull($selectedId);
        } elseif ($reports !== []) {
            $selected = $reportModel->getDetailFull((int) $reports[0]['id']);
        }

        return view('admin/verifikasi', [
            'title'      => 'UrbanGreen — Verifikasi Laporan',
            'activeNav'  => 'admin_verifikasi',
            'reports'    => $reports,
            'selected'   => $selected,
            'filters'    => $filters,
            'categories' => ReportModel::CATEGORIES,
        ]);
    }

    public function verifyAction(int $id)
    {
        $reportModel  = new ReportModel();
        $auditService = new AuditService();
        $adminId      = (int) $this->session->get('user_id');

        $report = $reportModel->find($id);
        if (! $report) {
            return redirect()->to('/admin/verifikasi')->with('error', 'Laporan tidak ditemukan.');
        }

        $action    = (string) $this->request->getPost('action');
        $oldStatus = $report['status'];

        if ($action === 'in_review') {
            $reportModel->update($id, ['status' => 'Dalam Verifikasi']);
            $auditService->log($adminId, 'verify_in_review', $id, $oldStatus, 'Dalam Verifikasi', 'Laporan sedang diperiksa admin.');

            return redirect()->to('/admin/verifikasi?id=' . $id)->with('success', 'Laporan ' . $report['nomor_laporan'] . ' ditandai Dalam Verifikasi.');
        }

        if ($action === 'accept') {
            $prioritas = (string) $this->request->getPost('prioritas');
            if (! in_array($prioritas, ReportModel::PRIORITIES, true)) {
                return redirect()->back()->with('error', 'Pilih tingkat prioritas (Rendah, Sedang, atau Tinggi).');
            }

            $reportModel->update($id, [
                'status'           => 'Terverifikasi',
                'prioritas'        => $prioritas,
                'alasan_penolakan' => null,
                'verified_by'      => $adminId,
                'verified_at'      => date('Y-m-d H:i:s'),
            ]);

            $auditService->log(
                $adminId,
                'verify_accept',
                $id,
                $oldStatus,
                'Terverifikasi',
                'Laporan diterima dan ditetapkan prioritas ' . $prioritas . '.',
                ['prioritas' => $prioritas]
            );

            return redirect()->to('/admin/verifikasi?id=' . $id)->with('success', 'Laporan ' . $report['nomor_laporan'] . ' diterima dengan prioritas ' . $prioritas . '.');
        }

        if ($action === 'reject') {
            $reason = trim((string) $this->request->getPost('alasan_penolakan'));
            if (mb_strlen($reason) < 10) {
                return redirect()->back()->withInput()->with('error', 'Alasan penolakan wajib diisi minimal 10 karakter.');
            }

            $reportModel->update($id, [
                'status'           => 'Ditolak',
                'alasan_penolakan' => $reason,
                'verified_by'      => $adminId,
                'verified_at'      => date('Y-m-d H:i:s'),
            ]);

            $auditService->log(
                $adminId,
                'verify_reject',
                $id,
                $oldStatus,
                'Ditolak',
                'Alasan penolakan: ' . $reason
            );

            return redirect()->to('/admin/verifikasi?id=' . $id)->with('success', 'Laporan ' . $report['nomor_laporan'] . ' ditolak dan alasan telah dicatat.');
        }

        return redirect()->to('/admin/verifikasi?id=' . $id)->with('error', 'Tindakan verifikasi tidak dikenali.');
    }

    // ------------------------------------------------------------------
    // 13. Penugasan Petugas
    // ------------------------------------------------------------------
    public function assignIndex(): string
    {
        $reportModel = new ReportModel();
        $userModel   = new UserModel();
        $assignModel = new ReportAssignmentModel();

        $unassigned = $reportModel->getFilteredList(['status' => 'Terverifikasi']);
        $officers   = array_values(array_filter(
            $userModel->getOfficersWithActiveTaskCount(),
            static fn (array $o): bool => $o['status_akun'] === 'aktif'
        ));
        $activeAssignments = $assignModel->getActiveAssignments();

        $selectedId = (int) ($this->request->getGet('report') ?: 0);
        $selected   = null;
        foreach ($unassigned as $u) {
            if ($selectedId === 0 || (int) $u['id'] === $selectedId) {
                $selected = $u;
                break;
            }
        }

        return view('admin/penugasan', [
            'title'             => 'UrbanGreen — Penugasan Petugas',
            'activeNav'         => 'admin_penugasan',
            'unassigned'        => $unassigned,
            'selected'          => $selected,
            'officers'          => $officers,
            'activeAssignments' => $activeAssignments,
        ]);
    }

    public function assignStore(int $reportId)
    {
        $adminId     = (int) $this->session->get('user_id');
        $reportModel = new ReportModel();
        $userModel   = new UserModel();
        $assignModel = new ReportAssignmentModel();

        $report = $reportModel->find($reportId);
        if (! $report || ! in_array($report['status'], ['Terverifikasi', 'Ditugaskan'], true)) {
            return redirect()->to('/admin/penugasan')->with('error', 'Laporan tidak memenuhi syarat untuk penugasan.');
        }

        $officerId = (int) $this->request->getPost('officer_id');
        $officer   = $userModel->find($officerId);
        if (! $officer || $officer['role'] !== 'petugas' || $officer['status_akun'] !== 'aktif') {
            return redirect()->back()->with('error', 'Petugas lapangan tidak valid atau sedang nonaktif.');
        }

        $dueDate = trim((string) $this->request->getPost('due_date')) ?: null;
        $notes   = trim((string) $this->request->getPost('catatan_penugasan'));

        $db = \Config\Database::connect();
        $db->transStart();

        $assignModel->where('report_id', $reportId)->set(['is_active' => 0])->update();
        $assignModel->insert([
            'report_id'         => $reportId,
            'officer_id'        => $officerId,
            'assigned_by'       => $adminId,
            'assigned_at'       => date('Y-m-d H:i:s'),
            'due_date'          => $dueDate,
            'catatan_penugasan' => $notes ?: 'Tindak lanjuti temuan lapangan dan unggah bukti foto.',
            'is_active'         => 1,
        ]);

        $oldStatus = $report['status'];
        $reportModel->update($reportId, ['status' => 'Ditugaskan']);

        (new AuditService())->log(
            $adminId,
            'assign_officer',
            $reportId,
            $oldStatus,
            'Ditugaskan',
            'Ditugaskan kepada ' . $officer['name'] . ($notes !== '' ? ': ' . $notes : '.'),
            ['officer_id' => $officerId, 'officer_name' => $officer['name']]
        );

        $db->transComplete();

        return redirect()->to('/admin/penugasan')->with('success', 'Petugas ' . $officer['name'] . ' berhasil ditugaskan untuk ' . $report['nomor_laporan'] . '.');
    }

    // ------------------------------------------------------------------
    // 14. Manajemen Petugas
    // ------------------------------------------------------------------
    public function officersIndex(): string
    {
        $userModel = new UserModel();
        $search    = (string) $this->request->getGet('q');
        $editId    = (int) ($this->request->getGet('edit') ?: 0);

        $officers    = $userModel->getOfficersWithActiveTaskCount($search);
        $editOfficer = $editId > 0 ? $userModel->where('role', 'petugas')->find($editId) : null;

        return view('admin/petugas_index', [
            'title'       => 'UrbanGreen — Manajemen Petugas',
            'activeNav'   => 'admin_petugas',
            'officers'    => $officers,
            'search'      => $search,
            'editOfficer' => $editOfficer,
        ]);
    }

    public function officerStore()
    {
        $rules = [
            'name'     => 'required|min_length[3]|max_length[120]',
            'email'    => 'required|valid_email|max_length[160]|is_unique[users.email]',
            'unit_tim' => 'required|max_length[120]',
            'phone'    => 'permit_empty|max_length[30]',
            'password' => 'required|min_length[8]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = trim((string) $this->request->getPost('name'));
        (new UserModel())->insert([
            'name'          => $name,
            'email'         => strtolower(trim((string) $this->request->getPost('email'))),
            'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'          => 'petugas',
            'unit_tim'      => trim((string) $this->request->getPost('unit_tim')),
            'phone'         => trim((string) $this->request->getPost('phone')) ?: null,
            'status_akun'   => 'aktif',
        ]);

        (new AuditService())->log(
            (int) $this->session->get('user_id'),
            'officer_create',
            null,
            null,
            'aktif',
            'Menambahkan akun petugas lapangan: ' . $name
        );

        return redirect()->to('/admin/petugas')->with('success', 'Akun petugas "' . $name . '" berhasil dibuat.');
    }

    public function officerUpdate(int $id)
    {
        $userModel = new UserModel();
        $officer   = $userModel->where('role', 'petugas')->find($id);
        if (! $officer) {
            return redirect()->to('/admin/petugas')->with('error', 'Akun petugas tidak ditemukan.');
        }

        $rules = [
            'name'        => 'required|min_length[3]|max_length[120]',
            'email'       => "required|valid_email|max_length[160]|is_unique[users.email,id,{$id}]",
            'unit_tim'    => 'required|max_length[120]',
            'phone'       => 'permit_empty|max_length[30]',
            'status_akun' => 'required|in_list[aktif,nonaktif]',
            'password'    => 'permit_empty|min_length[8]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name'        => trim((string) $this->request->getPost('name')),
            'email'       => strtolower(trim((string) $this->request->getPost('email'))),
            'unit_tim'    => trim((string) $this->request->getPost('unit_tim')),
            'phone'       => trim((string) $this->request->getPost('phone')) ?: null,
            'status_akun' => (string) $this->request->getPost('status_akun'),
        ];

        $newPw = (string) $this->request->getPost('password');
        if ($newPw !== '') {
            $data['password_hash'] = password_hash($newPw, PASSWORD_DEFAULT);
        }

        $userModel->update($id, $data);

        (new AuditService())->log(
            (int) $this->session->get('user_id'),
            'officer_update',
            null,
            $officer['status_akun'],
            $data['status_akun'],
            'Memperbarui akun petugas: ' . $data['name']
        );

        return redirect()->to('/admin/petugas')->with('success', 'Data petugas "' . $data['name'] . '" berhasil diperbarui.');
    }

    public function officerToggle(int $id)
    {
        $userModel = new UserModel();
        $officer   = $userModel->where('role', 'petugas')->find($id);
        if (! $officer) {
            return redirect()->to('/admin/petugas')->with('error', 'Akun petugas tidak ditemukan.');
        }

        $old = $officer['status_akun'];
        $new = $old === 'aktif' ? 'nonaktif' : 'aktif';
        $userModel->update($id, ['status_akun' => $new]);

        (new AuditService())->log(
            (int) $this->session->get('user_id'),
            'officer_toggle',
            null,
            $old,
            $new,
            'Mengubah status akun petugas ' . $officer['name'] . ' menjadi ' . $new
        );

        return redirect()->to('/admin/petugas')->with('success', 'Status akun ' . $officer['name'] . ' diubah menjadi ' . $new . '.');
    }

    // ------------------------------------------------------------------
    // 15. Pemeriksaan Hasil Tindak Lanjut & Semua Laporan
    // ------------------------------------------------------------------
    public function inspectIndex(): string
    {
        $reportModel = new ReportModel();
        $statusFilter = (string) ($this->request->getGet('status') ?: 'Menunggu Pemeriksaan Hasil');

        $reports = $reportModel->getFilteredList([
            'status' => $statusFilter,
        ]);

        $selectedId = (int) ($this->request->getGet('id') ?: 0);
        $selected   = null;
        if ($selectedId > 0) {
            $selected = $reportModel->getDetailFull($selectedId);
        } elseif ($reports !== []) {
            $selected = $reportModel->getDetailFull((int) $reports[0]['id']);
        }

        return view('admin/pemeriksaan', [
            'title'        => 'UrbanGreen — Pemeriksaan Hasil Tindak Lanjut',
            'activeNav'    => 'admin_pemeriksaan',
            'reports'      => $reports,
            'selected'     => $selected,
            'statusFilter' => $statusFilter,
            'statuses'     => ReportModel::STATUSES,
        ]);
    }

    public function inspectAction(int $id)
    {
        $adminId     = (int) $this->session->get('user_id');
        $reportModel = new ReportModel();
        $report      = $reportModel->getDetailFull($id);

        if (! $report) {
            return redirect()->to('/admin/pemeriksaan')->with('error', 'Laporan tidak ditemukan.');
        }

        $action    = (string) $this->request->getPost('action');
        $note      = trim((string) $this->request->getPost('catatan'));
        $oldStatus = $report['status'];

        if ($action === 'complete') {
            $hasFollowupPhoto = false;
            foreach ($report['attachments'] as $att) {
                if ($att['jenis_bukti'] === 'tindak_lanjut') {
                    $hasFollowupPhoto = true;
                    break;
                }
            }
            if (! $hasFollowupPhoto) {
                return redirect()->back()->with('error', 'Laporan belum memiliki foto hasil tindak lanjut dari petugas.');
            }

            $finalNote = $note !== '' ? $note : 'Hasil tindak lanjut telah diperiksa dan dinyatakan selesai.';
            $reportModel->update($id, [
                'status'               => 'Selesai',
                'catatan_penyelesaian' => $finalNote,
                'completed_at'         => date('Y-m-d H:i:s'),
            ]);

            (new AuditService())->log($adminId, 'inspect_complete', $id, $oldStatus, 'Selesai', $finalNote);

            return redirect()->to('/admin/pemeriksaan?status=Selesai&id=' . $id)
                ->with('success', 'Laporan ' . $report['nomor_laporan'] . ' telah dikonfirmasi Selesai.');
        }

        if ($action === 'revision') {
            if (mb_strlen($note) < 5) {
                return redirect()->back()->with('error', 'Tuliskan catatan perbaikan atau bukti tambahan yang diminta.');
            }

            $reportModel->update($id, ['status' => 'Dalam Penanganan']);
            (new AuditService())->log($adminId, 'inspect_revision', $id, $oldStatus, 'Dalam Penanganan', 'Permintaan perbaikan: ' . $note);

            return redirect()->to('/admin/pemeriksaan?status=Dalam+Penanganan&id=' . $id)
                ->with('success', 'Permintaan perbaikan dikirim ke petugas untuk ' . $report['nomor_laporan'] . '.');
        }

        return redirect()->to('/admin/pemeriksaan?id=' . $id)->with('error', 'Aksi pemeriksaan tidak valid.');
    }

    // ------------------------------------------------------------------
    // 16. Riwayat Aktivitas & Audit Log
    // ------------------------------------------------------------------
    public function auditLogIndex(): string
    {
        $auditModel = new AuditLogModel();
        $filters    = [
            'q'         => (string) $this->request->getGet('q'),
            'role'      => (string) ($this->request->getGet('role') ?: 'all'),
            'aksi'      => (string) ($this->request->getGet('aksi') ?: 'all'),
            'date_from' => (string) $this->request->getGet('date_from'),
            'date_to'   => (string) $this->request->getGet('date_to'),
        ];

        $logs = $auditModel->getFilteredLogs($filters);

        return view('admin/audit_log', [
            'title'     => 'UrbanGreen — Riwayat Aktivitas & Audit Log',
            'activeNav' => 'admin_audit',
            'logs'      => $logs,
            'filters'   => $filters,
        ]);
    }
}

