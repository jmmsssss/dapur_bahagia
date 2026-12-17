<?php
require_once __DIR__ . '/config/akses.php';
cek_login();
require_once __DIR__ . '/class/Menu.php';

$menuModel = new Menu();
$userId    = (int) current_user_id();
$cartItems = $menuModel->getCartItems($userId);

$totalItems = 0;
$subtotal   = 0;

foreach ($cartItems as $it) {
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

  <main class="flex-1 max-w-[1440px] 2xl:max-w-[1640px] w-full mx-auto px-4 sm:px-6 lg:px-14 py-6 sm:py-10 flex flex-col gap-5 sm:gap-6">
    <div>
      <nav aria-label="Breadcrumb keranjang" class="inline-flex items-center gap-2.5 px-4 py-2 rounded-xl bg-[#1B3123] border border-[#2C4A37] text-[12px] leading-[16px]">
        <a href="menu.php" class="font-normal text-[#C8D8CE] hover:text-[#FFFFFF] transition-colors">Katalog Menu</a>
        <span class="text-[#6E8B78]" aria-hidden="true">/</span>
        <span class="font-semibold text-[#FFFFFF]" aria-current="page">Keranjang</span>
      </nav>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-4">
      <h1 class="font-semibold text-[24px] leading-[32px] sm:text-[32px] sm:leading-[40px] tracking-[-0.25px] text-[#1B3123]">
        Keranjang Belanja
      </h1>
      <a
        href="menu.php"
        class="inline-flex items-center gap-2 px-4 sm:px-5 py-2 sm:py-2.5 rounded-full bg-[#1B3123] text-[#FFFFFF] border border-[#2C4A37] hover:bg-[#284734] transition-colors duration-100 font-semibold text-[12px] leading-[16px] whitespace-nowrap shrink-0"
      >
        <?= icon_svg('add', 'text-[16px]') ?>
        <span>Tambah Menu Lain</span>
      </a>
    </div>

    <div id="cart-content-area">
      <?php if (empty($cartItems)): ?>
        <section class="bg-[#1B3123] border border-[#2C4A37] rounded-2xl p-7 sm:p-12 text-center flex flex-col items-center gap-4 text-[#FFFFFF]">
          <span class="w-16 h-16 rounded-2xl bg-[#14251A] border border-[#2C4A37] inline-flex items-center justify-center text-[#F5B041]">
            <?= icon_svg('shopping_cart', 'text-[32px]') ?>
          </span>
          <div class="flex flex-col gap-1.5 max-w-md">
            <h2 class="font-semibold text-[18px] sm:text-[20px] leading-[26px] sm:leading-[28px] text-[#FFFFFF]">Keranjang Belanja Anda Masih Kosong</h2>
            <p class="font-normal text-[13px] sm:text-[14px] leading-[20px] text-[#D5E0D8]">
              Pilih dimsum mentai pilihan Anda dari katalog untuk mulai memesan.
            </p>
          </div>
          <a
            href="menu.php"
            class="mt-2 inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-full bg-[#D95221] text-[#FFFFFF] hover:bg-[#C0461A] transition-colors duration-100 font-semibold text-[14px] leading-[20px]"
          >
            <span>Jelajahi Katalog Menu</span>
            <?= icon_svg('arrow_forward', 'text-[18px]') ?>
          </a>
        </section>
      <?php else: ?>
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-7 items-start">
          <section class="lg:col-span-8 flex flex-col gap-4" id="cart-items-list">
            <?php foreach ($cartItems as $item): ?>
              <article class="bg-[#1B3123] border border-[#2C4A37] rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-[#FFFFFF]">
                <div class="flex items-center gap-3.5 sm:gap-4 min-w-0">
                  <img
                    src="<?= e($item['foto']) ?>"
                    alt="<?= e($item['menu_nama']) ?>"
                    class="w-20 h-20 sm:w-24 sm:h-24 rounded-xl object-cover border border-[#2C4A37] shrink-0 safe-img"
                  />
                  <div class="min-w-0 flex-1">
                    <h2 class="font-semibold text-[15px] sm:text-[16px] leading-[22px] sm:leading-[24px] text-[#FFFFFF]"><?= e($item['menu_nama']) ?></h2>
                    <p class="font-normal text-[12px] leading-[16px] text-[#D5E0D8]">
                      Varian: <?= e($item['varian_nama']) ?><?= $item['varian_deskripsi'] !== '' ? ' • ' . e($item['varian_deskripsi']) : '' ?>
                    </p>
                    <p class="font-semibold text-[12px] leading-[16px] text-[#F5B041] tabular-nums mt-1">
                      <?= e(format_rupiah($item['harga_satuan'])) ?> / porsi
                    </p>
                  </div>
                </div>
                <div class="flex flex-wrap items-center justify-between sm:justify-end gap-3 sm:gap-5 pt-2 sm:pt-0 border-t border-[#2C4A37]/60 sm:border-t-0">
                  <div class="inline-flex items-center rounded-full bg-[#14251A] border border-[#2C4A37] p-1">
                    <button
                      type="button"
                      data-id="<?= (int) $item['id'] ?>"
                      data-delta="-1"
                      <?= ((int) $item['qty'] <= 1) ? 'disabled' : '' ?>
                      class="btn-cart-qty w-8 h-8 rounded-full inline-flex items-center justify-center text-[#FFFFFF] hover:bg-[#284734] disabled:opacity-40 transition-colors cursor-pointer"
                      aria-label="Kurangi jumlah <?= e($item['menu_nama']) ?>"
                    >
                      <?= icon_svg('remove', 'text-[16px]') ?>
                    </button>
                    <span class="w-8 text-center font-semibold text-[12px] leading-[16px] tabular-nums"><?= (int) $item['qty'] ?></span>
                    <button
                      type="button"
                      data-id="<?= (int) $item['id'] ?>"
                      data-delta="1"
                      class="btn-cart-qty w-8 h-8 rounded-full inline-flex items-center justify-center text-[#FFFFFF] hover:bg-[#284734] transition-colors cursor-pointer"
                      aria-label="Tambah jumlah <?= e($item['menu_nama']) ?>"
                    >
                      <?= icon_svg('add', 'text-[16px]') ?>
                    </button>
                  </div>
                  <p class="font-semibold text-[15px] sm:text-[16px] leading-[24px] text-[#FFFFFF] tabular-nums min-w-20 sm:min-w-24 text-right ml-auto sm:ml-0">
                    <?= e(format_rupiah($item['harga_satuan'] * $item['qty'])) ?>
                  </p>
                  <button
                    type="button"
                    data-id="<?= (int) $item['id'] ?>"
                    data-nama="<?= e($item['menu_nama']) ?>"
                    class="btn-cart-remove text-[#C8D8CE] hover:text-[#D95221] transition-colors cursor-pointer"
                    aria-label="Hapus <?= e($item['menu_nama']) ?>"
                  >
                    <?= icon_svg('delete', 'text-[20px]') ?>
                  </button>
                </div>
              </article>
            <?php endforeach; ?>
          </section>

          <aside class="lg:col-span-4 bg-[#1B3123] border border-[#2C4A37] rounded-2xl p-5 sm:p-7 flex flex-col gap-5 sm:gap-6 text-[#FFFFFF]">
            <h2 class="font-semibold text-[18px] sm:text-[20px] leading-[26px] sm:leading-[28px] text-[#FFFFFF]">Ringkasan Belanja</h2>
            <div class="flex flex-col gap-3 border-b border-[#2C4A37] pb-5">
              <div class="flex items-center justify-between">
                <span class="font-normal text-[14px] leading-[20px] text-[#D5E0D8]">Total Item</span>
                <span id="summary-total-items" class="font-semibold text-[14px] leading-[20px] text-[#FFFFFF] tabular-nums"><?= (int) $totalItems ?> porsi</span>
              </div>
              <div class="flex items-center justify-between">
                <span class="font-normal text-[14px] leading-[20px] text-[#D5E0D8]">Subtotal</span>
                <span id="summary-subtotal" class="font-semibold text-[20px] sm:text-[24px] leading-[28px] sm:leading-[32px] tracking-[-0.15px] text-[#F5B041] tabular-nums"><?= e(format_rupiah($subtotal)) ?></span>
              </div>
            </div>

            <div class="rounded-xl bg-[#14251A] border border-[#2C4A37] px-4 py-3 flex items-start gap-2.5">
              <?= icon_svg('local_shipping', 'text-[18px] text-[#F5B041] mt-0.5') ?>
              <p class="font-normal text-[12px] leading-[16px] text-[#D5E0D8]">
                Pengiriman langsung melayani area <span class="text-[#FFFFFF] font-semibold">Sidoarjo</span>. Alamat di luar Sidoarjo akan diarahkan ke <span class="text-[#FFFFFF] font-semibold">GoFood</span>.
              </p>
            </div>

            <div id="summary-checkout-action">
              <a
                href="checkout.php"
                class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full bg-[#D95221] text-[#FFFFFF] hover:bg-[#C0461A] transition-colors duration-100"
              >
                <span class="font-semibold text-[14px] leading-[20px]">Lanjut ke Checkout</span>
                <?= icon_svg('arrow_forward', 'text-[16px]') ?>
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
    class="fixed inset-0 z-50 bg-[#0D1A12]/80 hidden items-center justify-center p-4 modal-backdrop-close"
    role="dialog"
    aria-modal="true"
  >
    <div class="bg-[#1B3123] rounded-2xl p-5 sm:p-7 max-w-sm w-full max-h-[90vh] overflow-y-auto text-[#FFFFFF] flex flex-col gap-5 border border-[#365C45]">
      <div class="flex items-center gap-3">
        <span class="w-10 h-10 rounded-full bg-[#EF4444]/15 text-[#F87171] inline-flex items-center justify-center shrink-0">
          <?= icon_svg('delete', 'text-[20px]') ?>
        </span>
        <div>
          <h2 class="font-semibold text-[18px] text-[#FFFFFF]">Hapus dari Keranjang?</h2>
          <p id="confirm-remove-cart-text" class="text-[12px] text-[#C8D8CE] mt-0.5"></p>
        </div>
      </div>
      <div class="flex items-center justify-end gap-2.5">
        <button type="button" data-close-modal="confirm-remove-cart-modal" class="px-4 py-2 rounded-full bg-[#284734] border border-[#365C45] text-[#FFFFFF] hover:bg-[#365C45] font-semibold text-[12px] cursor-pointer">
          Batal
        </button>
        <button type="button" id="btn-confirm-remove-cart" class="px-5 py-2 rounded-full bg-[#EF4444] hover:bg-[#DC2626] text-[#FFFFFF] font-semibold text-[12px] cursor-pointer">
          Hapus
        </button>
      </div>
    </div>
  </div>

  <?php
    $footerVariant = 'compact';
    $compactLinks  = [
        ['label' => 'Katalog', 'href' => 'menu.php'],
        ['label' => 'Pesanan Saya', 'href' => 'pesanan.php'],
    ];
    require __DIR__ . '/includes/footer.php';
  ?>

  <script>
    $(function () {
      var pendingDeleteId   = null;
      var pendingDeleteNama = '';

      function renderCart(data) {
        updateCartBadge(data.total_items || 0);
        var items = data.items || [];
        var $area = $('#cart-content-area');

        if (items.length === 0) {
          $area.html(
            '<section class="bg-[#1B3123] border border-[#2C4A37] rounded-2xl p-7 sm:p-12 text-center flex flex-col items-center gap-4 text-[#FFFFFF]">' +
              '<span class="w-16 h-16 rounded-2xl bg-[#14251A] border border-[#2C4A37] inline-flex items-center justify-center text-[#F5B041]">' + iconSvg('shopping_cart', 'text-[32px]') + '</span>' +
              '<div class="flex flex-col gap-1.5 max-w-md">' +
                '<h2 class="font-semibold text-[18px] sm:text-[20px] leading-[26px] sm:leading-[28px] text-[#FFFFFF]">Keranjang Belanja Anda Masih Kosong</h2>' +
                '<p class="font-normal text-[13px] sm:text-[14px] leading-[20px] text-[#D5E0D8]">Pilih dimsum mentai pilihan Anda dari katalog untuk mulai memesan.</p>' +
              '</div>' +
              '<a href="menu.php" class="mt-2 inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-full bg-[#D95221] text-[#FFFFFF] hover:bg-[#C0461A] transition-colors duration-100 font-semibold text-[14px] leading-[20px]"><span>Jelajahi Katalog Menu</span>' + iconSvg('arrow_forward', 'text-[18px]') + '</a>' +
            '</section>'
          );
          return;
        }

        var listHtml = '';
        items.forEach(function (item) {
          var desc = item.varian_deskripsi ? ' • ' + escapeHtml(item.varian_deskripsi) : '';
          var disabledAttr = Number(item.qty) <= 1 ? 'disabled' : '';

          listHtml +=
            '<article class="bg-[#1B3123] border border-[#2C4A37] rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-[#FFFFFF]">' +
              '<div class="flex items-center gap-3.5 sm:gap-4 min-w-0">' +
                '<img src="' + escapeHtml(item.foto) + '" alt="' + escapeHtml(item.menu_nama) + '" class="w-20 h-20 sm:w-24 sm:h-24 rounded-xl object-cover border border-[#2C4A37] shrink-0 safe-img" />' +
                '<div class="min-w-0 flex-1">' +
                  '<h2 class="font-semibold text-[15px] sm:text-[16px] leading-[22px] sm:leading-[24px] text-[#FFFFFF]">' + escapeHtml(item.menu_nama) + '</h2>' +
                  '<p class="font-normal text-[12px] leading-[16px] text-[#D5E0D8]">Varian: ' + escapeHtml(item.varian_nama) + desc + '</p>' +
                  '<p class="font-semibold text-[12px] leading-[16px] text-[#F5B041] tabular-nums mt-1">' + formatRupiah(item.harga_satuan) + ' / porsi</p>' +
                '</div>' +
              '</div>' +
              '<div class="flex flex-wrap items-center justify-between sm:justify-end gap-3 sm:gap-5 pt-2 sm:pt-0 border-t border-[#2C4A37]/60 sm:border-t-0">' +
                '<div class="inline-flex items-center rounded-full bg-[#14251A] border border-[#2C4A37] p-1">' +
                  '<button type="button" data-id="' + item.id + '" data-delta="-1" ' + disabledAttr + ' class="btn-cart-qty w-8 h-8 rounded-full inline-flex items-center justify-center text-[#FFFFFF] hover:bg-[#284734] disabled:opacity-40 transition-colors cursor-pointer">' + iconSvg('remove', 'text-[16px]') + '</button>' +
                  '<span class="w-8 text-center font-semibold text-[12px] leading-[16px] tabular-nums">' + item.qty + '</span>' +
                  '<button type="button" data-id="' + item.id + '" data-delta="1" class="btn-cart-qty w-8 h-8 rounded-full inline-flex items-center justify-center text-[#FFFFFF] hover:bg-[#284734] transition-colors cursor-pointer">' + iconSvg('add', 'text-[16px]') + '</button>' +
                '</div>' +
                '<p class="font-semibold text-[15px] sm:text-[16px] leading-[24px] text-[#FFFFFF] tabular-nums min-w-20 sm:min-w-24 text-right ml-auto sm:ml-0">' + formatRupiah(item.harga_satuan * item.qty) + '</p>' +
                '<button type="button" data-id="' + item.id + '" data-nama="' + escapeHtml(item.menu_nama) + '" class="btn-cart-remove text-[#C8D8CE] hover:text-[#D95221] transition-colors cursor-pointer">' + iconSvg('delete', 'text-[20px]') + '</button>' +
              '</div>' +
            '</article>';
        });

        $('#cart-items-list').html(listHtml);
        $('#summary-total-items').text((data.total_items || 0) + ' porsi');
        $('#summary-subtotal').text(formatRupiah(data.subtotal || 0));
      }

      $(document).on('click', '.btn-cart-qty', function () {
        var id    = $(this).data('id');
        var delta = $(this).data('delta');
        $.ajax({
          url: 'api/cart_api.php',
          method: 'POST',
          dataType: 'json',
          data: { action: 'update_qty', cart_item_id: id, delta: delta },
          success: function (res) {
            if (res && res.status === 200) {
              renderCart(res.data);
            } else {
              showToast((res && res.message) || 'Gagal memperbarui jumlah item.', 'error');
            }
          },
          error: function (xhr) {
            handleApiError(xhr, 'login.php?redirect=keranjang.php', 'Gagal memperbarui jumlah item.');
          }
        });
      });

      $(document).on('click', '.btn-cart-remove', function () {
        pendingDeleteId   = $(this).data('id');
        pendingDeleteNama = $(this).data('nama');
        $('#confirm-remove-cart-text').text('Item "' + pendingDeleteNama + '" akan dihapus dari keranjang belanja Anda.');
        openModalById('confirm-remove-cart-modal');
      });

      $('#btn-confirm-remove-cart').on('click', function () {
        if (!pendingDeleteId) return;
        var deletedName = pendingDeleteNama;
        $.ajax({
          url: 'api/cart_api.php',
          method: 'POST',
          dataType: 'json',
          data: { action: 'remove', cart_item_id: pendingDeleteId },
          success: function (res) {
            if (res && res.status === 200) {
              renderCart(res.data);
              showToast(deletedName + ' dihapus dari keranjang.', 'warning');
            } else {
              showToast((res && res.message) || 'Gagal menghapus item dari keranjang.', 'error');
            }
          },
          error: function (xhr) {
            handleApiError(xhr, 'login.php?redirect=keranjang.php', 'Gagal menghapus item dari keranjang.');
          },
          complete: function () {
            closeModalById('confirm-remove-cart-modal');
            pendingDeleteId   = null;
            pendingDeleteNama = '';
          }
        });
      });
    });
  </script>
</body>
</html>
