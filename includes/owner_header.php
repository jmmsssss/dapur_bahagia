<?php
require_once __DIR__ . '/../config/akses.php';

$ownerActiveTab      = $ownerActiveTab ?? 'orders';
$ownerBreadcrumb     = $ownerBreadcrumb ?? 'Pesanan';
$ownerPageTitle      = $ownerPageTitle ?? 'Kelola Pesanan';
$ownerToolbarHtml    = $ownerToolbarHtml ?? '';

$ownerTabs = [
    ['key' => 'orders', 'label' => 'Pesanan', 'href' => 'owner_orders.php'],
    ['key' => 'menu',   'label' => 'Menu',    'href' => 'owner_menu.php'],
];
?>
<div id="toast-container" class="fixed top-4 inset-x-4 sm:inset-x-auto sm:top-6 sm:right-6 z-[60] flex flex-col gap-2.5 sm:w-full sm:max-w-sm pointer-events-none" aria-live="polite"></div>

<div class="nori-canvas text-white min-h-screen flex flex-col">
  <main class="flex-1 mx-auto p-4 sm:p-6 lg:px-10 lg:py-8 flex flex-col gap-5 sm:gap-6 max-w-[1440px] 2xl:max-w-[1640px] w-full">
    <!-- Top Bar: Brand, Breadcrumb & Keluar -->
    <div class="flex flex-wrap items-center justify-between gap-3 sm:gap-4">
      <div class="flex items-center gap-2.5 sm:gap-4 min-w-0">
        <a href="owner_orders.php" class="flex items-center gap-2 sm:gap-2.5 shrink-0">
          <span class="w-8 h-8 rounded-full overflow-hidden border border-white/20 bg-[#4E3B2C] shrink-0">
            <img
              src="<?= e(BRAND_LOGO_URL) ?>"
              alt="Logo Dapur Bahagia"
              class="w-full h-full object-cover grayscale safe-img" />
          </span>
          <span class="font-semibold text-base lg:text-lg whitespace-nowrap">
            Dapur Bahagia
          </span>
        </a>
        <span class="text-zinc-600 hidden sm:inline" aria-hidden="true">•</span>
        <div class="hidden sm:flex items-center gap-2 text-sm">
          <span class="text-zinc-400">Owner</span>
          <span class="text-zinc-600" aria-hidden="true">/</span>
          <span class="font-semibold"><?= e($ownerBreadcrumb) ?></span>
        </div>
      </div>

      <div class="flex items-center gap-2 sm:gap-2.5 shrink-0">
        <a
          href="index.php"
          aria-label="Lihat Toko"
          class="flex items-center gap-1.5 px-3 sm:px-3.5 py-2 rounded-full bg-owner-surface hover:bg-owner-hover border border-white/15 text-zinc-200 font-semibold text-xs transition-colors whitespace-nowrap">
          <?= icon_svg('storefront', 'text-base') ?>
          <span class="hidden sm:inline">Lihat Toko</span>
        </a>
        <button
          type="button"
          id="btn-open-owner-logout"
          aria-label="Keluar"
          class="flex items-center gap-1.5 sm:gap-2 px-3 sm:px-4 py-2 rounded-full bg-owner-surface hover:bg-red-600 text-zinc-200 hover:text-white border border-white/15 hover:border-red-500 font-semibold text-xs transition-colors whitespace-nowrap">
          <?= icon_svg('logout', 'text-lg') ?>
          <span>Keluar</span>
        </button>
      </div>
    </div>

    <!-- Page Title, Toolbar & Underline Tabs -->
    <header class="flex flex-col gap-4 sm:gap-5 border-b border-white/15">
      <div class="flex flex-wrap items-center justify-between gap-3 sm:gap-4">
        <h1 class="font-semibold text-2xl lg:text-3xl">
          <?= e($ownerPageTitle) ?>
        </h1>
        <?php if ($ownerToolbarHtml !== ''): ?>
          <div class="flex flex-wrap items-center gap-2.5 sm:gap-3 w-full lg:w-auto">
            <?= $ownerToolbarHtml ?>
          </div>
        <?php endif; ?>
      </div>

      <nav class="flex items-center gap-5 sm:gap-7 -mb-px overflow-x-auto" aria-label="Navigasi Owner">
        <?php foreach ($ownerTabs as $tab): ?>
          <?php $isActive = $ownerActiveTab === $tab['key']; ?>
          <a
            href="<?= e($tab['href']) ?>"
            <?= $isActive ? 'aria-current="page"' : '' ?>
            class="pb-3 border-b-2 text-sm whitespace-nowrap shrink-0 transition-colors <?= $isActive
                ? 'border-white text-white font-semibold'
                : 'border-transparent text-zinc-400 hover:text-white' ?>">
            <?= e($tab['label']) ?>
          </a>
        <?php endforeach; ?>
      </nav>
    </header>