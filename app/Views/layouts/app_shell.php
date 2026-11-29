<?php
$user      = ug_user();
$role      = $user['role'] ?? 'masyarakat';
$activeNav = $activeNav ?? '';

if ($role === 'admin') {
    $shellSubtitle = 'Panel Pengelola';
    $navItems = [
        ['key' => 'admin_dashboard',   'label' => 'Dashboard',          'icon' => 'dashboard',      'url' => base_url('admin/dashboard')],
        ['key' => 'admin_rth',         'label' => 'Data RTH',           'icon' => 'park',           'url' => base_url('admin/rth')],
        ['key' => 'admin_verifikasi',  'label' => 'Verifikasi Laporan', 'icon' => 'verified_user',  'url' => base_url('admin/verifikasi')],
        ['key' => 'admin_pemeriksaan', 'label' => 'Pemeriksaan Hasil',  'icon' => 'fact_check',     'url' => base_url('admin/pemeriksaan')],
        ['key' => 'admin_penugasan',   'label' => 'Penugasan Petugas',  'icon' => 'assignment_ind', 'url' => base_url('admin/penugasan')],
        ['key' => 'admin_petugas',     'label' => 'Manajemen Petugas',  'icon' => 'badge',          'url' => base_url('admin/petugas')],
        ['key' => 'admin_audit',       'label' => 'Riwayat Aktivitas',  'icon' => 'receipt_long',   'url' => base_url('admin/audit-log')],
        ['key' => 'profil',            'label' => 'Profil Saya',        'icon' => 'person',         'url' => base_url('profil')],
    ];
} elseif ($role === 'petugas') {
    $shellSubtitle = 'Portal Petugas';
    $navItems = [
        ['key' => 'petugas_tugas', 'label' => 'Tugas Lapangan',  'icon' => 'engineering', 'url' => base_url('petugas/tugas')],
        ['key' => 'peta',          'label' => 'Peta RTH',        'icon' => 'map',         'url' => base_url('peta-rth')],
        ['key' => 'profil',        'label' => 'Profil Saya',     'icon' => 'person',      'url' => base_url('profil')],
    ];
} else {
    $shellSubtitle = 'Pemantauan RTH';
    $navItems = [
        ['key' => 'dashboard',    'label' => 'Dashboard',       'icon' => 'dashboard',  'url' => base_url('dashboard')],
        ['key' => 'peta',         'label' => 'Peta RTH',        'icon' => 'map',        'url' => base_url('peta-rth')],
        ['key' => 'buat_laporan', 'label' => 'Buat Laporan',    'icon' => 'add_circle', 'url' => base_url('laporan/buat')],
        ['key' => 'riwayat',      'label' => 'Riwayat Laporan', 'icon' => 'history',    'url' => base_url('laporan')],
        ['key' => 'profil',       'label' => 'Profil Saya',     'icon' => 'person',     'url' => base_url('profil')],
    ];
}

