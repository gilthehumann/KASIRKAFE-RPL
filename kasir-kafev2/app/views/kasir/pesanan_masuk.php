<?php
/** @var array $user */
/** @var array $daftarPesanan */
/** @var string|null $success */
/** @var string|null $error */

$e = static fn($val): string => htmlspecialchars((string)$val, ENT_QUOTES, 'UTF-8');
$isPemilik = ($user['role'] ?? '') === 'PEMILIK';

$cntMenunggu = 0;
$cntDiproses = 0;
$cntSiap     = 0;
foreach ($daftarPesanan as$p) {
    if ($p['status_pesanan'] === 'MENUNGGU_DIPROSES') {$cntMenunggu++;
    } elseif ($p['status_pesanan'] === 'DIPROSES') {$cntDiproses++;
    } elseif ($p['status_pesanan'] === 'SIAP') {$cntSiap++;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pesanan Masuk &bull; Panel <?= $isPemilik ? 'Pemilik' : 'Kasir' ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f5f3ef; margin: 0; padding: 0; }
  </style>
</head>
<body class="min-h-screen bg-[#F5F3EF] text-stone-900 flex flex-col lg:flex-row">
  <!-- Sidebar Desktop / Topbar Mobile & Tablet -->
  <aside class="w-full lg:w-64 bg-stone-950 text-stone-200 flex lg:flex-col justify-between px-4 py-3 lg:p-5 shrink-0">
    <div class="flex lg:flex-col items-center lg:items-stretch justify-between w-full gap-4">
      <div class="flex items-center gap-2.5">
        <div class="w-9 h-9 rounded-xl bg-amber-600 text-white flex items-center justify-center font-extrabold text-sm">
          KB
        </div>
        <div>
          <div class="text-sm font-bold text-white leading-tight"><?= $isPemilik ? 'Panel Pemilik' : 'Panel Kasir' ?></div>
          <div class="text-[11px] text-stone-400"><?= $e($user['username']) ?> &bull; <?= $e($user['role']) ?></div>
        </div>
      </div>

      <nav class="hidden lg:flex flex-col gap-1.5 mt-4">
        <?php if ($isPemilik): ?>
          <a href="<?= $e(BASE_URL . '/pemilik/dashboard') ?>" class="px-3.5 py-2.5 rounded-xl text-stone-300 hover:bg-stone-900 text-xs font-medium">Dashboard</a>
        <?php endif; ?>
        <a href="<?= $e(BASE_URL . '/kasir/pesanan') ?>" class="px-3.5 py-2.5 rounded-xl bg-amber-900/70 text-amber-100 text-xs font-bold flex items-center justify-between">
          <span>Pesanan Masuk</span>
          <span class="px-2 py-0.5 rounded-full bg-amber-500 text-stone-950 text-[10px] font-extrabold"><?= count($daftarPesanan) ?></span>
        </a>
        <?php if ($isPemilik): ?>
          <a href="<?= $e(BASE_URL . '/pemilik/laporan') ?>" class="px-3.5 py-2.5 rounded-xl text-stone-300 hover:bg-stone-900 text-xs font-medium">Laporan &amp; Ekspor</a>
        <?php endif; ?>
        <a href="<?= $e(BASE_URL . '/riwayat-transaksi') ?>" class="px-3.5 py-2.5 rounded-xl text-stone-300 hover:bg-stone-900 text-xs font-medium">Riwayat Transaksi</a>
        <a href="<?= $e(BASE_URL . '/menu-stok') ?>" class="px-3.5 py-2.5 rounded-xl text-stone-300 hover:bg-stone-900 text-xs font-medium">Menu &amp; Stok</a>
        <?php if ($isPemilik): ?>
          <a href="<?= $e(BASE_URL . '/pemilik/akun-kasir') ?>" class="px-3.5 py-2.5 rounded-xl text-stone-300 hover:bg-stone-900 text-xs font-medium">Kelola Akun Kasir</a>
        <?php endif; ?>
      </nav>
    </div>

    <div class="hidden lg:block pt-4 border-t border-stone-800">
      <a href="<?= $e(BASE_URL . '/logout') ?>" class="block text-center w-full py-2.5 px-3 rounded-xl bg-stone-900 hover:bg-rose-950 text-stone-300 hover:text-rose-200 text-xs font-semibold transition">
        Logout
      </a>
    </div>
  </aside>

  <!-- Main Content -->
  <div class="flex-1 flex flex-col min-w-0 pb-16 lg:pb-0">
    <header class="bg-white border-b border-stone-200 px-4 sm:px-6 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
      <div>
        <h1 class="text-lg sm:text-xl font-extrabold text-stone-950">Pesanan Masuk (Terbayar QRIS)</h1>
        <p class="text-xs text-stone-500">Hanya pesanan dengan status pembayaran <strong>Berhasil</strong> yang masuk antrean proses.</p>
      </div>
      <div class="flex flex-wrap items-center gap-2">
        <span class="px-3 py-1.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs font-bold">
          Menunggu: <?= $cntMenunggu ?>
        </span>
        <span class="px-3 py-1.5 rounded-xl bg-sky-50 border border-sky-200 text-sky-900 text-xs font-bold">
          Diproses: <?= $cntDiproses ?>
        </span>
        <span class="px-3 py-1.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold">
          Siap: <?= $cntSiap ?>
        </span>
      </div>
    </header>

    <main class="p-4 sm:p-6 space-y-4">
      <?php if (!empty($success)): ?>
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-3.5 text-xs text-emerald-800 font-semibold">
          <?= $e($success) ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($error)): ?>
        <div class="rounded-2xl bg-rose-50 border border-rose-200 p-3.5 text-xs text-rose-800 font-semibold">
          <?= $e($error) ?>
        </div>
      <?php endif; ?>

      <!-- Filter & Search -->
      <div class="bg-white rounded-2xl p-3.5 border border-stone-200/80 flex flex-col md:flex-row gap-3 justify-between">
        <div class="flex flex-wrap gap-1.5" id="status-filter-tabs">
          <button type="button" data-filter="ALL" onclick="setStatusFilter('ALL', this)" class="filter-tab px-3 py-1.5 rounded-xl bg-amber-900 text-white text-xs font-bold">
            Semua Aktif (<?= count($daftarPesanan) ?>)
          </button>
          <button type="button" data-filter="MENUNGGU_DIPROSES" onclick="setStatusFilter('MENUNGGU_DIPROSES', this)" class="filter-tab px-3 py-1.5 rounded-xl bg-stone-100 text-stone-700 text-xs font-semibold">
            Menunggu Diproses (<?= $cntMenunggu ?>)
          </button>
          <button type="button" data-filter="DIPROSES" onclick="setStatusFilter('DIPROSES', this)" class="filter-tab px-3 py-1.5 rounded-xl bg-stone-100 text-stone-700 text-xs font-semibold">
            Diproses (<?= $cntDiproses ?>)
          </button>
          <button type="button" data-filter="SIAP" onclick="setStatusFilter('SIAP', this)" class="filter-tab px-3 py-1.5 rounded-xl bg-stone-100 text-stone-700 text-xs font-semibold">
            Siap Diambil/Disajikan (<?= $cntSiap ?>)
          </button>
        </div>
        <input id="search-order" type="text" oninput="applyOrderFilters()" placeholder="Cari kode pesanan, nama, atau meja..." class="w-full md:w-64 px-3.5 py-2 text-xs bg-[#FAF7F2] border border-stone-300 rounded-xl focus:outline-none focus:bg-white focus:border-amber-900" />
      </div>

      <!-- Cards Grid -->
      <?php if (empty($daftarPesanan)): ?>
        <div class="bg-white rounded-2xl p-8 border border-stone-200/80 text-center space-y-1.5">
          <p class="text-sm font-extrabold text-stone-800">Tidak ada pesanan aktif saat ini</p>
          <p class="text-xs text-stone-500">Pesanan baru yang telah dibayar via QRIS akan otomatis muncul di sini.</p>
        </div>
      <?php else: ?>
        <div id="orders-grid" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
          <?php foreach ($daftarPesanan as$ord): ?>
            <?php
              $status = (string)$ord['status_pesanan'];
              if ($status === 'MENUNGGU_DIPROSES') {$cardBorder = 'border-stone-200/80';
                  $badgeBg    = 'bg-amber-100 text-amber-900';$badgeLabel = 'Menunggu Diproses';
              } elseif ($status === 'DIPROSES') {$cardBorder = 'border-sky-200';
                  $badgeBg    = 'bg-sky-100 text-sky-900';$badgeLabel = 'Diproses';
              } else {
                  $cardBorder = 'border-emerald-200';
                  $badgeBg    = 'bg-emerald-100 text-emerald-800';$badgeLabel = 'Siap Diambil/Disajikan';
              }
              $waktuJam = !empty($ord['waktu_bayar'])
                  ? date('H:i', strtotime((string) $ord['waktu_bayar']))
                  : date('H:i', strtotime((string) $ord['waktu_pesan']));
              $searchText = mb_strtolower($ord['kode_pesanan'] . ' ' . $ord['nama_pemesan'] . ' ' .$ord['nomor_meja']);
            ?>
            <div class="order-card bg-white rounded-2xl p-4 border <?= $cardBorder ?> shadow-2xs flex flex-col justify-between space-y-3"
                 data-status="<?= $e($status) ?>"
                 data-search="<?= $e($searchText) ?>">
              <div class="space-y-2">
                <div class="flex items-start justify-between gap-2">
                  <div>
                    <span class="text-xs font-mono font-bold text-stone-500"><?= $e($ord['kode_pesanan']) ?></span>
                    <h2 class="text-base font-extrabold text-stone-950 mt-0.5">
                      <?= $e($ord['nama_pemesan']) ?> &bull; <?= $e($ord['nomor_meja']) ?>
                    </h2>
                  </div>
                  <span class="px-2.5 py-1 rounded-full text-[11px] font-bold shrink-0 <?= $badgeBg ?>">
                    <?= $e($badgeLabel) ?>
                  </span>
                </div>

                <div class="flex items-center justify-between text-[11px] text-stone-500 bg-stone-50 px-3 py-1.5 rounded-xl">
                  <span>Bayar: <strong class="text-emerald-700">Berhasil (QRIS)</strong></span>
                  <span class="font-mono"><?= $e($waktuJam) ?> WIB</span>
                </div>

                <ul class="text-xs text-stone-800 space-y-1 pt-1">
                  <?php foreach ($ord['items'] as$itm): ?>
                    <li class="flex justify-between gap-2">
                      <span><?= (int) $itm['jumlah'] ?>&times; <?= $e($itm['nama_menu_snapshot']) ?></span>
                      <span class="font-semibold shrink-0">Rp <?= number_format((float) $itm['subtotal'], 0, ',', '.') ?></span>
                    </li>
                  <?php endforeach; ?>
                </ul>
              </div>

              <div class="pt-3 border-t border-stone-100 flex items-center justify-between gap-2">
                <span class="text-sm font-extrabold text-stone-950">
                  Rp <?= number_format((float) $ord['total_harga'], 0, ',', '.') ?>
                </span>

               

                <div class="flex items-center gap-2">
                  <?php if (!$isPemilik): ?>
                    <?php if ($status !== 'SIAP'): ?>
                      <button type="button"
                              onclick="bukaModalBatal(<?= $e(json_encode($ord['kode_pesanan'])) ?>, <?= $e(json_encode($ord['nama_pemesan'])) ?>)"
                              class="px-3 py-2 rounded-xl border border-stone-300 hover:bg-rose-50 hover:border-rose-300 hover:text-rose-700 text-xs font-bold text-stone-600 transition">
                        Batal
                      </button>
                    <?php endif; ?>

                    <?php if ($status === 'MENUNGGU_DIPROSES'): ?>
                      <form action="<?= $e(BASE_URL . '/kasir/pesanan/ubah-status') ?>" method="POST">
                        <input type="hidden" name="kode_pesanan" value="<?= $e($ord['kode_pesanan']) ?>" />
                        <input type="hidden" name="status_baru" value="DIPROSES" />
                        <button type="submit" class="px-3.5 py-2 rounded-xl bg-amber-900 hover:bg-amber-950 text-white text-xs font-bold transition">
                          Mulai Proses
                        </button>
                      </form>
                    <?php elseif ($status === 'DIPROSES'): ?>
                      <form action="<?= $e(BASE_URL . '/kasir/pesanan/ubah-status') ?>" method="POST">
                        <input type="hidden" name="kode_pesanan" value="<?= $e($ord['kode_pesanan']) ?>" />
                        <input type="hidden" name="status_baru" value="SIAP" />
                        <button type="submit" class="px-3.5 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold transition">
                          Tandai Siap
                        </button>
                      </form>
                    <?php elseif ($status === 'SIAP'): ?>
                      <form action="<?= $e(BASE_URL . '/kasir/pesanan/ubah-status') ?>" method="POST">
                        <input type="hidden" name="kode_pesanan" value="<?= $e($ord['kode_pesanan']) ?>" />
                        <input type="hidden" name="status_baru" value="SELESAI" />
                        <button type="submit" class="px-3.5 py-2 rounded-xl bg-stone-900 hover:bg-stone-800 text-white text-xs font-bold transition">
                          Selesaikan Pesanan
                        </button>
                      </form>
                    <?php endif; ?>
                  <?php else: ?>
                    <span class="px-3 py-1.5 rounded-xl bg-stone-100 text-stone-500 text-[11px] font-semibold">
                      Mode Pantau (Hak Kasir)
                    </span>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </main>

    <!-- Bottom Nav Mobile/Tablet -->
    <nav class="lg:hidden fixed bottom-0 inset-x-0 bg-white border-t border-stone-200 px-4 py-2.5 flex items-center justify-around text-[11px] font-bold z-20">
      <?php if ($isPemilik): ?>
        <a href="<?= $e(BASE_URL . '/pemilik/dashboard') ?>" class="text-stone-500">Dashboard</a>
      <?php endif; ?>
      <a href="<?= $e(BASE_URL . '/kasir/pesanan') ?>" class="text-amber-900">Pesanan</a>
      <a href="<?= $e(BASE_URL . '/riwayat-transaksi') ?>" class="text-stone-500">Riwayat</a>
      <a href="<?= $e(BASE_URL . '/menu-stok') ?>" class="text-stone-500">Menu &amp; Stok</a>
      <a href="<?= $e(BASE_URL . '/logout') ?>" class="text-rose-600">Logout</a>
    </nav>
  </div>

  <!-- Modal Pembatalan Pesanan -->
  <div id="modal-batal" class="hidden fixed inset-0 bg-stone-950/60 backdrop-blur-xs z-50 items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 space-y-4 shadow-2xl border border-stone-200">
      <div>
        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-100 text-rose-800">Konfirmasi Pembatalan</span>
        <h3 class="text-base font-extrabold text-stone-950 mt-1.5">Batalkan Pesanan <span id="batal-kode-label" class="font-mono"></span>?</h3>
        <p class="text-xs text-stone-500 mt-1">Pemesan: <strong id="batal-nama-label"></strong>. Alasan pembatalan wajib dicatat untuk laporan pemilik.</p>
      </div>
      <form action="<?= $e(BASE_URL . '/kasir/pesanan/ubah-status') ?>" method="POST" class="space-y-3">
        <input type="hidden" name="kode_pesanan" id="batal-kode-input" />
        <input type="hidden" name="status_baru" value="DIBATALKAN" />
        <div>
          <label class="block text-xs font-bold text-stone-700 mb-1">Alasan Pembatalan <span class="text-rose-600">*</span></label>
          <textarea name="catatan_batal" rows="3" required placeholder="Contoh: Bahan baku menu habis / permintaan pembeli..."
                    class="w-full px-3.5 py-2.5 text-xs bg-[#FAF7F2] border border-stone-300 rounded-xl focus:outline-none focus:bg-white focus:border-rose-700"></textarea>
        </div>
        <div class="flex items-center justify-end gap-2 pt-2">
          <button type="button" onclick="tutupModalBatal()" class="px-4 py-2 rounded-xl bg-stone-100 hover:bg-stone-200 text-xs font-bold text-stone-700">
            Batal
          </button>
          <button type="submit" class="px-4 py-2 rounded-xl bg-rose-700 hover:bg-rose-800 text-white text-xs font-bold">
            Ya, Batalkan Pesanan
          </button>
        </div>
      </form>
    </div>
  </div>

  <script>
    let activeStatusFilter = 'ALL';

    function setStatusFilter(status, btn) {
      activeStatusFilter = status;
      document.querySelectorAll('.filter-tab').forEach(el => {
        el.className = 'filter-tab px-3 py-1.5 rounded-xl bg-stone-100 text-stone-700 text-xs font-semibold';
      });
      btn.className = 'filter-tab px-3 py-1.5 rounded-xl bg-amber-900 text-white text-xs font-bold';
      applyOrderFilters();
    }

    function applyOrderFilters() {
      const q = document.getElementById('search-order').value.toLowerCase().trim();
      document.querySelectorAll('.order-card').forEach(card => {
        const matchStatus = activeStatusFilter === 'ALL' || card.dataset.status === activeStatusFilter;
        const matchQuery  = card.dataset.search.includes(q);
        card.style.display = (matchStatus && matchQuery) ? 'flex' : 'none';
      });
    }

    function bukaModalBatal(kode, nama) {
      document.getElementById('batal-kode-label').textContent = kode;
      document.getElementById('batal-nama-label').textContent = nama;
      document.getElementById('batal-kode-input').value = kode;
      const modal = document.getElementById('modal-batal');
      modal.classList.remove('hidden');
      modal.classList.add('flex');
    }

    function tutupModalBatal() {
      const modal = document.getElementById('modal-batal');
      modal.classList.add('hidden');
      modal.classList.remove('flex');
    }
  </script>
</body>
</html>