<?php
$e = static fn($val): string => htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');

$statusBayar   = (string) ($pesanan['status_pembayaran'] ?? 'MENUNGGU_PEMBAYARAN');
$statusPesanan = (string) ($pesanan['status_pesanan'] ?? 'MENUNGGU_PEMBAYARAN');

$urutanStatus = ['MENUNGGU_DIPROSES' => 1, 'DIPROSES' => 2, 'SIAP' => 3, 'SELESAI' => 4];
$stepAktif    = $urutanStatus[$statusPesanan] ?? 0;

$labelStatusMap = [
    'MENUNGGU_PEMBAYARAN' => ['Menunggu Pembayaran', 'bg-amber-100 text-amber-900', 'bg-amber-600', 'Menunggu konfirmasi pembayaran QRIS'],
    'MENUNGGU_DIPROSES'   => ['Menunggu Diproses', 'bg-amber-100 text-amber-900', 'bg-amber-600', 'Pesanan sudah masuk antrean kasir'],
    'DIPROSES'            => ['Diproses', 'bg-sky-100 text-sky-900', 'bg-sky-600', 'Pesanan sedang disiapkan oleh kasir/barista'],
    'SIAP'                => ['Siap Diambil/Disajikan', 'bg-emerald-100 text-emerald-800', 'bg-emerald-600', 'Pesanan siap diambil atau sedang diantar ke meja'],
    'SELESAI'             => ['Selesai', 'bg-stone-200 text-stone-800', 'bg-stone-700', 'Pesanan telah selesai disajikan'],
    'DIBATALKAN'          => ['Dibatalkan', 'bg-rose-100 text-rose-800', 'bg-rose-600', 'Pesanan dibatalkan: ' . ($pesanan['catatan_batal'] ?? '-')],
];
[$badgeText, $badgeClass, $dotClass, $descStatus] = $labelStatusMap[$statusPesanan] ?? $labelStatusMap['MENUNGGU_PEMBAYARAN'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Status Pesanan &bull; <?= $e($pesanan['kode_pesanan']) ?></title>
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
        <div>
          <h1 class="text-sm font-bold text-stone-900">Status Pesanan</h1>
          <p class="text-[11px] font-mono text-stone-500 mt-0.5"><?= $e($pesanan['kode_pesanan']) ?></p>
        </div>
        <div class="text-right">
          <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-stone-100 text-stone-800">
            <?= $e($pesanan['nomor_meja']) ?>
          </span>
          <p class="text-[11px] font-semibold text-stone-600 mt-0.5">Pemesan: <?= $e($pesanan['nama_pemesan']) ?></p>
        </div>
      </div>
    </header>

    <main class="flex-1 overflow-y-auto no-scrollbar px-4 py-4 space-y-4 pb-28">
      <section class="grid grid-cols-1 gap-2.5">
        <div class="bg-white rounded-2xl p-3.5 border border-stone-200/75 flex items-center justify-between">
          <div>
            <p class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Status Pembayaran</p>
            <p class="text-xs text-stone-500 mt-0.5">
              Ref: <?= $e($pesanan['referensi_qris'] ?? '-') ?>
              <?php if (!empty($pesanan['waktu_bayar'])): ?>
                &bull; <?= $e(date('H:i', strtotime((string) $pesanan['waktu_bayar']))) ?> WIB
              <?php endif; ?>
            </p>
          </div>
          <?php if ($statusBayar === 'BERHASIL'): ?>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
              <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
              Berhasil
            </span>
          <?php else: ?>
            <a href="<?= $e(BASE_URL . '/pembayaran?kode=' . urlencode($pesanan['kode_pesanan'])) ?>"
               class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-900">
              <span class="w-2 h-2 rounded-full bg-amber-600"></span>
              <?= $e($statusBayar) ?>
            </a>
          <?php endif; ?>
        </div>

        <div class="bg-white rounded-2xl p-3.5 border border-amber-300/80">
          <div class="flex items-center justify-between gap-2">
            <div>
              <p class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Status Pemrosesan Pesanan</p>
              <p class="text-xs text-stone-500 mt-0.5"><?= $e($descStatus) ?></p>
            </div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold shrink-0 <?= $badgeClass ?>">
              <span class="w-2 h-2 rounded-full <?= $dotClass ?>"></span>
              <?= $e($badgeText) ?>
            </span>
          </div>

          <div class="mt-3.5 pt-3 border-t border-stone-100 grid grid-cols-4 gap-1.5 text-center">
            <?php
              $steps = [
                  [1, 'Menunggu'],
                  [2, 'Diproses'],
                  [3, 'Siap'],
                  [4, 'Selesai'],
              ];
              foreach ($steps as [$idx, $label]):
                if ($stepAktif > $idx) {
                    $boxClass = 'bg-emerald-50 border-emerald-200/70';
                    $titleClass = 'font-bold text-emerald-800';
                    $subText = 'Selesai';
                    $subClass = 'text-emerald-600';
                } elseif ($stepAktif === $idx) {
                    $boxClass = 'bg-sky-50 border-sky-300';
                    $titleClass = 'font-bold text-sky-900';
                    $subText = 'Aktif';
                    $subClass = 'text-sky-700 font-semibold';
                } else {
                    $boxClass = 'bg-stone-50 border-stone-200/70';
                    $titleClass = 'font-semibold text-stone-400';
                    $subText = $idx === $stepAktif + 1 ? 'Berikutnya' : '—';
                    $subClass = 'text-stone-400';
                }
            ?>
              <div class="rounded-xl border py-1.5 px-1 <?= $boxClass ?>">
                <div class="text-[10px] <?= $titleClass ?>"><?= $label ?></div>
                <div class="text-[9px] <?= $subClass ?>"><?= $subText ?></div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </section>

      <section class="bg-white rounded-2xl p-3.5 border border-stone-200/75 space-y-2.5">
        <div class="flex items-center justify-between">
          <h2 class="text-xs font-bold uppercase tracking-wider text-stone-500">Rincian Pesanan</h2>
          <span class="text-[11px] font-mono text-stone-400"><?= $e(date('H:i', strtotime((string) $pesanan['waktu_pesan']))) ?> WIB</span>
        </div>

        <div class="space-y-2 text-xs">
          <?php foreach ($detailItems as $item): ?>
            <div class="flex items-start justify-between gap-2 pb-2 border-b border-stone-100">
              <div>
                <p class="font-bold text-stone-900"><?= (int) $item['jumlah'] ?>&times; <?= $e($item['nama_menu_snapshot']) ?></p>
                <p class="text-[11px] text-stone-500">@ Rp <?= number_format((float) $item['harga_satuan_snapshot'], 0, ',', '.') ?></p>
              </div>
              <span class="font-bold text-stone-900">Rp <?= number_format((float) $item['subtotal'], 0, ',', '.') ?></span>
            </div>
          <?php endforeach; ?>
          <div class="flex items-center justify-between pt-1">
            <span class="text-xs font-bold text-stone-900">Total Tagihan (QRIS)</span>
            <span class="text-sm font-extrabold text-amber-950">Rp <?= number_format((float) $pesanan['total_harga'], 0, ',', '.') ?></span>
          </div>
        </div>
      </section>

      <section class="bg-white rounded-2xl p-3.5 border border-stone-200/75 space-y-2">
        <h2 class="text-xs font-bold uppercase tracking-wider text-stone-500">Jejak Waktu</h2>
        <div class="space-y-1.5 text-[11px]">
          <?php foreach ($riwayatStatus as $rw): ?>
            <div class="flex items-center justify-between text-stone-600 gap-2">
              <span class="truncate"><?= $e($rw['keterangan'] ?: $rw['status_baru']) ?></span>
              <span class="font-mono font-semibold text-stone-800 shrink-0">
                <?= $e(date('H:i:s', strtotime((string) $rw['waktu_perubahan']))) ?>
              </span>
            </div>
          <?php endforeach; ?>
        </div>
      </section>
    </main>

    <div class="absolute bottom-0 inset-x-0 bg-white/95 backdrop-blur border-t border-stone-200/90 px-4 py-3 z-20 flex items-center gap-2.5">
      <button type="button" onclick="window.location.reload()" class="flex-1 rounded-2xl bg-stone-100 hover:bg-stone-200 text-stone-800 py-3 px-3 text-xs font-bold transition">
        Refresh Status
      </button>
      <a href="<?= $e(BASE_URL . '/menu') ?>" class="flex-1 text-center rounded-2xl bg-amber-900 hover:bg-amber-950 text-white py-3 px-3 text-xs font-bold shadow-md transition">
        Pesan Lagi
      </a>
    </div>
  </div>

  <script>
    const STATUS_SAAT_INI = <?= json_encode($statusPesanan) ?>;
    const KODE_PESANAN = <?= json_encode($pesanan['kode_pesanan']) ?>;
    const BASE_URL = <?= json_encode(BASE_URL) ?>;

    // Auto-polling status pesanan setiap 8 detik jika belum Selesai / Dibatalkan
    if (!['SELESAI', 'DIBATALKAN'].includes(STATUS_SAAT_INI)) {
      setInterval(async () => {
        try {
          const res = await fetch(BASE_URL + '/api/pesanan/status?kode=' + encodeURIComponent(KODE_PESANAN));
          const json = await res.json();
          if (json.success && json.status_pesanan !== STATUS_SAAT_INI) {
            window.location.reload();
          }
        } catch (e) {}
      }, 8000);
    }
  </script>
</body>
</html>