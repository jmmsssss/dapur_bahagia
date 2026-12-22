<?php

use Menu;
require_once __DIR__ . '/config/akses.php';
require_once __DIR__ . '/class/Menu.php';

$menuModel = new Menu();
$allMenus  = $menuModel->getAllWithVariants();

$featuredMenus = array_slice($allMenus, 0, 4);

$pageTitle = 'Dapur Bahagia — Dimsum Mentai Hangat dari Kukusan';
?>
<!doctype html>
<html lang="id">

<head>
    <?php require __DIR__ . '/includes/styles.php'; ?>
</head>

<body class="bg-nori-dark text-[#231F1D]">

    <!-- Container 1: Navbar + Hero -->
    <div class="min-h-screen flex flex-col nori-bg">
        <?php
        $activeNav = 'home';
        require __DIR__ . '/includes/header.php';
        ?>

        <section class="flex-1 flex items-center text-white">
            <div class="w-full max-w-[1440px] mx-auto px-6 lg:px-14 py-12 grid lg:grid-cols-2 gap-10 items-center">
                <div class="flex flex-col gap-5">
                    <h1 class="font-semibold text-4xl lg:text-5xl lg:leading-tight">
                        Dimsum Mentai <span class="text-terracotta">Hangat</span>, Langsung dari Kukusan.
                    </h1>

                    <p class="text-sm sm:text-base text-nori-muted max-w-lg">
                        Olahan ayam paha fillet dan udang segar berpadu saus mentai gurih yang di-torch
                        setiap batch. Pesan mudah, bayar via Transfer Bank atau COD.
                    </p>

                    <div class="flex flex-wrap gap-3">
                        <a
                            href="menu.php"
                            class="flex items-center gap-3 pl-6 pr-3 py-3 rounded-full bg-terracotta hover:bg-terracotta-hover transition-colors font-semibold text-sm">
                            <span>Lihat Semua Menu</span>
                            <span class="w-8 h-8 rounded-full bg-white text-terracotta flex items-center justify-center">
                                <?= icon_svg('north_east', 'text-[16px]') ?>
                            </span>
                        </a>
                        <a
                            href="pesanan.php"
                            class="flex items-center px-6 py-3 rounded-full bg-nori-hover border border-[#385C45] hover:bg-[#2E4F3A] transition-colors font-semibold text-sm">
                            Lacak Pesanan
                        </a>
                    </div>
                </div>

                <!-- Hero Image -->
                <div class="aspect-[4/3] rounded-3xl overflow-hidden bg-nori-dark">
                    <img
                        src="images/dimsum-mentai.jpg"
                        alt="Dimsum Mentai Spesial Dapur Bahagia"
                        class="w-full h-full object-cover" />
                </div>
            </div>
        </section>
    </div>

    <!-- Container 2: Katalog Menu -->
    <main>
        <section class="sandstone-bg py-16">
            <div class="max-w-[1440px] mx-auto px-6 lg:px-14 flex flex-col gap-6">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <h2 class="font-semibold text-2xl sm:text-3xl text-nori-surface">
                            Katalog Menu
                        </h2>
                        <p class="text-sm mt-1">
                            Klik salah satu menu untuk memilih varian porsi dan saus pilihan Anda.
                        </p>
                    </div>
                    <a
                        href="menu.php"
                        class="flex items-center gap-1.5 font-semibold text-sm text-nori-surface hover:text-terracotta transition-colors">
                        <span>Lihat Semua (<?= count($allMenus) ?>)</span>
                        <?= icon_svg('arrow_forward', 'text-[16px]') ?>
                    </a>
                </div>

                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    <?php foreach ($featuredMenus as $menu): ?>
                        <article class="bg-nori-surface border border-nori-border rounded-2xl overflow-hidden flex flex-col text-white">
                            <a href="menu_detail.php?id=<?= (int) $menu['id'] ?>" class="h-56 bg-nori-dark overflow-hidden block">
                                <img
                                    src="<?= e($menu['foto']) ?>"
                                    alt="<?= e($menu['nama']) ?> Dapur Bahagia"
                                    class="w-full h-full object-cover <?= e($menu['object_position']) ?>" />
                            </a>
                            <div class="p-5 flex flex-col gap-1.5 flex-1">
                                <h3 class="font-semibold">
                                    <?= e($menu['nama']) ?>
                                </h3>
                                <p class="text-xs text-nori-muted">
                                    <?= e($menu['subtitle']) ?>
                                </p>
                                <footer class="pt-4 mt-auto flex items-center justify-between gap-2">
                                    <span class="font-semibold whitespace-nowrap">
                                        <?= e(format_rupiah($menu['harga'])) ?>
                                    </span>
                                    <a
                                        href="menu_detail.php?id=<?= (int) $menu['id'] ?>"
                                        class="flex items-center gap-1 px-3.5 py-1.5 rounded-full bg-terracotta hover:bg-terracotta-hover transition-colors font-semibold text-xs whitespace-nowrap">
                                        <span>Lihat Detail</span>
                                        <?= icon_svg('arrow_forward', 'text-[12px]') ?>
                                    </a>
                                </footer>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Section 3: Event / Bulk Order Banner -->
        <section class="relative flex items-center justify-center overflow-hidden py-24 px-6 bg-[#0F1D14]">
            <img
                src="<?= e(BRAND_EVENT_URL) ?>"
                alt="Puluhan loyang dimsum mentai panggang Dapur Bahagia"
                class="absolute inset-0 w-full h-full object-cover" />
            <div class="absolute inset-0 bg-[#0F1D14]/80"></div>

            <div class="relative z-10 max-w-3xl flex flex-col items-center text-center gap-6">
                <div class="flex items-center gap-4" aria-hidden="true">
                    <svg class="w-7 h-7 text-amber-accent" viewBox="0 0 28 28" fill="currentColor">
                        <path d="M14 0L17.2 10.8L28 14L17.2 17.2L14 28L10.8 17.2L0 14L10.8 10.8L14 0Z" />
                    </svg>
                    <span class="w-6 h-6 rounded-full border-4 border-[#F8F3E8]/45"></span>
                    <svg class="w-7 h-7 text-amber-accent" viewBox="0 0 28 28" fill="currentColor">
                        <path d="M14 0L17.2 10.8L28 14L17.2 17.2L14 28L10.8 17.2L0 14L10.8 10.8L14 0Z" />
                    </svg>
                </div>

                <h2 class="font-semibold text-3xl lg:text-6xl lg:leading-tight text-white">
                    Loyang hangat<br />siap menemani<br />acara spesial Anda.
                </h2>

                <a
                    href="menu.php"
                    class="px-8 py-3.5 rounded-full bg-terracotta hover:bg-terracotta-hover text-white transition-colors font-semibold text-sm">
                    Pesan Paket Acara
                </a>
            </div>
        </section>
    </main>

    <footer class="nori-bg text-white">
        <div class="max-w-[1440px] mx-auto px-6 lg:px-14 py-8 grid md:grid-cols-3 gap-8">
            <div class="flex flex-col gap-4">
                <h3 class="font-semibold tracking-wider uppercase">
                    Tentang Dapur Bahagia
                </h3>
                <p class="text-xs text-nori-muted">
                    Dapur Bahagia menyajikan dimsum mentai dan olahan kukus artisanal yang dibuat segar
                    setiap hari dengan bahan ayam paha fillet dan udang pilihan.
                </p>
                <p class="text-xs text-nori-muted">
                    100% Halal, di-torch langsung setiap batch pre-order agar selalu hangat saat tiba di
                    meja Anda.
                </p>
            </div>

            <div class="flex flex-col gap-4">
                <h3 class="font-semibold tracking-wider uppercase">
                    Hubungi Kami
                </h3>
                <ul class="flex flex-col gap-3.5 text-xs text-nori-muted">
                    <li class="flex items-start gap-3">
                        <?= icon_svg('home', 'text-[16px] text-terracotta mt-0.5') ?>
                        <span>Jl. Pahlawan No. 48, Sidokumpul, Sidoarjo</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <?= icon_svg('mail', 'text-[16px] text-terracotta') ?>
                        <span>halo@dapur-bahagia.id</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <?= icon_svg('call', 'text-[16px] text-terracotta') ?>
                        <span>+62 812 8890 4412</span>
                    </li>
                </ul>
            </div>

            <div class="flex flex-col gap-4">
                <h3 class="font-semibold tracking-wider uppercase">
                    Jam Operasional
                </h3>
                <div class="text-xs">
                    <div class="flex justify-between py-2.5 border-b border-white/35">
                        <span class="text-nori-muted">Senin – Kamis:</span>
                        <span>09.00 – 20.00 WIB</span>
                    </div>
                    <div class="flex justify-between py-2.5 border-b border-white/35">
                        <span class="text-nori-muted">Jumat – Sabtu:</span>
                        <span>09.00 – 21.00 WIB</span>
                    </div>
                    <div class="flex justify-between py-2.5 border-b border-white/35">
                        <span class="text-nori-muted">Minggu:</span>
                        <span>10.00 – 19.00 WIB</span>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        window.DB_THEME = 'customer';
    </script>
    <script src="assets/app.js"></script>
</body>

</html>