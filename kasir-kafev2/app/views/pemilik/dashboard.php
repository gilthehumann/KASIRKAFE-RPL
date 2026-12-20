<?php
$e = static fn($val): string => htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard Pemilik &bull; Kopi &amp; Ruang Kafe</title>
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
          <div class="text-[11px] text-stone-400"><?= $e($user['username']) ?> &bull; Ringkasan Harian</div>
        </div>
      </div>

      <nav class="hidden lg:flex flex-col gap-1.5 mt-4">
        <a href="<?= $e(BASE_URL . '/pemilik/dashboard') ?>" class="px-3.5 py-2.5 rounded-xl bg-amber-900/70 text-amber-100 text-xs font-bold">Dashboard</a>
        <a href="<?= $e(BASE_URL . '/kasir/pesanan') ?>" class="px-3.5 py-2.5 rounded-xl text-stone-300 hover:bg-stone-900 text-xs font-medium">Pesanan Masuk</a>
        <a href="<?= $e(BASE_URL . '/pemilik/laporan') ?>" class="px-3.5 py-2.5 rounded-xl text-stone-300 hover:bg-stone-900 text-xs font-medium">Laporan &amp; Ekspor</a>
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
        <h1 class="text-lg sm:text-xl font-extrabold text-stone-950">Dashboard Ringkasan Operasional</h1>
        <p class="text-xs text-stone-500">Pantauan pendapatan hari ini, antrean pesanan aktif, menu terlaris, dan status persediaan.</p>
      </div>
      <div class="flex items-center gap-2 shrink-0">
        <a href="<?= $e(BASE_URL . '/pemilik/laporan') ?>" class="px-3.5 py-2 rounded-xl bg-amber-900 hover:bg-amber-950 text-white text-xs font-bold transition">
          Lihat Laporan Lengkap &rarr;
        </a>
      </div>
    </header>

    <main class="p-4 sm:p-6 space-y-5">
      <!-- 4 Kartu Metrik Hari Ini -->
      <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-4 border border-amber-300/80">
          <span class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Pendapatan Hari Ini</span>
          <div class="text-xl font-extrabold text-amber-950 mt-1">
            Rp <?= number_format((float) $rekapHariIni['pendapatan_hari_ini'], 0, ',', '.') ?>
          </div>
          <p class="text-[11px] text-emerald-700 font-semibold mt-1">Pembayaran QRIS terverifikasi</p>
        </div>

        <div class="bg-white rounded-2xl p-4 border border-stone-200/80">
          <span class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Transaksi Berhasil</span>
          <div class="text-xl font-extrabold text-stone-950 mt-1">
            <?= (int) $rekapHariIni['transaksi_sukses_hari_ini'] ?> Transaksi
          </div>
          <p class="text-[11px] text-stone-500 mt-1">Tanggal <?= date('d M Y') ?></p>
        </div>

        <div class="bg-white rounded-2xl p-4 border border-sky-200">
          <span class="text-[11px] font-bold uppercase tracking-wider text-sky-700">Antrean Aktif Kasir</span>
          <div class="text-xl font-extrabold text-sky-950 mt-1">
            <?= (int) $rekapHariIni['pesanan_aktif_antrean'] ?> Pesanan
          </div>
          <p class="text-[11px] text-stone-500 mt-1">Menunggu, diproses, atau siap</p>
        </div>

        <div class="bg-white rounded-2xl p-4 border border-rose-200/80">
          <span class="text-[11px] font-bold uppercase tracking-wider text-rose-600">Pesanan Dibatalkan</span>
          <div class="text-xl font-extrabold text-rose-700 mt-1">
            <?= (int) $rekapHariIni['pesanan_batal_hari_ini'] ?> Pesanan
          </div>
          <p class="text-[11px] text-stone-500 mt-1">Dipisahkan dari omzet bersih</p>
        </div>
      </div>

      <!-- Grid Menu Terlaris & Peringatan Stok Menipis -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <!-- Menu Terlaris -->
        <section class="bg-white rounded-2xl border border-stone-200/80 overflow-hidden">
          <div class="px-4 py-3 border-b border-stone-100 flex items-center justify-between">
            <h2 class="text-xs font-bold uppercase tracking-wider text-stone-600">Top 5 Menu Terlaris</h2>
            <span class="text-[11px] text-stone-400">Akumulasi Berhasil</span>
          </div>
          <?php if (empty($menuTerlaris)): ?>
            <div class="p-6 text-center text-xs text-stone-500">Belum ada data penjualan menu yang berhasil.</div>
          <?php else: ?>
            <table class="w-full text-left border-collapse text-xs">
              <thead>
                <tr class="bg-stone-50 border-b border-stone-200 text-[11px] font-bold uppercase text-stone-500">
                  <th class="py-2.5 px-4">Menu</th>
                  <th class="py-2.5 px-4 text-center">Terjual</th>
                  <th class="py-2.5 px-4 text-right">Pendapatan</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-stone-100">
                <?php foreach ($menuTerlaris as $idx => $item): ?>
                  <tr>
                    <td class="py-3 px-4 font-bold text-stone-900">
                      <span class="inline-block w-5 text-amber-800">#<?= $idx + 1 ?></span>
                      <?= $e($item['nama_menu']) ?>
                    </td>
                    <td class="py-3 px-4 text-center font-semibold"><?= (int) $item['total_terjual'] ?>x</td>
                    <td class="py-3 px-4 text-right font-bold text-stone-900">
                      Rp <?= number_format((float) $item['total_pendapatan'], 0, ',', '.') ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          <?php endif; ?>
        </section>

        <!-- Peringatan Stok Menipis / Kosong -->
        <section class="bg-white rounded-2xl border border-stone-200/80 overflow-hidden">
          <div class="px-4 py-3 border-b border-stone-100 flex items-center justify-between">
            <h2 class="text-xs font-bold uppercase tracking-wider text-stone-600">Peringatan Stok Menipis / Kosong</h2>
            <a href="<?= $e(BASE_URL . '/menu-stok') ?>" class="text-[11px] font-bold text-amber-900 hover:underline">Kelola Stok &rarr;</a>
          </div>
          <?php if (empty($stokMenipis)): ?>
            <div class="p-6 text-center text-xs text-emerald-700 font-semibold">
              Seluruh menu berkuantitas berada di atas batas minimum stok.
            </div>
          <?php else: ?>
            <table class="w-full text-left border-collapse text-xs">
              <thead>
                <tr class="bg-stone-50 border-b border-stone-200 text-[11px] font-bold uppercase text-stone-500">
                  <th class="py-2.5 px-4">Kode &amp; Menu</th>
                  <th class="py-2.5 px-4 text-center">Sisa / Min</th>
                  <th class="py-2.5 px-4 text-right">Status</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-stone-100">
                <?php foreach ($stokMenipis as $st): ?>
                  <?php $habis = (int) $st['stok_kuantitas'] === 0; ?>
                  <tr>
                    <td class="py-3 px-4">
                      <div class="font-bold text-stone-900"><?= $e($st['nama_menu']) ?></div>
                      <div class="text-[10px] font-mono text-stone-400"><?= $e($st['kode_menu']) ?></div>
                    </td>
                    <td class="py-3 px-4 text-center font-mono font-bold">
                      <?= (int) $st['stok_kuantitas'] ?> / <?= (int) $st['batas_minimum_stok'] ?>
                    </td>
                    <td class="py-3 px-4 text-right">
                      <?php if ($habis): ?>
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700">Kosong</span>
                      <?php else: ?>
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-900">Menipis</span>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          <?php endif; ?>
        </section>
      </div>
    </main>

    <!-- Bottom Nav Mobile/Tablet -->
    <nav class="lg:hidden fixed bottom-0 inset-x-0 bg-white border-t border-stone-200 px-3 py-2.5 flex items-center justify-around text-[11px] font-bold z-20">
      <a href="<?= $e(BASE_URL . '/pemilik/dashboard') ?>" class="text-amber-900">Dashboard</a>
      <a href="<?= $e(BASE_URL . '/pemilik/laporan') ?>" class="text-stone-500">Laporan</a>
      <a href="<?= $e(BASE_URL . '/menu-stok') ?>" class="text-stone-500">Menu</a>
      <a href="<?= $e(BASE_URL . '/pemilik/akun-kasir') ?>" class="text-stone-500">Kasir</a>
      <a href="<?= $e(BASE_URL . '/logout') ?>" class="text-rose-600">Logout</a>
    </nav>
  </div>
</body>
</html>