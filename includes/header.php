<?php
require_once __DIR__ . '/../config/akses.php';
require_once __DIR__ . '/../class/Menu.php';

$activeNav       = $activeNav ?? 'home';
$loggedInUser    = current_user();
$headerCartCount = 0;

//sesuaikan jumlah cart dengan user yang sedang login
if ($loggedInUser !== null) {
    $menuHeaderModel = new Menu();
    $headerCartCount = $menuHeaderModel->getCartCount($loggedInUser['id']);
}

//periksa aktifnya halaman keranjang, checkout, atau payment untuk menandai tombol keranjang di header
$isCartPage = in_array($activeNav, ['cart', 'checkout', 'payment'], true);

function nav_link_class(bool $active): string //helper local pengembali warna tailwind sesuai status menu
{
    return 'font-semibold text-[14px] leading-[20px] whitespace-nowrap shrink-0 transition-colors duration-100 '
        . ($active ? 'text-[#FFFFFF]' : 'text-[#D5E0D8] hover:text-[#FFFFFF]');
}
?>
<div id="toast-container" class="fixed top-4 inset-x-4 sm:inset-x-auto sm:top-6 sm:right-6 z-[60] flex flex-col gap-2.5 sm:w-full sm:max-w-sm pointer-events-none" aria-live="polite"></div>

