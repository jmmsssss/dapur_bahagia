<?php
require_once __DIR__ . '/../config/akses.php';
require_once __DIR__ . '/../class/Menu.php';

$activeNav = $activeNav ?? 'home';
$loggedInUser = current_user();
$headerCartCount = 0;

if ($loggedInUser !== null) { // sesuaikan isi cart dengan current_user
    $menuHeaderModel = new Menu();
    $headerCartCount = $menuHeaderModel->getCartCount($loggedInUser['id']);
}

$isCartPage = in_array($activeNav, ['cart', 'checkout', 'payment'], true); // cek page yg dibuka adalah proses lanjutan keranjang
function nav_link_class(bool $active): string
{
    return 'font-semibold text-sm whitespace-nowrap transition-colors '
        . ($active ? 'text-white' : 'text-nori-muted hover:text-white');
}
?>
<div id="toast-container" class="fixed top-4 inset-x-4 sm:inset-x-auto sm:top-6 sm:right-6 z-[60] flex flex-col gap-2.5 sm:w-full sm:max-w-sm pointer-events-none" aria-live="polite"></div>

<header class="sticky top-3 z-30 px-4 lg:px-14 pt-3 pointer-events-none">
    <div class="max-w-[1440px] mx-auto px-3 sm:px-6 py-2.5 rounded-full bg-nori-dark border border-nori-border flex items-center justify-between gap-2 pointer-events-auto">
        <a href="index.php" class="flex items-center gap-2.5 shrink-0">
            <span class="w-9 h-9 rounded-full overflow-hidden border border-nori-border bg-[#DDD0C0] shrink-0">
                <img
                    src="<?= e(BRAND_LOGO_URL) ?>"
                    alt="Logo Dapur Bahagia"
                    class="w-full h-full object-cover safe-img" />
            </span>
            <span class="font-semibold text-base lg:text-xl text-white whitespace-nowrap">
                Dapur Bahagia
            </span>
        </a>

        <nav class="hidden md:flex items-center gap-8" aria-label="Navigasi Pelanggan">
            <a href="index.php" class="<?= nav_link_class($activeNav === 'home') ?>">Beranda</a>
            <a href="menu.php" class="<?= nav_link_class($activeNav === 'catalog') ?>">Katalog Menu</a>
            <a href="pesanan.php" class="<?= nav_link_class($activeNav === 'orders') ?>">Pesanan Saya</a>
        </nav>

        <div class="flex items-center gap-2 shrink-0">
            <?php if (is_owner()): ?>
                <a
                    href="owner_orders.php"
                    class="hidden sm:flex items-center gap-1.5 px-4 py-2 rounded-full bg-nori-surface text-amber-accent border border-amber-accent/40 hover:bg-nori-hover transition-colors text-xs font-semibold whitespace-nowrap">
                    <?= icon_svg('receipt_long', 'text-sm') ?>
                    <span>Panel Owner</span>
                </a>
            <?php endif; ?>

            <a
                href="keranjang.php"
                aria-label="Keranjang Belanja"
                class="flex items-center gap-1.5 px-3 sm:px-4 py-2 rounded-full border text-white transition-colors whitespace-nowrap <?= $isCartPage
                    ? 'bg-terracotta border-terracotta hover:bg-terracotta-hover'
                    : 'bg-nori-surface border-nori-border hover:bg-nori-hover' ?>">
                <?= icon_svg('shopping_cart', 'text-base') ?>
                <span class="font-semibold text-sm">
                    <span class="hidden sm:inline">Keranjang </span>(<span id="header-cart-badge" class="js-cart-count"><?= (int) $headerCartCount ?></span>)
                </span>
            </a>

            <?php if ($loggedInUser !== null): ?>
                <button
                    type="button"
                    id="btn-open-user-logout"
                    aria-label="Keluar akun"
                    class="flex items-center gap-1.5 px-3 sm:px-4 py-2 rounded-full bg-nori-hover text-white border border-[#385C45] hover:bg-[#2E4F3A] transition-colors whitespace-nowrap">
                    <?= icon_svg('logout', 'text-sm') ?>
                    <span class="font-semibold text-xs hidden sm:inline">Keluar</span>
                </button>
            <?php else: ?>
                <a
                    href="login.php"
                    aria-label="Masuk akun"
                    class="flex items-center gap-1.5 px-3 sm:px-4 py-2 rounded-full bg-nori-hover text-white border border-[#385C45] hover:bg-[#2E4F3A] transition-colors whitespace-nowrap">
                    <?= icon_svg('login', 'text-sm') ?>
                    <span class="font-semibold text-xs hidden sm:inline">Masuk</span>
                </a>
            <?php endif; ?>

            <button
                type="button"
                id="btn-mobile-nav-toggle"
                aria-expanded="false"
                aria-controls="mobile-nav-panel"
                aria-label="Buka menu navigasi"
                class="md:hidden w-9 h-9 rounded-full bg-nori-surface border border-nori-border text-white hover:bg-nori-hover flex items-center justify-center transition-colors">
                <?= icon_svg('menu', 'text-lg', 'mobile-nav-icon') ?>
            </button>
        </div>
    </div>

    <!-- Navigasi Mobile / Tablet Portrait -->
    <nav
        id="mobile-nav-panel"
        class="hidden md:hidden mt-2 p-2 rounded-2xl bg-nori-dark border border-nori-border flex-col gap-1 pointer-events-auto"
        aria-label="Navigasi Mobile">
        <a href="index.php" class="px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors <?= $activeNav === 'home' ? 'bg-terracotta text-white' : 'text-nori-muted hover:bg-white/10 hover:text-white' ?>">Beranda</a>
        <a href="menu.php" class="px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors <?= $activeNav === 'catalog' ? 'bg-terracotta text-white' : 'text-nori-muted hover:bg-white/10 hover:text-white' ?>">Katalog Menu</a>
        <a href="keranjang.php" class="px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors <?= $isCartPage ? 'bg-terracotta text-white' : 'text-nori-muted hover:bg-white/10 hover:text-white' ?>">Keranjang (<span class="js-cart-count"><?= (int) $headerCartCount ?></span>)</a>
        <a href="pesanan.php" class="px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors <?= $activeNav === 'orders' ? 'bg-terracotta text-white' : 'text-nori-muted hover:bg-white/10 hover:text-white' ?>">Pesanan Saya</a>
        <?php if (is_owner()): ?>
            <a href="owner_orders.php" class="px-4 py-2.5 rounded-xl text-sm font-semibold text-amber-accent hover:bg-nori-surface transition-colors flex items-center gap-2">
                <?= icon_svg('receipt_long', 'text-base') ?>
                <span>Panel Owner</span>
            </a>
        <?php endif; ?>
    </nav>
