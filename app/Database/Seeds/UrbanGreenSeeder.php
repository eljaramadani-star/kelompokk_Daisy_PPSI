<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UrbanGreenSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // 1. Seed Users (all 4 roles)
        $users = [
            [
                'name'          => 'Budi Hartono',
                'email'         => 'admin@urbangreen.id',
                'password_hash' => password_hash('Admin123!', PASSWORD_DEFAULT),
                'role'          => 'admin',
                'unit_tim'      => 'Pengelola RTH Bandar Lampung',
                'phone'         => '081270001001',
                'status_akun'   => 'aktif',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'name'          => 'Rizky Pratama',
                'email'         => 'rizky.petugas@urbangreen.id',
                'password_hash' => password_hash('Petugas123!', PASSWORD_DEFAULT),
                'role'          => 'petugas',
                'unit_tim'      => 'Tim Teknis & Kebersihan',
                'phone'         => '081270001002',
                'status_akun'   => 'aktif',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'name'          => 'Andi Saputra',
                'email'         => 'andi.petugas@urbangreen.id',
                'password_hash' => password_hash('Petugas123!', PASSWORD_DEFAULT),
                'role'          => 'petugas',
                'unit_tim'      => 'Tim Pertamanan',
                'phone'         => '081270001003',
                'status_akun'   => 'aktif',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'name'          => 'Dewi Lestari',
                'email'         => 'dewi.petugas@urbangreen.id',
                'password_hash' => password_hash('Petugas123!', PASSWORD_DEFAULT),
                'role'          => 'petugas',
                'unit_tim'      => 'Tim Penerangan & Drainase',
                'phone'         => '081270001004',
                'status_akun'   => 'aktif',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'name'          => 'Mutiara Rahma',
                'email'         => 'mutiara@urbangreen.id',
                'password_hash' => password_hash('Warga123!', PASSWORD_DEFAULT),
                'role'          => 'masyarakat',
                'unit_tim'      => 'Kec. Enggal',
                'phone'         => '081270001005',
                'status_akun'   => 'aktif',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'name'          => 'Sahabat Hijau Lampung',
                'email'         => 'komunitas@urbangreen.id',
                'password_hash' => password_hash('Komunitas123!', PASSWORD_DEFAULT),
                'role'          => 'komunitas',
                'unit_tim'      => 'Komunitas Lingkungan Bandar Lampung',
                'phone'         => '081270001006',
                'status_akun'   => 'aktif',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
        ];

        $userIds = [];
        foreach ($users as $u) {
            $existing = $this->db->table('users')->where('email', $u['email'])->get()->getRowArray();
            if ($existing) {
                $userIds[$u['email']] = (int) $existing['id'];
            } else {
                $this->db->table('users')->insert($u);
                $userIds[$u['email']] = (int) $this->db->insertID();
            }
        }

        // 2. Seed RTH Categories
        $categories = [
            ['nama_kategori' => 'Taman Kota', 'slug' => 'taman-kota', 'deskripsi' => 'Ruang terbuka hijau skala kota untuk rekreasi dan aktivitas publik.'],
            ['nama_kategori' => 'Hutan Kota', 'slug' => 'hutan-kota', 'deskripsi' => 'Kawasan bervegetasi rapat sebagai resapan air dan penyaring udara.'],
            ['nama_kategori' => 'Taman Lingkungan', 'slug' => 'taman-lingkungan', 'deskripsi' => 'Taman skala kecamatan atau kelurahan untuk warga sekitar.'],
            ['nama_kategori' => 'Jalur Hijau', 'slug' => 'jalur-hijau', 'deskripsi' => 'Koridor hijau sepanjang jalan utama atau sungai kota.'],
        ];
        $catIds = [];
        foreach ($categories as $c) {
            $existing = $this->db->table('rth_categories')->where('slug', $c['slug'])->get()->getRowArray();
            if ($existing) {
                $catIds[$c['slug']] = (int) $existing['id'];
            } else {
                $this->db->table('rth_categories')->insert($c);
                $catIds[$c['slug']] = (int) $this->db->insertID();
            }
        }

        // 3. Seed Facilities
        $facilities = [
            ['nama_fasilitas' => 'Area bermain', 'icon' => 'toys'],
            ['nama_fasilitas' => 'Tempat duduk', 'icon' => 'chair'],
            ['nama_fasilitas' => 'Jalur pejalan kaki', 'icon' => 'directions_walk'],
            ['nama_fasilitas' => 'Tempat sampah', 'icon' => 'delete'],
            ['nama_fasilitas' => 'Penerangan', 'icon' => 'lightbulb'],
            ['nama_fasilitas' => 'Toilet umum', 'icon' => 'wc'],
            ['nama_fasilitas' => 'Area parkir', 'icon' => 'local_parking'],
            ['nama_fasilitas' => 'Papan informasi', 'icon' => 'info'],
        ];
        $facIds = [];
        foreach ($facilities as $f) {
            $existing = $this->db->table('facilities')->where('nama_fasilitas', $f['nama_fasilitas'])->get()->getRowArray();
            if ($existing) {
                $facIds[$f['nama_fasilitas']] = (int) $existing['id'];
            } else {
                $this->db->table('facilities')->insert($f);
                $facIds[$f['nama_fasilitas']] = (int) $this->db->insertID();
            }
        }

        // 4. Seed RTHs (Explicitly marked as demonstration data until official verification)
        $rths = [
            [
                'category_id' => $catIds['taman-kota'],
                'nama'        => 'Taman Gajah Enggal',
                'slug'        => 'taman-gajah-enggal',
                'alamat'      => 'Jl. Jenderal Sudirman, Kel. Enggal, Kec. Enggal, Kota Bandar Lampung',
                'kecamatan'   => 'Enggal',
                'kelurahan'   => 'Enggal',
                'deskripsi'   => 'Taman Gajah Enggal merupakan ruang terbuka hijau publik di kawasan pusat kota Bandar Lampung yang dimanfaatkan warga untuk berolahraga ringan, bersantai bersama keluarga, serta kegiatan komunitas lingkungan. Kawasan ini dilengkapi pepohonan peneduh dan akses pejalan kaki yang rata.',
                'latitude'    => -5.4292000,
                'longitude'   => 105.2610000,
                'luas_m2'     => null,
                'kondisi'     => 'Baik',
                'status_data' => 'terverifikasi',
                'is_demo'     => 1,
                'cover_photo' => '/assets/images/taman-gajah.svg',
                'facilities'  => ['Area bermain', 'Tempat duduk', 'Jalur pejalan kaki', 'Tempat sampah', 'Penerangan'],
                'photos'      => [
                    ['/assets/images/taman-gajah.svg', 'Area utama Taman Gajah Enggal (Ilustrasi Demo)', 1],
                    ['/assets/images/hero-park.svg', 'Jalur pejalan kaki dan pepohonan peneduh (Ilustrasi Demo)', 0],
                    ['/assets/images/taman-dipangga.svg', 'Area duduk teduh taman (Ilustrasi Demo)', 0],
                ],
            ],
            [
                'category_id' => $catIds['taman-kota'],
                'nama'        => 'Taman Dipangga',
                'slug'        => 'taman-dipangga',
                'alamat'      => 'Jl. Diponegoro, Kec. Teluk Betung Utara, Kota Bandar Lampung',
                'kecamatan'   => 'Teluk Betung Utara',
                'kelurahan'   => 'Gulak Galik',
                'deskripsi'   => 'Taman lingkungan teduh dengan bangku taman dan area bermain anak. Sebagian titik penerangan sisi barat sedang dalam proses pemeliharaan.',
                'latitude'    => -5.4358000,
                'longitude'   => 105.2524000,
                'luas_m2'     => 4200.00,
                'kondisi'     => 'Sedang',
                'status_data' => 'perlu_validasi',
                'is_demo'     => 1,
                'cover_photo' => '/assets/images/taman-dipangga.svg',
                'facilities'  => ['Tempat duduk', 'Jalur pejalan kaki', 'Tempat sampah', 'Area bermain'],
                'photos'      => [
                    ['/assets/images/taman-dipangga.svg', 'Taman Dipangga Teluk Betung Utara (Ilustrasi Demo)', 1],
                ],
            ],
            [
                'category_id' => $catIds['hutan-kota'],
                'nama'        => 'Hutan Kota Way Halim',
                'slug'        => 'hutan-kota-way-halim',
                'alamat'      => 'Jl. Arif Rahman Hakim, Kec. Way Halim, Kota Bandar Lampung',
                'kecamatan'   => 'Way Halim',
                'kelurahan'   => 'Way Halim Permai',
                'deskripsi'   => 'Kawasan resapan hijau dengan kanopi pohon tinggi dan jalur jalan kaki alami untuk menjaga kualitas udara dan penyerapan air hujan di Bandar Lampung.',
                'latitude'    => -5.3885000,
                'longitude'   => 105.2840000,
                'luas_m2'     => null,
                'kondisi'     => 'Baik',
                'status_data' => 'terverifikasi',
                'is_demo'     => 1,
                'cover_photo' => '/assets/images/hutan-way-halim.svg',
                'facilities'  => ['Jalur pejalan kaki', 'Tempat sampah', 'Papan informasi'],
                'photos'      => [
                    ['/assets/images/hutan-way-halim.svg', 'Kanopi Hutan Kota Way Halim (Ilustrasi Demo)', 1],
                ],
            ],
            [
                'category_id' => $catIds['taman-lingkungan'],
                'nama'        => 'Taman Kedaton',
                'slug'        => 'taman-kedaton',
                'alamat'      => 'Jl. ZA Pagar Alam, Kec. Kedaton, Kota Bandar Lampung',
                'kecamatan'   => 'Kedaton',
                'kelurahan'   => 'Kedaton',
                'deskripsi'   => 'Taman lingkungan di koridor jalan utama Kedaton yang membutuhkan perbaikan drainase dan penggantian beberapa bangku taman.',
                'latitude'    => -5.3820000,
                'longitude'   => 105.2595000,
                'luas_m2'     => 2850.00,
                'kondisi'     => 'Buruk',
                'status_data' => 'perlu_validasi',
                'is_demo'     => 1,
                'cover_photo' => '/assets/images/taman-kedaton.svg',
                'facilities'  => ['Tempat duduk', 'Tempat sampah', 'Area parkir'],
                'photos'      => [
                    ['/assets/images/taman-kedaton.svg', 'Area Taman Kedaton (Ilustrasi Demo)', 1],
                ],
            ],
            [
                'category_id' => $catIds['jalur-hijau'],
                'nama'        => 'Jalur Hijau Pahoman',
                'slug'        => 'jalur-hijau-pahoman',
                'alamat'      => 'Jl. Way Sekampung, Kel. Pahoman, Kec. Enggal, Kota Bandar Lampung',
                'kecamatan'   => 'Enggal',
                'kelurahan'   => 'Pahoman',
                'deskripsi'   => 'Koridor hijau teduh di sekitar kawasan olahraga Pahoman dengan jalur pejalan kaki dan pepohonan rindang.',
                'latitude'    => -5.4225000,
                'longitude'   => 105.2712000,
                'luas_m2'     => 3100.00,
                'kondisi'     => 'Baik',
                'status_data' => 'terverifikasi',
                'is_demo'     => 1,
                'cover_photo' => '/assets/images/jalur-pahoman.svg',
                'facilities'  => ['Jalur pejalan kaki', 'Tempat duduk', 'Penerangan', 'Tempat sampah'],
                'photos'      => [
                    ['/assets/images/jalur-pahoman.svg', 'Jalur Hijau Pahoman (Ilustrasi Demo)', 1],
                ],
            ],
        ];

        $rthIds = [];
        foreach ($rths as $item) {
            $facList   = $item['facilities'];
            $photoList = $item['photos'];
            unset($item['facilities'], $item['photos']);

            $existing = $this->db->table('rth')->where('slug', $item['slug'])->get()->getRowArray();
            if ($existing) {
                $rthId = (int) $existing['id'];
            } else {
                $item['created_at'] = $now;
                $item['updated_at'] = $now;
                $this->db->table('rth')->insert($item);
                $rthId = (int) $this->db->insertID();

                foreach ($facList as $fname) {
                    if (isset($facIds[$fname])) {
                        $this->db->table('rth_facilities')->insert([
                            'rth_id'      => $rthId,
                            'facility_id' => $facIds[$fname],
                        ]);
                    }
                }
                foreach ($photoList as [$path, $ket, $isCover]) {
                    $this->db->table('rth_photos')->insert([
                        'rth_id'         => $rthId,
                        'file_path'      => $path,
                        'storage_driver' => 'local',
                        'keterangan'     => $ket,
                        'is_cover'       => $isCover,
                        'created_at'     => $now,
                    ]);
                }
            }
            $rthIds[$item['slug']] = $rthId;
        }

        // 5. Seed Reports + Attachments + Assignments + Work Updates + Audit Logs
        if ($this->db->table('reports')->countAllResults() > 0) {
            return;
        }

        $adminId     = $userIds['admin@urbangreen.id'];
        $rizkyId     = $userIds['rizky.petugas@urbangreen.id'];
        $andiId      = $userIds['andi.petugas@urbangreen.id'];
        $mutiaraId   = $userIds['mutiara@urbangreen.id'];
        $komunitasId = $userIds['komunitas@urbangreen.id'];

        $seedReports = [
            [
                'nomor_laporan' => 'UGR-2026-0011',
                'user_id'       => $mutiaraId,
                'rth_id'        => $rthIds['taman-gajah-enggal'],
                'lokasi_umum'   => null,
                'kategori'      => 'Kerusakan area/jalur taman',
                'deskripsi'     => 'Paving jalur pejalan kaki di sisi selatan bergelombang akibat akar pohon sehingga rawan membuat pejalan kaki tersandung.',
                'latitude'      => -5.4294000,
                'longitude'     => 105.2612000,
                'prioritas'     => 'Sedang',
                'status'        => 'Selesai',
                'alasan_penolakan' => null,
                'catatan_penyelesaian' => 'Paving telah diratakan kembali oleh tim pertamanan dan area dinyatakan aman.',
                'verified_by'   => $adminId,
                'verified_at'   => '2026-11-18 10:00:00',
                'completed_at'  => '2026-11-19 16:30:00',
                'created_at'    => '2026-11-18 08:40:00',
                'updated_at'    => '2026-11-19 16:30:00',
                'photo_awal'    => '/assets/images/evidence-bench.svg',
                'assign'        => [$andiId, '2026-11-18 11:00:00', '2026-11-20', 'Perbaiki paving jalur selatan.'],
                'work'          => [$andiId, 'Paving sudah diratakan dan dipadatkan ulang dengan pasir.', 'Menunggu Pemeriksaan Hasil', '/assets/images/followup-clean.svg', '2026-11-19 14:10:00'],
            ],
            [
                'nomor_laporan' => 'UGR-2026-0012',
                'user_id'       => $komunitasId,
                'rth_id'        => $rthIds['hutan-kota-way-halim'],
                'lokasi_umum'   => null,
                'kategori'      => 'Sampah atau kebersihan',
                'deskripsi'     => 'Tumpukan sampah plastik di dekat pintu masuk jalur jalan kaki Hutan Kota Way Halim.',
                'latitude'      => -5.3886000,
                'longitude'     => 105.2841000,
                'prioritas'     => 'Rendah',
                'status'        => 'Menunggu Pemeriksaan Hasil',
                'alasan_penolakan' => null,
                'catatan_penyelesaian' => null,
                'verified_by'   => $adminId,
                'verified_at'   => '2026-11-20 09:30:00',
                'completed_at'  => null,
                'created_at'    => '2026-11-20 08:15:00',
                'updated_at'    => '2026-11-20 15:20:00',
                'photo_awal'    => '/assets/images/hutan-way-halim.svg',
                'assign'        => [$andiId, '2026-11-20 10:15:00', '2026-11-22', 'Angkut sampah dan pasang tempat sampah tambahan.'],
                'work'          => [$andiId, 'Seluruh sampah telah diangkut dan dua tempat sampah tambahan dipasang di dekat pintu masuk.', 'Menunggu Pemeriksaan Hasil', '/assets/images/followup-clean.svg', '2026-11-20 15:20:00'],
            ],
            [
                'nomor_laporan' => 'UGR-2026-0013',
                'user_id'       => $mutiaraId,
                'rth_id'        => null,
                'lokasi_umum'   => 'Bantaran Jalan Diponegoro (Di luar RTH terdaftar)',
                'kategori'      => 'Lainnya',
                'deskripsi'     => 'Spanduk iklan liar menempel di pohon tepi jalan utama.',
                'latitude'      => -5.4310000,
                'longitude'     => 105.2550000,
                'prioritas'     => null,
                'status'        => 'Ditolak',
                'alasan_penolakan' => 'Lokasi yang dilaporkan berada di luar area Ruang Terbuka Hijau terdaftar dan foto bukti kurang jelas.',
                'catatan_penyelesaian' => null,
                'verified_by'   => $adminId,
                'verified_at'   => '2026-11-21 11:00:00',
                'completed_at'  => null,
                'created_at'    => '2026-11-21 09:00:00',
                'updated_at'    => '2026-11-21 11:00:00',
                'photo_awal'    => '/assets/images/evidence-lamp.svg',
                'assign'        => null,
                'work'          => null,
            ],
            [
                'nomor_laporan' => 'UGR-2026-0014',
                'user_id'       => $mutiaraId,
                'rth_id'        => $rthIds['jalur-hijau-pahoman'],
                'lokasi_umum'   => null,
                'kategori'      => 'Tanaman rusak atau kurang terawat',
                'deskripsi'     => 'Beberapa semak hias di median jalur hijau mengering dan memerlukan penyiraman serta pemangkasan.',
                'latitude'      => -5.4226000,
                'longitude'     => 105.2713000,
                'prioritas'     => 'Rendah',
                'status'        => 'Ditugaskan',
                'alasan_penolakan' => null,
                'catatan_penyelesaian' => null,
                'verified_by'   => $adminId,
                'verified_at'   => '2026-11-22 08:30:00',
                'completed_at'  => null,
                'created_at'    => '2026-11-21 16:40:00',
                'updated_at'    => '2026-11-22 09:00:00',
                'photo_awal'    => '/assets/images/jalur-pahoman.svg',
                'assign'        => [$rizkyId, '2026-11-22 09:00:00', '2026-11-29', 'Lakukan pemangkasan ranting kering dan penyiraman rutin.'],
                'work'          => null,
            ],
            [
                'nomor_laporan' => 'UGR-2026-0015',
                'user_id'       => $mutiaraId,
                'rth_id'        => $rthIds['taman-dipangga'],
                'lokasi_umum'   => null,
                'kategori'      => 'Penerangan atau keamanan',
                'deskripsi'     => 'Dua titik lampu taman di area bangku sisi barat padam sejak tiga malam terakhir sehingga jalur pejalan kaki menjadi gelap saat sore menjelang malam.',
                'latitude'      => -5.4359000,
                'longitude'     => 105.2525000,
                'prioritas'     => 'Sedang',
                'status'        => 'Dalam Penanganan',
                'alasan_penolakan' => null,
                'catatan_penyelesaian' => null,
                'verified_by'   => $adminId,
                'verified_at'   => '2026-11-22 11:05:00',
                'completed_at'  => null,
                'created_at'    => '2026-11-22 09:15:00',
                'updated_at'    => '2026-11-23 08:45:00',
                'photo_awal'    => '/assets/images/evidence-lamp.svg',
                'assign'        => [$rizkyId, '2026-11-22 13:20:00', '2026-11-30', 'Periksa panel listrik dan ganti dua unit lampu LED taman.'],
                'work'          => [$rizkyId, 'Sedang dilakukan penggantian dua unit lampu LED taman dan pengecekan kabel panel penerangan sisi barat.', 'Dalam Penanganan', '/assets/images/followup-clean.svg', '2026-11-23 08:45:00'],
            ],
            [
                'nomor_laporan' => 'UGR-2026-0016',
                'user_id'       => $komunitasId,
                'rth_id'        => $rthIds['taman-gajah-enggal'],
                'lokasi_umum'   => null,
                'kategori'      => 'Drainase atau genangan',
                'deskripsi'     => 'Saluran air di sudut utara lapangan basket tersumbat dedaunan sehingga menimbulkan genangan saat hujan.',
                'latitude'      => -5.4290000,
                'longitude'     => 105.2608000,
                'prioritas'     => 'Sedang',
                'status'        => 'Terverifikasi',
                'alasan_penolakan' => null,
                'catatan_penyelesaian' => null,
                'verified_by'   => $adminId,
                'verified_at'   => '2026-11-25 14:15:00',
                'completed_at'  => null,
                'created_at'    => '2026-11-25 10:20:00',
                'updated_at'    => '2026-11-25 14:15:00',
                'photo_awal'    => '/assets/images/taman-gajah.svg',
                'assign'        => null,
                'work'          => null,
            ],
            [
                'nomor_laporan' => 'UGR-2026-0017',
                'user_id'       => $komunitasId,
                'rth_id'        => $rthIds['taman-dipangga'],
                'lokasi_umum'   => null,
                'kategori'      => 'Sampah atau kebersihan',
                'deskripsi'     => 'Tempat sampah di area timur taman penuh dan meluap setelah kegiatan akhir pekan.',
                'latitude'      => -5.4357000,
                'longitude'     => 105.2527000,
                'prioritas'     => 'Tinggi',
                'status'        => 'Terverifikasi',
                'alasan_penolakan' => null,
                'catatan_penyelesaian' => null,
                'verified_by'   => $adminId,
                'verified_at'   => '2026-11-26 09:40:00',
                'completed_at'  => null,
                'created_at'    => '2026-11-26 07:50:00',
                'updated_at'    => '2026-11-26 09:40:00',
                'photo_awal'    => '/assets/images/taman-dipangga.svg',
                'assign'        => null,
                'work'          => null,
            ],
            [
                'nomor_laporan' => 'UGR-2026-0018',
                'user_id'       => $mutiaraId,
                'rth_id'        => $rthIds['taman-gajah-enggal'],
                'lokasi_umum'   => null,
                'kategori'      => 'Fasilitas rusak',
                'deskripsi'     => 'Dua bangku taman di sisi timur jalur jogging mengalami patah pada bagian sandaran kayu sehingga kurang aman digunakan pengunjung.',
                'latitude'      => -5.4293000,
                'longitude'     => 105.2614000,
                'prioritas'     => null,
                'status'        => 'Menunggu Verifikasi',
                'alasan_penolakan' => null,
                'catatan_penyelesaian' => null,
                'verified_by'   => null,
                'verified_at'   => null,
                'completed_at'  => null,
                'created_at'    => '2026-11-27 07:22:00',
                'updated_at'    => '2026-11-27 07:22:00',
                'photo_awal'    => '/assets/images/evidence-bench.svg',
                'assign'        => null,
                'work'          => null,
            ],
        ];

        foreach ($seedReports as $sr) {
            $photoAwal = $sr['photo_awal'];
            $assign    = $sr['assign'];
            $work      = $sr['work'];
            unset($sr['photo_awal'], $sr['assign'], $sr['work']);

            $this->db->table('reports')->insert($sr);
            $reportId = (int) $this->db->insertID();

            // Initial attachment
            $this->db->table('report_attachments')->insert([
                'report_id'      => $reportId,
                'uploaded_by'    => $sr['user_id'],
                'file_path'      => $photoAwal,
                'storage_driver' => 'local',
                'original_name'  => basename($photoAwal),
                'mime_type'      => 'image/svg+xml',
                'file_size'      => 2048,
                'jenis_bukti'    => 'awal',
                'created_at'     => $sr['created_at'],
            ]);

            // Audit: create_report
            $this->db->table('report_status_history')->insert([
                'report_id'      => $reportId,
                'changed_by'     => $sr['user_id'],
                'aksi'           => 'create_report',
                'status_sebelum' => null,
                'status_sesudah' => 'Menunggu Verifikasi',
                'catatan'        => 'Laporan dikirim oleh pelapor (' . $sr['nomor_laporan'] . ').',
                'changed_at'     => $sr['created_at'],
            ]);

            if ($sr['status'] === 'Ditolak') {
                $this->db->table('report_status_history')->insert([
                    'report_id'      => $reportId,
                    'changed_by'     => $adminId,
                    'aksi'           => 'verify_reject',
                    'status_sebelum' => 'Menunggu Verifikasi',
                    'status_sesudah' => 'Ditolak',
                    'catatan'        => $sr['alasan_penolakan'],
                    'changed_at'     => $sr['verified_at'],
                ]);
            } elseif ($sr['verified_at'] !== null) {
                $this->db->table('report_status_history')->insert([
                    'report_id'      => $reportId,
                    'changed_by'     => $adminId,
                    'aksi'           => 'verify_accept',
                    'status_sebelum' => 'Menunggu Verifikasi',
                    'status_sesudah' => 'Terverifikasi',
                    'catatan'        => 'Laporan terverifikasi dengan prioritas ' . ($sr['prioritas'] ?? 'Sedang') . '.',
                    'changed_at'     => $sr['verified_at'],
                ]);
            }

            if ($assign !== null) {
                [$offId, $assignedAt, $dueDate, $assignNote] = $assign;
                $this->db->table('report_assignments')->insert([
                    'report_id'         => $reportId,
                    'officer_id'        => $offId,
                    'assigned_by'       => $adminId,
                    'assigned_at'       => $assignedAt,
                    'due_date'          => $dueDate,
                    'catatan_penugasan' => $assignNote,
                    'is_active'         => 1,
                ]);
                $this->db->table('report_status_history')->insert([
                    'report_id'      => $reportId,
                    'changed_by'     => $adminId,
                    'aksi'           => 'assign_officer',
                    'status_sebelum' => 'Terverifikasi',
                    'status_sesudah' => 'Ditugaskan',
                    'catatan'        => $assignNote,
                    'changed_at'     => $assignedAt,
                ]);
            }

            if ($work !== null) {
                [$wOffId, $wNote, $wStatus, $wPhoto, $wTime] = $work;
                $this->db->table('report_attachments')->insert([
                    'report_id'      => $reportId,
                    'uploaded_by'    => $wOffId,
                    'file_path'      => $wPhoto,
                    'storage_driver' => 'local',
                    'original_name'  => basename($wPhoto),
                    'mime_type'      => 'image/svg+xml',
                    'file_size'      => 2048,
                    'jenis_bukti'    => $wStatus === 'Menunggu Pemeriksaan Hasil' ? 'tindak_lanjut' : 'progres',
                    'created_at'     => $wTime,
                ]);
                $attId = (int) $this->db->insertID();

                $this->db->table('work_updates')->insert([
                    'report_id'        => $reportId,
                    'officer_id'       => $wOffId,
                    'catatan'          => $wNote,
                    'status_pekerjaan' => $wStatus,
                    'attachment_id'    => $attId,
                    'created_at'       => $wTime,
                ]);
                $this->db->table('report_status_history')->insert([
                    'report_id'      => $reportId,
                    'changed_by'     => $wOffId,
                    'aksi'           => 'officer_update',
                    'status_sebelum' => 'Ditugaskan',
                    'status_sesudah' => $wStatus,
                    'catatan'        => $wNote,
                    'changed_at'     => $wTime,
                ]);
            }

            if ($sr['status'] === 'Selesai') {
                $this->db->table('report_status_history')->insert([
                    'report_id'      => $reportId,
                    'changed_by'     => $adminId,
                    'aksi'           => 'inspect_complete',
                    'status_sebelum' => 'Menunggu Pemeriksaan Hasil',
                    'status_sesudah' => 'Selesai',
                    'catatan'        => $sr['catatan_penyelesaian'],
                    'changed_at'     => $sr['completed_at'],
                ]);
            }
        }
    }
}
