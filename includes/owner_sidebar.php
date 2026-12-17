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

<div class="nori-canvas text-[#FFFFFF] font-normal min-h-screen flex flex-col">
  <main class="flex-1 mx-auto p-4 sm:p-6 lg:px-10 lg:py-8 flex flex-col gap-5 sm:gap-6 max-w-[1440px] 2xl:max-w-[1640px] w-full">
    <!-- Top Bar: Brand, Breadcrumb & Keluar -->
    <div class="flex flex-wrap items-center justify-between gap-3 sm:gap-4">
      <div class="flex items-center gap-2.5 sm:gap-4 min-w-0">
        <a href="owner_orders.php" class="flex items-center gap-2 sm:gap-2.5 shrink-0">
          <span class="w-8 h-8 rounded-full overflow-hidden border border-[#FFFFFF]/20 bg-[#4E3B2C] shrink-0 inline-flex items-center justify-center">
            <img
              src="<?= e(BRAND_LOGO_URL) ?>"
              alt="Logo Dapur Bahagia"
              class="w-full h-full object-cover scale-[1.06] grayscale safe-img"
            />
          </span>
          <span class="font-semibold text-[16px] sm:text-[18px] leading-[24px] text-[#FFFFFF] whitespace-nowrap shrink-0">
            Dapur Bahagia
          </span>
        </a>
        <span class="text-[#52525B] hidden sm:inline" aria-hidden="true">•</span>
        <div class="hidden sm:flex items-center gap-2 text-[14px] leading-[20px]">
          <span class="font-normal text-[#A1A1AA]">Owner</span>
          <span class="text-[#52525B]" aria-hidden="true">/</span>
          <span class="text-[#FFFFFF] font-semibold"><?= e($ownerBreadcrumb) ?></span>
        </div>
      </div>

      <div class="flex items-center gap-2 sm:gap-2.5 shrink-0">
        <a
          href="landing.php"
          aria-label="Lihat Toko"
          class="inline-flex items-center gap-1.5 px-3 sm:px-3.5 py-2 rounded-full bg-[#241210] hover:bg-[#2F1A17] border border-[#FFFFFF]/15 text-[#E4E4E7] font-semibold text-[12px] leading-[16px] transition-colors whitespace-nowrap shrink-0"
        >
          <?= icon_svg('storefront', 'text-[16px]') ?>
          <span class="hidden sm:inline">Lihat Toko</span>
        </a>
        <button
          type="button"
          id="btn-open-owner-logout"
          aria-label="Keluar"
          class="inline-flex items-center gap-1.5 sm:gap-2 px-3 sm:px-4 py-2 rounded-full bg-[#241210] hover:bg-[#DC2626] text-[#E4E4E7] hover:text-[#FFFFFF] border border-[#FFFFFF]/15 hover:border-[#EF4444] font-semibold text-[12px] leading-[16px] transition-colors whitespace-nowrap shrink-0 cursor-pointer"
        >
          <?= icon_svg('logout', 'text-[18px]') ?>
          <span>Keluar</span>
        </button>
      </div>
    </div>

    <!-- Page Title, Toolbar & Underline Tabs -->
    <header class="flex flex-col gap-4 sm:gap-5 border-b border-[#FFFFFF]/15">
      <div class="flex flex-wrap items-center justify-between gap-3 sm:gap-4">
        <div class="flex flex-col gap-1">
          <h1 class="font-semibold text-[24px] leading-[32px] sm:text-[32px] sm:leading-[40px] tracking-[-0.25px] text-[#FFFFFF]">
            <?= e($ownerPageTitle) ?>
          </h1>
        </div>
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
            class="pb-3 border-b-2 text-[14px] leading-[20px] whitespace-nowrap shrink-0 transition-colors <?= $isActive
                ? 'border-[#FFFFFF] text-[#FFFFFF] font-semibold'
                : 'border-transparent text-[#A1A1AA] hover:text-[#FFFFFF] font-normal' ?>"
          >
            <?= e($tab['label']) ?>
          </a>
        <?php endforeach; ?>
      </nav>
    </header>
