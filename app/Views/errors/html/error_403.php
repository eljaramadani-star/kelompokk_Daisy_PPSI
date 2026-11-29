<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 — Akses Ditolak | UrbanGreen Bandar Lampung</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Plus+Jakarta+Sans:wght@700&display=swap" rel="stylesheet">
</head>
<body class="bg-[#F7F9F7] text-[#263238] min-h-screen flex items-center justify-center p-6 font-['Inter',sans-serif]">
    <main class="max-w-lg w-full bg-white rounded-2xl border border-[#E2E8E2] shadow-sm p-8 text-center flex flex-col items-center gap-4">
        <span class="px-3 py-1 rounded-full bg-[#FEE2E2] text-[#991B1B] text-xs font-semibold">HTTP 403 — Akses Dibatasi</span>
        <h1 class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl font-bold text-[#1B4332]">Anda Tidak Memiliki Izin</h1>
        <p class="text-sm text-[#64748B]">
            Halaman ini dibatasi sesuai peran akun Anda (<?= esc(ug_role_label((string) ($role ?? 'masyarakat'))) ?>).
        </p>
        <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
            <a href="<?= base_url(ug_home_route((string) ($role ?? 'masyarakat'))) ?>" class="px-5 py-2.5 rounded-lg bg-[#2E7D32] text-white text-sm font-semibold hover:bg-[#1B4332]">
                Kembali ke Halaman Utama Peran
            </a>
            <a href="<?= base_url('/') ?>" class="px-5 py-2.5 rounded-lg border border-[#E2E8E2] text-sm font-semibold text-[#263238] hover:bg-[#EFF3EF]">
                Beranda Publik
            </a>
        </div>
    </main>
</body>
</html>

