<?php
require_once __DIR__ . '/config/akses.php';
cek_login(); //harus udah login, ga gitu diarahkan ke login.php
require_once __DIR__ . '/class/Menu.php';

$menuModel = new Menu();
$userId    = (int) current_user_id();
$cartItems = $menuModel->getCartItems($userId);

$totalItems = 0;
$subtotal   = 0;

foreach ($cartItems as $it) { //ambil isi cart dari session user
  $totalItems += (int) $it['qty'];
  $subtotal   += ((int) $it['harga_satuan']) * ((int) $it['qty']);
}

$pageTitle = 'Keranjang Belanja — Dapur Bahagia';
?>
<!doctype html>
<html lang="id">

<head>
  <?php require __DIR__ . '/includes/styles.php'; ?>
</head>

<body class="sandstone-bg text-[#231F1D] font-normal min-h-screen flex flex-col">
  <?php
  $activeNav = 'cart';
  require __DIR__ . '/includes/header.php';
  ?>

  <main class="flex-1 max-w-[1440px] w-full mx-auto px-4 sm:px-6 lg:px-14 py-6 sm:py-10 flex flex-col gap-5 sm:gap-6">
    <div>
      <nav aria-label="Breadcrumb keranjang" class="inline-flex items-center gap-2.5 px-4 py-2 rounded-xl bg-nori-surface border border-nori-border text-xs">
        <a href="menu.php" class="font-normal text-nori-muted hover:text-white transition-colors">Katalog Menu</a>
        <span class="text-[#6E8B78]" aria-hidden="true">/</span>
        <span class="font-semibold text-white" aria-current="page">Keranjang</span>
      </nav>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-4">
      <h1 class="font-semibold text-2xl sm:text-3xl text-nori-surface">
        Keranjang Belanja
      </h1>
      <a
        href="menu.php"
        class="inline-flex items-center gap-2 px-4 sm:px-5 py-2 sm:py-2.5 rounded-full bg-nori-surface text-white border border-nori-border hover:bg-nori-hover transition-colors font-semibold text-xs whitespace-nowrap shrink-0">
        <?= icon_svg('add', 'text-base') ?>
        <span>Tambah Menu Lain</span>
      </a>
    </div>

    <div id="cart-content-area">
      <?php if (empty($cartItems)): ?>
        <section class="bg-nori-surface border border-nori-border rounded-2xl p-7 sm:p-12 text-center flex flex-col items-center gap-4 text-white">
          <span class="w-16 h-16 rounded-2xl bg-nori-dark border border-nori-border inline-flex items-center justify-center text-amber-accent">
            <?= icon_svg('shopping_cart', 'text-3xl') ?>
          </span>
          <div class="flex flex-col gap-1.5 max-w-md">
            <h2 class="font-semibold text-lg sm:text-xl text-white">Keranjang Belanja Anda Masih Kosong</h2>
            <p class="font-normal text-sm text-nori-muted">
              Pilih dimsum mentai pilihan Anda dari katalog untuk mulai memesan.
            </p>
          </div>
          <a
            href="menu.php"
            class="mt-2 inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-full bg-terracotta text-white hover:bg-terracotta-hover transition-colors font-semibold text-sm">
            <span>Jelajahi Katalog Menu</span>
            <?= icon_svg('arrow_forward', 'text-lg') ?>
          </a>
        </section>
      <?php else: ?>
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-7 items-start">
          <section class="lg:col-span-8 flex flex-col gap-4" id="cart-items-list">
            <?php foreach ($cartItems as $item): ?>
              <article class="bg-nori-surface border border-nori-border rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-white">
                <div class="flex items-center gap-3.5 sm:gap-4 min-w-0">
                  <img
                    src="<?= e($item['foto']) ?>"
                    alt="<?= e($item['menu_nama']) ?>"
                    class="w-20 h-20 sm:w-24 sm:h-24 rounded-xl object-cover border border-nori-border shrink-0 " />
                  <div class="min-w-0 flex-1">
                    <h2 class="font-semibold text-base text-white"><?= e($item['menu_nama']) ?></h2>
                    <p class="font-normal text-xs text-nori-muted">
                      Varian: <?= e($item['varian_nama']) ?><?= $item['varian_deskripsi'] !== '' ? ' • ' . e($item['varian_deskripsi']) : '' ?>
                    </p>
                    <p class="font-semibold text-xs text-amber-accent mt-1">
                      <?= e(format_rupiah($item['harga_satuan'])) ?> / porsi
                    </p>
                  </div>
                </div>
                <div class="flex flex-wrap items-center justify-between sm:justify-end gap-3 sm:gap-5 pt-2 sm:pt-0 border-t border-nori-border/60 sm:border-t-0">
                  <div class="inline-flex items-center rounded-full bg-nori-dark border border-nori-border p-1">
                    <button
                      type="button"
                      data-id="<?= (int) $item['id'] ?>"
                      data-delta="-1"
                      <?= ((int) $item['qty'] <= 1) ? 'disabled' : '' ?>
                      class="btn-cart-qty w-8 h-8 rounded-full inline-flex items-center justify-center text-white hover:bg-nori-hover disabled:opacity-40 transition-colors cursor-pointer"
                      aria-label="Kurangi jumlah <?= e($item['menu_nama']) ?>">
                      <?= icon_svg('remove', 'text-base') ?>
                    </button>
                    <span class="w-8 text-center font-semibold text-xs"><?= (int) $item['qty'] ?></span>
                    <button
                      type="button"
                      data-id="<?= (int) $item['id'] ?>"
                      data-delta="1"
                      class="btn-cart-qty w-8 h-8 rounded-full inline-flex items-center justify-center text-white hover:bg-nori-hover transition-colors cursor-pointer"
                      aria-label="Tambah jumlah <?= e($item['menu_nama']) ?>">
                      <?= icon_svg('add', 'text-base') ?>
                    </button>
                  </div>
                  <p class="font-semibold text-base text-white min-w-20 sm:min-w-24 text-right ml-auto sm:ml-0">
                    <?= e(format_rupiah($item['harga_satuan'] * $item['qty'])) ?>
                  </p>
                  <button
                    type="button"
                    data-id="<?= (int) $item['id'] ?>"
                    data-nama="<?= e($item['menu_nama']) ?>"
                    class="btn-cart-remove text-nori-muted hover:text-terracotta transition-colors cursor-pointer"
                    aria-label="Hapus <?= e($item['menu_nama']) ?>">
                    <?= icon_svg('delete', 'text-xl') ?>
                  </button>
                </div>
              </article>
            <?php endforeach; ?>
          </section>

          <aside class="lg:col-span-4 bg-nori-surface border border-nori-border rounded-2xl p-5 sm:p-7 flex flex-col gap-5 sm:gap-6 text-white">
            <h2 class="font-semibold text-lg sm:text-xl text-white">Ringkasan Belanja</h2>
            <div class="flex flex-col gap-3 border-b border-nori-border pb-5">
              <div class="flex items-center justify-between">
                <span class="font-normal text-sm text-nori-muted">Total Item</span>
                <span id="summary-total-items" class="font-semibold text-sm text-white"><?= (int) $totalItems ?> porsi</span>
              </div>
              <div class="flex items-center justify-between">
                <span class="font-normal text-sm text-nori-muted">Subtotal</span>
                <span id="summary-subtotal" class="font-semibold text-xl sm:text-2xl text-amber-accent"><?= e(format_rupiah($subtotal)) ?></span>
              </div>
            </div>

            <div class="rounded-xl bg-nori-dark border border-nori-border px-4 py-3 flex items-start gap-2.5">
              <?= icon_svg('local_shipping', 'text-lg text-amber-accent mt-0.5') ?>
              <p class="font-normal text-xs text-nori-muted">
                Pengiriman langsung melayani area <span class="text-white font-semibold">Sidoarjo</span>. Alamat di luar Sidoarjo akan diarahkan ke <span class="text-white font-semibold">GoFood</span>.
              </p>
            </div>

            <div id="summary-checkout-action">
              <a
                href="checkout.php"
                class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full bg-terracotta text-white hover:bg-terracotta-hover transition-colors">
                <span class="font-semibold text-sm">Lanjut ke Checkout</span>
                <?= icon_svg('arrow_forward', 'text-base') ?>
              </a>
            </div>
          </aside>
        </div>
      <?php endif; ?>
    </div>
  </main>

  <!-- Dialog Konfirmasi Hapus Item Keranjang -->
  <div
    id="confirm-remove-cart-modal"
    class="fixed inset-0 z-50 bg-nori-backdrop/80 hidden items-center justify-center p-4 modal-backdrop-close"
    role="dialog"
    aria-modal="true">
    <div class="bg-nori-surface rounded-2xl p-5 sm:p-7 max-w-sm w-full max-h-[90vh] overflow-y-auto text-white flex flex-col gap-5 border border-nori-border">
      <div class="flex items-center gap-3">
        <span class="w-10 h-10 rounded-full bg-red-500/15 text-red-400 inline-flex items-center justify-center shrink-0">
          <?= icon_svg('delete', 'text-xl') ?>
        </span>
        <div>
          <h2 class="font-semibold text-lg text-white">Hapus dari Keranjang?</h2>
          <p id="confirm-remove-cart-text" class="text-xs text-nori-muted mt-0.5"></p>
        </div>
      </div>
      <div class="flex items-center justify-end gap-2.5">
        <button type="button" data-close-modal="confirm-remove-cart-modal" class="px-4 py-2 rounded-full bg-nori-hover border border-nori-border text-white hover:bg-nori-border font-semibold text-xs cursor-pointer">
          Batal
        </button>
        <button type="button" id="btn-confirm-remove-cart" class="px-5 py-2 rounded-full bg-red-500 hover:bg-red-600 text-white font-semibold text-xs cursor-pointer">
          Hapus
        </button>
      </div>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script>
    window.DB_THEME = 'customer';
  </script>
  <script src="assets/app.js"></script>

  <script>
    $(function() {
      var pendingDeleteId = null; //penyimpan target item untuk sementara
      var pendingDeleteNama = '';

      function renderCart(data) { //update tampilan keranjang tiap respons ajax dari api/cart_api.php diterima (saat klik +/- ato delete)
        updateCartBadge(data.total_items || 0);
        var items = data.items || [];
        var $area = $('#cart-content-area');

        if (items.length === 0) { //jika keranjang kosong, ubah bagian html dengan class #cart-content-area
          $area.html(
            `<section class="bg-nori-surface border border-nori-border rounded-2xl p-7 sm:p-12 text-center flex flex-col items-center gap-4 text-white">
          <span class="w-16 h-16 rounded-2xl bg-nori-dark border border-nori-border inline-flex items-center justify-center text-amber-accent">
            <?= icon_svg('shopping_cart', 'text-3xl') ?>
          </span>
          <div class="flex flex-col gap-1.5 max-w-md">
            <h2 class="font-semibold text-lg sm:text-xl text-white">Keranjang Belanja Anda Masih Kosong</h2>
            <p class="font-normal text-sm text-nori-muted">
              Pilih dimsum mentai pilihan Anda dari katalog untuk mulai memesan.
            </p>
          </div>
          <a
            href="menu.php"
            class="mt-2 inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-full bg-terracotta text-white hover:bg-terracotta-hover transition-colors font-semibold text-sm">
            <span>Jelajahi Katalog Menu</span>
            <?= icon_svg('arrow_forward', 'text-lg') ?>
          </a>
        </section>`
          );
          return;
        }

        var listHtml = '';
        items.forEach(function(item) {
          var desc = item.varian_deskripsi ? ' • ' + escapeHtml(item.varian_deskripsi) : '';
          var disabledAttr = Number(item.qty) <= 1 ? 'disabled' : '';

          listHtml +=
            `<article class="bg-nori-surface border border-nori-border rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-white">
              <div class="flex items-center gap-3.5 sm:gap-4 min-w-0">
                <img
                  src="${foto}"
                  alt="${menuNama}"
                  class="w-20 h-20 sm:w-24 sm:h-24 rounded-xl object-cover border border-nori-border shrink-0" />
                <div class="min-w-0 flex-1">
                  <h2 class="font-semibold text-base text-white">${menuNama}</h2>
                  <p class="font-normal text-xs text-nori-muted">
                    Varian: ${varianText}
                  </p>
                  <p class="font-semibold text-xs text-amber-accent mt-1">
                    ${escapeHtml(formatRupiah(hargaSatuan))} / porsi
                  </p>
                </div>
              </div>
              <div class="flex flex-wrap items-center justify-between sm:justify-end gap-3 sm:gap-5 pt-2 sm:pt-0 border-t border-nori-border/60 sm:border-t-0">
                <div class="inline-flex items-center rounded-full bg-nori-dark border border-nori-border p-1">
                  <button
                    type="button"
                    data-id="${id}"
                    data-delta="-1"
                    ${disabledAttr}
                    class="btn-cart-qty w-8 h-8 rounded-full inline-flex items-center justify-center text-white hover:bg-nori-hover disabled:opacity-40 transition-colors cursor-pointer"
                    aria-label="Kurangi jumlah ${menuNama}">
                    ${iconSvg('remove', 'text-base')}
                  </button>
                  <span class="w-8 text-center font-semibold text-xs">${qty}</span>
                  <button
                    type="button"
                    data-id="${id}"
                    data-delta="1"
                    class="btn-cart-qty w-8 h-8 rounded-full inline-flex items-center justify-center text-white hover:bg-nori-hover transition-colors cursor-pointer"
                    aria-label="Tambah jumlah ${menuNama}">
                    ${iconSvg('add', 'text-base')}
                  </button>
                </div>
                <p class="font-semibold text-base text-white min-w-20 sm:min-w-24 text-right ml-auto sm:ml-0">
                  ${escapeHtml(formatRupiah(subtotal))}
                </p>
                <button
                  type="button"
                  data-id="${id}"
                  data-nama="${menuNama}"
                  class="btn-cart-remove text-nori-muted hover:text-terracotta transition-colors cursor-pointer"
                  aria-label="Hapus ${menuNama}">
                  ${iconSvg('delete', 'text-xl')}
                </button>
              </div>
            </article>`
        });

        $('#cart-items-list').html(listHtml);
        $('#summary-total-items').text((data.total_items || 0) + ' porsi');
        $('#summary-subtotal').text(formatRupiah(data.subtotal || 0));
      }

      $(document).on('click', '.btn-cart-qty', function() { //tombol pembaru jumlah item dalam cart
        var id = $(this).data('id');
        var delta = $(this).data('delta');
        $.ajax({ //ajax POST: update
          url: 'api/cart_api.php',
          method: 'POST',
          dataType: 'json',
          data: {
            action: 'update_qty',
            cart_item_id: id,
            delta: delta
          },
          success: function(res) {
            if (res && res.status === 200) {
              renderCart(res.data);
            } else {
              showToast((res && res.message) || 'Gagal memperbarui jumlah item.', 'error');
            }
          },
          error: function(xhr) {
            handleApiError(xhr, 'login.php?redirect=keranjang.php', 'Gagal memperbarui jumlah item.'); //arahkan ke login jika sesi habis
          }
        });
      });

      $(document).on('click', '.btn-cart-remove', function() { //tombol menghapus item dari cart
        pendingDeleteId = $(this).data('id');
        pendingDeleteNama = $(this).data('nama');
        $('#confirm-remove-cart-text').text('Item "' + pendingDeleteNama + '" akan dihapus dari keranjang belanja Anda.');
        openModalById('confirm-remove-cart-modal'); //buka modal konfirmasi penghapusan
      });

      $('#btn-confirm-remove-cart').on('click', function() {
        if (!pendingDeleteId) return;
        var deletedName = pendingDeleteNama;
        $.ajax({ //ajax POST: delete
          url: 'api/cart_api.php',
          method: 'POST',
          dataType: 'json',
          data: {
            action: 'remove',
            cart_item_id: pendingDeleteId
          },
          success: function(res) {
            if (res && res.status === 200) {
              renderCart(res.data);
              showToast(deletedName + ' dihapus dari keranjang.', 'warning');
            } else {
              showToast((res && res.message) || 'Gagal menghapus item dari keranjang.', 'error');
            }
          },
          error: function(xhr) {
            handleApiError(xhr, 'login.php?redirect=keranjang.php', 'Gagal menghapus item dari keranjang.');
          },
          complete: function() {
            closeModalById('confirm-remove-cart-modal');
            pendingDeleteId = null;
            pendingDeleteNama = '';
          }
        });
      });
    });
  </script>
</body>

</html>