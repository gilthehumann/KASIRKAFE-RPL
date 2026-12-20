<?php

/** @var array<string,mixed> $user */
/** @var array<int,array<string,mixed>> $daftarTransaksi */
/** @var array<string,mixed> $filter */
/** @var array<string,mixed>|null $detailTerpilih */
/** @var array<int,array<string,mixed>> $itemsTerpilih */
/** @var array<int,array<string,mixed>> $riwayatTerpilih */

$e = static fn($val): string => htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
$isPemilik = ($user['role'] ?? '') === 'PEMILIK';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Riwayat Transaksi &bull; Kopi &amp; Ruang Kafe</title>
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
          <div class="text-sm font-bold text-white leading-tight">Riwayat Transaksi</div>
          <div class="text-[11px] text-stone-400"><?= $e($user['username']) ?> &bull; <?= $e($user['role']) ?></div>
        </div>
      </div>

      <nav class="hidden lg:flex flex-col gap-1.5 mt-4">
        <?php if ($isPemilik): ?>
          <a href="<?= $e(BASE_URL . '/pemilik/dashboard') ?>" class="px-3.5 py-2.5 rounded-xl text-stone-300 hover:bg-stone-900 text-xs font-medium">Dashboard</a>
        <?php endif; ?>
        <a href="<?= $e(BASE_URL . '/kasir/pesanan') ?>" class="px-3.5 py-2.5 rounded-xl text-stone-300 hover:bg-stone-900 text-xs font-medium">Pesanan Masuk</a>
        <?php if ($isPemilik): ?>
          <a href="<?= $e(BASE_URL . '/pemilik/laporan') ?>" class="px-3.5 py-2.5 rounded-xl text-stone-300 hover:bg-stone-900 text-xs font-medium">Laporan &amp; Ekspor</a>
        <?php endif; ?>
        <a href="<?= $e(BASE_URL . '/riwayat-transaksi') ?>" class="px-3.5 py-2.5 rounded-xl bg-amber-900/70 text-amber-100 text-xs font-bold">Riwayat Transaksi</a>
        <a href="<?= $e(BASE_URL . '/menu-stok') ?>" class="px-3.5 py-2.5 rounded-xl text-stone-300 hover:bg-stone-900 text-xs font-medium">Menu &amp; Stok</a>
        <?php if ($isPemilik): ?>
          <a href="<?= $e(BASE_URL . '/pemilik/akun-kasir') ?>" class="px-3.5 py-2.5 rounded-xl text-stone-300 hover:bg-stone-900 text-xs font-medium">Kelola Akun Kasir</a>
        <?php endif; ?>
      </nav>
    </div>

    <div class="hidden lg:block pt-4 border-t border-stone-800">
      <a href="<?= $e(BASE_URL . '/logout') ?>" class="block text-center w-full py-2.5 px-3 rounded-xl bg-stone-900 hover:bg-rose-950 text-stone-300 text-xs font-semibold transition">
        Logout
      </a>
    </div>
  </aside>

  <div class="flex-1 flex flex-col min-w-0 pb-16 lg:pb-0">
    <header class="bg-white border-b border-stone-200 px-4 sm:px-6 py-4">
      <h1 class="text-lg sm:text-xl font-extrabold text-stone-950">Riwayat Transaksi &amp; Pesanan</h1>
      <p class="text-xs text-stone-500">Telusuri kode pesanan, nama pemesan tamu, status pembayaran, status pesanan, dan jejak waktu.</p>
    </header>

    <main class="p-4 sm:p-6 space-y-4">
      <!-- Form Filter Pencarian -->
      <form action="<?= $e(BASE_URL . '/riwayat-transaksi') ?>" method="GET"
            class="bg-white rounded-2xl p-3.5 border border-stone-200/80 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
        <input type="text" name="keyword" value="<?= $e($filter['keyword'] ?? '') ?>"
               placeholder="Cari kode, nama, atau meja..."
               class="px-3.5 py-2 text-xs bg-[#FAF7F2] border border-stone-300 rounded-xl" />

        <input type="date" name="tanggal" value="<?= $e($filter['tanggal'] ?? '') ?>"
               class="px-3.5 py-2 text-xs bg-[#FAF7F2] border border-stone-300 rounded-xl" />

        <select name="status_pembayaran" class="px-3.5 py-2 text-xs bg-[#FAF7F2] border border-stone-300 rounded-xl">
          <option value="">Semua Status Bayar</option>
          <?php foreach (['BERHASIL', 'MENUNGGU_PEMBAYARAN', 'GAGAL', 'KEDALUWARSA'] as $sb): ?>
            <option value="<?= $sb ?>" <?= ($filter['status_pembayaran'] ?? '') === $sb ? 'selected' : '' ?>><?= $sb ?></option>
          <?php endforeach; ?>
        </select>

        <select name="status_pesanan" class="px-3.5 py-2 text-xs bg-[#FAF7F2] border border-stone-300 rounded-xl">
          <option value="">Semua Status Pesanan</option>
          <?php foreach (['MENUNGGU_PEMBAYARAN', 'MENUNGGU_DIPROSES', 'DIPROSES', 'SIAP', 'SELESAI', 'DIBATALKAN'] as $sp): ?>
            <option value="<?= $sp ?>" <?= ($filter['status_pesanan'] ?? '') === $sp ? 'selected' : '' ?>><?= $sp ?></option>
          <?php endforeach; ?>
        </select>

        <div class="flex items-center gap-2">
          <button type="submit" class="flex-1 py-2 px-3 rounded-xl bg-amber-900 hover:bg-amber-950 text-white text-xs font-bold">
            Filter
          </button>
          <a href="<?= $e(BASE_URL . '/riwayat-transaksi') ?>" class="py-2 px-3 rounded-xl bg-stone-100 hover:bg-stone-200 text-xs font-bold text-stone-700">
            Reset
          </a>
        </div>
      </form>

      <!-- Tabel Desktop -->
      <div class="hidden md:block bg-white rounded-2xl border border-stone-200/80 overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
          <thead>
            <tr class="bg-stone-50 border-b border-stone-200 text-[11px] font-bold uppercase tracking-wider text-stone-500">
              <th class="py-3 px-4">Kode Pesanan</th>
              <th class="py-3 px-4">Tanggal / Waktu</th>
              <th class="py-3 px-4">Nama &amp; Meja</th>
              <th class="py-3 px-4">Total</th>
              <th class="py-3 px-4">Status Bayar</th>
              <th class="py-3 px-4">Status Pesanan</th>
              <th class="py-3 px-4 text-right">Rincian</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-stone-100">
            <?php if (empty($daftarTransaksi)): ?>
              <tr><td colspan="7" class="py-6 px-4 text-center text-stone-500">Tidak ada data transaksi yang sesuai filter.</td></tr>
            <?php else: ?>
              <?php foreach ($daftarTransaksi as $trx): ?>
                <?php
                  $sb = (string) ($trx['status_pembayaran'] ?? 'MENUNGGU_PEMBAYARAN');
                  $sbClass = $sb === 'BERHASIL' ? 'bg-emerald-100 text-emerald-800'
                      : ($sb === 'MENUNGGU_PEMBAYARAN' ? 'bg-amber-100 text-amber-900' : 'bg-rose-100 text-rose-800');

                  $sp = (string) $trx['status_pesanan'];
                  $spClass = $sp === 'SELESAI' ? 'bg-stone-200 text-stone-800'
                      : ($sp === 'DIBATALKAN' ? 'bg-rose-100 text-rose-800' : 'bg-sky-100 text-sky-900');

                  $queryDetail = array_merge($filter, ['detail' => $trx['kode_pesanan']]);
                ?>
                <tr>
                  <td class="py-3.5 px-4 font-mono font-bold text-stone-900"><?= $e($trx['kode_pesanan']) ?></td>
                  <td class="py-3.5 px-4 text-stone-600"><?= $e(date('d M Y • H:i', strtotime((string) $trx['waktu_pesan']))) ?></td>
                  <td class="py-3.5 px-4 font-semibold text-stone-900"><?= $e($trx['nama_pemesan']) ?> (<?= $e($trx['nomor_meja']) ?>)</td>
                  <td class="py-3.5 px-4 font-bold text-stone-950">Rp <?= number_format((float) $trx['total_harga'], 0, ',', '.') ?></td>
                  <td class="py-3.5 px-4"><span class="px-2.5 py-1 rounded-full text-[11px] font-bold <?= $sbClass ?>"><?= $e($sb) ?></span></td>
                  <td class="py-3.5 px-4"><span class="px-2.5 py-1 rounded-full text-[11px] font-bold <?= $spClass ?>"><?= $e($sp) ?></span></td>
                  <td class="py-3.5 px-4 text-right">
                    <a href="<?= $e(BASE_URL . '/riwayat-transaksi?' . http_build_query($queryDetail)) ?>"
                       class="inline-block px-3 py-1.5 rounded-lg bg-stone-100 hover:bg-stone-200 font-bold">
                      Detail
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <!-- Cards Mobile -->
      <div class="md:hidden space-y-3">
        <?php foreach ($daftarTransaksi as $trx): ?>
          <?php $queryDetail = array_merge($filter, ['detail' => $trx['kode_pesanan']]); ?>
          <div class="bg-white rounded-2xl p-3.5 border border-stone-200/80 space-y-2">
            <div class="flex items-center justify-between gap-2">
              <span class="text-xs font-mono font-bold"><?= $e($trx['kode_pesanan']) ?></span>
              <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                <?= $e($trx['status_pembayaran'] ?? '-') ?> &bull; <?= $e($trx['status_pesanan']) ?>
              </span>
            </div>
            <div class="text-xs text-stone-600">
              <?= $e($trx['nama_pemesan']) ?> (<?= $e($trx['nomor_meja']) ?>) &bull; <?= $e(date('d M H:i', strtotime((string) $trx['waktu_pesan']))) ?>
            </div>
            <div class="flex items-center justify-between pt-1">
              <span class="text-sm font-extrabold">Rp <?= number_format((float) $trx['total_harga'], 0, ',', '.') ?></span>
              <a href="<?= $e(BASE_URL . '/riwayat-transaksi?' . http_build_query($queryDetail)) ?>" class="px-3 py-1.5 rounded-xl bg-stone-100 text-xs font-bold">
                Detail
              </a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </main>

    <!-- Bottom Nav Mobile/Tablet -->
    <nav class="lg:hidden fixed bottom-0 inset-x-0 bg-white border-t border-stone-200 px-4 py-2.5 flex items-center justify-around text-[11px] font-bold z-20">
      <?php if ($isPemilik): ?>
        <a href="<?= $e(BASE_URL . '/pemilik/dashboard') ?>" class="text-stone-500">Dashboard</a>
      <?php endif; ?>
      <a href="<?= $e(BASE_URL . '/kasir/pesanan') ?>" class="text-stone-500">Pesanan</a>
      <a href="<?= $e(BASE_URL . '/riwayat-transaksi') ?>" class="text-amber-900">Riwayat</a>
      <a href="<?= $e(BASE_URL . '/menu-stok') ?>" class="text-stone-500">Menu &amp; Stok</a>
      <a href="<?= $e(BASE_URL . '/logout') ?>" class="text-rose-600">Logout</a>
    </nav>
  </div>

  <!-- Modal Detail Transaksi -->
  <?php if (!empty($detailTerpilih)): ?>
    <div class="fixed inset-0 bg-stone-950/60 backdrop-blur-xs z-50 flex items-center justify-center p-4">
      <div class="bg-white rounded-3xl max-w-lg w-full max-h-[90vh] overflow-y-auto p-6 space-y-4 shadow-2xl border border-stone-200">
        <div class="flex items-start justify-between border-b border-stone-100 pb-3">
          <div>
            <span class="text-[11px] font-mono text-stone-400"><?= $e($detailTerpilih['kode_pesanan']) ?></span>
            <h2 class="text-base font-extrabold text-stone-950"><?= $e($detailTerpilih['nama_pemesan']) ?> &bull; <?= $e($detailTerpilih['nomor_meja']) ?></h2>
          </div>
          <a href="<?= $e(BASE_URL . '/riwayat-transaksi?' . http_build_query($filter)) ?>"
             class="px-3 py-1.5 rounded-xl bg-stone-100 hover:bg-stone-200 text-xs font-bold text-stone-700">
            Tutup &times;
          </a>
        </div>

        <div class="grid grid-cols-2 gap-2 text-xs bg-stone-50 p-3 rounded-2xl">
          <div><span class="text-stone-400 block text-[10px]">Status Bayar</span><strong><?= $e($detailTerpilih['status_pembayaran'] ?? '-') ?></strong></div>
          <div><span class="text-stone-400 block text-[10px]">Ref QRIS</span><strong class="font-mono text-[11px]"><?= $e($detailTerpilih['referensi_qris'] ?? '-') ?></strong></div>
          <div><span class="text-stone-400 block text-[10px]">Status Pesanan</span><strong><?= $e($detailTerpilih['status_pesanan']) ?></strong></div>
          <div><span class="text-stone-400 block text-[10px]">Waktu Pesan</span><strong><?= $e($detailTerpilih['waktu_pesan']) ?></strong></div>
        </div>

        <div class="space-y-2">
          <h3 class="text-xs font-bold uppercase tracking-wider text-stone-500">Item Pesanan</h3>
          <?php foreach ($itemsTerpilih as $itm): ?>
            <div class="flex justify-between text-xs py-1.5 border-b border-stone-100">
              <span><?= (int) $itm['jumlah'] ?>&times; <?= $e($itm['nama_menu_snapshot']) ?></span>
              <span class="font-bold">Rp <?= number_format((float) $itm['subtotal'], 0, ',', '.') ?></span>
            </div>
          <?php endforeach; ?>
          <div class="flex justify-between text-sm font-extrabold pt-1 text-amber-950">
            <span>Total</span>
            <span>Rp <?= number_format((float) $detailTerpilih['total_harga'], 0, ',', '.') ?></span>
          </div>
        </div>

        <div class="space-y-1.5">
          <h3 class="text-xs font-bold uppercase tracking-wider text-stone-500">Jejak Status</h3>
          <?php foreach ($riwayatTerpilih as $rw): ?>
            <div class="flex justify-between text-[11px] text-stone-600 gap-2">
              <span><?= $e($rw['keterangan'] ?: $rw['status_baru']) ?></span>
              <span class="font-mono shrink-0"><?= $e($rw['waktu_perubahan']) ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  <?php endif; ?>
</body>
</html>