<?php
$user      = ug_user();
$activeNav = $activeNav ?? 'beranda';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <?= $this->include('layouts/tailwind_head') ?>
</head>
<body class="bg-light-background text-light-on-surface font-body antialiased">
  <div class="min-h-screen flex flex-col">

    <!-- Shared Public Sticky Navbar -->
    <header class="sticky top-0 z-30 bg-light-surface border-b border-light-outline-variant">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 gap-4">
          <a href="<?= base_url('/') ?>" class="flex items-center gap-2.5 shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary rounded-DEFAULT">
            <span class="w-9 h-9 rounded-md bg-light-primary flex items-center justify-center text-light-on-primary">
              <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 22s7-5.5 7-12a7 7 0 1 0-14 0c0 6.5 7 12 7 12z"></path>
                <path d="M12 6c-2.2 1.8-3 4.2-2.2 6.5 2.2-.3 4.2-1.5 5.2-3.5-.8-1.5-1.8-2.4-3-3z" fill="currentColor" stroke="none"></path>
              </svg>
            </span>
            <span class="flex flex-col">
              <span class="font-headline text-title-lg text-light-on-surface leading-none">UrbanGreen</span>
              <span class="font-body text-body-sm text-light-on-surface-variant leading-tight">Bandar Lampung</span>
            </span>
          </a>

          <nav class="hidden md:flex items-center gap-1" aria-label="Navigasi Utama">
            <a href="<?= base_url('/') ?>" class="px-3.5 py-2 rounded-DEFAULT font-body text-label-lg <?= $activeNav === 'beranda' ? 'bg-light-primary-container text-light-on-primary-container' : 'text-light-on-surface-variant hover:text-light-on-surface hover:bg-light-surface-container' ?>">Beranda</a>
            <a href="<?= base_url('peta-rth') ?>" class="px-3.5 py-2 rounded-DEFAULT font-body text-label-lg <?= $activeNav === 'peta' ? 'bg-light-primary-container text-light-on-primary-container' : 'text-light-on-surface-variant hover:text-light-on-surface hover:bg-light-surface-container' ?>">Peta RTH</a>
            <a href="<?= base_url('/#tentang-platform') ?>" class="px-3.5 py-2 rounded-DEFAULT text-light-on-surface-variant hover:text-light-on-surface hover:bg-light-surface-container font-body text-label-lg">Tentang</a>
            <a href="<?= $user ? base_url('laporan/buat') : base_url('/#cara-kerja') ?>" class="px-3.5 py-2 rounded-DEFAULT text-light-on-surface-variant hover:text-light-on-surface hover:bg-light-surface-container font-body text-label-lg">Laporan</a>
          </nav>

          <div class="hidden md:flex items-center gap-2.5 shrink-0">
            <?php if ($user): ?>
              <a href="<?= base_url(ug_home_route($user['role'])) ?>" class="px-4 py-2 rounded-md bg-light-primary text-light-on-primary hover:bg-dark-green font-body text-label-lg shadow-sm inline-flex items-center gap-1.5">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">dashboard</span>
                <span>Dashboard (<?= esc(explode(' ', $user['name'])[0]) ?>)</span>
              </a>
            <?php else: ?>
              <a href="<?= base_url('login') ?>" class="px-4 py-2 rounded-md border border-light-outline-variant bg-light-surface text-light-on-surface hover:bg-light-surface-container font-body text-label-lg">Masuk</a>
              <a href="<?= base_url('register') ?>" class="px-4 py-2 rounded-md bg-light-primary text-light-on-primary hover:bg-dark-green font-body text-label-lg shadow-sm">Daftar</a>
            <?php endif; ?>
          </div>

          <button id="mobile-menu-btn" type="button" aria-label="Buka menu navigasi" aria-expanded="false" class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-DEFAULT border border-light-outline-variant text-light-on-surface hover:bg-light-surface-container">
            <span class="material-symbols-outlined" aria-hidden="true">menu</span>
          </button>
        </div>

        <div id="mobile-menu" class="hidden md:hidden pb-4 pt-2 border-t border-light-outline-variant flex flex-col gap-2">
          <a href="<?= base_url('/') ?>" class="px-3 py-2 rounded-DEFAULT <?= $activeNav === 'beranda' ? 'bg-light-primary-container text-light-on-primary-container' : 'text-light-on-surface-variant hover:bg-light-surface-container' ?> font-body text-label-lg">Beranda</a>
          <a href="<?= base_url('peta-rth') ?>" class="px-3 py-2 rounded-DEFAULT <?= $activeNav === 'peta' ? 'bg-light-primary-container text-light-on-primary-container' : 'text-light-on-surface-variant hover:bg-light-surface-container' ?> font-body text-label-lg">Peta RTH</a>
          <a href="<?= base_url('/#tentang-platform') ?>" class="px-3 py-2 rounded-DEFAULT text-light-on-surface-variant hover:bg-light-surface-container font-body text-label-lg">Tentang</a>
          <a href="<?= $user ? base_url('laporan/buat') : base_url('/#cara-kerja') ?>" class="px-3 py-2 rounded-DEFAULT text-light-on-surface-variant hover:bg-light-surface-container font-body text-label-lg">Laporan</a>
          <div class="grid grid-cols-2 gap-2 pt-2">
            <?php if ($user): ?>
              <a href="<?= base_url(ug_home_route($user['role'])) ?>" class="col-span-2 text-center px-4 py-2 rounded-md bg-light-primary text-light-on-primary font-body text-label-lg">Dashboard</a>
            <?php else: ?>
              <a href="<?= base_url('login') ?>" class="text-center px-4 py-2 rounded-md border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-label-lg">Masuk</a>
              <a href="<?= base_url('register') ?>" class="text-center px-4 py-2 rounded-md bg-light-primary text-light-on-primary font-body text-label-lg">Daftar</a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </header>

    <main class="flex-1">
      <?= $this->renderSection('content') ?>
    </main>

    <!-- Shared Public Footer -->
    <footer class="bg-light-surface border-t border-light-outline-variant mt-auto">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
          <div class="flex flex-col gap-2">
            <div class="flex items-center gap-2">
              <span class="w-7 h-7 rounded-DEFAULT bg-light-primary flex items-center justify-center text-light-on-primary">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M12 22s7-5.5 7-12a7 7 0 1 0-14 0c0 6.5 7 12 7 12z"></path>
                </svg>
              </span>
              <span class="font-headline text-title-md text-light-on-surface">UrbanGreen</span>
            </div>
            <p class="font-body text-body-sm text-light-on-surface-variant max-w-xs">
              "Kenali, Pantau, Jaga Ruang Hijau Kita." Platform pemetaan dan pelaporan partisipatif RTH di Kota Bandar Lampung.
            </p>
          </div>

          <div class="flex flex-col gap-2">
            <h4 class="font-body text-label-lg text-light-on-surface">Navigasi</h4>
            <ul class="flex flex-col gap-1.5 font-body text-body-sm text-light-on-surface-variant">
              <li><a href="<?= base_url('/') ?>" class="hover:text-light-primary">Beranda</a></li>
              <li><a href="<?= base_url('peta-rth') ?>" class="hover:text-light-primary">Peta RTH Interaktif</a></li>
              <li><a href="<?= base_url('login') ?>" class="hover:text-light-primary">Masuk / Lapor Kondisi</a></li>
            </ul>
          </div>

          <div class="flex flex-col gap-2">
            <h4 class="font-body text-label-lg text-light-on-surface">Kontak &amp; Informasi</h4>
            <p class="font-body text-body-sm text-light-on-surface-variant">Email: kontak@urbangreen-lampung.id</p>
            <p class="font-body text-body-sm text-light-on-surface-variant">Wilayah Layanan: Kota Bandar Lampung, Lampung</p>
          </div>
        </div>
        <div class="mt-8 pt-6 border-t border-light-outline-variant flex flex-col sm:flex-row items-center justify-between gap-2 font-body text-body-sm text-light-on-surface-variant">
          <span>© <?= date('Y') ?> UrbanGreen Bandar Lampung — Platform Pemantauan RTH</span>
          <span>Data awal ditandai sebagai data demonstrasi hingga diverifikasi instansi terkait.</span>
        </div>
      </div>
    </footer>
  </div>

  <script>
    const menuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    if (menuBtn && mobileMenu) {
      menuBtn.addEventListener('click', () => {
        const isHidden = mobileMenu.classList.toggle('hidden');
        menuBtn.setAttribute('aria-expanded', String(!isHidden));
      });
    }
  </script>
  <?= $this->renderSection('scripts') ?>
</body>
</html>

