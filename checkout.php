<?php
require_once __DIR__ . '/config/akses.php';
cek_login();
require_once __DIR__ . '/class/Menu.php';
require_once __DIR__ . '/class/User.php';
require_once __DIR__ . '/class/Order.php';

$userId    = (int) current_user_id();
$menuModel = new Menu();
$userModel = new User();
$userRow   = $userModel->findById(Database::TABLE_USERS, $userId);
$cartItems = $menuModel->getCartItems($userId);

if (empty($cartItems)) {
    header('Location: keranjang.php');
    exit;
}

$subtotal = 0;

foreach ($cartItems as $it) {
    $subtotal += ((int) $it['harga_satuan']) * ((int) $it['qty']);
}

$ongkir = Order::ONGKIR_SIDOARJO;
$total  = $subtotal + $ongkir;

$defaultNama   = $userRow['nama'] ?? ($_SESSION['nama'] ?? '');
$defaultHp     = $userRow['no_hp'] ?? '';
$defaultAlamat = $userRow['alamat'] ?? '';

$pageTitle = 'Checkout — Dapur Bahagia';
?>
<!doctype html>
<html lang="id">
<head>
  <?php require __DIR__ . '/includes/styles.php'; ?>
</head>
<body class="sandstone-bg text-[#231F1D] font-normal min-h-screen flex flex-col">
  <?php
    $activeNav = 'checkout';
    require __DIR__ . '/includes/header.php';
  ?>

  <main class="flex-1 max-w-[1440px] 2xl:max-w-[1640px] w-full mx-auto px-4 sm:px-6 lg:px-14 py-6 sm:py-10 flex flex-col gap-5 sm:gap-6">
    <div>
      <nav aria-label="Breadcrumb checkout" class="inline-flex items-center gap-2.5 px-4 py-2 rounded-xl bg-[#1B3123] border border-[#2C4A37] text-[12px] leading-[16px]">
        <a href="keranjang.php" class="font-normal text-[#C8D8CE] hover:text-[#FFFFFF] transition-colors">Keranjang</a>
        <span class="text-[#6E8B78]" aria-hidden="true">/</span>
        <span class="font-semibold text-[#FFFFFF]" aria-current="page">Checkout</span>
      </nav>
    </div>

    <form id="checkout-form" class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-7 items-start" novalidate>
      <!-- Left: Delivery Address & Payment Method -->
      <section class="lg:col-span-7 flex flex-col gap-5 sm:gap-6">
        <div class="bg-[#1B3123] border border-[#2C4A37] rounded-2xl p-5 sm:p-7 flex flex-col gap-5 text-[#FFFFFF]">
          <h1 class="font-semibold text-[18px] sm:text-[20px] leading-[26px] sm:leading-[28px] text-[#FFFFFF]">Alamat Pengiriman</h1>

          <div class="flex flex-col gap-2">
            <span class="font-semibold text-[12px] leading-[16px] text-[#FFFFFF]">Area Pengiriman</span>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3" role="radiogroup" aria-label="Area Pengiriman">
              <label class="area-card cursor-pointer flex items-start gap-3 p-4 rounded-xl transition-colors duration-100 bg-[#D95221]/20 border-2 border-[#D95221]">
                <input type="radio" name="area" value="sidoarjo" checked class="mt-1 text-[#D95221] focus:ring-[#D95221] bg-[#14251A] border-[#365C45]" />
                <div>
                  <p class="font-semibold text-[12px] leading-[16px] text-[#FFFFFF]">Kabupaten Sidoarjo</p>
                  <p class="font-normal text-[12px] leading-[16px] text-[#C8D8CE]">Dikirim langsung oleh kurir Dapur Bahagia</p>
                </div>
              </label>

              <label class="area-card cursor-pointer flex items-start gap-3 p-4 rounded-xl transition-colors duration-100 bg-[#14251A] border border-[#2C4A37] hover:border-[#D95221]/60">
                <input type="radio" name="area" value="luar-sidoarjo" class="mt-1 text-[#D95221] focus:ring-[#D95221] bg-[#14251A] border-[#365C45]" />
                <div>
                  <p class="font-semibold text-[12px] leading-[16px] text-[#FFFFFF]">Luar Sidoarjo</p>
                  <p class="font-normal text-[12px] leading-[16px] text-[#C8D8CE]">Diarahkan ke GoFood (Surabaya &amp; sekitarnya)</p>
                </div>
              </label>
            </div>
          </div>

          <div class="rounded-xl bg-[#14251A] border border-[#2C4A37] px-4 py-3 flex items-center gap-3">
            <?= icon_svg('local_shipping', 'text-[22px] text-[#4ADE80]', 'area-info-icon') ?>
            <p id="area-info-text" class="font-normal text-[12px] leading-[16px] text-[#D5E0D8]">
              Alamat di <span class="text-[#FFFFFF] font-medium">Sidoarjo</span> dilayani langsung oleh kurir Dapur Bahagia (Transfer Bank atau COD).
            </p>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <label class="flex flex-col gap-1.5">
              <span class="font-semibold text-[12px] leading-[16px] text-[#FFFFFF]">Nama Penerima</span>
              <input
                type="text"
                name="pelanggan"
                id="chk-pelanggan"
                value="<?= e($defaultNama) ?>"
                placeholder="Contoh: Nadia Kusuma"
                required
                class="w-full rounded-xl bg-[#14251A] border border-[#2C4A37] px-4 py-3 text-[14px] leading-[20px] text-[#FFFFFF] placeholder:text-[#7E9686] focus:border-[#D95221] focus:ring-1 focus:ring-[#D95221] outline-none"
              />
            </label>
            <label class="flex flex-col gap-1.5">
              <span class="font-semibold text-[12px] leading-[16px] text-[#FFFFFF]">Nomor Telepon / WA</span>
              <input
                type="tel"
                name="no_hp"
                id="chk-no-hp"
                inputMode="numeric"
                value="<?= e($defaultHp) ?>"
                placeholder="Contoh: 081288904412"
                required
                class="w-full rounded-xl bg-[#14251A] border border-[#2C4A37] px-4 py-3 text-[14px] leading-[20px] text-[#FFFFFF] placeholder:text-[#7E9686] focus:border-[#D95221] focus:ring-1 focus:ring-[#D95221] outline-none"
              />
            </label>
          </div>

          <label class="flex flex-col gap-1.5">
            <span class="font-semibold text-[12px] leading-[16px] text-[#FFFFFF]">Alamat Lengkap</span>
            <textarea
              rows="3"
              name="alamat"
              id="chk-alamat"
              placeholder="Contoh: Jl. Pahlawan No. 18, Kel. Sidokumpul, Kec. Sidoarjo, Kab. Sidoarjo 61212"
              required
              class="w-full rounded-xl bg-[#14251A] border border-[#2C4A37] px-4 py-3 text-[14px] leading-[20px] text-[#FFFFFF] placeholder:text-[#7E9686] focus:border-[#D95221] focus:ring-1 focus:ring-[#D95221] outline-none"
            ><?= e($defaultAlamat) ?></textarea>
          </label>

          <label class="flex flex-col gap-1.5">
            <span class="font-semibold text-[12px] leading-[16px] text-[#FFFFFF]">Catatan Pengiriman (Opsional)</span>
            <input
              type="text"
              name="catatan"
              id="chk-catatan"
              value=""
              placeholder="Contoh: Ekstra chili oil, pagar warna hitam"
              class="w-full rounded-xl bg-[#14251A] border border-[#2C4A37] px-4 py-3 text-[14px] leading-[20px] text-[#FFFFFF] placeholder:text-[#7E9686] focus:border-[#D95221] focus:ring-1 focus:ring-[#D95221] outline-none"
            />
          </label>

        </div>

        <!-- Payment Method Card -->
        <div id="payment-method-card" class="bg-[#1B3123] border border-[#2C4A37] rounded-2xl p-5 sm:p-7 flex flex-col gap-5 text-[#FFFFFF]">
          <h2 class="font-semibold text-[18px] sm:text-[20px] leading-[26px] sm:leading-[28px] text-[#FFFFFF]">Pilih Metode Pembayaran</h2>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4" role="radiogroup" aria-label="Metode Pembayaran">
            <label class="metode-card cursor-pointer flex flex-col gap-1.5 p-4 rounded-xl transition-colors bg-[#284734] border-2 border-[#D95221]">
              <div class="flex items-center justify-between">
                <?= icon_svg('account_balance', 'metode-icon text-[22px] text-[#F5B041]') ?>
                <input type="radio" name="metode" value="transfer" checked class="text-[#D95221] focus:ring-[#D95221] bg-[#14251A] border-[#365C45]" />
              </div>
              <span class="font-semibold text-[14px] leading-[20px] text-[#FFFFFF]">Transfer Bank</span>
              <span class="font-normal text-[12px] leading-[16px] text-[#C8D8CE]">Bank BCA. Unggah bukti transfer di langkah berikutnya.</span>
            </label>

            <label class="metode-card cursor-pointer flex flex-col gap-1.5 p-4 rounded-xl transition-colors bg-[#14251A] border border-[#2C4A37] hover:border-[#4E6E52]">
              <div class="flex items-center justify-between">
                <?= icon_svg('payments', 'metode-icon text-[22px] text-[#D5E0D8]') ?>
                <input type="radio" name="metode" value="cod" class="text-[#D95221] focus:ring-[#D95221] bg-[#14251A] border-[#365C45]" />
              </div>
              <span class="font-semibold text-[14px] leading-[20px] text-[#FFFFFF]">COD (Bayar di Tempat)</span>
              <span class="font-normal text-[12px] leading-[16px] text-[#C8D8CE]">Bayar tunai langsung ke kurir saat dimsum hangat tiba.</span>
            </label>
          </div>
        </div>
      </section>

      <!-- Right: Order Summary -->
      <aside class="lg:col-span-5 bg-[#1B3123] border border-[#2C4A37] rounded-2xl p-5 sm:p-7 flex flex-col gap-5 sm:gap-6 text-[#FFFFFF]">
        <h2 class="font-semibold text-[18px] sm:text-[20px] leading-[26px] sm:leading-[28px] text-[#FFFFFF]">Ringkasan Pesanan</h2>

        <div class="flex flex-col gap-4 border-b border-[#2C4A37] pb-5">
          <?php foreach ($cartItems as $item): ?>
            <div class="flex items-center justify-between gap-3">
              <div class="min-w-0">
                <p class="font-semibold text-[14px] leading-[20px] text-[#FFFFFF]"><?= e($item['menu_nama']) ?></p>
                <p class="font-normal text-[12px] leading-[16px] text-[#C8D8CE]"><?= e($item['varian_nama']) ?> × <?= (int) $item['qty'] ?></p>
              </div>
              <span class="font-semibold text-[14px] leading-[20px] text-[#FFFFFF] tabular-nums shrink-0">
                <?= e(format_rupiah($item['harga_satuan'] * $item['qty'])) ?>
              </span>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="flex flex-col gap-3">
          <div class="flex items-center justify-between">
            <span class="font-normal text-[14px] leading-[20px] text-[#D5E0D8]">Subtotal Produk</span>
            <span class="font-semibold text-[14px] leading-[20px] text-[#FFFFFF] tabular-nums"><?= e(format_rupiah($subtotal)) ?></span>
          </div>
          <div class="flex items-center justify-between">
            <span id="summary-shipping-label" class="font-normal text-[14px] leading-[20px] text-[#D5E0D8]">Ongkos Kirim Kurir Sidoarjo</span>
            <span id="summary-shipping-val" class="font-semibold text-[14px] leading-[20px] text-[#FFFFFF] tabular-nums"><?= e(format_rupiah($ongkir)) ?></span>
          </div>
          <div class="flex items-center justify-between pt-3 border-t border-[#2C4A37]">
            <span class="font-semibold text-[15px] sm:text-[16px] leading-[24px] text-[#FFFFFF]">Total Pembayaran</span>
            <span id="summary-grand-total" class="font-semibold text-[20px] sm:text-[24px] leading-[28px] sm:leading-[32px] tracking-[-0.15px] text-[#F5B041] tabular-nums"><?= e(format_rupiah($total)) ?></span>
          </div>
        </div>

        <button
          type="submit"
          id="btn-checkout-submit"
          class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full bg-[#D95221] text-[#FFFFFF] hover:bg-[#C0461A] transition-colors duration-100 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-[#D95221]"
        >
          <span id="checkout-submit-label" class="font-semibold text-[14px] leading-[20px]">Konfirmasi &amp; Lanjut Bayar</span>
          <?= icon_svg('arrow_forward', 'text-[16px]') ?>
        </button>
      </aside>
    </form>
  </main>

  <!-- Modal: Ucapan Terima Kasih Pesanan COD -->
  <div
    id="cod-thankyou-modal"
    class="fixed inset-0 z-50 bg-[#0D1A12]/80 hidden items-center justify-center p-4 modal-backdrop-close"
    role="dialog"
    aria-modal="true"
  >
    <div class="bg-[#1B3123] rounded-2xl p-5 sm:p-7 max-w-[500px] w-full max-h-[90vh] overflow-y-auto text-[#FFFFFF] flex flex-col gap-5 border border-[#365C45]">
      <div class="flex items-start justify-between gap-4">
        <div class="flex items-center gap-3.5">
          <span class="w-11 h-11 rounded-full bg-[#4ADE80]/20 text-[#4ADE80] inline-flex items-center justify-center shrink-0">
            <?= icon_svg('check_circle', 'text-[24px]') ?>
          </span>
          <div>
            <p class="font-normal text-[12px] leading-[16px] text-[#C8D8CE]">Pesanan COD Diterima</p>
            <h2 class="font-semibold text-[20px] leading-[28px] text-[#FFFFFF]">Terima Kasih atas Pesanan Anda!</h2>
          </div>
        </div>
        <button type="button" data-close-modal="cod-thankyou-modal" aria-label="Tutup dialog" class="w-9 h-9 rounded-full bg-[#14251A] border border-[#2C4A37] hover:bg-[#243F2E] text-[#D5E0D8] hover:text-[#FFFFFF] inline-flex items-center justify-center shrink-0 cursor-pointer">
          <?= icon_svg('close', 'text-[16px]') ?>
        </button>
      </div>

      <div class="bg-[#14251A] border border-[#2C4A37] rounded-xl p-4 flex items-start gap-3">
        <?= icon_svg('restaurant', 'text-[20px] text-[#F5B041] mt-0.5') ?>
        <p class="font-normal text-[14px] leading-[20px] text-[#D5E0D8] leading-relaxed">
          Pesanan <span class="text-[#FFFFFF] font-semibold">COD (Bayar di Tempat)</span> sebesar
          <span id="cod-modal-total" class="text-[#FFFFFF] font-semibold tabular-nums"></span>
          telah kami catat. Dapur Bahagia akan segera menyiapkan dimsum hangat dan mengantarkannya ke alamat Anda di Sidoarjo.
        </p>
      </div>

      <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-3 pt-1">
        <a href="landing.php" class="inline-flex items-center justify-center px-5 py-3 rounded-full bg-[#284734] border border-[#365C45] text-[#FFFFFF] hover:bg-[#365C45] transition-colors">
          <span class="font-semibold text-[12px] leading-[16px]">Kembali ke Beranda</span>
        </a>
        <a href="pesanan.php" class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-[#D95221] text-[#FFFFFF] hover:bg-[#C0461A] transition-colors">
          <span class="font-semibold text-[12px] leading-[16px]">Lihat Riwayat Pesanan</span>
          <?= icon_svg('arrow_forward', 'text-[16px]') ?>
        </a>
      </div>
    </div>
  </div>

  <!-- Modal: GoFood Redirect (Luar Sidoarjo) -->
  <div
    id="gofood-modal"
    class="fixed inset-0 z-50 bg-[#0D1A12]/80 hidden items-center justify-center p-4"
    role="dialog"
    aria-modal="true"
  >
    <div class="bg-[#1B3123] rounded-2xl p-5 sm:p-7 max-w-[520px] w-full max-h-[90vh] overflow-y-auto text-[#FFFFFF] flex flex-col gap-5 border border-[#365C45]">
      <div class="flex items-start justify-between gap-4">
        <div class="flex items-center gap-3.5">
          <span class="w-11 h-11 rounded-full bg-[#D95221]/20 text-[#FF8A4D] inline-flex items-center justify-center shrink-0">
            <?= icon_svg('two_wheeler', 'text-[24px]') ?>
          </span>
          <div>
            <p class="font-normal text-[12px] leading-[16px] text-[#C8D8CE]">Pengiriman Luar Sidoarjo</p>
            <h2 class="font-semibold text-[20px] leading-[28px] text-[#FFFFFF]">Lanjutkan Pemesanan via GoFood</h2>
          </div>
        </div>
        <button type="button" id="btn-gofood-back" aria-label="Tutup dialog" class="w-9 h-9 rounded-full bg-[#14251A] border border-[#2C4A37] hover:bg-[#243F2E] text-[#D5E0D8] hover:text-[#FFFFFF] inline-flex items-center justify-center shrink-0 cursor-pointer">
          <?= icon_svg('close', 'text-[16px]') ?>
        </button>
      </div>

      <div class="bg-[#14251A] border border-[#2C4A37] rounded-xl p-4 flex items-start gap-3">
        <?= icon_svg('info', 'text-[20px] text-[#F5B041] mt-0.5') ?>
        <p class="font-normal text-[14px] leading-[20px] text-[#D5E0D8] leading-relaxed">
          Kurir internal <span class="text-[#FFFFFF] font-semibold">Dapur Bahagia</span> saat ini melayani pengiriman langsung khusus untuk wilayah
          <span class="text-[#FFFFFF] font-semibold">Kabupaten Sidoarjo</span>. Untuk alamat di luar Sidoarjo, silakan lanjutkan pemesanan melalui aplikasi
          <span class="text-[#FFFFFF] font-semibold">GoFood</span>.
        </p>
      </div>

      <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-3 pt-1">
        <button type="button" id="btn-gofood-switch-sidoarjo" class="inline-flex items-center justify-center px-5 py-3 rounded-full bg-[#284734] border border-[#365C45] text-[#FFFFFF] hover:bg-[#365C45] transition-colors cursor-pointer">
          <span class="font-semibold text-[12px] leading-[16px]">Ubah ke Alamat Sidoarjo</span>
        </button>
        <a href="https://gofood.co.id" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-[#D95221] text-[#FFFFFF] hover:bg-[#C0461A] transition-colors">
          <span class="font-semibold text-[12px] leading-[16px]">Buka Dapur Bahagia di GoFood</span>
          <?= icon_svg('open_in_new', 'text-[16px]') ?>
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
      var subtotal     = <?= (int) $subtotal ?>;
      var shippingCost = <?= (int) $ongkir ?>;
      var hasCartItems = <?= empty($cartItems) ? 'false' : 'true' ?>;
      var isSubmitting = false;

      function syncAreaAndMethodUI() {
        var area   = $('input[name="area"]:checked').val();
        var metode = $('input[name="metode"]:checked').val();

        $('.area-card').removeClass('bg-[#D95221]/20 border-2 border-[#D95221]').addClass('bg-[#14251A] border border-[#2C4A37]');
        $('input[name="area"]:checked').closest('.area-card').removeClass('bg-[#14251A] border border-[#2C4A37]').addClass('bg-[#D95221]/20 border-2 border-[#D95221]');

        if (area === 'sidoarjo') {
          $('#payment-method-card').removeClass('hidden');
          setIconSvg($('#area-info-icon'), 'local_shipping');
          $('#area-info-icon').removeClass('text-[#FF8A4D]').addClass('text-[#4ADE80]');
          $('#area-info-text').html('Alamat di <span class="text-[#FFFFFF] font-medium">Sidoarjo</span> dilayani langsung oleh kurir Dapur Bahagia (Transfer Bank atau COD).');
          $('#summary-shipping-label').text('Ongkos Kirim Kurir Sidoarjo');
          $('#summary-shipping-val').text(formatRupiah(shippingCost));
          $('#summary-grand-total').text(formatRupiah(subtotal + shippingCost));
          $('#checkout-submit-label').text(metode === 'transfer' ? 'Konfirmasi & Lanjut Bayar' : 'Buat Pesanan COD');
        } else {
          $('#payment-method-card').addClass('hidden');
          setIconSvg($('#area-info-icon'), 'two_wheeler');
          $('#area-info-icon').removeClass('text-[#4ADE80]').addClass('text-[#FF8A4D]');
          $('#area-info-text').html('Alamat di <span class="text-[#FFFFFF] font-medium">luar Sidoarjo</span> akan diarahkan ke <span class="text-[#FFFFFF] font-medium">GoFood</span> untuk pemesanan dan pengiriman.');
          $('#summary-shipping-label').text('Pengiriman Luar Sidoarjo');
          $('#summary-shipping-val').text('Via GoFood');
          $('#summary-grand-total').text(formatRupiah(subtotal));
          $('#checkout-submit-label').text('Lanjut Pesan via GoFood');
        }
      }

      $('input[name="area"]').on('change', function () {
        syncAreaAndMethodUI();
        if ($(this).val() === 'luar-sidoarjo') {
          openModalById('gofood-modal');
        }
      });

      $('input[name="metode"]').on('change', function () {
        $('.metode-card').removeClass('bg-[#284734] border-2 border-[#D95221]').addClass('bg-[#14251A] border border-[#2C4A37]');
        $('.metode-icon').removeClass('text-[#F5B041]').addClass('text-[#D5E0D8]');
        var $card = $(this).closest('.metode-card');
        $card.removeClass('bg-[#14251A] border border-[#2C4A37]').addClass('bg-[#284734] border-2 border-[#D95221]');
        $card.find('.metode-icon').removeClass('text-[#D5E0D8]').addClass('text-[#F5B041]');
        syncAreaAndMethodUI();
      });

      $('#btn-gofood-back, #btn-gofood-switch-sidoarjo').on('click', function () {
        closeModalById('gofood-modal');
        $('input[name="area"][value="sidoarjo"]').prop('checked', true);
        syncAreaAndMethodUI();
      });

      $('#cod-thankyou-modal').on('click', function (e) {
        if (e.target === this || $(e.target).closest('[data-close-modal="cod-thankyou-modal"]').length) {
          window.location.href = 'pesanan.php';
        }
      });

      $('#checkout-form').on('submit', function (e) {
        e.preventDefault();
        if (isSubmitting) return;

        var area   = $('input[name="area"]:checked').val();
        var metode = $('input[name="metode"]:checked').val();

        if (area !== 'sidoarjo') {
          openModalById('gofood-modal');
          return;
        }
        if (!hasCartItems) {
          showToast('Keranjang masih kosong. Tambahkan menu terlebih dahulu.', 'warning');
          setTimeout(function () { window.location.href = 'keranjang.php'; }, 900);
          return;
        }

        var pelanggan = $('#chk-pelanggan').val().trim();
        var noHp      = $('#chk-no-hp').val().trim();
        var alamat    = $('#chk-alamat').val().trim();
        var catatan   = $('#chk-catatan').val().trim();

        if (pelanggan === '') {
          showToast('Nama penerima tidak boleh kosong.', 'error');
          $('#chk-pelanggan').trigger('focus');
          return;
        }
        if (noHp === '' || !isValidPhone(noHp)) {
          showToast('Nomor telepon / WA harus berupa angka valid (10–15 digit).', 'error');
          $('#chk-no-hp').trigger('focus');
          return;
        }
        if (alamat === '') {
          showToast('Alamat lengkap tidak boleh kosong.', 'error');
          $('#chk-alamat').trigger('focus');
          return;
        }

        isSubmitting = true;
        var $submitBtn = $('#btn-checkout-submit');
        $submitBtn.prop('disabled', true);

        $.ajax({
          url: 'api/order_api.php',
          method: 'POST',
          dataType: 'json',
          data: {
            action: 'create_online',
            area: area,
            metode: metode,
            pelanggan: pelanggan,
            no_hp: noHp,
            alamat: alamat,
            catatan: catatan
          },
          success: function (res) {
            if (res && (res.status === 200 || res.status === 201)) {
              var created = res.data;
              if (metode === 'transfer') {
                updateCartBadge(0);
                window.location.href = 'payment.php?order_id=' + created.id;
              } else {
                hasCartItems = false;
                updateCartBadge(0);
                $submitBtn.prop('disabled', true);
                $('#cod-modal-total').text(formatRupiah(created.total));
                openModalById('cod-thankyou-modal');
              }
            } else {
              isSubmitting = false;
              $submitBtn.prop('disabled', false);
              showToast((res && res.message) || 'Gagal membuat pesanan.', 'error');
            }
          },
          error: function (xhr) {
            if (handleApiError(xhr, 'login.php?redirect=checkout.php', 'Gagal memproses checkout.')) {
              return;
            }
            isSubmitting = false;
            $submitBtn.prop('disabled', false);
          }
        });
      });
    });
  </script>
</body>
</html>
