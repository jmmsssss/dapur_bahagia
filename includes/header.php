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

<header class="sticky top-3 sm:top-4 z-30 px-3 sm:px-6 lg:px-14 pt-3 sm:pt-5 pointer-events-none">
  <div class="max-w-[1440px] 2xl:max-w-[1640px] mx-auto px-3.5 sm:px-6 lg:px-8 py-2.5 sm:py-3.5 rounded-full bg-[#14261B] border border-[#2C4A37] flex items-center justify-between gap-2 sm:gap-6 pointer-events-auto">
    <a href="index.php" class="flex items-center gap-2.5 sm:gap-3 shrink-0">
      <span class="w-9 h-9 sm:w-11 sm:h-11 rounded-full overflow-hidden border border-[#2C4A37] bg-[#DDD0C0] shrink-0">
        <img
          src="<?= e(BRAND_LOGO_URL) ?>"
          alt="Logo Dapur Bahagia"
          class="w-full h-full object-cover scale-[1.06] safe-img"
        />
      </span>
      <span class="font-semibold text-base sm:text-xl text-white whitespace-nowrap">
        Dapur Bahagia
      </span>
    </a>

    <nav class="hidden md:flex items-center gap-7 lg:gap-10" aria-label="Navigasi Pelanggan">
      <a href="index.php" class="<?= nav_link_class($activeNav === 'home') ?>">Beranda</a>
      <a href="menu.php" class="<?= nav_link_class($activeNav === 'catalog') ?>">Katalog Menu</a>
      <a href="pesanan.php" class="<?= nav_link_class($activeNav === 'orders') ?>">Pesanan Saya</a>
    </nav>

    <div class="flex items-center gap-2 sm:gap-3 shrink-0">
      <?php if (is_owner()): ?>
        <a
          href="owner_orders.php"
          class="hidden sm:flex items-center gap-1.5 px-3.5 lg:px-4 py-2 sm:py-2.5 rounded-full bg-nori-surface text-amber-accent border border-amber-accent/40 hover:bg-[#243F2E] transition-colors text-xs font-semibold whitespace-nowrap"
        >
          <?= icon_svg('receipt_long', 'text-[15px]') ?>
          <span>Panel Owner</span>
        </a>
      <?php endif; ?>

      <a
        href="keranjang.php"
        aria-label="Keranjang Belanja"
        class="flex items-center gap-1.5 sm:gap-2 px-3 sm:px-4 py-2 sm:py-2.5 rounded-full border text-white transition-colors whitespace-nowrap <?= $isCartPage
            ? 'bg-terracotta border-terracotta hover:bg-terracotta-hover'
            : 'bg-nori-surface border-[#2C4A37] hover:bg-[#243F2E]' ?>"
      >
        <?= icon_svg('shopping_cart', 'text-[16px]') ?>
        <span class="font-semibold text-[13px] leading-5 sm:text-sm">
          <span class="hidden sm:inline">Keranjang </span>(<span id="header-cart-badge" class="js-cart-count tabular-nums"><?= (int) $headerCartCount ?></span>)
        </span>
      </a>

      <?php if ($loggedInUser !== null): ?>
        <button
          type="button"
          id="btn-open-user-logout"
          aria-label="Keluar akun"
          class="flex items-center gap-1.5 px-3 sm:px-4 py-2 sm:py-2.5 rounded-full bg-[#243F2E] text-white border border-[#385C45] hover:bg-[#2E4F3A] transition-colors whitespace-nowrap"
        >
          <?= icon_svg('logout', 'text-[15px]') ?>
          <span class="font-semibold text-xs hidden sm:inline">Keluar</span>
        </button>
      <?php else: ?>
        <a
          href="login.php"
          aria-label="Masuk akun"
          class="flex items-center gap-1.5 px-3 sm:px-4 py-2 sm:py-2.5 rounded-full bg-[#243F2E] text-white border border-[#385C45] hover:bg-[#2E4F3A] transition-colors whitespace-nowrap"
        >
          <?= icon_svg('login', 'text-[15px]') ?>
          <span class="font-semibold text-xs hidden sm:inline">Masuk</span>
        </a>
      <?php endif; ?>

      <button
        type="button"
        id="btn-mobile-nav-toggle"
        aria-expanded="false"
        aria-controls="mobile-nav-panel"
        aria-label="Buka menu navigasi"
        class="md:hidden w-9 h-9 rounded-full bg-nori-surface border border-[#2C4A37] text-white hover:bg-[#243F2E] flex items-center justify-center transition-colors"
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
    <a href="index.php" class="px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors <?= $activeNav === 'home' ? 'bg-terracotta text-white' : 'text-[#D5E0D8] hover:bg-white/10 hover:text-white' ?>">Beranda</a>
    <a href="menu.php" class="px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors <?= $activeNav === 'catalog' ? 'bg-terracotta text-white' : 'text-[#D5E0D8] hover:bg-white/10 hover:text-white' ?>">Katalog Menu</a>
    <a href="keranjang.php" class="px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors <?= $isCartPage ? 'bg-terracotta text-white' : 'text-[#D5E0D8] hover:bg-white/10 hover:text-white' ?>">Keranjang (<span class="js-cart-count"><?= (int) $headerCartCount ?></span>)</a>
    <a href="pesanan.php" class="px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors <?= $activeNav === 'orders' ? 'bg-terracotta text-white' : 'text-[#D5E0D8] hover:bg-white/10 hover:text-white' ?>">Pesanan Saya</a>
    <?php if (is_owner()): ?>
      <a href="owner_orders.php" class="px-4 py-2.5 rounded-xl text-sm font-semibold text-amber-accent hover:bg-nori-surface transition-colors flex items-center gap-2">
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
  <div class="bg-nori-surface rounded-2xl p-5 sm:p-7 max-w-[460px] w-full max-h-[90vh] overflow-y-auto text-white flex flex-col gap-5 border border-[#365C45]">
    <div class="flex items-start justify-between gap-4">
      <div class="flex items-center gap-3.5">
        <span class="w-11 h-11 rounded-full bg-terracotta/20 text-[#FF8A4D] flex items-center justify-center shrink-0">
          <?= icon_svg('logout', 'text-[24px]') ?>
        </span>
        <div>
          <p class="text-xs text-[#C8D8CE]">
            <?= e($loggedInUser['nama']) ?>
          </p>
          <h2 id="user-logout-title" class="font-semibold text-lg sm:text-xl">
            Keluar dari Akun Anda?
          </h2>
        </div>
      </div>
      <button
        type="button"
        data-close-modal="user-logout-modal"
        aria-label="Tutup dialog"
        class="w-9 h-9 rounded-full bg-[#14251A] border border-[#2C4A37] hover:bg-[#243F2E] text-[#D5E0D8] hover:text-white flex items-center justify-center shrink-0 transition-colors"
      >
        <?= icon_svg('close', 'text-[16px]') ?>
      </button>
    </div>

    <div class="bg-[#14251A] border border-[#2C4A37] rounded-xl p-4">
      <p class="text-sm text-[#D5E0D8] leading-relaxed">
        Sesi akun Anda akan diakhiri dan Anda akan diarahkan kembali ke halaman login.
      </p>
    </div>

    <div class="flex flex-col-reverse sm:flex-row sm:items-center justify-end gap-3 pt-1">
      <button
        type="button"
        data-close-modal="user-logout-modal"
        class="flex items-center justify-center px-5 py-3 rounded-full bg-[#284734] hover:bg-[#365C45] border border-[#365C45] transition-colors font-semibold text-xs"
      >
        Batal
      </button>
      <a
        href="logout.php"
        class="flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-terracotta hover:bg-terracotta-hover transition-colors font-semibold text-xs"
      >
        <?= icon_svg('logout', 'text-[16px]') ?>
        Ya, Keluar
      </a>
    </div>
  </div>
</div>
<?php endif; ?>