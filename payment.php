<?php
require_once __DIR__ . '/config/akses.php';
cek_login();
require_once __DIR__ . '/class/Order.php';

$userId     = (int) current_user_id();
$orderModel = new Order();
$orderId    = (int) ($_GET['order_id'] ?? 0);

$activeOrder = null;
if ($orderId > 0) {
    $candidate = $orderModel->getByIdWithItems($orderId);
    if (!$candidate || (!is_owner() && (int) $candidate['user_id'] !== $userId)) {
        header('Location: pesanan.php');
        exit;
    }
    $activeOrder = $candidate;
} else {
    $unpaidOrders = $orderModel->getAllWithItems(Order::STATUS_UNPAID, '', $userId);
    $activeOrder  = $unpaidOrders[0] ?? null;
    if (!$activeOrder) {
        $userOrders  = $orderModel->getAllWithItems('all', '', $userId);
        $activeOrder = $userOrders[0] ?? null;
    }
    if (!$activeOrder) {
        header('Location: pesanan.php');
        exit;
    }
}

$items    = $activeOrder['items'] ?? [];
$subtotal = 0;
foreach ($items as $it) {
    $subtotal += ((int) $it['qty']) * ((int) $it['harga']);
}
$ongkir      = (int) ($activeOrder['ongkir'] ?? 0);
$totalAmount = $subtotal + $ongkir;

$isCodOrder     = stripos((string) ($activeOrder['pembayaran'] ?? ''), 'cod') !== false;
$hasProofFile   = trim((string) ($activeOrder['bukti_transfer'] ?? '')) !== '';
$canUploadProof = ($activeOrder['status'] === Order::STATUS_UNPAID) && !$isCodOrder;
$statusTextClass = Order::getStatusTextClass((string) $activeOrder['status']);

$pageTitle = 'Pembayaran ' . $activeOrder['kode'] . ' — Dapur Bahagia';
?>
<!doctype html>
<html lang="id">
<head>
  <?php require __DIR__ . '/includes/styles.php'; ?>
