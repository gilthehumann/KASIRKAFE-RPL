<?php
$e = static fn($val): string => htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Scan QR Meja &bull; Kopi &amp; Ruang Kafe</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f1f5f9; margin: 0; padding: 0; }
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
  </style>
</head>
<body class="flex items-center justify-center min-h-screen p-0 sm:p-6">
  <div class="relative w-[390px] min-h-[844px] sm:h-[844px] bg-[#FAF7F2] text-[#1C1917] flex flex-col overflow-hidden shadow-2xl sm:rounded-[32px] border border-stone-200/80">
    <header class="bg-white/95 backdrop-blur border-b border-stone-200/80 px-4 pt-5 pb-4">
      <div class="flex items-center justify-between">
        <div class="flex items-center gap-2.5">
          <div class="w-10 h-10 rounded-2xl bg-amber-900 text-amber-50 flex items-center justify-center font-extrabold text-base shadow-sm">
            KB
          </div>
          <div>
            <h1 class="text-[15px] font-extrabold tracking-tight text-stone-900">Kopi &amp; Ruang Kafe</h1>
            <p class="text-[11px] text-stone-500">Self-Order QR Code &bull; Pembayaran QRIS</p>
          </div>
        </div>
        <a href="<?= $e(BASE_URL . '/login') ?>" class="px-3 py-1.5 rounded-xl bg-stone-100 hover:bg-stone-200 text-[11px] font-bold text-stone-700 transition">
          Login Staf
        </a>
      </div>
    </header>

    <main class="flex-1 overflow-y-auto no-scrollbar px-4 py-5 space-y-4">
      <?php if (!empty($error)): ?>
        <div class="rounded-2xl bg-rose-50 border border-rose-200 p-3.5 text-xs text-rose-800 font-medium">
          <?= $e($error) ?>
        </div>
      <?php endif; ?>

      <section class="bg-white rounded-2xl p-4 border border-stone-200/75 space-y-3 text-center">
        <div class="w-14 h-14 mx-auto rounded-2xl bg-amber-100 text-amber-900 flex items-center justify-center">
          <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
          </svg>
        </div>
        <div>
          <h2 class="text-base font-extrabold text-stone-950">Pindai QR Code Meja</h2>
          <p class="text-xs text-stone-500 mt-1 leading-relaxed">
            Pesan langsung sebagai tamu tanpa registrasi akun. Pilih meja di bawah atau masukkan kode meja Anda.
          </p>
        </div>

        <form action="<?= $e(BASE_URL . '/scan') ?>" method="GET" class="pt-2 flex gap-2">
          <input
            type="text"
            name="meja"
            placeholder="Contoh: MJ-01"
            required
            class="flex-1 px-3.5 py-2.5 text-xs font-semibold bg-[#FAF7F2] border border-stone-300 rounded-xl text-stone-900 uppercase focus:outline-none focus:bg-white focus:border-amber-900"
          />
          <button type="submit" class="px-4 py-2.5 rounded-xl bg-amber-900 hover:bg-amber-950 text-white text-xs font-bold transition">
            Masuk
          </button>
        </form>
      </section>

      <section class="bg-white rounded-2xl p-4 border border-stone-200/75 space-y-3">
        <div class="flex items-center justify-between">
          <h3 class="text-xs font-bold uppercase tracking-wider text-stone-500">Simulasi Scan QR Meja Aktif</h3>
          <span class="text-[10px] font-semibold px-2 py-0.5 rounded bg-emerald-50 text-emerald-700"><?= count($daftarMeja) ?> Meja</span>
        </div>

        <?php if (empty($daftarMeja)): ?>
          <p class="text-xs text-stone-500">Belum ada data meja aktif di database.</p>
        <?php else: ?>
          <div class="grid grid-cols-2 gap-2.5">
            <?php foreach ($daftarMeja as $m): ?>
              <a href="<?= $e(BASE_URL . '/scan?token=' . urlencode($m['qr_token'])) ?>"
                 class="p-3 rounded-xl border border-stone-200 hover:border-amber-800 bg-[#FAF7F2] hover:bg-amber-50/70 transition flex flex-col justify-between">
                <div class="flex items-center justify-between">
                  <span class="text-xs font-extrabold text-stone-900"><?= $e($m['nomor_meja']) ?></span>
                  <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                </div>
                <span class="text-[10px] font-mono text-stone-500 mt-1"><?= $e($m['kode_meja']) ?></span>
              </a>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </section>
    </main>

    <?php if (!empty($mejaAktif)): ?>
      <div class="p-4 bg-white border-t border-stone-200">
        <a href="<?= $e(BASE_URL . '/menu') ?>" class="w-full block text-center rounded-2xl bg-stone-900 hover:bg-amber-900 text-white py-3 text-xs font-bold transition">
          Lanjutkan di <?= $e($mejaAktif['nomor_meja']) ?> &rarr;
        </a>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>