$initials = '';
foreach (explode(' ', trim((string) ($user['name'] ?? 'UG'))) as $part) {
    if ($part !== '') {
        $initials .= mb_strtoupper(mb_substr($part, 0, 1));
    }
    if (mb_strlen($initials) >= 2) {
        break;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <?= $this->include('layouts/tailwind_head') ?>
</head>
<body class="bg-light-background text-light-on-surface font-body antialiased">
  <div class="min-h-screen flex flex-col lg:flex-row">

    <!-- Mobile Sidebar Backdrop -->
    <div id="sidebar-backdrop" onclick="toggleSidebar()" class="hidden fixed inset-0 z-30 bg-light-inverse-surface opacity-40 lg:hidden"></div>

    <!-- Persistent Left Sidebar -->
    <aside id="app-sidebar" class="hidden lg:flex fixed lg:static inset-y-0 left-0 z-40 w-64 shrink-0 bg-light-surface border-r border-light-outline-variant min-h-screen flex-col justify-between">
      <div class="p-5 flex flex-col gap-6">
        <a href="<?= base_url('/') ?>" class="flex items-center gap-2.5 px-1.5 py-1 rounded-DEFAULT focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
          <span class="w-9 h-9 rounded-md <?= $role === 'admin' ? 'bg-dark-green' : 'bg-light-primary' ?> flex items-center justify-center text-light-on-primary shadow-sm">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M12 22s7-5.5 7-12a7 7 0 1 0-14 0c0 6.5 7 12 7 12z"></path>
              <path d="M12 6c-2.2 1.8-3 4.2-2.2 6.5 2.2-.3 4.2-1.5 5.2-3.5-.8-1.5-1.8-2.4-3-3z" fill="currentColor" stroke="none"></path>
            </svg>
          </span>
          <span class="flex flex-col">
            <span class="font-headline text-title-lg text-dark-green leading-none">UrbanGreen</span>
            <span class="font-body text-body-sm text-light-on-surface-variant leading-tight"><?= esc($shellSubtitle) ?></span>
          </span>
        </a>

        <nav class="flex flex-col gap-1" aria-label="Menu Aplikasi">
          <?php foreach ($navItems as $item): ?>
            <?php $isActive = $activeNav === $item['key']; ?>
            <a href="<?= $item['url'] ?>" <?= $isActive ? 'aria-current="page"' : '' ?> class="flex items-center justify-between px-3.5 py-2.5 rounded-md font-body text-label-lg transition-colors <?= $isActive ? 'bg-light-primary-container text-dark-green' : 'text-light-on-surface-variant hover:bg-light-surface-container hover:text-dark-green' ?>">
              <span class="flex items-center gap-3">
                <span class="material-symbols-outlined text-title-lg <?= $isActive ? 'text-light-primary' : '' ?>" aria-hidden="true"><?= esc($item['icon']) ?></span>
                <span><?= esc($item['label']) ?></span>
              </span>
              <?php if ($isActive): ?>
                <span class="w-1.5 h-5 rounded-full bg-light-primary" aria-hidden="true"></span>
              <?php endif; ?>
            </a>
          <?php endforeach; ?>
        </nav>
      </div>

      <div class="p-5 border-t border-light-outline-variant">
        <form action="<?= base_url('logout') ?>" method="post">
          <?= csrf_field() ?>
          <button type="submit" class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-md text-danger hover:bg-danger-container font-body text-label-lg transition-colors text-left">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">logout</span>
            <span>Logout</span>
          </button>
        </form>
      </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0">
      <!-- Top Header -->
      <header class="sticky top-0 z-20 bg-light-surface border-b border-light-outline-variant px-4 sm:px-6 lg:px-8 py-3.5">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-4">
          <div class="flex items-center gap-3 min-w-0">
            <button type="button" onclick="toggleSidebar()" aria-label="Buka menu navigasi" class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-DEFAULT border border-light-outline-variant text-light-on-surface hover:bg-light-surface-container">
              <span class="material-symbols-outlined" aria-hidden="true">menu</span>
            </button>
            <div class="flex flex-col min-w-0">
              <h1 class="font-headline text-headline-md text-dark-green truncate"><?= esc($pageTitle ?? 'UrbanGreen') ?></h1>
              <?php if (! empty($pageSubtitle)): ?>
                <p class="font-body text-body-sm text-light-on-surface-variant truncate"><?= esc($pageSubtitle) ?></p>
              <?php endif; ?>
            </div>
          </div>

          <div class="flex items-center gap-3 shrink-0">
            <?= $this->renderSection('header_actions') ?>
            <a href="<?= base_url('profil') ?>" class="flex items-center gap-2.5 pl-2 pr-3 py-1.5 rounded-full border border-light-outline-variant bg-light-surface-container-low hover:bg-light-surface-container">
              <span class="w-8 h-8 rounded-full bg-light-primary text-light-on-primary font-headline text-label-md flex items-center justify-center"><?= esc($initials) ?></span>
              <span class="hidden sm:flex flex-col text-left leading-tight">
                <span class="font-body text-label-md text-dark-green"><?= esc($user['name'] ?? '') ?></span>
                <span class="font-body text-label-sm text-light-on-surface-variant"><?= esc(ug_role_label($role)) ?></span>
              </span>
            </a>
          </div>
        </div>
      </header>

      <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col gap-6">
        <?= $this->include('partials/flash') ?>
        <?= $this->renderSection('content') ?>
      </main>
    </div>
  </div>

  <script>
    function toggleSidebar() {
      const s = document.getElementById('app-sidebar');
      const b = document.getElementById('sidebar-backdrop');
      if (s && b) {
        s.classList.toggle('hidden');
        s.classList.toggle('flex');
        b.classList.toggle('hidden');
      }
    }
  </script>
  <?= $this->renderSection('scripts') ?>
</body>
</html>