</head>
<body class="sandstone-bg text-[#231F1D] font-normal min-h-screen flex flex-col">
  <?php
    $activeNav = 'payment';
    require __DIR__ . '/includes/header.php';
  ?>

  <main class="flex-1 max-w-[1440px] 2xl:max-w-[1640px] w-full mx-auto px-4 sm:px-6 lg:px-14 py-6 sm:py-10 flex flex-col gap-5 sm:gap-6">
    <div>
      <nav aria-label="Breadcrumb pembayaran" class="inline-flex items-center gap-2.5 px-4 py-2 rounded-xl bg-[#1B3123] border border-[#2C4A37] text-[12px] leading-[16px]">
        <a href="keranjang.php" class="font-normal text-[#C8D8CE] hover:text-[#FFFFFF] transition-colors">Keranjang</a>
        <span class="text-[#6E8B78]" aria-hidden="true">/</span>
        <a href="pesanan.php" class="font-normal text-[#C8D8CE] hover:text-[#FFFFFF] transition-colors">Pesanan Saya</a>
        <span class="text-[#6E8B78]" aria-hidden="true">/</span>
        <span class="font-semibold text-[#FFFFFF]" aria-current="page">Payment</span>
      </nav>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-7 items-start">
      <!-- Left: Payment Transfer & Upload -->
      <section class="lg:col-span-7 bg-[#1B3123] border border-[#2C4A37] rounded-2xl p-5 sm:p-7 lg:p-8 flex flex-col gap-5 sm:gap-6 text-[#FFFFFF]">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#2C4A37] pb-5">
          <div>
            <p class="font-normal text-[12px] leading-[16px] text-[#C8D8CE]">Nomor Pesanan</p>
            <p class="font-mono text-[13px] leading-[18px] font-semibold text-[#F5B041] tabular-nums">
              <?= e($activeOrder['kode']) ?>
            </p>
          </div>
          <span id="payment-status-badge" class="font-semibold text-[13px] leading-[18px] <?= $statusTextClass ?>">
            <?= e($activeOrder['status']) ?>
          </span>
        </div>

        <div class="bg-[#14251A] border border-[#2C4A37] rounded-xl p-5 sm:p-6 flex flex-col gap-1.5 text-center">
          <p class="font-normal text-[13px] sm:text-[14px] leading-[20px] text-[#D5E0D8]">
            <?= $isCodOrder ? 'Total Pembayaran (COD)' : 'Total yang Harus Ditransfer' ?>
          </p>
          <p class="font-semibold text-[26px] leading-[34px] sm:text-[32px] sm:leading-[40px] tracking-[-0.25px] text-[#F5B041] tabular-nums">
            <?= e(format_rupiah($totalAmount)) ?>
          </p>
        </div>

        <?php if (!$isCodOrder): ?>
          <div class="flex flex-col gap-2.5">
            <h2 class="font-semibold text-[15px] sm:text-[16px] leading-[24px] text-[#FFFFFF]">Rekening Tujuan Dapur Bahagia</h2>
            <div class="bg-[#284734] border border-[#365C45] rounded-xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4">
              <div>
                <p class="font-semibold text-[14px] leading-[20px] text-[#FFFFFF]">Bank BCA • a.n. Dapur Bahagia</p>
                <p class="font-mono text-[13px] leading-[18px] font-medium text-[#F5B041] tabular-nums mt-0.5">5410-8829-1029</p>
              </div>
              <button
                type="button"
                id="btn-copy-rek"
                class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-full bg-[#1B3123] text-[#FFFFFF] border border-[#365C45] hover:bg-[#14251A] font-semibold text-[12px] leading-[16px] transition-colors whitespace-nowrap shrink-0 cursor-pointer w-fit"
              >
                <?= icon_svg('content_copy', 'text-[16px]') ?>
                <span id="copy-rek-label">Salin</span>
              </button>
            </div>
          </div>
        <?php endif; ?>

        <?php if ($canUploadProof): ?>
          <form id="payment-proof-form" enctype="multipart/form-data" class="flex flex-col gap-5 border-t border-[#2C4A37] pt-6">
            <input type="hidden" name="action" value="upload_proof" />
            <input type="hidden" name="order_id" value="<?= (int) $activeOrder['id'] ?>" />

            <div class="flex flex-col gap-2">
              <span class="font-semibold text-[12px] leading-[16px] text-[#FFFFFF]">
                Unggah Bukti Transfer (JPG / PNG / WEBP, maks. 2MB)
              </span>
              <div id="proof-dropzone" class="rounded-xl border-2 border-dashed border-[#4E6E52] bg-[#14251A] hover:border-[#F5B041] p-5 sm:p-7 text-center transition-colors duration-100">
                <?= icon_svg('cloud_upload', 'text-[32px] text-[#F5B041] mb-2') ?>
                <p id="proof-file-label" class="font-normal text-[13px] sm:text-[14px] leading-[20px] text-[#D5E0D8]">
                  Pilih file bukti transfer atau seret ke sini
                </p>
                <input
                  type="file"
                  name="bukti_transfer"
                  id="proof-file-input"
                  accept="image/png,image/jpeg,image/webp"
                  class="sr-only"
                />
                <button
                  type="button"
                  id="btn-pick-proof"
                  class="mt-3 px-5 py-2 rounded-full bg-[#284734] text-[#FFFFFF] border border-[#365C45] font-semibold text-[12px] leading-[16px] hover:bg-[#365C45] transition-colors cursor-pointer"
                >
                  Pilih Gambar
                </button>
              </div>
            </div>

            <button
              type="submit"
              id="btn-submit-proof"
              class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full bg-[#D95221] text-[#FFFFFF] hover:bg-[#C0461A] transition-colors duration-100 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-[#D95221]"
            >
              <span id="submit-proof-label" class="font-semibold text-[14px] leading-[20px]">Kirim Bukti Pembayaran</span>
              <?= icon_svg('arrow_forward', 'text-[16px]') ?>
            </button>
          </form>

          <div id="payment-proof-submitted-box" class="hidden flex-col gap-4 border-t border-[#2C4A37] pt-6">
            <div class="rounded-xl bg-[#14251A] border border-[#365C45] p-4 flex items-start gap-3">
              <?= icon_svg('check_circle', 'text-[22px] text-[#4ADE80] shrink-0 mt-0.5') ?>
              <div class="flex flex-col gap-1">
                <p class="font-semibold text-[14px] leading-[20px] text-[#FFFFFF]">Bukti pembayaran telah dikirim</p>
                <p class="font-normal text-[12px] leading-[18px] text-[#D5E0D8]">
                  Pembayaran Anda sedang menunggu verifikasi oleh Owner Dapur Bahagia.
                </p>
              </div>
            </div>
            <a
              href="pesanan.php"
              class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full bg-[#D95221] text-[#FFFFFF] hover:bg-[#C0461A] transition-colors duration-100"
            >
              <span class="font-semibold text-[14px] leading-[20px]">Lihat Riwayat Pesanan</span>
              <?= icon_svg('arrow_forward', 'text-[16px]') ?>
            </a>
          </div>
        <?php else: ?>
          <div class="flex flex-col gap-4 border-t border-[#2C4A37] pt-6">
            <div class="rounded-xl bg-[#14251A] border border-[#365C45] p-4 flex items-start gap-3">
              <?= icon_svg($activeOrder['status'] === Order::STATUS_DONE ? 'check_circle' : 'info', 'text-[22px] ' . ($activeOrder['status'] === Order::STATUS_DONE ? 'text-[#4ADE80]' : 'text-[#F5B041]') . ' shrink-0 mt-0.5') ?>
              <div class="flex flex-col gap-1">
                <p class="font-semibold text-[14px] leading-[20px] text-[#FFFFFF]">
                  <?php if ($isCodOrder): ?>
                    Pesanan Menggunakan Metode COD (Bayar di Tempat)
                  <?php elseif ($activeOrder['status'] === Order::STATUS_DONE): ?>
                    Pembayaran Telah Lunas &amp; Terverifikasi
                  <?php elseif ($hasProofFile): ?>
                    Bukti Pembayaran Telah Dikirim
                  <?php else: ?>
                    Pesanan Sedang Menunggu Konfirmasi
                  <?php endif; ?>
                </p>
                <p class="font-normal text-[12px] leading-[18px] text-[#D5E0D8]">
                  <?php if ($isCodOrder): ?>
                    Siapkan pembayaran tunai sebesar <?= e(format_rupiah($totalAmount)) ?> saat kurir Dapur Bahagia tiba di alamat Anda.
                  <?php elseif ($activeOrder['status'] === Order::STATUS_DONE): ?>
                    Terima kasih, pembayaran untuk pesanan ini sudah dikonfirmasi dan pesanan telah selesai.
                  <?php elseif ($hasProofFile): ?>
                    Bukti transfer Anda sudah tercatat dengan status <?= e($activeOrder['status']) ?>. Tidak perlu mengunggah bukti transfer ulang.
                  <?php else: ?>
                    Pesanan Anda telah dicatat oleh Owner dengan status <?= e($activeOrder['status']) ?>.
                  <?php endif; ?>
                </p>
              </div>
            </div>
            <a
              href="pesanan.php"
              class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full bg-[#D95221] text-[#FFFFFF] hover:bg-[#C0461A] transition-colors duration-100"
            >
              <span class="font-semibold text-[14px] leading-[20px]">Lihat Riwayat Pesanan</span>
              <?= icon_svg('arrow_forward', 'text-[16px]') ?>
            </a>
          </div>
        <?php endif; ?>
      </section>

      <!-- Right: Order Summary -->
      <aside class="lg:col-span-5 bg-[#1B3123] border border-[#2C4A37] rounded-2xl p-5 sm:p-7 flex flex-col gap-5 sm:gap-6 text-[#FFFFFF]">
        <h2 class="font-semibold text-[18px] sm:text-[20px] leading-[26px] sm:leading-[28px] text-[#FFFFFF]">Ringkasan Pesanan</h2>

        <div class="flex flex-col gap-4 border-b border-[#2C4A37] pb-5">
          <?php foreach ($items as $it): ?>
            <div class="flex items-center justify-between gap-3">
              <div>
                <p class="font-semibold text-[14px] leading-[20px] text-[#FFFFFF]"><?= e($it['menu']) ?></p>
                <p class="font-normal text-[12px] leading-[16px] text-[#C8D8CE]"><?= e($it['varian']) ?> × <?= (int) $it['qty'] ?></p>
              </div>
              <span class="font-semibold text-[14px] leading-[20px] text-[#FFFFFF] tabular-nums">
                <?= e(format_rupiah($it['qty'] * $it['harga'])) ?>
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
            <span class="font-normal text-[14px] leading-[20px] text-[#D5E0D8]">Ongkos Kirim Kurir Sidoarjo</span>
            <span class="font-semibold text-[14px] leading-[20px] text-[#FFFFFF] tabular-nums"><?= $ongkir > 0 ? e(format_rupiah($ongkir)) : 'Gratis' ?></span>
          </div>
          <div class="flex items-center justify-between pt-3 border-t border-[#2C4A37]">
            <span class="font-semibold text-[15px] sm:text-[16px] leading-[24px] text-[#FFFFFF]">Total Pembayaran</span>
            <span class="font-semibold text-[20px] sm:text-[24px] leading-[28px] sm:leading-[32px] tracking-[-0.15px] text-[#F5B041] tabular-nums"><?= e(format_rupiah($totalAmount)) ?></span>
          </div>
        </div>

        <div class="rounded-xl bg-[#14251A] border border-[#2C4A37] p-4 flex flex-col gap-1.5">
          <p class="font-semibold text-[11px] leading-[14px] text-[#C8D8CE]">Dikirim ke</p>
          <p class="font-semibold text-[12px] leading-[16px] text-[#FFFFFF]"><?= e($activeOrder['pelanggan']) ?> • <?= e($activeOrder['no_hp']) ?></p>
          <p class="font-normal text-[12px] leading-[16px] text-[#D5E0D8]"><?= e($activeOrder['alamat'] ?: '-') ?></p>
        </div>
      </aside>
    </div>
  </main>

  <!-- Modal: Ucapan Terima Kasih Pembayaran -->
  <div
    id="thankyou-modal"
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
            <p class="font-normal text-[12px] leading-[16px] text-[#C8D8CE]">Pembayaran Diterima</p>
            <h2 class="font-semibold text-[20px] leading-[28px] text-[#FFFFFF]">Terima Kasih atas Pesanan Anda!</h2>
          </div>
        </div>
        <button type="button" data-close-modal="thankyou-modal" aria-label="Tutup dialog" class="w-9 h-9 rounded-full bg-[#14251A] border border-[#2C4A37] hover:bg-[#243F2E] text-[#D5E0D8] hover:text-[#FFFFFF] inline-flex items-center justify-center shrink-0 cursor-pointer">
          <?= icon_svg('close', 'text-[16px]') ?>
        </button>
      </div>

      <div class="bg-[#14251A] border border-[#2C4A37] rounded-xl p-4 flex items-start gap-3">
        <?= icon_svg('restaurant', 'text-[20px] text-[#F5B041] mt-0.5') ?>
        <p class="font-normal text-[14px] leading-[20px] text-[#D5E0D8] leading-relaxed">
          Bukti transfer untuk pesanan <span class="font-mono text-[#F5B041]"><?= e($activeOrder['kode']) ?></span> sebesar
          <span class="text-[#FFFFFF] font-semibold tabular-nums"><?= e(format_rupiah($totalAmount)) ?></span>
          telah kami terima. Tim Dapur Bahagia akan segera memverifikasi pembayaran dan menyiapkan dimsum hangat untuk Anda.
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
      var activeOrderId = <?= (int) $activeOrder['id'] ?>;
      var isUploading   = false;

      $('#btn-copy-rek').on('click', function () {
        if (navigator.clipboard && navigator.clipboard.writeText) {
          navigator.clipboard.writeText('541088291029').catch(function () {});
        }
        $('#copy-rek-label').text('Tersalin!');
        setTimeout(function () { $('#copy-rek-label').text('Salin'); }, 1500);
      });

      $('#btn-pick-proof').on('click', function () {
        $('#proof-file-input').trigger('click');
      });

      $('#proof-file-input').on('change', function () {
        var f = this.files && this.files[0];
        if (f) {
          $('#proof-file-label').text('File dipilih: ' + f.name);
        }
      });

      $('#proof-dropzone')
        .on('dragover', function (e) {
          e.preventDefault();
          $(this).addClass('border-[#F5B041]');
        })
        .on('dragleave', function () {
          $(this).removeClass('border-[#F5B041]');
        })
        .on('drop', function (e) {
          e.preventDefault();
          $(this).removeClass('border-[#F5B041]');
          var files = e.originalEvent.dataTransfer && e.originalEvent.dataTransfer.files;
          if (files && files[0]) {
            $('#proof-file-input')[0].files = files;
            $('#proof-file-label').text('File dipilih: ' + files[0].name);
          }
        });

      $('#payment-proof-form').on('submit', function (e) {
        e.preventDefault();
        if (isUploading) return;

        var fileInput = $('#proof-file-input')[0];
        var files     = fileInput ? fileInput.files : null;
        if (!files || files.length === 0) {
          showToast('Silakan pilih file bukti transfer terlebih dahulu.', 'error');
          return;
        }

        if (!validateImageFile(files[0], 'bukti transfer')) {
          return;
        }

        isUploading = true;
        var $submitBtn = $('#btn-submit-proof');
        $submitBtn.prop('disabled', true);

        var formData = new FormData(this);
        $.ajax({
          url: 'api/order_api.php',
          method: 'POST',
          data: formData,
          processData: false,
          contentType: false,
          dataType: 'json',
          success: function (res) {
            if (res && res.status === 200) {
              $('#payment-status-badge')
                .text((res.data && res.data.status) || 'Menunggu Konfirmasi')
                .removeClass('text-[#F87171] text-[#4ADE80]')
                .addClass('text-[#F5B041]');
              $('#payment-proof-form').addClass('hidden');
              $('#payment-proof-submitted-box').removeClass('hidden').addClass('flex');
              openModalById('thankyou-modal');
              showToast('Bukti pembayaran berhasil dikirim!');
            } else {
              isUploading = false;
              $submitBtn.prop('disabled', false);
              showToast((res && res.message) || 'Gagal mengirim bukti.', 'error');
            }
          },
          error: function (xhr) {
            var currentPaymentUrl = 'payment.php?order_id=' + activeOrderId;
            if (handleApiError(xhr, 'login.php?redirect=' + encodeURIComponent(currentPaymentUrl), 'Gagal mengunggah bukti transfer.')) {
              return;
            }
            isUploading = false;
            $submitBtn.prop('disabled', false);
          }
        });
      });
    });
  </script>
</body>
</html>
