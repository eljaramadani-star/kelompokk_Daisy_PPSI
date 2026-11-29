<?php

namespace App\Controllers;

use App\Models\ReportModel;
use App\Models\RthModel;

class PublicController extends BaseController
{
    public function beranda(): string
    {
        $rthModel    = new RthModel();
        $reportModel = new ReportModel();

        $allRths      = $rthModel->getPublicList();
        $featuredRths = array_slice($allRths, 0, 3);
        $summary      = $reportModel->getStatusSummary();

        $totalRth     = count($allRths);
        $totalLaporan = array_sum($summary);
        $ditangani    = $summary['Ditugaskan'] + $summary['Dalam Penanganan'] + $summary['Menunggu Pemeriksaan Hasil'];
        $selesai      = $summary['Selesai'];

        return view('public/beranda', [
            'title'        => 'UrbanGreen — Beranda | Platform Pemetaan & Pelaporan RTH Bandar Lampung',
            'activeNav'    => 'beranda',
            'featuredRths' => $featuredRths,
            'stats'        => [
                'total_rth'     => $totalRth,
                'total_laporan' => $totalLaporan,
                'ditangani'     => $ditangani,
                'selesai'       => $selesai,
            ],
        ]);
    }

    public function peta(): string
    {
        $rthModel = new RthModel();
        $filters  = [
            'q'         => (string) $this->request->getGet('q'),
            'kecamatan' => (string) ($this->request->getGet('kecamatan') ?: 'all'),
            'kondisi'   => (string) ($this->request->getGet('kondisi') ?: 'all'),
        ];

        $rths = $rthModel->getPublicList($filters);
        $mapMarkers = [];
        foreach ($rths as $item) {
            if (RthModel::hasValidCoordinates($item)) {
                $mapMarkers[] = [
                    'id'        => (int) $item['id'],
                    'slug'      => $item['slug'],
                    'nama'      => $item['nama'],
                    'alamat'    => $item['alamat'],
                    'kecamatan' => $item['kecamatan'],
                    'kondisi'   => $item['kondisi'],
                    'lat'       => (float) $item['latitude'],
                    'lng'       => (float) $item['longitude'],
                    'cover'     => $item['cover_photo'] ?: '/assets/images/hero-park.svg',
                    'detailUrl' => base_url('rth/' . $item['slug']),
                    'isDemo'    => (bool) $item['is_demo'],
                ];
            }
        }

        return view('public/peta_rth', [
            'title'      => 'UrbanGreen — Peta RTH Bandar Lampung',
            'activeNav'  => 'peta',
            'rths'       => $rths,
            'mapMarkers' => $mapMarkers,
            'kecamatans' => $rthModel->getKecamatanOptions(),
            'filters'    => $filters,
        ]);
    }

    public function apiRth()
    {
        $rthModel = new RthModel();
        $filters  = [
            'q'         => (string) $this->request->getGet('q'),
            'kecamatan' => (string) ($this->request->getGet('kecamatan') ?: 'all'),
            'kondisi'   => (string) ($this->request->getGet('kondisi') ?: 'all'),
        ];

        $rows    = $rthModel->getPublicList($filters);
        $markers = [];
        foreach ($rows as $row) {
            if (! RthModel::hasValidCoordinates($row)) {
                continue;
            }
            $markers[] = [
                'id'        => (int) $row['id'],
                'slug'      => $row['slug'],
                'nama'      => $row['nama'],
                'alamat'    => $row['alamat'],
                'kecamatan' => $row['kecamatan'],
                'kondisi'   => $row['kondisi'],
                'latitude'  => (float) $row['latitude'],
                'longitude' => (float) $row['longitude'],
                'cover'     => $row['cover_photo'] ?: '/assets/images/hero-park.svg',
                'detailUrl' => base_url('rth/' . $row['slug']),
            ];
        }

        return $this->response->setJSON([
            'count' => count($markers),
            'data'  => $markers,
        ]);
    }

    public function detail(string $slugOrId): string
    {
        $rthModel = new RthModel();
        $rth      = $rthModel->getDetailWithRelations($slugOrId);

        if (! $rth || $rth['status_data'] === 'nonaktif') {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Lokasi RTH tidak ditemukan.');
        }

        $others = array_values(array_filter(
            $rthModel->getPublicList(),
            static fn (array $item): bool => (int) $item['id'] !== (int) $rth['id']
        ));
        $related = array_slice($others, 0, 2);

        return view('public/detail_rth', [
            'title'          => 'UrbanGreen — Detail RTH: ' . $rth['nama'],
            'activeNav'      => 'peta',
            'rth'            => $rth,
            'relatedRths'    => $related,
            'hasValidCoords' => RthModel::hasValidCoordinates($rth),
        ]);
    }
}