<header class="sticky top-3 sm:top-4 z-30 w-full px-3 sm:px-6 lg:px-14 pt-3 sm:pt-5 pointer-events-none">
  <div class="max-w-[1440px] 2xl:max-w-[1640px] mx-auto px-3.5 sm:px-6 lg:px-8 py-2.5 sm:py-3.5 rounded-full bg-[#14261B] border border-[#2C4A37] flex items-center justify-between gap-2 sm:gap-6 pointer-events-auto">
    <a href="landing.php" class="flex items-center gap-2.5 sm:gap-3 min-w-0 shrink-0">
      <span class="w-9 h-9 sm:w-11 sm:h-11 rounded-full overflow-hidden border border-[#2C4A37] bg-[#DDD0C0] shrink-0 inline-flex items-center justify-center">
        <img
          src="<?= e(BRAND_LOGO_URL) ?>"
          alt="Logo Dapur Bahagia"
          class="w-full h-full object-cover scale-[1.06] safe-img"
        />
      </span>
      <span class="font-semibold text-[16px] sm:text-[20px] leading-[24px] sm:leading-[28px] text-[#FFFFFF] whitespace-nowrap shrink-0">
        Dapur Bahagia
      </span>
    </a>

    <nav class="hidden md:flex items-center gap-7 lg:gap-10" aria-label="Navigasi Pelanggan">
      <a href="landing.php" class="<?= nav_link_class($activeNav === 'home') ?>">Beranda</a>
      <a href="menu.php" class="<?= nav_link_class($activeNav === 'catalog') ?>">Katalog Menu</a>
      <a href="pesanan.php" class="<?= nav_link_class($activeNav === 'orders') ?>">Pesanan Saya</a>
    </nav>

    <div class="flex items-center gap-2 sm:gap-3 shrink-0">
      <?php if (is_owner()): ?>
        <a
          href="owner_orders.php"
          class="hidden sm:inline-flex items-center gap-1.5 px-3.5 lg:px-4 py-2 sm:py-2.5 rounded-full bg-[#1B3123] text-[#F5B041] border border-[#F5B041]/40 hover:bg-[#243F2E] transition-colors text-[12px] font-semibold whitespace-nowrap shrink-0"
        >
          <?= icon_svg('receipt_long', 'text-[15px]') ?>
          <span>Panel Owner</span>
        </a>
      <?php endif; ?>

      <a
        href="keranjang.php"
        aria-label="Keranjang Belanja"
        class="inline-flex items-center justify-center gap-1.5 sm:gap-2 px-3 sm:px-4 py-2 sm:py-2.5 rounded-full transition-colors duration-100 whitespace-nowrap shrink-0
          <?= $isCartPage
            ? 'bg-[#D95221] text-[#FFFFFF] border border-[#D95221] hover:bg-[#C0461A]'
            : 'bg-[#1B3123] text-[#FFFFFF] border border-[#2C4A37] hover:bg-[#243F2E]' ?>"
      >
        <?= icon_svg('shopping_cart', 'text-[16px]') ?>
        <span class="font-semibold text-[13px] sm:text-[14px] leading-[20px]">
          <span class="hidden sm:inline">Keranjang </span>(<span id="header-cart-badge" class="js-cart-count tabular-nums"><?= (int) $headerCartCount ?></span>)
        </span>
      </a>

      <?php if ($loggedInUser !== null): ?>
        <button
          type="button"
          id="btn-open-user-logout"
          aria-label="Keluar akun"
          class="inline-flex items-center justify-center gap-1.5 px-3 sm:px-4 py-2 sm:py-2.5 rounded-full bg-[#243F2E] text-[#FFFFFF] border border-[#385C45] hover:bg-[#2E4F3A] transition-colors duration-100 whitespace-nowrap shrink-0 cursor-pointer"
        >
          <?= icon_svg('logout', 'text-[15px]') ?>
          <span class="font-semibold text-[12px] leading-[16px] hidden sm:inline">Keluar</span>
        </button>
      <?php else: ?>
        <a
          href="login.php"
          aria-label="Masuk akun"
          class="inline-flex items-center justify-center gap-1.5 px-3 sm:px-4 py-2 sm:py-2.5 rounded-full bg-[#243F2E] text-[#FFFFFF] border border-[#385C45] hover:bg-[#2E4F3A] transition-colors duration-100 whitespace-nowrap shrink-0"
        >
          <?= icon_svg('login', 'text-[15px]') ?>
          <span class="font-semibold text-[12px] leading-[16px] hidden sm:inline">Masuk</span>
        </a>
      <?php endif; ?>

      <button
        type="button"
        id="btn-mobile-nav-toggle"
        aria-expanded="false"
        aria-controls="mobile-nav-panel"
        aria-label="Buka menu navigasi"
        class="md:hidden w-9 h-9 rounded-full bg-[#1B3123] border border-[#2C4A37] text-[#FFFFFF] hover:bg-[#243F2E] inline-flex items-center justify-center transition-colors shrink-0 cursor-pointer"
      >
        <?= icon_svg('menu', 'text-[18px]', 'mobile-nav-icon') ?>
      </button>
    </div>
  </div>

  <!-- Navigasi Mobile / Tablet Portrait -->
  <nav
    id="mobile-nav-panel"
    class="hidden md:hidden max-w-[1440px] mx-auto mt-2 p-2.5 rounded-2xl bg-[#14261B] border border-[#2C4A37] flex-col gap-1 pointer-events-auto"
    aria-label="Navigasi Mobile"
  >
    <a href="landing.php" class="px-4 py-2.5 rounded-xl text-[14px] font-semibold transition-colors <?= $activeNav === 'home' ? 'bg-[#D95221] text-[#FFFFFF]' : 'text-[#D5E0D8] hover:bg-[#FFFFFF]/10 hover:text-[#FFFFFF]' ?>">Beranda</a>
    <a href="menu.php" class="px-4 py-2.5 rounded-xl text-[14px] font-semibold transition-colors <?= $activeNav === 'catalog' ? 'bg-[#D95221] text-[#FFFFFF]' : 'text-[#D5E0D8] hover:bg-[#FFFFFF]/10 hover:text-[#FFFFFF]' ?>">Katalog Menu</a>
    <a href="keranjang.php" class="px-4 py-2.5 rounded-xl text-[14px] font-semibold transition-colors <?= $isCartPage ? 'bg-[#D95221] text-[#FFFFFF]' : 'text-[#D5E0D8] hover:bg-[#FFFFFF]/10 hover:text-[#FFFFFF]' ?>">Keranjang (<span class="js-cart-count"><?= (int) $headerCartCount ?></span>)</a>
    <a href="pesanan.php" class="px-4 py-2.5 rounded-xl text-[14px] font-semibold transition-colors <?= $activeNav === 'orders' ? 'bg-[#D95221] text-[#FFFFFF]' : 'text-[#D5E0D8] hover:bg-[#FFFFFF]/10 hover:text-[#FFFFFF]' ?>">Pesanan Saya</a>
    <?php if (is_owner()): ?>
      <a href="owner_orders.php" class="px-4 py-2.5 rounded-xl text-[14px] font-semibold text-[#F5B041] hover:bg-[#1B3123] transition-colors flex items-center gap-2">
        <?= icon_svg('receipt_long', 'text-[16px]') ?>
        <span>Panel Owner</span>
      </a>
    <?php endif; ?>
  </nav>
