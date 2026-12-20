<?php
$e = static fn($val): string => htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
$showForm = $kasirEdit !== null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Kelola Akun Kasir &bull; Panel Pemilik</title>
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
          <div class="text-[11px] text-stone-400">Manajemen Akun Kasir</div>
        </div>
      </div>

      <nav class="hidden lg:flex flex-col gap-1.5 mt-4">
        <a href="<?= $e(BASE_URL . '/pemilik/dashboard') ?>" class="px-3.5 py-2.5 rounded-xl text-stone-300 hover:bg-stone-900 text-xs font-medium">Dashboard</a>
        <a href="<?= $e(BASE_URL . '/kasir/pesanan') ?>" class="px-3.5 py-2.5 rounded-xl text-stone-300 hover:bg-stone-900 text-xs font-medium">Pesanan Masuk</a>
        <a href="<?= $e(BASE_URL . '/pemilik/laporan') ?>" class="px-3.5 py-2.5 rounded-xl text-stone-300 hover:bg-stone-900 text-xs font-medium">Laporan &amp; Ekspor</a>
        <a href="<?= $e(BASE_URL . '/riwayat-transaksi') ?>" class="px-3.5 py-2.5 rounded-xl text-stone-300 hover:bg-stone-900 text-xs font-medium">Riwayat Transaksi</a>
        <a href="<?= $e(BASE_URL . '/menu-stok') ?>" class="px-3.5 py-2.5 rounded-xl text-stone-300 hover:bg-stone-900 text-xs font-medium">Menu &amp; Stok</a>
        <a href="<?= $e(BASE_URL . '/pemilik/akun-kasir') ?>" class="px-3.5 py-2.5 rounded-xl bg-amber-900/70 text-amber-100 text-xs font-bold">Kelola Akun Kasir</a>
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
        <h1 class="text-lg sm:text-xl font-extrabold text-stone-950">Kelola Akun Kasir</h1>
        <p class="text-xs text-stone-500">Buat, ubah, atau aktifkan/nonaktifkan akun petugas kasir (tanpa pendaftaran publik).</p>
      </div>
      <button type="button" onclick="toggleFormKasir()" class="px-4 py-2.5 rounded-xl bg-amber-900 hover:bg-amber-950 text-white text-xs font-bold shrink-0">
        <?= $showForm ? 'Tutup Form Edit' : '+ Tambah Akun Kasir' ?>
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

      <!-- Form Tambah / Edit Akun Kasir -->
      <section id="form-kasir-section" class="<?= $showForm ? '' : 'hidden' ?> bg-white rounded-2xl p-4 sm:p-5 border border-amber-300/80 space-y-4">
        <div class="flex items-center justify-between border-b border-stone-100 pb-3">
          <h2 class="text-sm font-extrabold text-stone-950">
            <?= $kasirEdit ? 'Edit Akun Kasir: ' . $e($kasirEdit['username']) : 'Tambah Akun Kasir Baru' ?>
          </h2>
          <?php if ($kasirEdit): ?>
            <a href="<?= $e(BASE_URL . '/pemilik/akun-kasir') ?>" class="text-xs font-bold text-stone-500 hover:text-stone-800">Batal Edit</a>
          <?php endif; ?>
        </div>

        <form action="<?= $e(BASE_URL . '/pemilik/akun-kasir/simpan') ?>" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 items-end">
          <?php if ($kasirEdit): ?>
            <input type="hidden" name="id_akun" value="<?= (int) $kasirEdit['id_akun'] ?>" />
          <?php endif; ?>

          <div>
            <label class="block text-[11px] font-bold text-stone-700 mb-1">Username *</label>
            <input type="text" name="username" required placeholder="kasir_pagi"
                   value="<?= $e($kasirEdit['username'] ?? '') ?>"
                   class="w-full px-3 py-2 text-xs bg-[#FAF7F2] border border-stone-300 rounded-xl" />
          </div>

          <div>
            <label class="block text-[11px] font-bold text-stone-700 mb-1">Email *</label>
            <input type="email" name="email" required placeholder="kasir.pagi@kafe.id"
                   value="<?= $e($kasirEdit['email'] ?? '') ?>"
                   class="w-full px-3 py-2 text-xs bg-[#FAF7F2] border border-stone-300 rounded-xl" />
          </div>

          <div>
            <label class="block text-[11px] font-bold text-stone-700 mb-1">
              Password <?= $kasirEdit ? '(Kosongkan jika tetap)' : '* (Min. 6 karakter)' ?>
            </label>
            <input type="password" name="password" <?= $kasirEdit ? '' : 'required minlength="6"' ?>
                   placeholder="&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;"
                   class="w-full px-3 py-2 text-xs bg-[#FAF7F2] border border-stone-300 rounded-xl" />
          </div>

          <div class="flex items-center gap-2">
            <select name="status_aktif" class="flex-1 px-3 py-2 text-xs bg-[#FAF7F2] border border-stone-300 rounded-xl">
              <option value="1" <?= (!$kasirEdit || (int) $kasirEdit['status_aktif'] === 1) ? 'selected' : '' ?>>Aktif</option>
              <option value="0" <?= ($kasirEdit && (int) $kasirEdit['status_aktif'] === 0) ? 'selected' : '' ?>>Nonaktif</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-amber-900 hover:bg-amber-950 text-white text-xs font-bold transition">
              Simpan
            </button>
          </div>
        </form>
      </section>

      <!-- Tabel Desktop -->
      <div class="hidden md:block bg-white rounded-2xl border border-stone-200/80 overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
          <thead>
            <tr class="bg-stone-50 border-b border-stone-200 text-[11px] font-bold uppercase tracking-wider text-stone-500">
              <th class="py-3 px-4">Username</th>
              <th class="py-3 px-4">Email</th>
              <th class="py-3 px-4">Peran</th>
              <th class="py-3 px-4">Status</th>
              <th class="py-3 px-4 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-stone-100">
            <?php if (empty($daftarKasir)): ?>
              <tr>
                <td colspan="5" class="py-6 px-4 text-center text-stone-500">Belum ada akun kasir terdaftar.</td>
              </tr>
            <?php else: ?>
              <?php foreach ($daftarKasir as $k): ?>
                <?php $aktif = (int) $k['status_aktif'] === 1; ?>
                <tr>
                  <td class="py-3.5 px-4 font-bold text-stone-900"><?= $e($k['username']) ?></td>
                  <td class="py-3.5 px-4 text-stone-600"><?= $e($k['email']) ?></td>
                  <td class="py-3.5 px-4"><span class="px-2.5 py-0.5 rounded-md bg-stone-100 font-semibold"><?= $e($k['role']) ?></span></td>
                  <td class="py-3.5 px-4">
                    <?php if ($aktif): ?>
                      <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800">Aktif</span>
                    <?php else: ?>
                      <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-stone-200 text-stone-600">Nonaktif</span>
                    <?php endif; ?>
                  </td>
                  <td class="py-3.5 px-4 text-right space-x-2">
                    <a href="<?= $e(BASE_URL . '/pemilik/akun-kasir?edit=' . (int) $k['id_akun']) ?>"
                       class="inline-block px-3 py-1.5 rounded-lg bg-stone-100 hover:bg-stone-200 font-bold">
                      Edit
                    </a>
                    <form action="<?= $e(BASE_URL . '/pemilik/akun-kasir/status') ?>" method="POST" class="inline">
                      <input type="hidden" name="id_akun" value="<?= (int) $k['id_akun'] ?>" />
                      <input type="hidden" name="status_aktif" value="<?= $aktif ? 0 : 1 ?>" />
                      <?php if ($aktif): ?>
                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold">
                          Nonaktifkan
                        </button>
                      <?php else: ?>
                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-800 font-bold">
                          Aktifkan
                        </button>
                      <?php endif; ?>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <!-- Cards Mobile -->
      <div class="md:hidden space-y-3">
        <?php foreach ($daftarKasir as $k): ?>
          <?php $aktif = (int) $k['status_aktif'] === 1; ?>
          <div class="bg-white rounded-2xl p-3.5 border border-stone-200/80 space-y-2">
            <div class="flex items-center justify-between">
              <span class="text-sm font-bold"><?= $e($k['username']) ?></span>
              <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold <?= $aktif ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-200 text-stone-600' ?>">
                <?= $aktif ? 'Aktif' : 'Nonaktif' ?>
              </span>
            </div>
            <div class="text-xs text-stone-500"><?= $e($k['email']) ?></div>
            <div class="flex items-center justify-end gap-2 pt-1">
              <a href="<?= $e(BASE_URL . '/pemilik/akun-kasir?edit=' . (int) $k['id_akun']) ?>"
                 class="px-3 py-1.5 rounded-xl bg-stone-100 text-xs font-bold">
                Edit
              </a>
              <form action="<?= $e(BASE_URL . '/pemilik/akun-kasir/status') ?>" method="POST" class="inline">
                <input type="hidden" name="id_akun" value="<?= (int) $k['id_akun'] ?>" />
                <input type="hidden" name="status_aktif" value="<?= $aktif ? 0 : 1 ?>" />
                <button type="submit" class="px-3 py-1.5 rounded-xl <?= $aktif ? 'bg-rose-50 text-rose-700' : 'bg-emerald-50 text-emerald-800' ?> text-xs font-bold">
                  <?= $aktif ? 'Nonaktifkan' : 'Aktifkan' ?>
                </button>
              </form>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </main>

    <!-- Bottom Nav Mobile/Tablet -->
    <nav class="lg:hidden fixed bottom-0 inset-x-0 bg-white border-t border-stone-200 px-3 py-2.5 flex items-center justify-around text-[11px] font-bold z-20">
      <a href="<?= $e(BASE_URL . '/pemilik/dashboard') ?>" class="text-stone-500">Dashboard</a>
      <a href="<?= $e(BASE_URL . '/pemilik/laporan') ?>" class="text-stone-500">Laporan</a>
      <a href="<?= $e(BASE_URL . '/menu-stok') ?>" class="text-stone-500">Menu</a>
      <a href="<?= $e(BASE_URL . '/pemilik/akun-kasir') ?>" class="text-amber-900">Kasir</a>
      <a href="<?= $e(BASE_URL . '/logout') ?>" class="text-rose-600">Logout</a>
    </nav>
  </div>

  <script>
    function toggleFormKasir() {
      document.getElementById('form-kasir-section').classList.toggle('hidden');
    }
  </script>
</body>
</html>