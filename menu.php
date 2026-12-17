<?php
require_once __DIR__ . '/config/akses.php';
require_once __DIR__ . '/class/Menu.php';

$menuModel = new Menu();
$menus     = $menuModel->getAllWithVariants();

$pageTitle = 'Katalog Menu — Dapur Bahagia';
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

  <main class="flex-1 max-w-[1440px] 2xl:max-w-[1640px] w-full mx-auto px-4 sm:px-6 lg:px-14 py-6 sm:py-10 flex flex-col gap-6 sm:gap-7">
    <!-- Header & Search/Filter Toolbar -->
    <div class="flex flex-wrap items-end justify-between gap-4">
      <div>
        <h1 class="font-semibold text-[24px] leading-[32px] sm:text-[32px] sm:leading-[40px] tracking-[-0.01em] text-[#1B3123]">
          Katalog Menu
        </h1>
        <p class="font-normal text-[13px] sm:text-[14px] leading-[20px] text-[#231F1D] mt-1">
          Semua olahan dimsum mentai segar langsung dari kukusan dan di-torch setiap batch.
        </p>
      </div>

      <div class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-3 w-full lg:w-auto">
        <div class="relative w-full sm:w-64 rounded-full bg-[#1B3123] border border-[#2C4A37]">
          <?= icon_svg('search', 'text-[#C8D8CE] text-[18px] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none') ?>
          <input
            type="text"
            id="catalog-search"
            placeholder="Cari menu..."
            aria-label="Cari menu"
            class="w-full pl-10 pr-4 py-2.5 rounded-full bg-transparent border-0 text-[#FFFFFF] placeholder:text-[#C8D8CE] text-[14px] focus:outline-none focus:ring-1 focus:ring-[#D95221]"
          />
        </div>

        <div class="inline-flex items-center gap-1 p-1 rounded-full bg-[#1B3123] border border-[#2C4A37] max-w-full overflow-x-auto w-fit">
          <button type="button" data-filter="all" class="filter-tab px-4 py-1.5 rounded-full font-semibold text-[12px] transition-colors cursor-pointer whitespace-nowrap bg-[#D95221] text-[#FFFFFF]">
            Semua
          </button>
          <button type="button" data-filter="paket" class="filter-tab px-4 py-1.5 rounded-full font-semibold text-[12px] transition-colors cursor-pointer whitespace-nowrap text-[#D5E0D8] hover:text-[#FFFFFF]">
            Paket Acara
          </button>
        </div>
      </div>
    </div>

    <!-- Menu Grid -->
    <div id="catalog-grid-container">
      <?php if (empty($menus)): ?>
        <div class="bg-[#1B3123] border border-[#2C4A37] rounded-2xl p-8 sm:p-12 text-center text-[#FFFFFF] flex flex-col items-center gap-4">
          <?= icon_svg('restaurant_menu', 'text-[40px] text-[#F5B041]') ?>
          <h2 class="font-semibold text-[18px]">Belum ada menu tersedia</h2>
        </div>
      <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 items-stretch">
          <?php foreach ($menus as $menu): ?>
            <article class="bg-[#1B3123] border border-[#2C4A37] rounded-2xl overflow-hidden flex flex-col justify-between h-full group">
              <a href="menu_detail.php?id=<?= (int) $menu['id'] ?>" class="relative h-[210px] sm:h-[250px] w-full bg-[#14251A] overflow-hidden block">
                <img
                  src="<?= e($menu['foto']) ?>"
                  alt="<?= e($menu['nama']) ?>"
                  class="w-full h-full object-cover <?= e($menu['object_position']) ?> group-hover:scale-[1.03] transition-transform duration-200 safe-img"
                />
              </a>

              <div class="p-5 flex flex-col gap-1.5 flex-1">
                <h2 class="font-semibold text-[16px] leading-[24px] text-[#FFFFFF]">
                  <?= e($menu['nama']) ?>
                </h2>
                <p class="font-normal text-[12px] leading-[16px] text-[#D5E0D8] text-pretty">
                  <?= e($menu['subtitle']) ?>
                </p>
                <footer class="pt-4 mt-auto flex items-center justify-between gap-2">
                  <span class="font-semibold text-[16px] leading-[24px] text-[#FFFFFF] tabular-nums shrink-0 whitespace-nowrap">
                    <?= e(format_rupiah($menu['harga'])) ?>
                  </span>
                  <a
                    href="menu_detail.php?id=<?= (int) $menu['id'] ?>"
                    class="inline-flex items-center justify-center gap-1 px-3.5 py-1.5 rounded-full bg-[#D95221] text-[#FFFFFF] hover:bg-[#C0461A] transition-colors duration-100 shrink-0 whitespace-nowrap"
                  >
                    <span class="font-semibold text-[11px] leading-[14px]">Lihat Detail</span>
                    <?= icon_svg('arrow_forward', 'text-[12px]') ?>
                  </a>
                </footer>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </main>

  <?php
    $footerVariant = 'compact';
    $compactLinks  = [
        ['label' => 'Beranda', 'href' => 'landing.php'],
        ['label' => 'Keranjang', 'href' => 'keranjang.php'],
        ['label' => 'Pesanan Saya', 'href' => 'pesanan.php'],
    ];
    require __DIR__ . '/includes/footer.php';
  ?>

  <script>
    $(function () {
      var activeFilter = 'all';
      var searchTimer  = null;

      function renderCatalog(menus) {
        var $container = $('#catalog-grid-container');
        if (!menus || menus.length === 0) {
          $container.html(
            '<div class="bg-[#1B3123] border border-[#2C4A37] rounded-2xl p-12 text-center text-[#FFFFFF] flex flex-col items-center gap-4">' +
              iconSvg('restaurant_menu', 'text-[40px] text-[#F5B041]') +
              '<div>' +
                '<h2 class="font-semibold text-[18px]">Menu tidak ditemukan</h2>' +
                '<p class="text-[14px] text-[#C8D8CE] mt-1">Coba ubah kata kunci pencarian atau pilih tab Semua Menu.</p>' +
              '</div>' +
              '<button type="button" id="btn-reset-filter" class="px-6 py-2.5 rounded-full bg-[#D95221] text-[#FFFFFF] font-semibold text-[13px] hover:bg-[#C0461A] transition-colors cursor-pointer">Tampilkan Semua Menu</button>' +
            '</div>'
          );
          return;
        }

        var html = '<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 items-stretch">';
        menus.forEach(function (menu) {
          html +=
            '<article class="bg-[#1B3123] border border-[#2C4A37] rounded-2xl overflow-hidden flex flex-col justify-between h-full group">' +
              '<a href="menu_detail.php?id=' + menu.id + '" class="relative h-[210px] sm:h-[250px] w-full bg-[#14251A] overflow-hidden block">' +
                '<img src="' + escapeHtml(menu.foto) + '" alt="' + escapeHtml(menu.nama) + '" class="w-full h-full object-cover ' + escapeHtml(menu.object_position || 'object-center') + ' group-hover:scale-[1.03] transition-transform duration-200 safe-img" />' +
              '</a>' +
              '<div class="p-5 flex flex-col gap-1.5 flex-1">' +
                '<h2 class="font-semibold text-[16px] leading-[24px] text-[#FFFFFF]">' + escapeHtml(menu.nama) + '</h2>' +
                '<p class="font-normal text-[12px] leading-[16px] text-[#D5E0D8] text-pretty">' + escapeHtml(menu.subtitle) + '</p>' +
                '<footer class="pt-4 mt-auto flex items-center justify-between gap-2">' +
                  '<span class="font-semibold text-[16px] leading-[24px] text-[#FFFFFF] tabular-nums shrink-0 whitespace-nowrap">' + formatRupiah(menu.harga) + '</span>' +
                  '<a href="menu_detail.php?id=' + menu.id + '" class="inline-flex items-center justify-center gap-1 px-3.5 py-1.5 rounded-full bg-[#D95221] text-[#FFFFFF] hover:bg-[#C0461A] transition-colors duration-100 shrink-0 whitespace-nowrap">' +
                    '<span class="font-semibold text-[11px] leading-[14px]">Lihat Detail</span>' +
                    iconSvg('arrow_forward', 'text-[12px]') +
                  '</a>' +
                '</footer>' +
              '</div>' +
            '</article>';
        });
        html += '</div>';
        $container.html(html);
      }

      function fetchMenus() {
        $.ajax({
          url: 'api/menu_api.php',
          method: 'GET',
          dataType: 'json',
          data: {
            action: 'list',
            search: $('#catalog-search').val(),
            filter: activeFilter
          },
          success: function (res) {
            if (res && res.status === 200) {
              renderCatalog(res.data || []);
            } else {
              showToast((res && res.message) || 'Gagal memuat daftar menu.', 'error');
            }
          },
          error: function (xhr) {
            handleApiError(xhr, null, 'Gagal memuat daftar menu.');
          }
        });
      }

      $('#catalog-search').on('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(fetchMenus, 220);
      });

      $('.filter-tab').on('click', function () {
        activeFilter = $(this).data('filter');
        $('.filter-tab').removeClass('bg-[#D95221] text-[#FFFFFF]').addClass('text-[#D5E0D8]');
        $(this).removeClass('text-[#D5E0D8]').addClass('bg-[#D95221] text-[#FFFFFF]');
        fetchMenus();
      });

      $(document).on('click', '#btn-reset-filter', function () {
        $('#catalog-search').val('');
        activeFilter = 'all';
        $('.filter-tab').removeClass('bg-[#D95221] text-[#FFFFFF]').addClass('text-[#D5E0D8]');
        $('.filter-tab[data-filter="all"]').removeClass('text-[#D5E0D8]').addClass('bg-[#D95221] text-[#FFFFFF]');
        fetchMenus();
      });
    });
  </script>
</body>
</html>
