<?php
$e = static fn($val): string => htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');

$pendapatanBersih = (float) ($ringkasan['pendapatan_bersih'] ?? 0);
$totalBatal       = (float) ($ringkasan['total_batal'] ?? 0);
$pendapatanKotor  = $pendapatanBersih + $totalBatal;

$exportQuery = http_build_query([
    'periode'   => $periode,
    'tgl_mulai' => $tglMulai,
    'tgl_akhir' => $tglAkhir,
]);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Laporan &amp; Ekspor &bull; Panel Pemilik</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f5f3ef; margin: 0; padding: 0; }
  </style>
</head>
<body class="min-h-screen bg-[#F5F3EF] text-stone-900 flex flex-col lg:flex-row">
  <aside class="w-full lg:w-64 bg-stone-950 text-stone-200 flex lg:flex-col justify-between px-4 py-3 lg:p-5 shrink-0">
    <div class="flex lg:flex-col items-center lg:items-stretch justify-between w-full gap-4">
      <div class="flex items-center gap-2.5">
        <div class="w-9 h-9 rounded-xl bg-amber-600 text-white flex items-center justify-center font-extrabold text-sm">
          KB
        </div>
        <div>
          <div class="text-sm font-bold text-white leading-tight">Panel Pemilik</div>
          <div class="text-[11px] text-stone-400">Laporan Penjualan</div>
        </div>
      </div>

      <nav class="hidden lg:flex flex-col gap-1.5 mt-4">
        <a href="<?= $e(BASE_URL . '/pemilik/dashboard') ?>" class="px-3.5 py-2.5 rounded-xl text-stone-300 hover:bg-stone-900 text-xs font-medium">Dashboard</a>
        <a href="<?= $e(BASE_URL . '/kasir/pesanan') ?>" class="px-3.5 py-2.5 rounded-xl text-stone-300 hover:bg-stone-900 text-xs font-medium">Pesanan Masuk</a>
        <a href="<?= $e(BASE_URL . '/pemilik/laporan') ?>" class="px-3.5 py-2.5 rounded-xl bg-amber-900/70 text-amber-100 text-xs font-bold">Laporan &amp; Ekspor</a>
        <a href="<?= $e(BASE_URL . '/riwayat-transaksi') ?>" class="px-3.5 py-2.5 rounded-xl text-stone-300 hover:bg-stone-900 text-xs font-medium">Riwayat Transaksi</a>
        <a href="<?= $e(BASE_URL . '/menu-stok') ?>" class="px-3.5 py-2.5 rounded-xl text-stone-300 hover:bg-stone-900 text-xs font-medium">Menu &amp; Stok</a>
        <a href="<?= $e(BASE_URL . '/pemilik/akun-kasir') ?>" class="px-3.5 py-2.5 rounded-xl text-stone-300 hover:bg-stone-900 text-xs font-medium">Kelola Akun Kasir</a>
      </nav>
    </div>

    <div class="hidden lg:block pt-4 border-t border-stone-800">
      <a href="<?= $e(BASE_URL . '/logout') ?>" class="block text-center w-full py-2.5 px-3 rounded-xl bg-stone-900 hover:bg-rose-950 text-stone-300 text-xs font-semibold transition">
        Logout Pemilik
      </a>
    </div>
  </aside>

  <div class="flex-1 flex flex-col min-w-0 pb-16 lg:pb-0">
    <header class="bg-white border-b border-stone-200 px-4 sm:px-6 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
      <div>
        <h1 class="text-lg sm:text-xl font-extrabold text-stone-950">Laporan Penjualan &amp; Ekspor</h1>
        <p class="text-xs text-stone-500">Rekap transaksi berhasil beserta pemisahan transaksi batal/pengembalian.</p>
      </div>
      <div class="flex items-center gap-2 shrink-0">
        <a href="<?= $e(BASE_URL . '/pemilik/laporan/ekspor?format=pdf&' . $exportQuery) ?>"
           class="px-3.5 py-2 rounded-xl bg-rose-700 hover:bg-rose-800 text-white text-xs font-bold transition">
          Ekspor PDF
        </a>
        <a href="<?= $e(BASE_URL . '/pemilik/laporan/ekspor?format=excel&' . $exportQuery) ?>"
           class="px-3.5 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold transition">
          Ekspor Excel
        </a>
      </div>
    </header>

    <main class="p-4 sm:p-6 space-y-5">
      <!-- Filter Periode & Tanggal -->
      <section class="bg-white rounded-2xl p-4 border border-stone-200/80 space-y-3">
        <div class="flex flex-wrap gap-1.5">
          <?php
            $opsiPeriode = [
                'harian'   => 'Harian',
                'mingguan' => 'Mingguan',
                'bulanan'  => 'Bulanan',
                'tahunan'  => 'Tahunan',
            ];
            foreach ($opsiPeriode as $key => $label):
              $isActive = $periode === $key;
          ?>
            <a href="<?= $e(BASE_URL . '/pemilik/laporan?periode=' . $key) ?>"
               class="px-3 py-1.5 rounded-xl text-xs <?= $isActive ? 'bg-amber-900 text-white font-bold' : 'bg-stone-100 text-stone-700 font-semibold hover:bg-stone-200' ?>">
              <?= $label ?>
            </a>
          <?php endforeach; ?>
        </div>

        <form action="<?= $e(BASE_URL . '/pemilik/laporan') ?>" method="GET" class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
          <input type="hidden" name="periode" value="custom" />
          <div>
            <label class="block text-[11px] font-bold text-stone-600 mb-1">Tanggal Mulai</label>
            <input type="date" name="tgl_mulai" value="<?= $e($tglMulai) ?>"
                   class="w-full px-3 py-2 text-xs bg-[#FAF7F2] border border-stone-300 rounded-xl" />
          </div>
          <div>
            <label class="block text-[11px] font-bold text-stone-600 mb-1">Tanggal Akhir</label>
            <input type="date" name="tgl_akhir" value="<?= $e($tglAkhir) ?>"
                   class="w-full px-3 py-2 text-xs bg-[#FAF7F2] border border-stone-300 rounded-xl" />
          </div>
          <button type="submit" class="px-4 py-2 rounded-xl bg-stone-900 hover:bg-stone-800 text-white text-xs font-bold transition">
            Terapkan Filter
          </button>
        </form>
      </section>

      <!-- Ringkasan Berhasil vs Batal/Refund Terpisah -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl p-4 border border-stone-200/80">
          <span class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Transaksi Berhasil</span>
          <div class="text-xl font-extrabold text-stone-950 mt-1"><?= (int) $ringkasan['jumlah_sukses'] ?> Transaksi</div>
          <p class="text-xs font-bold text-emerald-700 mt-1">Total Bruto: Rp <?= number_format($pendapatanKotor, 0, ',', '.') ?></p>
        </div>

        <div class="bg-white rounded-2xl p-4 border border-rose-200/80">
          <span class="text-[11px] font-bold uppercase tracking-wider text-rose-600">Batal / Pengembalian (Terpisah)</span>
          <div class="text-xl font-extrabold text-rose-700 mt-1"><?= (int) $ringkasan['jumlah_batal'] ?> Transaksi</div>
          <p class="text-xs text-stone-500 mt-1">Nilai batal/void: Rp <?= number_format($totalBatal, 0, ',', '.') ?></p>
        </div>

        <div class="bg-white rounded-2xl p-4 border border-amber-300/80">
          <span class="text-[11px] font-bold uppercase tracking-wider text-stone-500">Pendapatan Bersih</span>
          <div class="text-xl font-extrabold text-amber-950 mt-1">Rp <?= number_format($pendapatanBersih, 0, ',', '.') ?></div>
          <p class="text-[11px] text-stone-500 mt-1">Periode: <?= $e($labelPeriode) ?></p>
        </div>
      </div>

      <!-- Rincian Item Terjual -->
      <section class="bg-white rounded-2xl border border-stone-200/80 overflow-x-auto">
        <div class="px-4 py-3 border-b border-stone-100 flex items-center justify-between">
          <h2 class="text-xs font-bold uppercase tracking-wider text-stone-600">Rincian Item Terjual</h2>
          <span class="text-[11px] text-stone-400"><?= $e($labelPeriode) ?></span>
        </div>
        <table class="w-full text-left border-collapse text-xs">
          <thead>
            <tr class="bg-stone-50 border-b border-stone-200 text-[11px] font-bold uppercase text-stone-500">
              <th class="py-2.5 px-4">Item Menu</th>
              <th class="py-2.5 px-4">Qty Terjual</th>
              <th class="py-2.5 px-4 text-right">Subtotal</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-stone-100">
            <?php if (empty($rincianItem)): ?>
              <tr><td colspan="3" class="py-5 px-4 text-center text-stone-400">Tidak ada item terjual pada periode ini.</td></tr>
            <?php else: ?>
              <?php foreach ($rincianItem as $item): ?>
                <tr>
                  <td class="py-3 px-4 font-bold text-stone-900"><?= $e($item['nama_menu']) ?></td>
                  <td class="py-3 px-4"><?= (int) $item['qty_terjual'] ?></td>
                  <td class="py-3 px-4 text-right font-bold">Rp <?= number_format((float) $item['total_penjualan'], 0, ',', '.') ?></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </section>

      <!-- Daftar Transaksi Periode Terpilih -->
      <section class="bg-white rounded-2xl border border-stone-200/80 overflow-x-auto">
        <div class="px-4 py-3 border-b border-stone-100 flex items-center justify-between">
          <h2 class="text-xs font-bold uppercase tracking-wider text-stone-600">Rincian Transaksi Periode Ini</h2>
          <span class="text-[11px] text-stone-400"><?= count($transaksi) ?> catatan</span>
        </div>
        <table class="w-full text-left border-collapse text-xs">
          <thead>
            <tr class="bg-stone-50 border-b border-stone-200 text-[11px] font-bold uppercase text-stone-500">
              <th class="py-2.5 px-4">Kode Pesanan</th>
              <th class="py-2.5 px-4">Waktu</th>
              <th class="py-2.5 px-4">Pemesan &amp; Meja</th>
              <th class="py-2.5 px-4">Status</th>
              <th class="py-2.5 px-4 text-right">Total</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-stone-100">
            <?php if (empty($transaksi)): ?>
              <tr><td colspan="5" class="py-5 px-4 text-center text-stone-400">Tidak ada transaksi pada periode ini.</td></tr>
            <?php else: ?>
              <?php foreach ($transaksi as $trx): ?>
                <?php $isBatal = $trx['status_pesanan'] === 'DIBATALKAN'; ?>
                <tr>
                  <td class="py-3 px-4 font-mono font-bold text-stone-900"><?= $e($trx['kode_pesanan']) ?></td>
                  <td class="py-3 px-4 text-stone-600"><?= $e(date('d M Y H:i', strtotime((string) $trx['waktu_pesan']))) ?></td>
                  <td class="py-3 px-4 font-semibold"><?= $e($trx['nama_pemesan']) ?> (<?= $e($trx['nomor_meja']) ?>)</td>
                  <td class="py-3 px-4">
                    <?php if ($isBatal): ?>
                      <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800">DIBATALKAN</span>
                    <?php else: ?>
                      <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">BERHASIL (<?= $e($trx['status_pesanan']) ?>)</span>
                    <?php endif; ?>
                  </td>
                  <td class="py-3 px-4 text-right font-bold <?= $isBatal ? 'text-rose-700 line-through' : 'text-stone-900' ?>">
                    Rp <?= number_format((float) $trx['total_harga'], 0, ',', '.') ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </section>
    </main>

    <!-- Bottom Nav Mobile/Tablet -->
    <nav class="lg:hidden fixed bottom-0 inset-x-0 bg-white border-t border-stone-200 px-3 py-2.5 flex items-center justify-around text-[11px] font-bold z-20">
      <a href="<?= $e(BASE_URL . '/pemilik/dashboard') ?>" class="text-stone-500">Dashboard</a>
      <a href="<?= $e(BASE_URL . '/pemilik/laporan') ?>" class="text-amber-900">Laporan</a>
      <a href="<?= $e(BASE_URL . '/menu-stok') ?>" class="text-stone-500">Menu</a>
      <a href="<?= $e(BASE_URL . '/pemilik/akun-kasir') ?>" class="text-stone-500">Kasir</a>
      <a href="<?= $e(BASE_URL . '/logout') ?>" class="text-rose-600">Logout</a>
    </nav>
  </div>
</body>
</html>