</header>

<?php if ($loggedInUser !== null): ?>
    <!-- Modal Konfirmasi Keluar Akun Pelanggan -->
    <div
        id="user-logout-modal"
        class="fixed inset-0 z-50 bg-nori-backdrop/80 hidden items-center justify-center p-4"
        role="dialog"
        aria-modal="true"
        aria-labelledby="user-logout-title">
        <div class="bg-nori-surface rounded-2xl p-6 max-w-md w-full text-white flex flex-col gap-5 border border-[#385C45]">
            <div class="flex items-start justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="w-10 h-10 rounded-full bg-terracotta/20 text-[#FF8A4D] flex items-center justify-center shrink-0">
                        <?= icon_svg('logout', 'text-2xl') ?>
                    </span>
                    <div>
                        <p class="text-xs text-nori-muted"><?= e($loggedInUser['nama']) ?></p>
                        <h2 id="user-logout-title" class="font-semibold text-lg">Keluar dari Akun Anda?</h2>
                    </div>
                </div>
                <button
                    type="button"
                    data-close-modal="user-logout-modal"
                    aria-label="Tutup dialog"
                    class="w-9 h-9 rounded-full bg-nori-dark border border-nori-border hover:bg-nori-hover text-nori-muted hover:text-white flex items-center justify-center shrink-0 transition-colors">
                    <?= icon_svg('close', 'text-base') ?>
                </button>
            </div>

            <div class="bg-nori-dark border border-nori-border rounded-xl p-4">
                <p class="text-sm text-nori-muted">
                    Sesi akun Anda akan diakhiri dan Anda akan diarahkan kembali ke halaman login.
                </p>
            </div>

            <div class="flex justify-end gap-3">
                <button
                    type="button"
                    data-close-modal="user-logout-modal"
                    class="px-5 py-2.5 rounded-full bg-nori-hover hover:bg-[#2E4F3A] border border-[#385C45] transition-colors font-semibold text-xs">
                    Batal
                </button>
                <a
                    href="logout.php"
                    class="flex items-center gap-2 px-5 py-2.5 rounded-full bg-terracotta hover:bg-terracotta-hover transition-colors font-semibold text-xs">
                    <?= icon_svg('logout', 'text-base') ?>
                    Ya, Keluar
                </a>
            </div>
        </div>
    </div>
<?php endif; ?>