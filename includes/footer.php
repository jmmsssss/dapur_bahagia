<?php
$footerVariant = $footerVariant ?? 'compact';
$compactLinks  = $compactLinks ?? [
    ['label' => 'Katalog', 'href' => 'menu.php'],
    ['label' => 'Keranjang', 'href' => 'keranjang.php'],
    ['label' => 'Pesanan Saya', 'href' => 'pesanan.php'],
];
?>
<?php if ($footerVariant === 'full'): ?>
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
          <?= icon_svg('social_whatsapp', 'w-5 h-5') ?>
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
<?php else: ?>
<footer class="nori-bg border-t border-[#2C4A37] text-[#FFFFFF]">
  <div class="max-w-[1440px] 2xl:max-w-[1640px] mx-auto px-4 sm:px-6 lg:px-14 py-5 sm:py-6 flex flex-wrap items-center justify-between gap-3 sm:gap-4">
    <p class="font-normal text-[12px] leading-[16px] text-[#D5E0D8]">
      © 2026 Dapur Bahagia. Sistem Pemesanan Dimsum Mentai Terpadu.
    </p>
    <div class="flex flex-wrap items-center gap-4 sm:gap-6">
      <?php foreach ($compactLinks as $lnk): ?>
        <a href="<?= e($lnk['href']) ?>" class="font-normal text- [12px] leading-[16px] text-[#D5E0D8] hover:text-[#FFFFFF]">
          <?= e($lnk['label']) ?>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</footer>
<?php endif; ?>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
  window.DB_THEME = 'customer';
</script>
<script src="assets/app.js"></script>
