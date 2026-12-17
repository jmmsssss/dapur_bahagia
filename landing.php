<?php
require_once __DIR__ . '/config/akses.php';
require_once __DIR__ . '/class/Menu.php';

$menuModel = new Menu();
$allMenus  = $menuModel->getAllWithVariants();

$featuredMenus = [];
$birthdayMenu  = null;
foreach ($allMenus as $m) {
    if (stripos((string) ($m['badge'] ?? ''), 'paket') !== false || stripos((string) ($m['nama'] ?? ''), 'birthday') !== false) {
        if ($birthdayMenu === null) {
            $birthdayMenu = $m;
        }
        continue;
    }
    if (count($featuredMenus) < 4) {
        $featuredMenus[] = $m;
    }
}
if ($birthdayMenu === null && !empty($allMenus)) {
    $birthdayMenu = $allMenus[0];
}

$heroSlides = [
    ['src' => BRAND_HERO_URL, 'alt' => 'Dimsum Mentai Spesial Dapur Bahagia'],
    [
        'src' => 'images/salmon-mentai.jpg',
        'alt' => 'Salmon Mentai Torch Dapur Bahagia',
    ],
    [
        'src' => 'images/beef-mentai.jpg',
        'alt' => 'Beef Mentai Panggang Dapur Bahagia',
    ],
];

$birthdayImg = $birthdayMenu['foto'] ?? 'images/birthday-mentai.jpg';
$birthdayId  = (int) ($birthdayMenu['id'] ?? 0);

$pageTitle = 'Dapur Bahagia — Dimsum Mentai Hangat dari Kukusan';
?>
<!doctype html>
<html lang="id">
<head>
  <?php require __DIR__ . '/includes/styles.php'; ?>
