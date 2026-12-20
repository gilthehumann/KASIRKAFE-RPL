<?php
$e = static fn($val): string => htmlspecialchars((string)$val, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login Internal &bull; Kopi &amp; Ruang Kafe</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background-color: #f5f3ef;
      margin: 0;
      padding: 0;
    }
  </style>
</head>
<body class="min-h-screen bg-[#F5F3EF] text-stone-900 flex flex-col justify-between">
  <header class="w-full px-4 sm:px-8 py-4 flex items-center justify-between border-b border-stone-200/70 bg-white/80 backdrop-blur">
    <a href="<?= $e(BASE_URL . '/') ?>" class="flex items-center gap-2.5">
      <div class="w-9 h-9 rounded-xl bg-amber-900 text-amber-50 flex items-center justify-center font-extrabold text-sm">
        KB
      </div>
      <div>
        <div class="text-sm font-bold text-stone-900 leading-tight">Kopi &amp; Ruang Kafe</div>
        <div class="text-[11px] text-stone-500">Portal Internal Operasional &amp; Manajemen</div>
      </div>
    </a>
    <div class="flex items-center gap-2">
      <a href="<?= $e(BASE_URL . '/') ?>" class="text-[11px] font-semibold px-3 py-1.5 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-700 transition">
        &larr; Halaman Meja QR
      </a>
      <span class="hidden sm:inline-block text-[11px] font-semibold px-2.5 py-1 rounded-full bg-amber-100 text-amber-900">
        RBAC Protected
      </span>
    </div>
  </header>

  <main class="flex-1 flex items-center justify-center px-4 py-8">
    <div class="w-full max-w-md bg-white rounded-3xl border border-stone-200/80 shadow-xl p-6 sm:p-8 space-y-6">
      <div class="space-y-1.5">
        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-900">
          Kasir &amp; Pemilik
        </span>
        <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-stone-950">Masuk ke Panel Internal</h1>
        <p class="text-xs sm:text-sm text-stone-500">
          Gunakan akun internal resmi. Sistem mengarahkan otomatis ke panel sesuai hak akses peran.
        </p>
      </div>

      <?php if (!empty($error)): ?>
        <div class="rounded-2xl bg-rose-50 border border-rose-200 p-3.5 text-xs text-rose-800 font-medium">
          <?= $e($error) ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($success)): ?>
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-3.5 text-xs text-emerald-800 font-medium">
          <?= $e($success) ?>
        </div>
      <?php endif; ?>

      <form action="<?= $e(BASE_URL . '/login') ?>" method="POST" class="space-y-4">
        <div>
          <label for="identifier" class="block text-xs font-bold text-stone-700 mb-1.5">Username atau Email</label>
          <input
            id="identifier"
            name="identifier"
            type="text"
            required
            autocomplete="username"
            placeholder="pemilik atau kasir01@kafe.id"
            class="w-full px-3.5 py-2.5 text-sm bg-[#FAF7F2] border border-stone-300 rounded-xl text-stone-900 placeholder:text-stone-400 focus:outline-none focus:bg-white focus:border-amber-900"
          />
        </div>

        <div>
          <div class="flex items-center justify-between mb-1.5">
            <label for="password" class="block text-xs font-bold text-stone-700">Password</label>
            <span class="text-[11px] text-stone-400">Sesi idle 15 menit</span>
          </div>
          <input
            id="password"
            name="password"
            type="password"
            required
            autocomplete="current-password"
            placeholder="&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;"
            class="w-full px-3.5 py-2.5 text-sm bg-[#FAF7F2] border border-stone-300 rounded-xl text-stone-900 placeholder:text-stone-400 focus:outline-none focus:bg-white focus:border-amber-900"
          />
        </div>

        <button type="submit" class="w-full py-3 px-4 rounded-xl bg-amber-900 hover:bg-amber-950 text-white text-sm font-bold shadow-md shadow-amber-950/15 transition">
          Masuk ke Sistem
        </button>
      </form>

      <div class="pt-4 border-t border-stone-100 flex items-center justify-between text-[11px] text-stone-500">
        <span>Akses responsif: Desktop, Tablet &amp; HP</span>
        <span class="font-semibold text-stone-700">Tanpa pendaftaran publik</span>
      </div>
    </div>
  </main>

  <footer class="py-3 px-4 text-center text-[11px] text-stone-400">
    Sistem Kasir Berbasis Web pada Kafe &bull; QR Code &amp; QRIS
  </footer>
</body>
</html>