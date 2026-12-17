<?php
require_once __DIR__ . '/config/akses.php';
require_once __DIR__ . '/class/Menu.php';

$menuModel = new Menu();
$menuId    = (int) ($_GET['id'] ?? 0);
$menu      = $menuId > 0 ? $menuModel->getByIdWithVariants($menuId) : null;

if (!$menu) {
    header('Location: menu.php');
    exit;
}

$variants     = $menu['varian'] ?? [];
$firstVariant = $variants[0] ?? [
    'nama'      => 'Reguler',
    'deskripsi' => $menu['subtitle'],
    'harga'     => $menu['harga'],
];
$defaultQty = 1;
$defaultSub = ((int) $firstVariant['harga']) * $defaultQty;

$pageTitle = $menu['nama'] . ' — Dapur Bahagia';
?>
<!doctype html>
<html lang="id">
<head>
  <?php require __DIR__ . '/includes/styles.php'; ?>
</head>
<body class="sandstone-bg text-[#231F1D] font-normal min-h-screen flex flex-col">
  <?php
    $activeNav = 'catalog';
    require __DIR__ . '/includes/header.php';
  ?>

  <main class="flex-1 max-w-[1440px] 2xl:max-w-[1640px] w-full mx-auto px-4 sm:px-6 lg:px-14 py-6 sm:py-10 flex flex-col gap-5 sm:gap-6">
    <div>
      <a
        href="menu.php"
        class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#1B3123] text-[#FFFFFF] border border-[#2C4A37] hover:bg-[#284734] transition-colors duration-100 font-semibold text-[12px] leading-[16px]"
      >
        <?= icon_svg('arrow_back', 'text-[16px]') ?>
        <span>Kembali ke Katalog Menu</span>
      </a>
    </div>

    <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-stretch lg:min-h-[500px] xl:min-h-[540px]">
      <!-- Single Product Photo -->
      <div class="lg:col-span-6 bg-[#1B3123] border border-[#2C4A37] rounded-2xl overflow-hidden flex flex-col h-full">
        <div class="relative flex-1 min-h-[260px] sm:min-h-[360px] lg:min-h-[460px] overflow-hidden">
          <img
            id="detail-main-img"
            src="<?= e($menu['foto']) ?>"
            alt="<?= e($menu['nama']) ?>"
            class="absolute inset-0 w-full h-full object-cover <?= e($menu['object_position'] ?: 'object-center') ?> safe-img"
          />
        </div>
      </div>

      <!-- Variant Selection & Add to Cart -->
      <div class="lg:col-span-6 bg-[#1B3123] border border-[#2C4A37] rounded-2xl p-5 sm:p-7 lg:p-9 flex flex-col justify-between gap-6 text-[#FFFFFF]">
        <div class="flex flex-col gap-5 sm:gap-6">
          <div class="flex flex-col gap-2">
            <h1 class="font-semibold text-[24px] leading-[32px] sm:text-[30px] sm:leading-[38px] tracking-[-0.01em] text-[#FFFFFF]">
              <?= e($menu['nama']) ?>
            </h1>
            <p class="font-normal text-[13px] sm:text-[14px] leading-[20px] text-[#D5E0D8] text-pretty leading-relaxed">
              <?= e($menu['deskripsi']) ?>
            </p>
          </div>

          <!-- Variant Radio Group -->
          <div class="flex flex-col gap-3">
            <span class="font-semibold text-[14px] leading-[20px] text-[#FFFFFF]">
              Pilih Varian Porsi (Wajib)
            </span>
            <div class="grid grid-cols-1 gap-3" role="radiogroup" aria-label="Pilihan Varian">
              <?php foreach ($variants as $idx => $v): ?>
                <?php $checked = ($idx === 0); ?>
                <label class="variant-card cursor-pointer flex items-center justify-between gap-3 p-4 sm:p-5 rounded-xl transition-colors duration-100 <?= $checked
                    ? 'bg-[#D95221]/20 border-2 border-[#D95221]'
                    : 'bg-[#14251A] border border-[#2C4A37] hover:border-[#D95221]/60' ?>">
                  <div class="flex items-center gap-3 min-w-0">
                    <input
                      type="radio"
                      name="varian"
                      value="<?= e($v['nama']) ?>"
                      data-harga="<?= (int) $v['harga'] ?>"
                      <?= $checked ? 'checked' : '' ?>
                      class="variant-radio text-[#D95221] focus:ring-[#D95221] bg-[#14251A] border-[#365C45] shrink-0"
                    />
                    <div class="min-w-0">
                      <p class="font-semibold text-[14px] leading-[20px] text-[#FFFFFF]"><?= e($v['nama']) ?></p>
                      <?php if (!empty($v['deskripsi'])): ?>
                        <p class="font-normal text-[12px] leading-[16px] text-[#C8D8CE]"><?= e($v['deskripsi']) ?></p>
                      <?php endif; ?>
                    </div>
                  </div>
                  <span class="variant-price font-semibold text-[15px] sm:text-[16px] leading-[24px] tabular-nums shrink-0 <?= $checked ? 'text-[#FF8A4D]' : 'text-[#FFFFFF]' ?>">
                    <?= e(format_rupiah($v['harga'])) ?>
                  </span>
                </label>
              <?php endforeach; ?>
            </div>
          </div>
        </div>

        <div class="flex flex-col gap-5 mt-auto">
          <div class="flex flex-wrap items-center justify-between gap-4 pt-5 border-t border-[#2C4A37]">
            <div class="flex items-center gap-3 sm:gap-4">
              <span class="font-semibold text-[14px] leading-[20px] text-[#FFFFFF]">Jumlah</span>
              <div class="inline-flex items-center rounded-full bg-[#14251A] border border-[#2C4A37] p-1">
                <button
                  type="button"
                  id="btn-qty-minus"
                  aria-label="Kurangi jumlah"
                  class="w-9 h-9 rounded-full inline-flex items-center justify-center text-[#FFFFFF] hover:bg-[#284734] cursor-pointer"
                >
                  <?= icon_svg('remove', 'text-[16px]') ?>
                </button>
                <span id="detail-qty" class="w-10 text-center font-semibold text-[14px] text-[#FFFFFF] tabular-nums"><?= (int) $defaultQty ?></span>
                <button
                  type="button"
                  id="btn-qty-plus"
                  aria-label="Tambah jumlah"
                  class="w-9 h-9 rounded-full inline-flex items-center justify-center text-[#FFFFFF] hover:bg-[#284734] cursor-pointer"
                >
                  <?= icon_svg('add', 'text-[16px]') ?>
                </button>
              </div>
            </div>

            <div class="text-right ml-auto">
              <p class="font-normal text-[12px] leading-[16px] text-[#C8D8CE]">Subtotal</p>
              <p id="detail-subtotal" class="font-semibold text-[20px] sm:text-[24px] leading-[28px] sm:leading-[32px] text-[#F5B041] tabular-nums">
                <?= e(format_rupiah($defaultSub)) ?>
              </p>
            </div>
          </div>

          <button
            type="button"
            id="btn-add-to-cart"
            class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full bg-[#D95221] text-[#FFFFFF] hover:bg-[#C0461A] transition-colors duration-100 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-[#D95221]"
          >
            <?= icon_svg('add_shopping_cart', 'text-[16px]') ?>
            <span class="font-semibold text-[14px] leading-[20px]">Masukkan Ke Keranjang</span>
          </button>
        </div>
      </div>
    </section>
  </main>

  <!-- Modal: Berhasil Masuk Keranjang -->
  <div
    id="cart-success-modal"
    class="fixed inset-0 z-50 bg-[#0D1A12]/80 hidden items-center justify-center p-4 modal-backdrop-close"
    role="dialog"
    aria-modal="true"
    aria-labelledby="cart-modal-title"
  >
    <div class="bg-[#1B3123] rounded-2xl p-5 sm:p-7 max-w-[480px] w-full max-h-[90vh] overflow-y-auto text-[#FFFFFF] flex flex-col gap-5 border border-[#365C45]">
      <div class="flex items-start justify-between gap-4">
        <div class="flex items-center gap-3.5">
          <span class="w-11 h-11 rounded-full bg-[#4ADE80]/20 text-[#4ADE80] inline-flex items-center justify-center shrink-0">
            <?= icon_svg('check_circle', 'text-[24px]') ?>
          </span>
          <div>
            <p class="font-normal text-[12px] leading-[16px] text-[#C8D8CE]">Keranjang Belanja</p>
            <h2 id="cart-modal-title" class="font-semibold text-[20px] leading-[28px] text-[#FFFFFF]">
              Berhasil Masuk Keranjang
            </h2>
          </div>
        </div>
        <button
          type="button"
          data-close-modal="cart-success-modal"
          aria-label="Tutup dialog"
          class="w-9 h-9 rounded-full bg-[#14251A] border border-[#2C4A37] hover:bg-[#243F2E] text-[#D5E0D8] hover:text-[#FFFFFF] inline-flex items-center justify-center shrink-0 transition-colors duration-100 cursor-pointer"
        >
          <?= icon_svg('close', 'text-[16px]') ?>
        </button>
      </div>

      <div class="bg-[#14251A] border border-[#2C4A37] rounded-xl p-4 flex items-center justify-between gap-4">
        <div>
          <p class="font-semibold text-[14px] leading-[20px] text-[#FFFFFF]"><?= e($menu['nama']) ?></p>
          <p id="modal-cart-summary" class="font-normal text-[12px] leading-[16px] text-[#C8D8CE]"></p>
        </div>
        <span id="modal-cart-subtotal" class="font-semibold text-[16px] text-[#F5B041] tabular-nums shrink-0"></span>
      </div>

      <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-3 pt-1">
        <a
          href="menu.php"
          class="inline-flex items-center justify-center px-5 py-3 rounded-full bg-[#284734] border border-[#365C45] text-[#FFFFFF] hover:bg-[#365C45] transition-colors duration-100"
        >
          <span class="font-semibold text-[12px] leading-[16px]">Kembali ke Katalog Menu</span>
        </a>
        <a
          href="keranjang.php"
          class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-[#D95221] text-[#FFFFFF] hover:bg-[#C0461A] transition-colors duration-100"
        >
          <?= icon_svg('shopping_cart', 'text-[16px]') ?>
          <span class="font-semibold text-[12px] leading-[16px]">Lihat Keranjang</span>
        </a>
      </div>
    </div>
  </div>

  <?php
    $footerVariant = 'compact';
    $compactLinks  = [
        ['label' => 'Keranjang', 'href' => 'keranjang.php'],
        ['label' => 'Pesanan Saya', 'href' => 'pesanan.php'],
    ];
    require __DIR__ . '/includes/footer.php';
  ?>

  <script>
    $(function () {
      var menuId      = <?= (int) $menu['id'] ?>;
      var qty         = <?= (int) $defaultQty ?>;
      var unitPrice   = <?= (int) $firstVariant['harga'] ?>;
      var varianNama  = <?= json_encode($firstVariant['nama'], JSON_UNESCAPED_UNICODE) ?>;
      var hasVariants = <?= !empty($variants) ? 'true' : 'false' ?>;

      function refreshSubtotal() {
        $('#detail-qty').text(qty);
        $('#detail-subtotal').text(formatRupiah(unitPrice * qty));
      }

      $('.variant-radio').on('change', function () {
        var $checked = $(this);
        unitPrice    = Number($checked.data('harga'));
        varianNama   = $checked.val();

        $('.variant-card').each(function () {
          $(this).removeClass('bg-[#D95221]/20 border-2 border-[#D95221]').addClass('bg-[#14251A] border border-[#2C4A37]');
          $(this).find('.variant-price').removeClass('text-[#FF8A4D]').addClass('text-[#FFFFFF]');
        });

        var $card = $checked.closest('.variant-card');
        $card.removeClass('bg-[#14251A] border border-[#2C4A37]').addClass('bg-[#D95221]/20 border-2 border-[#D95221]');
        $card.find('.variant-price').removeClass('text-[#FFFFFF]').addClass('text-[#FF8A4D]');

        refreshSubtotal();
      });

      $('#btn-qty-minus').on('click', function () {
        qty = Math.max(1, qty - 1);
        refreshSubtotal();
      });
      $('#btn-qty-plus').on('click', function () {
        qty += 1;
        refreshSubtotal();
      });

      $('#btn-add-to-cart').on('click', function () {
        if (hasVariants && !$('.variant-radio:checked').length) {
          showToast('Silakan pilih varian terlebih dahulu.', 'error');
          return;
        }

        $.ajax({
          url: 'api/cart_api.php',
          method: 'POST',
          dataType: 'json',
          data: {
            action: 'add',
            menu_id: menuId,
            varian_nama: varianNama,
            qty: qty
          },
          success: function (res) {
            if (res && res.status === 200) {
              updateCartBadge(res.data ? (res.data.total_items || 0) : 0);
              $('#modal-cart-summary').text(varianNama + ' × ' + qty + ' porsi');
              $('#modal-cart-subtotal').text(formatRupiah(unitPrice * qty));
              openModalById('cart-success-modal');
            } else {
              showToast((res && res.message) || 'Gagal menambahkan ke keranjang.', 'error');
            }
          },
          error: function (xhr) {
            handleApiError(
              xhr,
              'login.php?redirect=' + encodeURIComponent('menu_detail.php?id=' + menuId),
              'Gagal menambahkan ke keranjang.'
            );
          }
        });
      });
    });
  </script>
</body>
</html>
