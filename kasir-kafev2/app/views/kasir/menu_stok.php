<?php
$e = static fn($val): string => htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
$isPemilik = ($user['role'] ?? '') === 'PEMILIK';
$showForm  = $menuEdit !== null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Manajemen Menu &amp; Stok &bull; Kopi &amp; Ruang Kafe</title>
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
          <div class="text-sm font-bold text-white leading-tight">Katalog &amp; Stok</div>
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
        <a href="<?= $e(BASE_URL . '/riwayat-transaksi') ?>" class="px-3.5 py-2.5 rounded-xl text-stone-300 hover:bg-stone-900 text-xs font-medium">Riwayat Transaksi</a>
        <a href="<?= $e(BASE_URL . '/menu-stok') ?>" class="px-3.5 py-2.5 rounded-xl bg-amber-900/70 text-amber-100 text-xs font-bold">Menu &amp; Stok</a>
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
    <header class="bg-white border-b border-stone-200 px-4 sm:px-6 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
      <div>
        <h1 class="text-lg sm:text-xl font-extrabold text-stone-950">Manajemen Menu &amp; Stok</h1>
        <p class="text-xs text-stone-500">Kelola kategori, harga, ketersediaan, serta stok kuantitas dengan jejak perubahan tercatat.</p>
      </div>
      <button type="button" onclick="toggleFormMenu()" class="px-4 py-2.5 rounded-xl bg-amber-900 hover:bg-amber-950 text-white text-xs font-bold shadow-xs shrink-0">
        <?= $showForm ? 'Tutup Form Edit' : '+ Tambah Menu' ?>
      </button>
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

      <?php if (!empty($stokMenipis)): ?>
        <div class="rounded-2xl bg-amber-50 border border-amber-200 p-3.5 text-xs text-amber-950 flex flex-wrap items-center justify-between gap-2">
          <div>
            <strong>Peringatan Stok Menipis (<?= count($stokMenipis) ?> menu):</strong>
            <?php
              $namaMenipis = array_map(
                  static fn($m) => $m['nama_menu'] . ' (sisa ' . $m['stok_kuantitas'] . ')',
                  $stokMenipis
              );
              echo $e(implode(', ', $namaMenipis));
            ?>
          </div>
        </div>
      <?php endif; ?>

      <!-- Form Tambah / Edit Menu -->
      <section id="form-menu-section" class="<?= $showForm ? '' : 'hidden' ?> bg-white rounded-2xl p-4 sm:p-5 border border-amber-300/80 space-y-4">
        <div class="flex items-center justify-between border-b border-stone-100 pb-3">
          <h2 class="text-sm font-extrabold text-stone-950">
            <?= $menuEdit ? 'Edit Menu: ' . $e($menuEdit['nama_menu']) : 'Tambah Menu Baru' ?>
          </h2>
          <?php if ($menuEdit): ?>
            <a href="<?= $e(BASE_URL . '/menu-stok') ?>" class="text-xs font-bold text-stone-500 hover:text-stone-800">Batal Edit</a>
          <?php endif; ?>
        </div>

        <form action="<?= $e(BASE_URL . '/menu-stok/simpan') ?>" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
          <?php if ($menuEdit): ?>
            <input type="hidden" name="id_menu" value="<?= (int) $menuEdit['id_menu'] ?>" />
          <?php endif; ?>

          <div>
            <label class="block text-[11px] font-bold text-stone-700 mb-1">Kode Menu *</label>
            <input type="text" name="kode_menu" required placeholder="MNU-01"
                   value="<?= $e($menuEdit['kode_menu'] ?? '') ?>"
                   class="w-full px-3 py-2 text-xs font-mono bg-[#FAF7F2] border border-stone-300 rounded-xl uppercase" />
          </div>

          <div>
            <label class="block text-[11px] font-bold text-stone-700 mb-1">Kategori *</label>
            <select name="id_kategori" required class="w-full px-3 py-2 text-xs bg-[#FAF7F2] border border-stone-300 rounded-xl">
              <?php foreach ($kategori as $kat): ?>
                <option value="<?= (int) $kat['id_kategori'] ?>"
                  <?= ($menuEdit && (int) $menuEdit['id_kategori'] === (int) $kat['id_kategori']) ? 'selected' : '' ?>>
                  <?= $e($kat['nama_kategori']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div>
            <label class="block text-[11px] font-bold text-stone-700 mb-1">Nama Menu *</label>
            <input type="text" name="nama_menu" required placeholder="Es Kopi Susu Gula Aren"
                   value="<?= $e($menuEdit['nama_menu'] ?? '') ?>"
                   class="w-full px-3 py-2 text-xs bg-[#FAF7F2] border border-stone-300 rounded-xl" />
          </div>

          <div>
            <label class="block text-[11px] font-bold text-stone-700 mb-1">Harga (Rp) *</label>
            <input type="number" name="harga" min="0" step="500" required placeholder="22000"
                   value="<?= $e($menuEdit['harga'] ?? '') ?>"
                   class="w-full px-3 py-2 text-xs bg-[#FAF7F2] border border-stone-300 rounded-xl" />
          </div>

          <div>
            <label class="block text-[11px] font-bold text-stone-700 mb-1">Stok Kuantitas</label>
            <input type="number" name="stok_kuantitas" min="0"
                   value="<?= (int) ($menuEdit['stok_kuantitas'] ?? 20) ?>"
                   class="w-full px-3 py-2 text-xs bg-[#FAF7F2] border border-stone-300 rounded-xl" />
          </div>

          <div>
            <label class="block text-[11px] font-bold text-stone-700 mb-1">Batas Minimum Stok</label>
            <input type="number" name="batas_minimum_stok" min="0"
                   value="<?= (int) ($menuEdit['batas_minimum_stok'] ?? 5) ?>"
                   class="w-full px-3 py-2 text-xs bg-[#FAF7F2] border border-stone-300 rounded-xl" />
          </div>

          <div class="sm:col-span-2">
            <label class="block text-[11px] font-bold text-stone-700 mb-1">Deskripsi Singkat</label>
            <input type="text" name="deskripsi" placeholder="House blend espresso, susu segar, gula aren asli."
                   value="<?= $e($menuEdit['deskripsi'] ?? '') ?>"
                   class="w-full px-3 py-2 text-xs bg-[#FAF7F2] border border-stone-300 rounded-xl" />
          </div>

          <div>
            <label class="block text-[11px] font-bold text-stone-700 mb-1">Status Ketersediaan</label>
            <select name="status_tersedia" class="w-full px-3 py-2 text-xs bg-[#FAF7F2] border border-stone-300 rounded-xl">
              <option value="1" <?= (!$menuEdit || (int) $menuEdit['status_tersedia'] === 1) ? 'selected' : '' ?>>Tersedia</option>
              <option value="0" <?= ($menuEdit && (int) $menuEdit['status_tersedia'] === 0) ? 'selected' : '' ?>>Tidak Tersedia / Habis</option>
            </select>
          </div>

          <div class="sm:col-span-2 lg:col-span-3 flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-stone-100">
            <label class="inline-flex items-center gap-2 text-xs font-semibold text-stone-700 cursor-pointer">
              <input type="checkbox" name="pakai_stok_kuantitas" value="1"
                     <?= (!$menuEdit || (int) $menuEdit['pakai_stok_kuantitas'] === 1) ? 'checked' : '' ?>
                     class="rounded text-amber-900 focus:ring-amber-900" />
              <span>Aktifkan pengurangan stok kuantitas otomatis saat transaksi</span>
            </label>

            <div class="flex items-center gap-2">
              <input type="hidden" name="status_aktif" value="1" />
              <button type="submit" class="px-5 py-2.5 rounded-xl bg-amber-900 hover:bg-amber-950 text-white text-xs font-bold transition">
                Simpan Data Menu
              </button>
            </div>
          </div>
        </form>
      </section>

      <!-- Filter & Search Bar -->
      <div class="bg-white rounded-2xl p-3.5 border border-stone-200/80 flex flex-col sm:flex-row gap-3 justify-between">
        <div class="flex flex-wrap gap-1.5">
          <button type="button" onclick="filterMenuStok('ALL', this)" class="ms-tab px-3 py-1.5 rounded-xl bg-amber-900 text-white text-xs font-bold">
            Semua (<?= count($daftarMenu) ?>)
          </button>
          <button type="button" onclick="filterMenuStok('TERSEDIA', this)" class="ms-tab px-3 py-1.5 rounded-xl bg-stone-100 text-stone-700 text-xs font-semibold">
            Tersedia
          </button>
          <button type="button" onclick="filterMenuStok('MENIPIS', this)" class="ms-tab px-3 py-1.5 rounded-xl bg-stone-100 text-stone-700 text-xs font-semibold">
            Stok Menipis
          </button>
          <button type="button" onclick="filterMenuStok('HABIS', this)" class="ms-tab px-3 py-1.5 rounded-xl bg-stone-100 text-stone-700 text-xs font-semibold">
            Tidak Tersedia
          </button>
        </div>
        <input id="search-menu-stok" type="text" oninput="applyMenuStokFilter()" placeholder="Cari kode atau nama menu..." class="w-full sm:w-64 px-3.5 py-2 text-xs bg-[#FAF7F2] border border-stone-300 rounded-xl focus:outline-none focus:bg-white focus:border-amber-900" />
      </div>

      <!-- Tabel Desktop/Tablet -->
      <div class="hidden md:block bg-white rounded-2xl border border-stone-200/80 overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
          <thead>
            <tr class="bg-stone-50 border-b border-stone-200 text-[11px] font-bold uppercase tracking-wider text-stone-500">
              <th class="py-3 px-4">Kode</th>
              <th class="py-3 px-4">Nama &amp; Kategori</th>
              <th class="py-3 px-4">Harga</th>
              <th class="py-3 px-4">Stok / Ketersediaan</th>
              <th class="py-3 px-4">Update Stok Cepat</th>
              <th class="py-3 px-4 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-stone-100">
            <?php if (empty($daftarMenu)): ?>
              <tr>
                <td colspan="6" class="py-6 px-4 text-center text-stone-500">Belum ada data menu. Klik tombol "+ Tambah Menu" di atas.</td>
              </tr>
            <?php else: ?>
              <?php foreach ($daftarMenu as $m): ?>
                <?php
                  $pakaiStok = (int) $m['pakai_stok_kuantitas'] === 1;
                  $stok      = (int) $m['stok_kuantitas'];
                  $minStok   = (int) $m['batas_minimum_stok'];
                  $tersedia  = (int) $m['status_tersedia'] === 1 && (!$pakaiStok || $stok > 0);
                  $menipis   = $pakaiStok && $stok > 0 && $stok <= $minStok;

                  if (!$tersedia) {
                      $catTag = 'HABIS';
                      $badgeHtml = '<span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-100 text-rose-700">Tidak Tersedia (Stok: ' . $stok . ')</span>';
                  } elseif ($menipis) {
                      $catTag = 'MENIPIS';
                      $badgeHtml = '<span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-900">Menipis (Sisa: ' . $stok . ' / Min: ' . $minStok . ')</span>';
                  } else {
                      $catTag = 'TERSEDIA';
                      $stokInfo = $pakaiStok ? ' (Stok: ' . $stok . ')' : ' (Unlimited)';
                      $badgeHtml = '<span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800">Tersedia' . $stokInfo . '</span>';
                  }
                  $searchKey = mb_strtolower($m['kode_menu'] . ' ' . $m['nama_menu'] . ' ' . $m['nama_kategori']);
                ?>
                <tr class="ms-row" data-cat="<?= $catTag ?>" data-search="<?= $e($searchKey) ?>">
                  <td class="py-3.5 px-4 font-mono font-semibold text-stone-600"><?= $e($m['kode_menu']) ?></td>
                  <td class="py-3.5 px-4">
                    <div class="font-bold text-stone-900"><?= $e($m['nama_menu']) ?></div>
                    <div class="text-[11px] text-stone-500"><?= $e($m['nama_kategori']) ?></div>
                  </td>
                  <td class="py-3.5 px-4 font-bold text-stone-900">Rp <?= number_format((float) $m['harga'], 0, ',', '.') ?></td>
                  <td class="py-3.5 px-4"><?= $badgeHtml ?></td>
                  <td class="py-3.5 px-4">
                    <form action="<?= $e(BASE_URL . '/menu-stok/update-stok') ?>" method="POST" class="inline-flex items-center gap-1.5">
                      <input type="hidden" name="id_menu" value="<?= (int) $m['id_menu'] ?>" />
                      <input type="number" name="stok_baru" min="0" value="<?= $stok ?>"
                             class="w-16 px-2 py-1 text-xs bg-[#FAF7F2] border border-stone-300 rounded-lg text-center font-bold" />
                      <button type="submit" class="px-2.5 py-1 rounded-lg bg-stone-900 hover:bg-amber-900 text-white text-[11px] font-bold transition">
                        Set
                      </button>
                    </form>
                  </td>
                  <td class="py-3.5 px-4 text-right space-x-1.5">
                    <form action="<?= $e(BASE_URL . '/menu-stok/toggle-tersedia') ?>" method="POST" class="inline">
                      <input type="hidden" name="id_menu" value="<?= (int) $m['id_menu'] ?>" />
                      <input type="hidden" name="status_tersedia" value="<?= $tersedia ? 0 : 1 ?>" />
                      <button type="submit" class="px-2.5 py-1.5 rounded-lg <?= $tersedia ? 'bg-rose-50 hover:bg-rose-100 text-rose-700' : 'bg-emerald-50 hover:bg-emerald-100 text-emerald-800' ?> font-bold">
                        <?= $tersedia ? 'Set Habis' : 'Set Tersedia' ?>
                      </button>
                    </form>
                    <a href="<?= $e(BASE_URL . '/menu-stok?edit=' . (int) $m['id_menu']) ?>"
                       class="inline-block px-3 py-1.5 rounded-lg bg-stone-100 hover:bg-stone-200 font-bold text-stone-800">
                      Edit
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
        <?php foreach ($daftarMenu as $m): ?>
          <?php
            $pakaiStok = (int) $m['pakai_stok_kuantitas'] === 1;
            $stok      = (int) $m['stok_kuantitas'];
            $minStok   = (int) $m['batas_minimum_stok'];
            $tersedia  = (int) $m['status_tersedia'] === 1 && (!$pakaiStok || $stok > 0);
            $menipis   = $pakaiStok && $stok > 0 && $stok <= $minStok;
            $catTag    = !$tersedia ? 'HABIS' : ($menipis ? 'MENIPIS' : 'TERSEDIA');
            $searchKey = mb_strtolower($m['kode_menu'] . ' ' . $m['nama_menu'] . ' ' . $m['nama_kategori']);
          ?>
          <div class="ms-card bg-white rounded-2xl p-3.5 border border-stone-200/80 space-y-2.5"
               data-cat="<?= $catTag ?>" data-search="<?= $e($searchKey) ?>">
            <div class="flex items-start justify-between gap-2">
              <div>
                <span class="text-[10px] font-mono text-stone-400"><?= $e($m['kode_menu']) ?> &bull; <?= $e($m['nama_kategori']) ?></span>
                <h2 class="text-sm font-bold text-stone-900"><?= $e($m['nama_menu']) ?></h2>
              </div>
              <span class="px-2 py-0.5 rounded-full text-[10px] font-bold <?= $tersedia ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-700' ?>">
                <?= $tersedia ? "Stok: {$stok}" : 'Habis' ?>
              </span>
            </div>
            <div class="flex items-center justify-between pt-1">
              <span class="text-sm font-extrabold">Rp <?= number_format((float) $m['harga'], 0, ',', '.') ?></span>
              <a href="<?= $e(BASE_URL . '/menu-stok?edit=' . (int) $m['id_menu']) ?>" class="px-3 py-1.5 rounded-xl bg-stone-100 text-xs font-bold">
                Edit
              </a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Riwayat Log Perubahan Menu & Stok -->
      <section class="bg-white rounded-2xl border border-stone-200/80 overflow-x-auto">
        <div class="px-4 py-3 border-b border-stone-100 flex items-center justify-between">
          <h2 class="text-xs font-bold uppercase tracking-wider text-stone-600">Jejak Perubahan Menu &amp; Stok Terbaru</h2>
          <span class="text-[11px] text-stone-400">Audit Trail Otomatis</span>
        </div>
        <table class="w-full text-left border-collapse text-xs">
          <thead>
            <tr class="bg-stone-50 border-b border-stone-200 text-[11px] font-bold uppercase text-stone-500">
              <th class="py-2.5 px-4">Waktu</th>
              <th class="py-2.5 px-4">Petugas</th>
              <th class="py-2.5 px-4">Menu</th>
              <th class="py-2.5 px-4">Aksi</th>
              <th class="py-2.5 px-4">Perubahan</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-stone-100">
            <?php if (empty($riwayatLog)): ?>
              <tr><td colspan="5" class="py-4 px-4 text-center text-stone-400">Belum ada log perubahan.</td></tr>
            <?php else: ?>
              <?php foreach ($riwayatLog as $log): ?>
                <tr>
                  <td class="py-2.5 px-4 font-mono text-stone-500"><?= $e($log['waktu_perubahan']) ?></td>
                  <td class="py-2.5 px-4 font-semibold"><?= $e($log['aktor_username'] ?? 'Sistem') ?> (<?= $e($log['aktor_role'] ?? '-') ?>)</td>
                  <td class="py-2.5 px-4 font-bold text-stone-800"><?= $e($log['nama_menu']) ?></td>
                  <td class="py-2.5 px-4"><span class="px-2 py-0.5 rounded bg-stone-100 font-semibold"><?= $e($log['jenis_perubahan']) ?></span></td>
                  <td class="py-2.5 px-4 text-stone-600"><?= $e($log['nilai_sebelum']) ?> &rarr; <strong><?= $e($log['nilai_sesudah']) ?></strong></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </section>
    </main>

    <!-- Bottom Nav Mobile/Tablet -->
    <nav class="lg:hidden fixed bottom-0 inset-x-0 bg-white border-t border-stone-200 px-4 py-2.5 flex items-center justify-around text-[11px] font-bold z-20">
      <?php if ($isPemilik): ?>
        <a href="<?= $e(BASE_URL . '/pemilik/dashboard') ?>" class="text-stone-500">Dashboard</a>
      <?php endif; ?>
      <a href="<?= $e(BASE_URL . '/kasir/pesanan') ?>" class="text-stone-500">Pesanan</a>
      <a href="<?= $e(BASE_URL . '/riwayat-transaksi') ?>" class="text-stone-500">Riwayat</a>
      <a href="<?= $e(BASE_URL . '/menu-stok') ?>" class="text-amber-900">Menu &amp; Stok</a>
      <a href="<?= $e(BASE_URL . '/logout') ?>" class="text-rose-600">Logout</a>
    </nav>
  </div>

  <script>
    let activeMsCat = 'ALL';

    function toggleFormMenu() {
      const sec = document.getElementById('form-menu-section');
      sec.classList.toggle('hidden');
    }

    function filterMenuStok(cat, btn) {
      activeMsCat = cat;
      document.querySelectorAll('.ms-tab').forEach(el => {
        el.className = 'ms-tab px-3 py-1.5 rounded-xl bg-stone-100 text-stone-700 text-xs font-semibold';
      });
      btn.className = 'ms-tab px-3 py-1.5 rounded-xl bg-amber-900 text-white text-xs font-bold';
      applyMenuStokFilter();
    }

    function applyMenuStokFilter() {
      const q = document.getElementById('search-menu-stok').value.toLowerCase().trim();
      document.querySelectorAll('.ms-row').forEach(row => {
        const matchCat = activeMsCat === 'ALL' || row.dataset.cat === activeMsCat;
        const matchQ   = row.dataset.search.includes(q);
        row.style.display = (matchCat && matchQ) ? '' : 'none';
      });
      document.querySelectorAll('.ms-card').forEach(card => {
        const matchCat = activeMsCat === 'ALL' || card.dataset.cat === activeMsCat;
        const matchQ   = card.dataset.search.includes(q);
        card.style.display = (matchCat && matchQ) ? 'block' : 'none';
      });
    }
  </script>
</body>
</html>