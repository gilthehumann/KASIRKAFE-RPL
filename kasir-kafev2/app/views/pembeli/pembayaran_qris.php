<?php
$e = static fn($val): string => htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
$statusBayar = (string) ($pesanan['status_pembayaran'] ?? 'MENUNGGU_PEMBAYARAN');
$isExpiredOrFailed = in_array($statusBayar, ['GAGAL', 'KEDALUWARSA'], true);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pembayaran QRIS &bull; <?= $e($pesanan['kode_pesanan']) ?></title>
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
  <div class="relative w-[390px] h-[844px] bg-[#FAF7F2] text-[#1C1917] flex flex-col overflow-hidden shadow-2xl sm:rounded-[32px] border border-stone-200/80">
    <header class="bg-white/95 backdrop-blur border-b border-stone-200/80 px-4 pt-4 pb-3.5 sticky top-0 z-20">
      <div class="flex items-center justify-between">
        <a href="<?= $e(BASE_URL . '/menu') ?>" class="inline-flex items-center gap-1.5 text-xs font-semibold text-stone-700 hover:text-amber-900 bg-stone-100 px-3 py-2 rounded-xl transition">
          <span>&larr;</span>
          <span>Menu</span>
        </a>
        <div class="text-center">
          <h1 class="text-sm font-bold text-stone-900">Pembayaran QRIS</h1>
          <p class="text-[11px] font-mono text-stone-500"><?= $e($pesanan['kode_pesanan']) ?></p>
        </div>
        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-900">
          <?= $e($pesanan['nomor_meja']) ?>
        </span>
      </div>
    </header>

    <main class="flex-1 overflow-y-auto no-scrollbar px-4 py-4 space-y-4 pb-32">
      <section class="bg-white rounded-2xl p-3.5 border border-stone-200/75 flex items-center justify-between gap-3">
        <div>
          <span class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Status Pembayaran</span>
          <div class="mt-1 flex items-center gap-2">
            <?php if ($isExpiredOrFailed): ?>
              <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800">
                <span class="w-2 h-2 rounded-full bg-rose-600"></span>
                <?= $e($statusBayar) ?>
              </span>
            <?php else: ?>
              <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-900">
                <span class="w-2 h-2 rounded-full bg-amber-600"></span>
                Menunggu Pembayaran
              </span>
            <?php endif; ?>
          </div>
        </div>
        <div class="text-right">
          <span class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Batas Waktu</span>
          <div id="countdown-timer" class="mt-1 text-sm font-extrabold font-mono text-stone-900">--:--</div>
        </div>
      </section>

      <section class="bg-white rounded-2xl p-4 border border-stone-200/75 flex flex-col items-center text-center">
        <div class="w-full flex items-center justify-between pb-3 border-b border-stone-100">
          <span class="text-xs font-extrabold tracking-wide text-stone-900 uppercase">QRIS &bull; Kopi &amp; Ruang Kafe</span>
          <span class="text-[10px] font-semibold px-2 py-0.5 rounded bg-stone-100 text-stone-600 font-mono">
            <?= $e($pesanan['referensi_qris']) ?>
          </span>
        </div>

        <p class="text-xs text-stone-500 mt-3">Total Tagihan</p>
        <p class="text-2xl font-extrabold text-stone-950 tracking-tight mt-0.5">
          Rp <?= number_format((float) $pesanan['total_harga'], 0, ',', '.') ?>
        </p>

        <div class="my-4 p-4 rounded-2xl bg-[#FAF7F2] border-2 border-dashed border-stone-300 flex flex-col items-center justify-center">
          <div class="w-44 h-44 rounded-xl bg-white p-2.5 border border-stone-200 grid grid-cols-5 gap-1 <?= $isExpiredOrFailed ? 'opacity-30' : '' ?>">
            <div class="bg-stone-900 rounded-xs col-span-2 row-span-2"></div>
            <div class="bg-stone-900 rounded-xs"></div>
            <div class="bg-stone-200 rounded-xs"></div>
            <div class="bg-stone-900 rounded-xs col-span-2 row-span-2"></div>
            <div class="bg-stone-200 rounded-xs"></div>
            <div class="bg-stone-900 rounded-xs"></div>
            <div class="bg-stone-200 rounded-xs"></div>
            <div class="bg-stone-900 rounded-xs"></div>
            <div class="bg-stone-900 rounded-xs col-span-2 row-span-2"></div>
            <div class="bg-stone-900 rounded-xs"></div>
            <div class="bg-stone-200 rounded-xs"></div>
            <div class="bg-stone-900 rounded-xs"></div>
          </div>
          <span class="text-[10px] font-semibold text-stone-500 mt-2.5">Scan menggunakan M-Banking atau E-Wallet</span>
        </div>

        <div class="w-full rounded-xl bg-stone-50 border border-stone-200/70 px-3 py-2 text-left flex items-center justify-between text-xs">
          <span class="text-stone-500">Pemesan (Tamu)</span>
          <span class="font-bold text-stone-900"><?= $e($pesanan['nama_pemesan']) ?> &bull; <?= $e($pesanan['nomor_meja']) ?></span>
        </div>
      </section>

      <section class="rounded-2xl bg-amber-50/90 border border-amber-200/80 p-3.5 space-y-1.5">
        <h2 class="text-xs font-bold text-amber-950">Informasi Pemrosesan</h2>
        <p class="text-[11px] text-amber-900/90 leading-relaxed">
          Pesanan baru masuk ke antrean kasir setelah pembayaran QRIS terverifikasi <strong>Berhasil</strong>. Jika pembayaran gagal atau kedaluwarsa, kamu dapat mencoba bayar ulang selama pesanan masih berlaku.
        </p>
      </section>

      <section class="bg-white rounded-2xl p-3.5 border border-stone-200/75 space-y-2">
        <div class="flex items-center justify-between">
          <span class="text-[11px] font-bold text-stone-700">Kendala Pembayaran?</span>
          <span class="text-[10px] font-semibold text-rose-600 bg-rose-50 px-2 py-0.5 rounded-md">Gagal / Kedaluwarsa</span>
        </div>
        <p class="text-[11px] text-stone-500">Jika waktu habis atau pembayaran gagal, tekan tombol di bawah untuk membuat QRIS baru.</p>
        <a href="<?= $e(BASE_URL . '/pembayaran?kode=' . urlencode($pesanan['kode_pesanan']) . '&ulang=1') ?>"
           class="block text-center w-full py-2 px-3 rounded-xl border border-amber-900 text-amber-900 hover:bg-amber-50 text-xs font-bold transition">
          Coba Bayar Ulang
        </a>
      </section>
    </main>

    <div class="absolute bottom-0 inset-x-0 bg-white/95 backdrop-blur border-t border-stone-200/90 px-4 py-3 z-20 space-y-2">
      <?php if (!$isExpiredOrFailed): ?>
        <button type="button" onclick="simulasiBayarBerhasil()" class="w-full rounded-2xl bg-emerald-700 hover:bg-emerald-800 text-white py-2.5 px-4 text-xs font-bold transition">
          Simulasi Verifikasi QRIS Berhasil (Mode Uji)
        </button>
      <?php endif; ?>
      <a href="<?= $e(BASE_URL . '/pesanan/status?kode=' . urlencode($pesanan['kode_pesanan'])) ?>"
         class="block text-center w-full rounded-2xl bg-amber-900 hover:bg-amber-950 text-white py-3 px-4 text-sm font-bold shadow-lg shadow-amber-950/15 transition">
        Cek Status Pembayaran &amp; Pesanan
      </a>
    </div>
  </div>

  <script>
    const BASE_URL = <?= json_encode(BASE_URL) ?>;
    const KODE_PESANAN = <?= json_encode($pesanan['kode_pesanan']) ?>;
    const REF_QRIS = <?= json_encode($pesanan['referensi_qris']) ?>;
    const EXPIRY_STR = <?= json_encode($pesanan['waktu_kedaluwarsa']) ?>;

    function updateCountdown() {
      const el = document.getElementById('countdown-timer');
      if (!EXPIRY_STR) {
        el.textContent = '00:00';
        return;
      }
      const target = new Date(EXPIRY_STR.replace(' ', 'T')).getTime();
      const diff = Math.max(0, Math.floor((target - Date.now()) / 1000));
      const m = String(Math.floor(diff / 60)).padStart(2, '0');
      const s = String(diff % 60).padStart(2, '0');
      el.textContent = `${m}:${s}`;
    }

    setInterval(updateCountdown, 1000);
    updateCountdown();

    async function simulasiBayarBerhasil() {
      try {
        const res = await fetch(BASE_URL + '/api/qris/callback', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            referensi_qris: REF_QRIS,
            status_pembayaran: 'BERHASIL'
          })
        });
        const json = await res.json();
        if (json.success) {
          window.location.href = BASE_URL + '/pesanan/status?kode=' + encodeURIComponent(KODE_PESANAN);
        } else {
          alert(json.message || 'Verifikasi gagal.');
        }
      } catch (e) {
        alert('Gagal menghubungi endpoint callback QRIS.');
      }
    }
  </script>
</body>
</html>