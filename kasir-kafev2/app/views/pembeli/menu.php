<?php
$e = static fn($val): string => htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Menu &amp; Checkout &bull; <?= $e($mejaAktif['nomor_meja']) ?></title>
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
  <div id="mobile-frame" class="relative w-[390px] h-[844px] bg-[#FAF7F2] text-[#1C1917] flex flex-col overflow-hidden shadow-2xl sm:rounded-[32px] border border-stone-200/80">

    <!-- ==================== VIEW 1: KATALOG MENU ==================== -->
    <div id="screen-menu" class="flex-1 flex flex-col h-full overflow-hidden">
      <header class="bg-white/95 backdrop-blur border-b border-stone-200/80 px-4 pt-4 pb-3 sticky top-0 z-20">
        <div class="flex items-center justify-between gap-2">
          <div class="flex items-center gap-2.5 min-w-0">
            <a href="<?= $e(BASE_URL . '/') ?>" class="w-10 h-10 rounded-2xl bg-amber-900 text-amber-50 flex items-center justify-center font-extrabold text-base shrink-0 shadow-sm" title="Ganti Meja">
              KB
            </a>
            <div class="min-w-0">
              <div class="flex items-center gap-1.5">
                <h1 class="text-[15px] font-bold tracking-tight text-stone-900 truncate">Kopi &amp; Ruang Kafe</h1>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-100 text-amber-900 shrink-0">
                  Tamu
                </span>
              </div>
              <p class="text-[11px] text-stone-500 flex items-center gap-1.5 mt-0.5">
                <span class="inline-block w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                <span><?= $e($mejaAktif['nomor_meja']) ?> &bull; <?= $e($mejaAktif['kode_meja']) ?></span>
              </p>
            </div>
          </div>

          <div class="flex items-center gap-1.5 shrink-0">
            <?php if (!empty($pesananSaya)): ?>
              <?php $kodeTerakhir = end($pesananSaya); ?>
              <a href="<?= $e(BASE_URL . '/pesanan/status?kode=' . urlencode($kodeTerakhir)) ?>"
                 class="px-2.5 py-2 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-[11px] font-bold">
                Pesanan
              </a>
            <?php endif; ?>

            <button type="button" onclick="bukaKeranjang()" class="relative inline-flex items-center justify-center w-10 h-10 rounded-xl bg-stone-100 hover:bg-stone-200/70 text-stone-800 transition" aria-label="Keranjang">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
              </svg>
              <span id="badge-cart-top" class="hidden absolute -top-1 -right-1 w-5 h-5 rounded-full bg-amber-700 text-white text-[11px] font-bold items-center justify-center shadow">
                0
              </span>
            </button>
          </div>
        </div>

        <div class="mt-3 relative">
          <svg class="w-4 h-4 text-stone-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z"></path>
          </svg>
          <input id="search-menu" type="text" oninput="filterMenu()" placeholder="Cari kopi, matcha, croissant..." class="w-full pl-9 pr-3 py-2 text-xs bg-stone-100/90 border border-stone-200/70 rounded-xl text-stone-800 placeholder:text-stone-400 focus:outline-none focus:bg-white focus:border-amber-700" />
        </div>

        <div class="mt-2.5 flex items-center gap-2 overflow-x-auto no-scrollbar pb-0.5">
          <a href="<?= $e(BASE_URL . '/menu') ?>"
             class="px-3.5 py-1.5 rounded-full text-xs font-semibold shrink-0 <?= empty($kategoriTerpilih) ? 'bg-amber-900 text-white' : 'bg-white border border-stone-200 text-stone-700' ?>">
            Semua Menu
          </a>
          <?php foreach ($kategori as $kat): ?>
            <?php $aktifKat = (int) $kategoriTerpilih === (int) $kat['id_kategori']; ?>
            <a href="<?= $e(BASE_URL . '/menu?kategori=' . (int) $kat['id_kategori']) ?>"
               class="px-3.5 py-1.5 rounded-full text-xs font-medium shrink-0 <?= $aktifKat ? 'bg-amber-900 text-white font-semibold' : 'bg-white border border-stone-200 text-stone-700' ?>">
              <?= $e($kat['nama_kategori']) ?>
            </a>
          <?php endforeach; ?>
        </div>
      </header>

      <main class="flex-1 overflow-y-auto no-scrollbar px-4 py-3.5 space-y-3 pb-28">
        <?php if (!empty($error)): ?>
          <div class="rounded-2xl bg-rose-50 border border-rose-200 p-3 text-xs text-rose-800 font-medium">
            <?= $e($error) ?>
          </div>
        <?php endif; ?>

        <div class="rounded-2xl bg-amber-50 border border-amber-200/80 px-3.5 py-2.5 flex items-center justify-between gap-2">
          <div class="text-[11px] text-amber-950 leading-snug">
            <span class="font-bold">Pesan instan tanpa akun.</span> Pilih menu, isi nama saat checkout, lalu bayar QRIS.
          </div>
          <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-1 rounded-lg bg-amber-900/10 text-amber-900 shrink-0">
            QRIS Ready
          </span>
        </div>

        <div class="flex items-center justify-between pt-1">
          <h2 class="text-xs font-bold uppercase tracking-wider text-stone-500">Daftar Menu</h2>
          <span class="text-[11px] text-stone-400"><?= count($daftarMenu) ?> menu</span>
        </div>

        <?php if (empty($daftarMenu)): ?>
          <div class="bg-white rounded-2xl p-6 border border-stone-200/75 text-center space-y-1">
            <p class="text-sm font-bold text-stone-800">Belum ada menu tersedia</p>
            <p class="text-xs text-stone-500">Silakan tambahkan menu melalui panel kasir/pemilik terlebih dahulu.</p>
          </div>
        <?php else: ?>
          <div id="menu-list" class="space-y-3">
            <?php foreach ($daftarMenu as $item): ?>
              <?php
                $idMenu      = (int) $item['id_menu'];
                $pakaiStok   = (int) $item['pakai_stok_kuantitas'] === 1;
                $stok        = (int) $item['stok_kuantitas'];
                $batasMin    = (int) $item['batas_minimum_stok'];
                $tersedia    = (int) $item['status_tersedia'] === 1 && (!$pakaiStok || $stok > 0);
                $inisial     = strtoupper(mb_substr((string) $item['nama_menu'], 0, 8));
              ?>
              <div class="menu-card <?= $tersedia ? 'bg-white border-stone-200/75' : 'bg-stone-100/80 border-stone-200/70 opacity-70' ?> rounded-2xl p-3 border flex gap-3 items-center"
                   data-name="<?= $e(mb_strtolower((string) $item['nama_menu'] . ' ' . $item['nama_kategori'])) ?>">
                <div class="w-20 h-20 rounded-xl <?= $tersedia ? 'bg-gradient-to-br from-amber-800 to-amber-950 text-amber-100' : 'bg-stone-300 text-stone-600' ?> flex flex-col items-center justify-center shrink-0 px-1 text-center">
                  <span class="text-[9px] font-semibold uppercase tracking-wider opacity-80 truncate w-full"><?= $e($item['nama_kategori']) ?></span>
                  <span class="text-xs font-extrabold mt-0.5 truncate w-full"><?= $e($inisial) ?></span>
                </div>

                <div class="flex-1 min-w-0">
                  <div class="flex items-start justify-between gap-2">
                    <h3 class="text-sm font-bold <?= $tersedia ? 'text-stone-900' : 'text-stone-600' ?> leading-snug truncate"><?= $e($item['nama_menu']) ?></h3>
                    <?php if (!$tersedia): ?>
                      <span class="text-[10px] font-semibold px-2 py-0.5 rounded-md bg-rose-100 text-rose-700 shrink-0">Tidak Tersedia</span>
                    <?php elseif ($pakaiStok && $stok <= $batasMin): ?>
                      <span class="text-[10px] font-semibold px-2 py-0.5 rounded-md bg-amber-50 text-amber-800 shrink-0">Sisa <?= $stok ?></span>
                    <?php else: ?>
                      <span class="text-[10px] font-semibold px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 shrink-0">Tersedia</span>
                    <?php endif; ?>
                  </div>

                  <p class="text-[11px] <?= $tersedia ? 'text-stone-500' : 'text-stone-400' ?> line-clamp-1 mt-0.5">
                    <?= $e($item['deskripsi'] ?: $item['nama_kategori']) ?>
                  </p>

                  <div class="mt-2.5 flex items-center justify-between">
                    <span class="text-sm font-extrabold <?= $tersedia ? 'text-stone-900' : 'text-stone-500' ?>">
                      Rp <?= number_format((float) $item['harga'], 0, ',', '.') ?>
                    </span>

                    <?php if (!$tersedia): ?>
                      <button type="button" disabled class="px-3 py-1.5 rounded-xl bg-stone-200 text-stone-400 text-xs font-semibold cursor-not-allowed">
                        Habis
                      </button>
                    <?php else: ?>
                      <div id="ctrl-menu-<?= $idMenu ?>"
                           data-id="<?= $idMenu ?>"
                           data-nama="<?= $e($item['nama_menu']) ?>"
                           data-harga="<?= (float) $item['harga'] ?>"
                           data-pakai-stok="<?= $pakaiStok ? 1 : 0 ?>"
                           data-stok="<?= $stok ?>">
                        <button type="button" onclick="tambahItem(<?= $idMenu ?>)" class="px-3 py-1.5 rounded-xl bg-stone-900 hover:bg-amber-900 text-white text-xs font-semibold transition">
                          + Tambah
                        </button>
                      </div>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </main>

      <!-- Sticky Bottom Bar Keranjang -->
      <div id="bottom-cart-bar" class="hidden absolute bottom-0 inset-x-0 bg-white/95 backdrop-blur border-t border-stone-200/90 px-4 py-3 z-20">
        <button type="button" onclick="bukaKeranjang()" class="w-full rounded-2xl bg-amber-900 hover:bg-amber-950 text-white px-4 py-3 flex items-center justify-between shadow-lg shadow-amber-950/15 transition">
          <div class="flex items-center gap-2.5">
            <span id="bar-cart-qty" class="w-7 h-7 rounded-xl bg-white/15 text-xs font-extrabold flex items-center justify-center">0</span>
            <div class="text-left">
              <div class="text-xs font-bold leading-tight">Lihat Keranjang</div>
              <div class="text-[10px] text-amber-200"><?= $e($mejaAktif['nomor_meja']) ?> &bull; Siap checkout</div>
            </div>
          </div>
          <div id="bar-cart-total" class="text-sm font-extrabold">Rp 0 &rarr;</div>
        </button>
      </div>
    </div>

    <!-- ==================== VIEW 2: KERANJANG & CHECKOUT ==================== -->
    <div id="screen-checkout" class="hidden flex-1 flex-col h-full overflow-hidden">
      <header class="bg-white/95 backdrop-blur border-b border-stone-200/80 px-4 pt-4 pb-3.5 sticky top-0 z-20">
        <div class="flex items-center justify-between">
          <button type="button" onclick="tutupKeranjang()" class="inline-flex items-center gap-1.5 text-xs font-semibold text-stone-700 hover:text-amber-900 bg-stone-100 px-3 py-2 rounded-xl transition">
            <span>&larr;</span>
            <span>Menu</span>
          </button>
          <div class="text-center">
            <h2 class="text-sm font-bold text-stone-900">Keranjang &amp; Checkout</h2>
            <p class="text-[11px] text-stone-500"><?= $e($mejaAktif['nomor_meja']) ?> &bull; Pemesanan Tamu</p>
          </div>
          <button type="button" onclick="kosongkanKeranjang()" class="text-[11px] font-semibold text-rose-600 hover:text-rose-700 px-2 py-1">
            Kosongkan
          </button>
        </div>
      </header>

      <main class="flex-1 overflow-y-auto no-scrollbar px-4 py-4 space-y-4 pb-32">
        <section class="bg-white rounded-2xl p-3.5 border border-stone-200/75 space-y-3">
          <div class="flex items-center justify-between">
            <h3 class="text-xs font-bold uppercase tracking-wider text-stone-500">Item Pesanan (<span id="checkout-item-count">0</span>)</h3>
            <span class="text-[11px] text-stone-400">Harga terkunci saat pesan</span>
          </div>
          <div id="checkout-items-container" class="space-y-3"></div>
        </section>

        <section class="bg-white rounded-2xl p-3.5 border border-stone-200/75 space-y-2.5">
          <div class="flex items-center justify-between">
            <label for="nama-pemesan" class="text-xs font-bold uppercase tracking-wider text-stone-700">
              Nama Pemesan <span class="text-rose-600">*</span>
            </label>
            <span class="text-[10px] font-semibold px-2 py-0.5 rounded-md bg-amber-100 text-amber-900">Wajib diisi</span>
          </div>
          <input
            id="nama-pemesan"
            type="text"
            maxlength="100"
            placeholder="Contoh: Riza / Kak Gil"
            class="w-full px-3.5 py-2.5 text-sm font-medium bg-[#FAF7F2] border border-stone-300 rounded-xl text-stone-900 placeholder:text-stone-400 focus:outline-none focus:bg-white focus:border-amber-800"
          />
          <p class="text-[11px] text-stone-500 leading-relaxed">
            Dipakai kasir untuk mengenali pesanan tamu di <span class="font-semibold text-stone-700"><?= $e($mejaAktif['nomor_meja']) ?></span> tanpa perlu buat akun.
          </p>
        </section>

        <section class="bg-white rounded-2xl p-3.5 border border-stone-200/75 space-y-2.5">
          <h3 class="text-xs font-bold uppercase tracking-wider text-stone-500">Ringkasan Tagihan</h3>
          <div class="flex items-center justify-between text-xs text-stone-600">
            <span>Meja Tujuan</span>
            <span class="font-semibold text-stone-900"><?= $e($mejaAktif['nomor_meja']) ?></span>
          </div>
          <div class="flex items-center justify-between text-xs text-stone-600">
            <span>Subtotal (<span id="summary-qty">0</span> item)</span>
            <span id="summary-subtotal" class="font-semibold text-stone-900">Rp 0</span>
          </div>
          <div class="flex items-center justify-between text-xs text-stone-600">
            <span>Metode Pembayaran</span>
            <span class="font-bold text-amber-900">QRIS</span>
          </div>
          <div class="pt-2.5 border-t border-stone-100 flex items-center justify-between">
            <span class="text-sm font-bold text-stone-900">Total Bayar</span>
            <span id="summary-total" class="text-base font-extrabold text-amber-950">Rp 0</span>
          </div>
        </section>
      </main>

      <div class="absolute bottom-0 inset-x-0 bg-white/95 backdrop-blur border-t border-stone-200/90 px-4 py-3 z-20">
        <button id="btn-submit-checkout" type="button" onclick="kirimCheckout()" class="w-full rounded-2xl bg-amber-900 hover:bg-amber-950 text-white py-3.5 px-4 text-sm font-bold shadow-lg shadow-amber-950/15 flex items-center justify-center gap-2 transition">
          <span>Lanjut ke Pembayaran QRIS</span>
          <span id="btn-checkout-total">&bull; Rp 0</span>
        </button>
      </div>
    </div>

  </div>

  <script>
    const BASE_URL = <?= json_encode(BASE_URL) ?>;
    const STORAGE_KEY = 'kasir_kafe_cart_<?= (int) $mejaAktif['id_meja'] ?>';
    let cart = JSON.parse(localStorage.getItem(STORAGE_KEY) || '{}');

    function formatRupiah(angka) {
      return 'Rp ' + Number(angka).toLocaleString('id-ID');
    }

    function simpanCart() {
      localStorage.setItem(STORAGE_KEY, JSON.stringify(cart));
      renderSemua();
    }

    async function tambahItem(idMenu) {
      const el = document.getElementById('ctrl-menu-' + idMenu);
      if (!el) return;

      const nama = el.dataset.nama;
      const harga = parseFloat(el.dataset.harga);
      const qtyBaru = (cart[idMenu]?.jumlah || 0) + 1;

      try {
        const res = await fetch(BASE_URL + '/api/menu/cek-stok', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ id_menu: idMenu, qty: qtyBaru })
        });
        const json = await res.json();
        if (!json.success) {
          alert(json.message || 'Stok menu tidak mencukupi.');
          return;
        }
        cart[idMenu] = { id_menu: idMenu, nama, harga, jumlah: qtyBaru };
        simpanCart();
      } catch (e) {
        alert('Gagal memeriksa ketersediaan stok.');
      }
    }

    function kurangiItem(idMenu) {
      if (!cart[idMenu]) return;
      if (cart[idMenu].jumlah <= 1) {
        delete cart[idMenu];
      } else {
        cart[idMenu].jumlah -= 1;
      }
      simpanCart();
    }

    function hapusItem(idMenu) {
      delete cart[idMenu];
      simpanCart();
    }

    function kosongkanKeranjang() {
      cart = {};
      simpanCart();
      tutupKeranjang();
    }

    function bukaKeranjang() {
      if (Object.keys(cart).length === 0) {
        alert('Keranjang masih kosong. Silakan pilih menu terlebih dahulu.');
        return;
      }
      document.getElementById('screen-menu').classList.add('hidden');
      document.getElementById('screen-checkout').classList.remove('hidden');
      document.getElementById('screen-checkout').classList.add('flex');
    }

    function tutupKeranjang() {
      document.getElementById('screen-checkout').classList.add('hidden');
      document.getElementById('screen-checkout').classList.remove('flex');
      document.getElementById('screen-menu').classList.remove('hidden');
    }

    function filterMenu() {
      const q = document.getElementById('search-menu').value.toLowerCase().trim();
      document.querySelectorAll('.menu-card').forEach(card => {
        const cocok = card.dataset.name.includes(q);
        card.style.display = cocok ? 'flex' : 'none';
      });
    }

    function renderSemua() {
      let totalQty = 0;
      let totalHarga = 0;

      document.querySelectorAll('[id^="ctrl-menu-"]').forEach(el => {
        const idMenu = parseInt(el.dataset.id, 10);
        const item = cart[idMenu];
        if (item && item.jumlah > 0) {
          el.innerHTML = `
            <div class="inline-flex items-center gap-2 bg-amber-900 text-white rounded-xl px-2 py-1 text-xs font-bold">
              <button type="button" onclick="kurangiItem(${idMenu})" class="w-5 h-5 rounded-lg bg-white/15 flex items-center justify-center">&minus;</button>
              <span>${item.jumlah}</span>
              <button type="button" onclick="tambahItem(${idMenu})" class="w-5 h-5 rounded-lg bg-white/15 flex items-center justify-center">+</button>
            </div>
          `;
        } else {
          el.innerHTML = `
            <button type="button" onclick="tambahItem(${idMenu})" class="px-3 py-1.5 rounded-xl bg-stone-900 hover:bg-amber-900 text-white text-xs font-semibold transition">
              + Tambah
            </button>
          `;
        }
      });

      const container = document.getElementById('checkout-items-container');
      container.innerHTML = '';

      Object.values(cart).forEach(item => {
        const sub = item.harga * item.jumlah;
        totalQty += item.jumlah;
        totalHarga += sub;

        container.innerHTML += `
          <div class="flex items-center justify-between gap-3 pb-3 border-b border-stone-100 last:border-b-0 last:pb-0">
            <div class="min-w-0 flex-1">
              <h4 class="text-sm font-bold text-stone-900 truncate">${item.nama}</h4>
              <p class="text-[11px] text-stone-500 mt-0.5">@ ${formatRupiah(item.harga)} &bull; Subtotal <span class="font-semibold text-stone-800">${formatRupiah(sub)}</span></p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
              <div class="inline-flex items-center gap-1.5 bg-stone-100 border border-stone-200 rounded-xl px-2 py-1 text-xs font-bold text-stone-800">
                <button type="button" onclick="kurangiItem(${item.id_menu})" class="w-5 h-5 rounded-lg bg-white flex items-center justify-center">&minus;</button>
                <span>${item.jumlah}</span>
                <button type="button" onclick="tambahItem(${item.id_menu})" class="w-5 h-5 rounded-lg bg-white flex items-center justify-center">+</button>
              </div>
              <button type="button" onclick="hapusItem(${item.id_menu})" class="p-1.5 rounded-lg text-stone-400 hover:text-rose-600 hover:bg-rose-50 transition" aria-label="Hapus item">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
              </button>
            </div>
          </div>
        `;
      });

      const badgeTop = document.getElementById('badge-cart-top');
      const bottomBar = document.getElementById('bottom-cart-bar');

      if (totalQty > 0) {
        badgeTop.textContent = totalQty;
        badgeTop.classList.remove('hidden');
        badgeTop.classList.add('flex');
        bottomBar.classList.remove('hidden');
      } else {
        badgeTop.classList.add('hidden');
        badgeTop.classList.remove('flex');
        bottomBar.classList.add('hidden');
      }

      document.getElementById('bar-cart-qty').textContent = totalQty;
      document.getElementById('bar-cart-total').innerHTML = formatRupiah(totalHarga) + ' &rarr;';
      document.getElementById('checkout-item-count').textContent = totalQty;
      document.getElementById('summary-qty').textContent = totalQty;
      document.getElementById('summary-subtotal').textContent = formatRupiah(totalHarga);
      document.getElementById('summary-total').textContent = formatRupiah(totalHarga);
      document.getElementById('btn-checkout-total').innerHTML = '&bull; ' + formatRupiah(totalHarga);
    }

    async function kirimCheckout() {
      const namaPemesan = document.getElementById('nama-pemesan').value.trim();
      const items = Object.values(cart).map(i => ({ id_menu: i.id_menu, jumlah: i.jumlah }));

      if (namaPemesan.length > 100) {
        alert('Nama pemesan maksimal 100 karakter.');
        document.getElementById('nama-pemesan').focus();
        return;
      }
      if (items.length === 0) {
        alert('Keranjang pesanan masih kosong.');
        return;
      }

      const btn = document.getElementById('btn-submit-checkout');
      btn.disabled = true;
      btn.classList.add('opacity-60');

      try {
        const res = await fetch(BASE_URL + '/checkout', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ nama_pemesan: namaPemesan, items })
        });
        const json = await res.json();

        if (!json.success) {
          alert(json.message || 'Gagal memproses checkout.');
          btn.disabled = false;
          btn.classList.remove('opacity-60');
          return;
        }

        localStorage.removeItem(STORAGE_KEY);
        window.location.href = json.redirect_url;
      } catch (e) {
        alert('Terjadi gangguan jaringan saat mengirim pesanan.');
        btn.disabled = false;
        btn.classList.remove('opacity-60');
      }
    }

    renderSemua();
  </script>
</body>
</html>