</header>

<?php if ($loggedInUser !== null): ?>
<!-- Modal Konfirmasi Keluar Akun Pelanggan -->
<div
  id="user-logout-modal"
  class="fixed inset-0 z-50 bg-[#0D1A12]/80 hidden items-center justify-center p-4"
  role="dialog"
  aria-modal="true"
  aria-labelledby="user-logout-title"
>
  <div class="bg-[#1B3123] rounded-2xl p-5 sm:p-7 max-w-[460px] w-full max-h-[90vh] overflow-y-auto text-[#FFFFFF] flex flex-col gap-5 border border-[#365C45]">
    <div class="flex items-start justify-between gap-4">
      <div class="flex items-center gap-3.5">
        <span class="w-11 h-11 rounded-full bg-[#D95221]/20 text-[#FF8A4D] inline-flex items-center justify-center shrink-0">
          <?= icon_svg('logout', 'text-[24px]') ?>
        </span>
        <div>
          <p class="font-normal text-[12px] leading-[16px] text-[#C8D8CE]">
            <?= e($loggedInUser['nama']) ?>
          </p>
          <h2 id="user-logout-title" class="font-semibold text-[18px] sm:text-[20px] leading-[26px] sm:leading-[28px] text-[#FFFFFF]">
            Keluar dari Akun Anda?
          </h2>
        </div>
      </div>
      <button
        type="button"
        data-close-modal="user-logout-modal"
        aria-label="Tutup dialog"
        class="w-9 h-9 rounded-full bg-[#14251A] border border-[#2C4A37] hover:bg-[#243F2E] text-[#D5E0D8] hover:text-[#FFFFFF] inline-flex items-center justify-center shrink-0 transition-colors duration-100 cursor-pointer"
      >
        <?= icon_svg('close', 'text-[16px]') ?>
      </button>
    </div>

    <div class="bg-[#14251A] border border-[#2C4A37] rounded-xl p-4">
      <p class="font-normal text-[14px] leading-[20px] text-[#D5E0D8] leading-relaxed">
        Sesi akun Anda akan diakhiri dan Anda akan diarahkan kembali ke halaman login.
      </p>
    </div>

    <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-3 pt-1">
      <button
        type="button"
        data-close-modal="user-logout-modal"
        class="inline-flex items-center justify-center px-5 py-3 rounded-full bg-[#284734] text-[#FFFFFF] hover:bg-[#365C45] border border-[#365C45] transition-colors duration-100 cursor-pointer"
      >
        <span class="font-semibold text-[12px] leading-[16px]">Batal</span>
      </button>
      <a
        href="logout.php"
        class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-[#D95221] text-[#FFFFFF] hover:bg-[#C0461A] transition-colors duration-100"
      >
        <?= icon_svg('logout', 'text-[16px]') ?>
        <span class="font-semibold text-[12px] leading-[16px]">Ya, Keluar</span>
      </a>
    </div>
  </div>
</div>
<?php endif; ?>