</head>
<body class="bg-[#F8F3E8] text-[#231F1D] font-normal min-h-screen flex flex-col">
  <!-- SVG Clip Path matching hero notch shape -->
  <svg width="0" height="0" class="absolute pointer-events-none" aria-hidden="true">
    <defs>
      <clipPath id="hero-notch" clipPathUnits="objectBoundingBox">
        <path d="M 0.05,0 L 0.95,0 Q 1,0 1,0.06 L 1,0.94 Q 1,1 0.95,1 L 0.20,1 Q 0.14,1 0.14,0.93 L 0.14,0.79 Q 0.14,0.73 0.09,0.69 L 0.04,0.65 Q 0,0.61 0,0.55 L 0,0.06 Q 0,0 0.05,0 Z" />
      </clipPath>
    </defs>
  </svg>

  <!-- Container 1: Full Viewport (Navbar + Hero + PO Banner) -->
  <div class="min-h-[100svh] w-full flex flex-col nori-bg">
    <?php
      $activeNav = 'home';
      require __DIR__ . '/includes/header.php';
    ?>

    <section class="flex-1 flex flex-col justify-between text-[#FFFFFF]">
      <div class="flex-1 flex items-center">
        <div class="w-full max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-14 py-8 sm:py-10 lg:py-12 grid grid-cols-1 lg:grid-cols-12 gap-8 sm:gap-10 lg:gap-12 items-center">
          <div class="lg:col-span-6 flex flex-col gap-5 sm:gap-6">
            <h1 class="font-semibold text-[28px] leading-[36px] sm:text-[40px] sm:leading-[48px] lg:text-[3.25rem] xl:text-[3.5rem] lg:leading-[1.12] tracking-[-0.015em] text-[#FFFFFF] text-balance">
              Dimsum Mentai <span class="text-[#D95221]">Hangat</span>, Langsung dari Kukusan.
            </h1>

            <p class="font-normal text-[14px] sm:text-[16px] leading-[22px] sm:leading-[24px] text-[#D5E0D8] max-w-prose text-pretty">
              Olahan ayam paha fillet dan udang segar berpadu saus mentai gurih yang di-torch
              setiap batch. Pesan mudah, bayar via Transfer Bank atau COD.
            </p>

            <div class="flex flex-wrap items-center gap-3 sm:gap-4 pt-1">
              <a
                href="menu.php"
                class="inline-flex items-center gap-3 pl-5 sm:pl-6 pr-2.5 sm:pr-3 py-2.5 sm:py-3 rounded-full bg-[#D95221] text-[#FFFFFF] hover:bg-[#C0461A] transition-colors duration-100"
              >
                <span class="font-semibold text-[13px] sm:text-[14px] leading-[20px]">Lihat Semua Menu</span>
                <span class="w-8 h-8 rounded-full bg-[#FFFFFF] text-[#D95221] inline-flex items-center justify-center">
                  <?= icon_svg('north_east', 'text-[16px]') ?>
                </span>
              </a>
              <a
                href="pesanan.php"
                class="inline-flex items-center justify-center px-5 sm:px-7 py-3 sm:py-3.5 rounded-full bg-[#243F2E] text-[#FFFFFF] border border-[#385C45] hover:bg-[#2E4F3A] transition-colors duration-100"
              >
                <span class="font-semibold text-[13px] sm:text-[14px] leading-[20px]">Lacak Pesanan</span>
              </a>
            </div>
          </div>

          <!-- Notched Hero Image -->
          <div class="lg:col-span-6 flex flex-col items-center justify-center gap-3.5 sm:gap-4">
            <div class="w-full max-w-[540px] lg:max-w-none aspect-[4/3] hero-notch-shape overflow-hidden bg-[#14251A]">
              <img
                id="hero-slide-img"
                src="<?= e($heroSlides[0]['src']) ?>"
                alt="<?= e($heroSlides[0]['alt']) ?>"
                class="w-full h-full object-cover transition-opacity duration-200 safe-img"
              />
            </div>
            <div class="flex items-center justify-center gap-2 pt-1">
              <?php foreach ($heroSlides as $idx => $s): ?>
                <button
                  type="button"
                  data-slide-idx="<?= $idx ?>"
                  data-src="<?= e($s['src']) ?>"
                  data-alt="<?= e($s['alt']) ?>"
                  aria-label="Tampilkan foto hero <?= $idx + 1 ?>"
                  class="hero-dot h-1.5 rounded-full transition-all duration-150 cursor-pointer <?= $idx === 0 ? 'w-8 bg-[#D95221]' : 'w-4 bg-[#2C4A37] hover:bg-[#4E6E52]' ?>"
                ></button>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>

      <!-- Delivery Service Info Banner -->
      <div class="border-t border-[#2C4A37] bg-[#15281C]">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-14 py-4 sm:py-5 flex flex-wrap items-center justify-between gap-3 sm:gap-4">
          <div class="flex flex-wrap items-center gap-2 sm:gap-2.5">
            <span class="font-semibold text-[13px] sm:text-[14px] leading-[20px] text-[#4ADE80]">
              Pengiriman Wilayah Sidoarjo •
            </span>
            <p class="font-normal text-[13px] sm:text-[14px] leading-[20px] text-[#FFFFFF]">
              Dibuat segar setiap hari • Pengiriman pukul <span class="font-semibold">16.00 – 19.00 WIB</span>
              <span class="text-[#D5E0D8]">khusus area Sidoarjo</span>
            </p>
          </div>
          <a
            href="menu.php"
            class="inline-flex items-center gap-1.5 font-semibold text-[12px] leading-[16px] text-[#FFFFFF] bg-[#D95221] hover:bg-[#C0461A] px-5 py-2.5 rounded-full transition-colors duration-100 shrink-0"
          >
            <span>Pesan Sekarang</span>
            <?= icon_svg('arrow_forward', 'text-[14px]') ?>
          </a>
        </div>
      </div>
    </section>
  </div>

  <!-- Container 2: Katalog Menu -->
  <main class="w-full flex flex-col">
    <section class="sandstone-bg w-full flex flex-col justify-center py-12 sm:py-16 lg:py-20">
      <div class="w-full max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-14 flex flex-col gap-7 sm:gap-9">
        <div class="flex flex-col gap-5 sm:gap-6">
          <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
              <h2 class="font-semibold text-[24px] leading-[32px] sm:text-[32px] sm:leading-[40px] tracking-[-0.01em] text-[#1B3123]">
                Katalog Menu
              </h2>
              <p class="font-normal text-[13px] sm:text-[14px] leading-[20px] text-[#231F1D] mt-1">
                Klik salah satu menu untuk memilih varian porsi dan saus pilihan Anda.
              </p>
            </div>
            <a
              href="menu.php"
              class="inline-flex items-center gap-1.5 font-semibold text-[13px] sm:text-[14px] leading-[20px] text-[#1B3123] hover:text-[#D95221] transition-colors"
            >
              <span>Lihat Semua (<?= count($allMenus) ?>)</span>
              <?= icon_svg('arrow_forward', 'text-[16px]') ?>
            </a>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 items-stretch">
            <?php foreach ($featuredMenus as $menu): ?>
              <article class="bg-[#1B3123] border border-[#2C4A37] rounded-2xl overflow-hidden flex flex-col justify-between h-full">
                <a href="menu_detail.php?id=<?= (int) $menu['id'] ?>" class="relative h-[210px] sm:h-[250px] w-full bg-[#14251A] overflow-hidden block group">
                  <img
                    src="<?= e($menu['foto']) ?>"
                    alt="<?= e($menu['nama']) ?> Dapur Bahagia"
                    class="w-full h-full object-cover <?= e($menu['object_position']) ?> group-hover:scale-[1.03] transition-transform duration-200 safe-img"
                  />
                </a>
                <div class="p-5 flex flex-col gap-1.5 flex-1">
                  <h3 class="font-semibold text-[16px] leading-[24px] text-[#FFFFFF]">
                    <?= e($menu['nama']) ?>
                  </h3>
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
        </div>
      </div>
    </section>

    <!-- Section 3: Standalone Happy Birthday Menu Section -->
    <section class="relative w-full flex items-center nori-bg border-t border-[#2C4A37] overflow-hidden py-14 sm:py-20 lg:py-24">
      <svg class="absolute top-0 left-0 w-full h-24 pointer-events-none opacity-85" viewBox="0 0 1440 96" fill="none" preserveAspectRatio="none" aria-hidden="true">
        <path d="M-20,12 Q180,64 380,18 T780,26 T1180,20 T1460,36" stroke="#F5B041" stroke-opacity="0.32" stroke-width="1.5" />
        <circle cx="90" cy="36" r="4" fill="#F5B041" />
        <circle cx="240" cy="40" r="3.5" fill="#F8F3E8" />
        <circle cx="430" cy="22" r="4" fill="#F5B041" />
        <circle cx="620" cy="32" r="3.5" fill="#F8F3E8" />
        <circle cx="850" cy="28" r="4" fill="#F5B041" />
        <circle cx="1060" cy="20" r="3.5" fill="#F8F3E8" />
        <circle cx="1290" cy="28" r="4" fill="#F5B041" />
      </svg>

      <div class="relative z-10 w-full max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-14 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
        <!-- LEFT: Polaroid Photo Card + Pinned Wishes -->
        <div class="lg:col-span-6 flex justify-center py-4 sm:py-6">
          <div class="relative w-full max-w-[330px] sm:max-w-[390px] lg:max-w-[420px]">
            <svg class="absolute -top-7 left-1/2 -translate-x-1/2 z-20 w-10 h-12 sm:w-11 sm:h-14" viewBox="0 0 44 56" fill="none" aria-hidden="true">
              <path d="M22 18 C16 8, 5 10, 6 19 C7 26, 22 36, 22 36 C22 36, 37 26, 38 19 C39 10, 28 8, 22 18 Z" stroke="#F5B041" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" />
              <path d="M16 32 L16 46 C16 50, 28 50, 28 46 L28 31" stroke="#F5B041" stroke-width="2.4" stroke-linecap="round" />
            </svg>

            <div class="hidden md:flex flex-col items-center text-center gap-1 w-40 xl:w-44 bg-[#F8F3E8] text-[#1B3123] px-4 py-4 pt-5 rounded-xl rotate-6 absolute -top-8 -right-6 xl:-right-14 z-20 border border-[#D9CEBC]">
              <p class="font-script text-lg xl:text-xl leading-snug text-[#1B3123]">
                More Warmth,<br />More Joy,<br />More Smiles
              </p>
            </div>

            <div class="bg-[#F8F3E8] border border-[#D9CEBC] p-3.5 sm:p-4 pb-6 sm:pb-8 rounded-2xl -rotate-1 sm:-rotate-2">
              <div class="w-full aspect-square rounded-xl overflow-hidden bg-[#14251A]">
                <img
                  src="<?= e($birthdayImg) ?>"
                  alt="Dimsum Mentai Spesial Happy Birthday Dapur Bahagia"
                  class="w-full h-full object-cover object-[center_52%] safe-img"
                />
              </div>
              <div class="pt-4 sm:pt-5 flex items-center justify-center gap-2.5 px-2">
                <span class="font-script text-[1.6rem] sm:text-[2rem] leading-none text-[#1B3123]">
                  Happy Birthday to You
                </span>
              </div>
            </div>

            <div class="hidden md:flex flex-col items-center text-center gap-1 w-40 xl:w-44 bg-[#F6EFE2] text-[#1B3123] px-4 py-4 pt-5 rounded-xl -rotate-6 absolute bottom-12 -left-6 xl:-left-20 z-20 border border-[#D9CEBC]">
              <p class="font-script text-lg xl:text-xl leading-snug text-[#1B3123]">
                Wishing You<br />Endless Love<br />Every Year
              </p>
            </div>
          </div>
        </div>

        <!-- RIGHT: Special Message -->
        <div class="lg:col-span-6 flex flex-col items-start justify-center gap-4 sm:gap-5 relative pt-2">
          <div class="flex flex-col gap-1.5">
            <span class="font-script text-[2.75rem] sm:text-[3.75rem] md:text-[4.5rem] leading-[1.0] text-[#F5B041]">
              Happy Birthday
            </span>
            <h2 class="font-semibold text-[26px] leading-[34px] sm:text-[32px] sm:leading-[40px] md:text-[2.5rem] lg:text-[3rem] lg:leading-[1.12] tracking-[-0.015em] text-[#FFFFFF] text-balance pt-1">
              Kejutan Hangat untuk Hari Istimewa.
            </h2>
          </div>

          <p class="font-normal text-[14px] sm:text-[16px] leading-[22px] sm:leading-[24px] text-[#D5E0D8] max-w-prose text-pretty">
            Rayakan ulang tahun orang tersayang dengan loyang dimsum mentai panggang bertabur
            nori dan ukiran keju bertuliskan ucapan spesial. Dibuat segar setiap batch, siap
            dikirim hangat langsung ke meja perayaan.
          </p>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6 w-full max-w-[440px] py-2">
            <div class="border-t border-[#F5B041]/40 pt-3 flex flex-col gap-0.5">
              <span class="font-semibold text-[14px] text-[#F5B041]">Ukiran Keju</span>
              <span class="font-normal text-[12px] leading-[16px] text-[#D5E0D8]">Custom nama &amp; ucapan</span>
            </div>
            <div class="border-t border-[#F5B041]/40 pt-3 flex flex-col gap-0.5">
              <span class="font-semibold text-[14px] text-[#F5B041]">Kartu Ucapan</span>
              <span class="font-normal text-[12px] leading-[16px] text-[#D5E0D8]">Gratis pesan personal</span>
            </div>
          </div>

          <div class="flex flex-col items-start gap-2.5 pt-2">
            <a
              href="menu_detail.php?id=<?= (int) $birthdayId ?>"
              class="inline-flex items-center justify-center px-7 sm:px-8 py-3 sm:py-3.5 rounded-full bg-[#D95221] hover:bg-[#C0461A] text-[#FFFFFF] transition-colors duration-100"
            >
              <span class="font-semibold text-[13px] sm:text-[14px] leading-[20px]">Pesan Paket Ulang Tahun</span>
            </a>
            <p class="font-normal text-[12px] leading-[16px] text-[#A9BEB0] pl-1">
              Mulai dari <span class="text-[#F8F3E8] font-semibold tabular-nums"><?= e(format_rupiah($birthdayMenu['harga'] ?? 85000)) ?></span> / loyang
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- Section 4: Event / Bulk Order Banner -->
    <section class="relative w-full min-h-[420px] sm:min-h-[520px] lg:min-h-[68vh] flex items-center justify-center overflow-hidden border-t border-[#2C4A37] py-16 sm:py-24 px-4 sm:px-8 lg:px-14 bg-[#0F1D14]">
      <img
        src="<?= e(BRAND_EVENT_URL) ?>"
        alt="Puluhan loyang dimsum mentai panggang Dapur Bahagia"
        class="absolute inset-0 w-full h-full object-cover object-center pointer-events-none safe-img"
      />
      <div class="absolute inset-0 bg-[#0F1D14]/80 pointer-events-none"></div>

      <div class="relative z-10 max-w-[780px] mx-auto flex flex-col items-center text-center gap-6 sm:gap-8">
        <div class="flex items-center justify-center gap-4" aria-hidden="true">
          <svg class="w-6 h-6 sm:w-7 sm:h-7 text-[#F5B041]" viewBox="0 0 28 28" fill="currentColor">
            <path d="M14 0L17.2 10.8L28 14L17.2 17.2L14 28L10.8 17.2L0 14L10.8 10.8L14 0Z" />
          </svg>
          <span class="w-5 h-5 sm:w-6 sm:h-6 rounded-full border-[4px] sm:border-[5px] border-[#F8F3E8]/45 inline-block"></span>
          <svg class="w-6 h-6 sm:w-7 sm:h-7 text-[#F5B041]" viewBox="0 0 28 28" fill="currentColor">
            <path d="M14 0L17.2 10.8L28 14L17.2 17.2L14 28L10.8 17.2L0 14L10.8 10.8L14 0Z" />
          </svg>
        </div>

        <h2 class="font-semibold text-[28px] leading-[36px] sm:text-[40px] sm:leading-[48px] md:text-[3.25rem] lg:text-[4rem] lg:leading-[1.08] tracking-[-0.015em] text-[#FFFFFF] text-balance">
          Loyang hangat<br />siap menemani<br />acara spesial Anda.
        </h2>

        <a
          href="menu.php"
          class="inline-flex items-center justify-center px-8 sm:px-9 py-3.5 sm:py-4 rounded-full bg-[#D95221] hover:bg-[#C0461A] text-[#FFFFFF] transition-colors duration-100"
        >
          <span class="font-semibold text-[14px] leading-[20px]">Pesan Paket Acara</span>
        </a>
      </div>
    </section>

    <footer class="nori-bg border-t border-[#2C4A37] text-[#FFFFFF]">
      <div class="max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-14 py-8 sm:py-10 grid grid-cols-1 md:grid-cols-3 gap-8 sm:gap-10">
        <div class="flex flex-col gap-4">
          <h3 class="font-semibold text-[16px] leading-[24px] tracking-wider uppercase text-[#FFFFFF]">
            Tentang Dapur Bahagia
          </h3>
          <p class="font-normal text-[12px] leading-[16px] text-[#D5E0D8] text-pretty">
            Dapur Bahagia menyajikan dimsum mentai dan olahan kukus artisanal yang dibuat segar
            setiap hari dengan bahan ayam paha fillet dan udang pilihan.
          </p>
          <p class="font-normal text-[12px] leading-[16px] text-[#D5E0D8] text-pretty">
            100% Halal, di-torch langsung setiap batch pre-order agar selalu hangat saat tiba di
            meja Anda.
          </p>
          <div class="flex items-center gap-3 pt-1">
            <a
              href="https://wa.me/6281288904412"
              target="_blank"
              rel="noopener noreferrer"
              aria-label="WhatsApp Dapur Bahagia"
              class="w-10 h-10 rounded-full bg-[#FFFFFF] text-[#1B3123] hover:bg-[#D95221] hover:text-[#FFFFFF] inline-flex items-center justify-center transition-colors duration-100"
            >
              <?= icon_svg('chat', 'text-[20px]') ?>
            </a>
          </div>
        </div>

        <div class="flex flex-col gap-4">
          <h3 class="font-semibold text-[16px] leading-[24px] tracking-wider uppercase text-[#FFFFFF]">
            Hubungi Kami
          </h3>
          <ul class="flex flex-col gap-3.5">
            <li class="flex items-start gap-3">
              <?= icon_svg('home', 'text-[16px] text-[#D95221] mt-0.5') ?>
              <span class="font-normal text-[12px] leading-[16px] text-[#D5E0D8]">
                Jl. Pahlawan No. 48, Sidokumpul, Sidoarjo
              </span>
            </li>
            <li class="flex items-center gap-3">
              <?= icon_svg('mail', 'text-[16px] text-[#D95221]') ?>
              <span class="font-normal text-[12px] leading-[16px] text-[#D5E0D8]">
                halo@dapur-bahagia.id
              </span>
            </li>
            <li class="flex items-center gap-3">
              <?= icon_svg('call', 'text-[16px] text-[#D95221]') ?>
              <span class="font-normal text-[12px] leading-[16px] text-[#D5E0D8] tabular-nums">
                +62 812 8890 4412
              </span>
            </li>
          </ul>
        </div>

        <div class="flex flex-col gap-4">
          <h3 class="font-semibold text-[16px] leading-[24px] tracking-wider uppercase text-[#FFFFFF]">
            Jam Operasional
          </h3>
          <div class="flex flex-col">
            <div class="flex items-center justify-between py-2.5 border-b border-[#FFFFFF]/35">
              <span class="font-normal text-[12px] leading-[16px] text-[#D5E0D8]">Senin – Kamis:</span>
              <span class="font-normal text-[12px] leading-[16px] text-[#FFFFFF] tabular-nums">09.00 – 20.00 WIB</span>
            </div>
            <div class="flex items-center justify-between py-2.5 border-b border-[#FFFFFF]/35">
              <span class="font-normal text-[12px] leading-[16px] text-[#D5E0D8]">Jumat – Sabtu:</span>
              <span class="font-normal text-[12px] leading-[16px] text-[#FFFFFF] tabular-nums">09.00 – 21.00 WIB</span>
            </div>
            <div class="flex items-center justify-between py-2.5 border-b border-[#FFFFFF]/35">
              <span class="font-normal text-[12px] leading-[16px] text-[#D5E0D8]">Minggu:</span>
              <span class="font-normal text-[12px] leading-[16px] text-[#FFFFFF] tabular-nums">10.00 – 19.00 WIB</span>
            </div>
          </div>
        </div>
      </div>

      <div class="bg-[#14251A] border-t border-[#2C4A37] py-4 px-4 sm:px-8 text-center">
        <p class="font-normal text-[12px] leading-[16px] text-[#D5E0D8]">
          © 2026 Dapur Bahagia. Sistem Pemesanan Dimsum Mentai Terpadu.
        </p>
      </div>
    </footer>
  </main>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script>
    window.DB_THEME = 'customer';
  </script>
  <script src="assets/app.js"></script>

  <script>
    $(function () {
      $('.hero-dot').on('click', function () {
        var $btn = $(this);
        $('#hero-slide-img').attr('src', $btn.data('src')).attr('alt', $btn.data('alt'));
        $('.hero-dot').removeClass('w-8 bg-[#D95221]').addClass('w-4 bg-[#2C4A37]');
        $btn.removeClass('w-4 bg-[#2C4A37]').addClass('w-8 bg-[#D95221]');
      });
    });
  </script>
</body>
</html>
