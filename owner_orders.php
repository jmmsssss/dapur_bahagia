<?php
require_once __DIR__ . '/config/akses.php';
cek_owner();
require_once __DIR__ . '/class/Order.php';
require_once __DIR__ . '/class/Menu.php';

$orderModel = new Order();
$menuModel  = new Menu();
$orders     = $orderModel->getAllWithItems('all', '', null, false);
$menus      = $menuModel->getAllWithVariants('', 'all');

$walkinOptions = [];
foreach ($menus as $m) {
    if (!empty($m['varian'])) {
        foreach ($m['varian'] as $v) {
            $walkinOptions[] = [
                'menu_id'     => (int) $m['id'],
                'menu_nama'   => $m['nama'],
                'varian_nama' => $v['nama'],
                'harga'       => (int) $v['harga'],
                'label'       => $m['nama'] . ' (' . $v['nama'] . ') — ' . format_rupiah($v['harga']),
            ];
        }
    } else {
        $walkinOptions[] = [
            'menu_id'     => (int) $m['id'],
            'menu_nama'   => $m['nama'],
            'varian_nama' => 'Reguler',
            'harga'       => (int) $m['harga'],
            'label'       => $m['nama'] . ' — ' . format_rupiah($m['harga']),
        ];
    }
}

$validStatuses       = $orderModel->getValidStatuses();
$validPaymentOptions = $orderModel->getValidPaymentOptions();

$ownerToolbarHtml =
    '<div class="relative w-full sm:w-72 glass-surface rounded-xl">'
    . icon_svg('search', 'text-[#A1A1AA] text-[18px] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none')
    . '<input type="text" id="owner-orders-search" placeholder="Cari pesanan atau pelanggan..." aria-label="Cari pesanan" class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-transparent border-0 text-[#FFFFFF] placeholder:text-[#A1A1AA] font-normal text-[14px] leading-[20px] focus:outline-none focus:ring-1 focus:ring-[#D95221] transition-colors" />'
    . '</div>'
    . '<button type="button" id="btn-open-walkin" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-[#D95221] text-[#FFFFFF] hover:bg-[#C0461A] font-semibold text-[12px] leading-[16px] transition-colors whitespace-nowrap shrink-0 cursor-pointer w-full sm:w-auto">'
    . icon_svg('add', 'text-[18px]')
    . '<span>Pesanan Walk-in</span>'
    . '</button>';
$pageTitle = 'Kelola Pesanan — Owner Dapur Bahagia';
?>
<!doctype html>
<html lang="id">
<head>
  <?php require __DIR__ . '/includes/styles.php'; ?>
</head>
<body>
  <?php
    $ownerActiveTab  = 'orders';
    $ownerBreadcrumb = 'Pesanan';
    $ownerPageTitle  = 'Kelola Pesanan';
    require __DIR__ . '/includes/owner_sidebar.php';
  ?>

  <!-- Orders Table (Flat & Clean, Click Row to Detail & Edit Modal) -->
  <section class="flex flex-col gap-4">
    <div class="w-full overflow-x-auto glass-surface rounded-2xl">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="border-b border-[#FFFFFF]/10">
            <th scope="col" class="px-4 sm:px-6 py-3.5 sm:py-4 text-[#D4D4D8] font-semibold text-[12px] leading-[16px] whitespace-nowrap">ID Pesanan</th>
            <th scope="col" class="px-4 sm:px-6 py-3.5 sm:py-4 text-[#D4D4D8] font-semibold text-[12px] leading-[16px] whitespace-nowrap">Pelanggan</th>
            <th scope="col" class="px-4 sm:px-6 py-3.5 sm:py-4 text-[#D4D4D8] font-semibold text-[12px] leading-[16px] whitespace-nowrap">Alamat</th>
            <th scope="col" class="px-4 sm:px-6 py-3.5 sm:py-4 text-[#D4D4D8] font-semibold text-[12px] leading-[16px] whitespace-nowrap">Ringkasan Menu</th>
            <th scope="col" class="px-4 sm:px-6 py-3.5 sm:py-4 text-[#D4D4D8] font-semibold text-[12px] leading-[16px] whitespace-nowrap">Metode Pembayaran</th>
            <th scope="col" class="px-4 sm:px-6 py-3.5 sm:py-4 text-[#D4D4D8] font-semibold text-[12px] leading-[16px] whitespace-nowrap">Status Pembayaran</th>
            <th scope="col" class="px-4 sm:px-6 py-3.5 sm:py-4 text-right text-[#D4D4D8] font-semibold text-[12px] leading-[16px] whitespace-nowrap">Total</th>
            <th scope="col" class="px-4 sm:px-6 py-3.5 sm:py-4 text-right text-[#D4D4D8] font-semibold text-[12px] leading-[16px] whitespace-nowrap">Aksi</th>
          </tr>
        </thead>
        <tbody id="owner-orders-tbody" class="divide-y divide-[#FFFFFF]/10">
          <?php if (empty($orders)): ?>
            <tr>
              <td colspan="8" class="px-4 sm:px-6 py-10 text-center font-normal text-[14px] leading-[20px] text-[#A1A1AA]">
                Tidak ada pesanan yang ditemukan.
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($orders as $order): ?>
              <?php
                $summaryParts = [];
                foreach ($order['items'] as $it) {
                    $summaryParts[] = $it['menu'] . ' (' . $it['varian'] . ') × ' . $it['qty'];
                }
                $displayStatus  = $orderModel->normalizeStatus((string) $order['status']);
                $statusClass    = $orderModel->getStatusTextClass($displayStatus);
                $paymentDisplay = $orderModel->normalizePaymentStatus((string) ($order['pembayaran'] ?? ''));
              ?>
              <tr data-order-id="<?= (int) $order['id'] ?>" class="owner-order-row cursor-pointer hover:bg-[#FFFFFF]/[0.05] transition-colors">
                <td class="px-4 sm:px-6 py-3.5 sm:py-4 font-mono text-[13px] leading-[18px] text-[#FFFFFF] tabular-nums whitespace-nowrap"><?= e($order['kode']) ?></td>
                <td class="px-4 sm:px-6 py-3.5 sm:py-4 whitespace-nowrap">
                  <p class="font-semibold text-[14px] leading-[20px] text-[#FFFFFF]"><?= e($order['pelanggan']) ?></p>
                  <p class="font-normal text-[12px] leading-[16px] text-[#A1A1AA]"><?= e($order['tipe']) ?> • <?= e($order['no_hp'] ?: '-') ?></p>
                </td>
                <td class="px-4 sm:px-6 py-3.5 sm:py-4 font-normal text-[12px] leading-[16px] text-[#D4D4D8] min-w-[180px] max-w-[260px]"><?= e($order['alamat'] ?: '-') ?></td>
                <td class="px-4 sm:px-6 py-3.5 sm:py-4 font-normal text-[12px] leading-[16px] text-[#E4E4E7] min-w-[200px]"><?= e(implode(', ', $summaryParts)) ?></td>
                <td class="px-4 sm:px-6 py-3.5 sm:py-4 font-normal text-[12px] leading-[16px] text-[#D4D4D8] whitespace-nowrap"><?= e($paymentDisplay) ?></td>
                <td class="px-4 sm:px-6 py-3.5 sm:py-4 whitespace-nowrap">
                  <select
                    data-order-id="<?= (int) $order['id'] ?>"
                    data-prev-status="<?= e($displayStatus) ?>"
                    aria-label="Ubah status pembayaran <?= e($order['kode']) ?>"
                    class="order-status-select cursor-pointer rounded-full bg-[#160807] border border-[#FFFFFF]/15 hover:border-[#D95221] hover:ring-1 hover:ring-[#D95221] focus:outline-none focus:border-[#FFFFFF]/15 focus:ring-0 focus:ring-offset-0 hover:focus:border-[#D95221] hover:focus:ring-1 hover:focus:ring-[#D95221] pl-3.5 pr-8 py-1.5 font-semibold text-[12px] leading-[16px] outline-none transition-colors <?= $statusClass ?>"
                  >
                    <?php foreach ($validStatuses as $st): ?>
                      <option value="<?= e($st) ?>" <?= $displayStatus === $st ? 'selected' : '' ?> class="bg-[#241210] text-[#FFFFFF]"><?= e($st) ?></option>
                    <?php endforeach; ?>
                  </select>
                </td>
                <td class="px-4 sm:px-6 py-3.5 sm:py-4 text-right font-semibold text-[14px] leading-[20px] text-[#FFFFFF] tabular-nums whitespace-nowrap"><?= e(format_rupiah($order['total'])) ?></td>
                <td class="px-4 sm:px-6 py-3.5 sm:py-4 text-right whitespace-nowrap">
                  <div class="inline-flex items-center gap-2">
                    <button
                      type="button"
                      data-order-id="<?= (int) $order['id'] ?>"
                      class="btn-edit-order px-3 py-1.5 rounded-full bg-[#160807] border border-[#FFFFFF]/15 hover:bg-[#FFFFFF]/10 font-semibold text-[12px] leading-[16px] text-[#E4E4E7] transition-colors cursor-pointer"
                    >
                      Edit
                    </button>
                    <button
                      type="button"
                      data-order-id="<?= (int) $order['id'] ?>"
                      data-order-kode="<?= e($order['kode']) ?>"
                      data-order-pelanggan="<?= e($order['pelanggan']) ?>"
                      class="btn-delete-order px-3 py-1.5 rounded-full bg-[#EF4444]/15 border border-[#EF4444]/30 hover:bg-[#EF4444]/25 font-semibold text-[12px] leading-[16px] text-[#F87171] transition-colors cursor-pointer"
                    >
                      Hapus
                    </button>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>

  <!-- Modal Detail & Edit Pesanan (Klik Baris Pesanan) -->
  <div id="edit-order-modal" class="fixed inset-0 z-50 bg-[#0C0504]/80 hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="edit-order-modal-title">
    <form id="form-edit-order" class="w-full max-w-2xl max-h-[90vh] overflow-y-auto rounded-2xl glass-surface-dialog p-5 sm:p-6 flex flex-col gap-5 text-[#FFFFFF]" novalidate>
      <input type="hidden" id="edit-order-id" name="order_id" />

      <div class="flex items-start justify-between gap-4 border-b border-[#FFFFFF]/10 pb-4">
        <div>
          <p id="edit-order-meta" class="font-normal text-[12px] leading-[16px] text-[#A1A1AA]"></p>
          <h2 id="edit-order-modal-title" class="font-semibold text-[20px] leading-7 text-[#FFFFFF]">Detail &amp; Edit Pesanan</h2>
        </div>
        <button type="button" data-close-modal="edit-order-modal" aria-label="Tutup modal pesanan" class="w-8 h-8 rounded-full bg-[#160807] border border-[#FFFFFF]/15 text-[#A1A1AA] hover:text-[#FFFFFF] inline-flex items-center justify-center shrink-0 cursor-pointer">
          <?= icon_svg('close', 'text-[18px]') ?>
        </button>
      </div>

      <!-- Ringkasan Item & Total -->
      <div class="flex flex-col gap-2.5 bg-[#160807] border border-[#FFFFFF]/10 rounded-xl p-4">
        <p class="font-semibold text-[12px] leading-[16px] text-[#D4D4D8]">Rincian Item Pesanan</p>
        <div id="edit-order-items" class="flex flex-col divide-y divide-[#FFFFFF]/10"></div>
        <div class="flex justify-between items-center pt-2 text-[13px] leading-[18px]">
          <span class="font-normal text-[#A1A1AA]">Ongkos Kirim</span>
          <span id="edit-order-ongkir" class="font-semibold text-[#E4E4E7] tabular-nums"></span>
        </div>
        <div class="flex justify-between items-center pt-2 border-t border-[#FFFFFF]/10">
          <span class="font-semibold text-[14px] leading-[20px] text-[#FFFFFF]">Total Harga</span>
          <span id="edit-order-total" class="font-semibold text-[18px] sm:text-[20px] leading-7 text-[#F5B041] tabular-nums"></span>
        </div>
      </div>

      <!-- Bukti Pembayaran -->
      <div class="flex flex-col gap-2.5 bg-[#160807] border border-[#FFFFFF]/10 rounded-xl p-4">
        <div class="flex items-center justify-between gap-3">
          <p class="font-semibold text-[12px] leading-[16px] text-[#D4D4D8]">Bukti Pembayaran Pelanggan</p>
          <a id="edit-order-proof-link" href="#" target="_blank" rel="noopener noreferrer" class="hidden font-semibold text-[12px] leading-[16px] text-[#FF8A4D] hover:underline">
            Buka gambar penuh
          </a>
        </div>
        <div id="edit-order-proof-img-wrap" class="hidden">
          <img
            id="edit-order-proof-img"
            alt="Bukti Pembayaran Pelanggan"
            class="w-full max-h-64 object-contain rounded-xl border border-[#FFFFFF]/15 bg-[#0C0504]"
          />
        </div>
        <p id="edit-order-proof-empty" class="font-normal text-[12px] leading-[16px] text-[#A1A1AA]">
          Tidak ada bukti pembayaran terlampir.
        </p>
      </div>

      <!-- Form Edit Data Pesanan -->
      <div class="flex flex-col gap-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div class="flex flex-col gap-1.5">
            <label for="edit-order-pelanggan" class="font-semibold text-[12px] leading-[16px] text-[#FFFFFF]">Nama Pelanggan</label>
            <input
              id="edit-order-pelanggan"
              name="pelanggan"
              type="text"
              required
              class="w-full rounded-xl bg-[#160807] border border-[#FFFFFF]/15 px-3.5 py-2.5 font-normal text-[14px] leading-[20px] text-[#FFFFFF] focus:border-[#D95221] focus:ring-1 focus:ring-[#D95221] outline-none"
            />
          </div>
          <div class="flex flex-col gap-1.5">
            <label for="edit-order-hp" class="font-semibold text-[12px] leading-[16px] text-[#FFFFFF]">Nomor HP / WA</label>
            <input
              id="edit-order-hp"
              name="no_hp"
              type="tel"
              inputmode="numeric"
              required
              placeholder="0812xxxxxxxx"
              class="w-full rounded-xl bg-[#160807] border border-[#FFFFFF]/15 px-3.5 py-2.5 font-normal text-[14px] leading-[20px] text-[#FFFFFF] placeholder:text-[#71717A] tabular-nums focus:border-[#D95221] focus:ring-1 focus:ring-[#D95221] outline-none"
            />
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div class="flex flex-col gap-1.5">
            <label for="edit-order-pembayaran" class="font-semibold text-[12px] leading-[16px] text-[#FFFFFF]">Metode Pembayaran</label>
            <select
              id="edit-order-pembayaran"
              name="pembayaran"
              class="w-full rounded-xl bg-[#160807] border border-[#FFFFFF]/15 px-3.5 py-2.5 font-normal text-[14px] leading-[20px] text-[#FFFFFF] focus:border-[#D95221] focus:ring-1 focus:ring-[#D95221] outline-none"
            >
              <?php foreach ($validPaymentOptions as $payOpt): ?>
                <option value="<?= e($payOpt) ?>" class="bg-[#241210] text-[#FFFFFF]"><?= e($payOpt) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="flex flex-col gap-1.5">
            <label for="edit-order-waktu" class="font-semibold text-[12px] leading-[16px] text-[#FFFFFF]">Waktu Pesan / Kirim</label>
            <input
              id="edit-order-waktu"
              name="waktu"
              type="text"
              required
              placeholder="Contoh: Hari ini, 16.30 WIB"
              class="w-full rounded-xl bg-[#160807] border border-[#FFFFFF]/15 px-3.5 py-2.5 font-normal text-[14px] leading-[20px] text-[#FFFFFF] placeholder:text-[#71717A] focus:border-[#D95221] focus:ring-1 focus:ring-[#D95221] outline-none"
            />
          </div>
        </div>

        <div class="flex flex-col gap-1.5">
          <label for="edit-order-alamat" class="font-semibold text-[12px] leading-[16px] text-[#FFFFFF]">Alamat</label>
          <textarea
            id="edit-order-alamat"
            name="alamat"
            rows="2"
            required
            placeholder="Alamat lengkap pelanggan..."
            class="w-full rounded-xl bg-[#160807] border border-[#FFFFFF]/15 px-3.5 py-2.5 font-normal text-[14px] leading-[20px] text-[#FFFFFF] placeholder:text-[#71717A] focus:border-[#D95221] focus:ring-1 focus:ring-[#D95221] outline-none resize-none"
          ></textarea>
        </div>

        <div class="flex flex-col gap-1.5">
          <label for="edit-order-catatan" class="font-semibold text-[12px] leading-[16px] text-[#FFFFFF]">Catatan Pesanan / Pengiriman</label>
          <textarea
            id="edit-order-catatan"
            name="catatan"
            rows="2"
            placeholder="Catatan tambahan dari pelanggan atau owner..."
            class="w-full rounded-xl bg-[#160807] border border-[#FFFFFF]/15 px-3.5 py-2.5 font-normal text-[14px] leading-[20px] text-[#FFFFFF] placeholder:text-[#71717A] focus:border-[#D95221] focus:ring-1 focus:ring-[#D95221] outline-none resize-none"
          ></textarea>
        </div>
      </div>

      <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-2.5 pt-3 border-t border-[#FFFFFF]/10">
        <button
          type="button"
          data-close-modal="edit-order-modal"
          class="px-4 py-2.5 rounded-full bg-[#160807] border border-[#FFFFFF]/15 hover:bg-[#2F1A17] text-[#E4E4E7] font-semibold text-[12px] leading-[16px] transition-colors cursor-pointer"
        >
          Batal
        </button>
        <button
          type="submit"
          id="btn-save-order-edit"
          class="px-5 py-2.5 rounded-full bg-[#D95221] hover:bg-[#C0461A] text-[#FFFFFF] font-semibold text-[12px] leading-[16px] transition-colors cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
        >
          Simpan Perubahan
        </button>
      </div>
    </form>
  </div>

  <!-- Centered Dialog: Tambah Pesanan Walk-in -->
  <div id="walkin-modal" class="fixed inset-0 z-50 bg-[#0C0504]/80 hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="walkin-dialog-title">
    <form id="form-walkin-order" enctype="multipart/form-data" class="w-full max-w-[560px] max-h-[90vh] overflow-y-auto rounded-2xl glass-surface-dialog p-5 sm:p-6 flex flex-col gap-5" novalidate>
      <div class="flex items-start justify-between gap-4">
        <div class="flex flex-col gap-1">
          <h2 id="walkin-dialog-title" class="font-semibold text-[20px] leading-7 text-[#FFFFFF]">Tambah Pesanan Walk-in</h2>
          <p class="font-normal text-[14px] leading-[20px] text-[#D4D4D8]">Pesanan langsung di tempat tanpa melalui website atau aplikasi.</p>
        </div>
        <button type="button" data-close-modal="walkin-modal" aria-label="Tutup dialog" class="w-8 h-8 rounded-full inline-flex items-center justify-center text-[#A1A1AA] hover:text-[#FFFFFF] hover:bg-[#FFFFFF]/10 transition-colors shrink-0 cursor-pointer">
          <?= icon_svg('close', 'text-[20px]') ?>
        </button>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div class="flex flex-col gap-1.5">
          <label for="walkin-status" class="font-semibold text-[12px] leading-[16px] text-[#FFFFFF]">Status Pembayaran</label>
          <select id="walkin-status" name="status" class="w-full rounded-xl bg-[#160A08] border border-[#FFFFFF]/15 px-3.5 py-2.5 font-normal text-[14px] leading-[20px] text-[#FFFFFF] focus:border-[#D95221] focus:ring-1 focus:ring-[#D95221] outline-none">
            <option value="<?= e(Order::STATUS_DONE) ?>" selected class="bg-[#1D0706]"><?= e(Order::STATUS_DONE) ?></option>
            <option value="<?= e(Order::STATUS_UNPAID) ?>" class="bg-[#1D0706]"><?= e(Order::STATUS_UNPAID) ?></option>
            <option value="<?= e(Order::STATUS_PENDING) ?>" class="bg-[#1D0706]"><?= e(Order::STATUS_PENDING) ?></option>
          </select>
        </div>
        <div class="flex flex-col gap-1.5">
          <label for="walkin-payment" class="font-semibold text-[12px] leading-[16px] text-[#FFFFFF]">Metode Pembayaran</label>
          <select id="walkin-payment" name="pembayaran" class="w-full rounded-xl bg-[#160A08] border border-[#FFFFFF]/15 px-3.5 py-2.5 font-normal text-[14px] leading-[20px] text-[#FFFFFF] focus:border-[#D95221] focus:ring-1 focus:ring-[#D95221] outline-none">
            <?php foreach ($validPaymentOptions as $payOpt): ?>
              <option value="<?= e($payOpt) ?>" <?= $payOpt === 'COD' ? 'selected' : '' ?> class="bg-[#1D0706]"><?= e($payOpt) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="flex flex-col gap-1.5">
        <label for="walkin-menu" class="font-semibold text-[12px] leading-[16px] text-[#FFFFFF]">Pilih Menu</label>
        <select id="walkin-menu" class="w-full rounded-xl bg-[#160A08] border border-[#FFFFFF]/15 px-3.5 py-2.5 font-normal text-[14px] leading-[20px] text-[#FFFFFF] focus:border-[#D95221] focus:ring-1 focus:ring-[#D95221] outline-none">
          <?php if (empty($walkinOptions)): ?>
            <option value="" class="bg-[#1D0706]">Tidak ada menu yang tersedia</option>
          <?php else: ?>
            <?php foreach ($walkinOptions as $idx => $opt): ?>
              <option value="<?= $idx ?>" class="bg-[#1D0706]"><?= e($opt['label']) ?></option>
            <?php endforeach; ?>
          <?php endif; ?>
        </select>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
        <div class="sm:col-span-2 flex flex-col gap-1.5">
          <label for="walkin-customer" class="font-semibold text-[12px] leading-[16px] text-[#FFFFFF]">Nama Pelanggan</label>
          <input id="walkin-customer" name="pelanggan" type="text" required placeholder="Contoh: Ibu Rina (Walk-in)" class="w-full rounded-xl bg-[#160A08] border border-[#FFFFFF]/15 px-3.5 py-2.5 font-normal text-[14px] leading-[20px] text-[#FFFFFF] placeholder:text-[#71717A] focus:border-[#D95221] focus:ring-1 focus:ring-[#D95221] outline-none" />
        </div>
        <div class="flex flex-col gap-1.5">
          <label for="walkin-qty" class="font-semibold text-[12px] leading-[16px] text-[#FFFFFF]">Jumlah</label>
          <input id="walkin-qty" name="qty" type="number" min="1" required value="1" class="w-full rounded-xl bg-[#160A08] border border-[#FFFFFF]/15 px-3.5 py-2.5 font-semibold text-[14px] leading-[20px] text-[#FFFFFF] tabular-nums focus:border-[#D95221] focus:ring-1 focus:ring-[#D95221] outline-none" />
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div class="flex flex-col gap-1.5">
          <label for="walkin-phone" class="font-semibold text-[12px] leading-[16px] text-[#FFFFFF]">Nomor HP / WA</label>
          <input id="walkin-phone" name="no_hp" type="tel" inputmode="numeric" required placeholder="0812xxxxxxxx" class="w-full rounded-xl bg-[#160A08] border border-[#FFFFFF]/15 px-3.5 py-2.5 font-normal text-[14px] leading-[20px] text-[#FFFFFF] placeholder:text-[#71717A] tabular-nums focus:border-[#D95221] focus:ring-1 focus:ring-[#D95221] outline-none" />
        </div>
        <div class="flex flex-col gap-1.5">
          <label for="walkin-notes" class="font-semibold text-[12px] leading-[16px] text-[#FFFFFF]">Catatan Pesanan (Opsional)</label>
          <input id="walkin-notes" name="catatan" type="text" placeholder="Ekstra saus mentai atau chili oil..." class="w-full rounded-xl bg-[#160A08] border border-[#FFFFFF]/15 px-3.5 py-2.5 font-normal text-[14px] leading-[20px] text-[#FFFFFF] placeholder:text-[#71717A] focus:border-[#D95221] focus:ring-1 focus:ring-[#D95221] outline-none" />
        </div>
      </div>

      <div class="flex flex-col gap-1.5">
        <label for="walkin-address" class="font-semibold text-[12px] leading-[16px] text-[#FFFFFF]">Alamat</label>
        <textarea id="walkin-address" name="alamat" rows="2" required placeholder="Contoh: Jl. Pahlawan No. 18, Sidokumpul, Sidoarjo" class="w-full rounded-xl bg-[#160A08] border border-[#FFFFFF]/15 px-3.5 py-2.5 font-normal text-[14px] leading-[20px] text-[#FFFFFF] placeholder:text-[#71717A] focus:border-[#D95221] focus:ring-1 focus:ring-[#D95221] outline-none resize-none"></textarea>
      </div>

      <div class="flex flex-col gap-1.5">
        <label for="walkin-proof-file" class="font-semibold text-[12px] leading-[16px] text-[#FFFFFF]">Bukti Pembayaran (Opsional)</label>
        <input id="walkin-proof-file" name="bukti_transfer" type="file" accept="image/png,image/jpeg,image/webp" class="w-full px-3 py-2 rounded-xl bg-[#160A08] border border-[#FFFFFF]/15 text-[#E4E4E7] font-normal text-[12px] file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-[#D95221] file:text-[#FFFFFF] file:text-[11px] file:font-semibold cursor-pointer" />
        <p class="font-normal text-[11px] leading-[16px] text-[#A1A1AA]">Format JPG, PNG, atau WEBP maksimal 2 MB bila pelanggan sudah membayar dengan bukti.</p>
      </div>

      <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
        <div class="flex items-center gap-2 text-[12px] leading-[16px] text-[#A1A1AA]">
          <span>Total:</span>
          <span id="walkin-total-preview" class="font-semibold text-[14px] leading-[20px] text-[#FFFFFF] tabular-nums">
            <?= e(format_rupiah($walkinOptions[0]['harga'] ?? 0)) ?>
          </span>
        </div>

        <div class="flex items-center gap-2.5">
          <button type="button" data-close-modal="walkin-modal" class="px-4 py-2 rounded-full bg-[#160807] border border-[#FFFFFF]/15 hover:bg-[#2F1A17] text-[#E4E4E7] font-semibold text-[12px] leading-[16px] transition-colors cursor-pointer">Batal</button>
          <button type="submit" id="btn-submit-walkin" class="px-5 py-2 rounded-full bg-[#D95221] hover:bg-[#B84116] text-[#FFFFFF] font-semibold text-[12px] leading-[16px] transition-colors cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">Simpan Pesanan</button>
        </div>
      </div>
    </form>
  </div>

  <!-- Delete Confirmation Modal -->
  <div id="delete-order-modal" class="fixed inset-0 z-50 bg-[#0C0504]/80 hidden items-center justify-center p-4" role="dialog" aria-modal="true">
    <div class="w-full max-w-sm max-h-[90vh] overflow-y-auto glass-surface-dialog rounded-2xl p-5 sm:p-6 text-[#FFFFFF] flex flex-col gap-4">
      <div class="flex items-center gap-3">
        <span class="w-10 h-10 rounded-full bg-[#EF4444]/15 text-[#F87171] inline-flex items-center justify-center shrink-0">
          <?= icon_svg('delete', 'text-[20px]') ?>
        </span>
        <div>
          <h3 class="font-semibold text-[16px] leading-[24px] text-[#FFFFFF]">Hapus Pesanan?</h3>
          <p id="delete-order-desc" class="font-normal text-[12px] leading-[16px] text-[#D4D4D8]"></p>
        </div>
      </div>
      <div class="flex items-center justify-end gap-2.5 pt-2">
        <button type="button" data-close-modal="delete-order-modal" class="px-4 py-2 rounded-full bg-[#160807] border border-[#FFFFFF]/15 hover:bg-[#2F1A17] text-[#E4E4E7] font-semibold text-[12px] leading-[16px] cursor-pointer">Batal</button>
        <button type="button" id="btn-confirm-delete-order" class="px-4 py-2 rounded-full bg-[#EF4444] hover:bg-[#DC2626] text-[#FFFFFF] font-semibold text-[12px] leading-[16px] cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">Hapus</button>
      </div>
    </div>
  </div>

    </main>
  </div>

  <!-- Owner Logout Confirmation Modal -->
  <div
    id="owner-logout-modal"
    class="fixed inset-0 z-50 bg-[#0C0504]/80 hidden items-center justify-center p-4"
    role="dialog"
    aria-modal="true"
    aria-labelledby="owner-logout-dialog-title"
  >
    <div class="w-full max-w-[460px] max-h-[90vh] overflow-y-auto rounded-2xl glass-surface-dialog p-5 sm:p-6 flex flex-col gap-5">
      <div class="flex items-start justify-between gap-4">
        <div class="flex flex-col gap-1.5">
          <h2 id="owner-logout-dialog-title" class="font-semibold text-[18px] sm:text-[20px] leading-7 text-[#FFFFFF]">
            Keluar dari Akun Owner?
          </h2>
          <p class="font-normal text-[14px] leading-[20px] text-[#D4D4D8] leading-relaxed">
            Sesi akun owner Anda akan diakhiri dan Anda akan diarahkan kembali ke halaman login.
          </p>
        </div>
        <button
          type="button"
          data-close-modal="owner-logout-modal"
          aria-label="Tutup dialog"
          class="w-8 h-8 rounded-full inline-flex items-center justify-center text-[#A1A1AA] hover:text-[#FFFFFF] hover:bg-[#FFFFFF]/10 transition-colors shrink-0 cursor-pointer"
        >
          <?= icon_svg('close', 'text-[20px]') ?>
        </button>
      </div>
      <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-2.5 pt-2">
        <button
          type="button"
          data-close-modal="owner-logout-modal"
          class="inline-flex items-center justify-center px-4 py-2.5 rounded-full bg-[#160807] border border-[#FFFFFF]/15 hover:bg-[#2F1A17] text-[#E4E4E7] font-semibold text-[12px] leading-[16px] transition-colors cursor-pointer"
        >
          Batal
        </button>
        <a
          href="logout.php"
          class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-[#D95221] hover:bg-[#B84116] text-[#FFFFFF] font-semibold text-[12px] leading-[16px] transition-colors"
        >
          <?= icon_svg('logout', 'text-[18px]') ?>
          <span>Ya, Keluar</span>
        </a>
      </div>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script>
    window.DB_THEME = 'owner';
  </script>
  <script src="assets/app.js"></script>

  <script>
    $(function () {
      var STATUS_DONE      = <?= json_encode(Order::STATUS_DONE, JSON_UNESCAPED_UNICODE) ?>;
      var VALID_STATUSES   = <?= json_encode($validStatuses, JSON_UNESCAPED_UNICODE) ?>;
      var ordersCache      = <?= json_encode($orders, JSON_UNESCAPED_UNICODE) ?>;
      var walkinOptions    = <?= json_encode($walkinOptions, JSON_UNESCAPED_UNICODE) ?>;
      var searchTimer      = null;
      var deleteOrderId    = null;
      var ownerLoginUrl    = 'login.php?role=owner&redirect=owner_orders.php';

      function normalizeOrderStatus(status) {
        if (status === 'Lunas & Selesai') return STATUS_DONE;
        if (status === 'Belum Dibayar') return 'Belum Bayar';
        return status;
      }

      function normalizePaymentStatus(pembayaran) {
        return String(pembayaran || '').toLowerCase().indexOf('transfer') !== -1 ? 'Transfer' : 'COD';
      }

      function buildStatusDropdownHtml(order, displayStatus) {
        var optsHtml = VALID_STATUSES.map(function (st) {
          var selected = displayStatus === st ? ' selected' : '';
          return '<option value="' + escapeHtml(st) + '"' + selected + ' class="bg-[#241210] text-[#FFFFFF]">' + escapeHtml(st) + '</option>';
        }).join('');

        return (
          '<select data-order-id="' + order.id + '" data-prev-status="' + escapeHtml(displayStatus) + '" ' +
            'aria-label="Ubah status pembayaran ' + escapeHtml(order.kode) + '" ' +
            'class="order-status-select cursor-pointer rounded-full bg-[#160807] border border-[#FFFFFF]/15 hover:border-[#D95221] hover:ring-1 hover:ring-[#D95221] focus:outline-none focus:border-[#FFFFFF]/15 focus:ring-0 focus:ring-offset-0 hover:focus:border-[#D95221] hover:focus:ring-1 hover:focus:ring-[#D95221] pl-3.5 pr-8 py-1.5 font-semibold text-[12px] leading-[16px] outline-none transition-colors ' + getOrderStatusClass(displayStatus) + '">' +
            optsHtml +
          '</select>'
        );
      }

      function renderOrdersTable(list) {
        ordersCache = list || [];
        var $tbody = $('#owner-orders-tbody');
        if (ordersCache.length === 0) {
          $tbody.html('<tr><td colspan="8" class="px-4 sm:px-6 py-10 text-center font-normal text-[14px] leading-[20px] text-[#A1A1AA]">Tidak ada pesanan yang ditemukan.</td></tr>');
          return;
        }
        var html = '';
        ordersCache.forEach(function (order) {
          var summary = (order.items || []).map(function (it) {
            return it.menu + ' (' + it.varian + ') × ' + it.qty;
          }).join(', ');
          var displayStatus  = normalizeOrderStatus(order.status);
          var paymentDisplay = normalizePaymentStatus(order.pembayaran);
          html +=
            '<tr data-order-id="' + order.id + '" class="owner-order-row cursor-pointer hover:bg-[#FFFFFF]/[0.05] transition-colors">' +
              '<td class="px-4 sm:px-6 py-3.5 sm:py-4 font-mono text-[13px] leading-[18px] text-[#FFFFFF] tabular-nums whitespace-nowrap">' + escapeHtml(order.kode) + '</td>' +
              '<td class="px-4 sm:px-6 py-3.5 sm:py-4 whitespace-nowrap"><p class="font-semibold text-[14px] leading-[20px] text-[#FFFFFF]">' + escapeHtml(order.pelanggan) + '</p><p class="font-normal text-[12px] leading-[16px] text-[#A1A1AA]">' + escapeHtml(order.tipe) + ' • ' + escapeHtml(order.no_hp || '-') + '</p></td>' +
              '<td class="px-4 sm:px-6 py-3.5 sm:py-4 font-normal text-[12px] leading-[16px] text-[#D4D4D8] min-w-[180px] max-w-[260px]">' + escapeHtml(order.alamat || '-') + '</td>' +
              '<td class="px-4 sm:px-6 py-3.5 sm:py-4 font-normal text-[12px] leading-[16px] text-[#E4E4E7] min-w-[200px]">' + escapeHtml(summary) + '</td>' +
              '<td class="px-4 sm:px-6 py-3.5 sm:py-4 font-normal text-[12px] leading-[16px] text-[#D4D4D8] whitespace-nowrap">' + escapeHtml(paymentDisplay) + '</td>' +
              '<td class="px-4 sm:px-6 py-3.5 sm:py-4 whitespace-nowrap">' + buildStatusDropdownHtml(order, displayStatus) + '</td>' +
              '<td class="px-4 sm:px-6 py-3.5 sm:py-4 text-right font-semibold text-[14px] leading-[20px] text-[#FFFFFF] tabular-nums whitespace-nowrap">' + formatRupiah(order.total) + '</td>' +
              '<td class="px-4 sm:px-6 py-3.5 sm:py-4 text-right whitespace-nowrap"><div class="inline-flex items-center gap-2">' +
                '<button type="button" data-order-id="' + order.id + '" class="btn-edit-order px-3 py-1.5 rounded-full bg-[#160807] border border-[#FFFFFF]/15 hover:bg-[#FFFFFF]/10 font-semibold text-[12px] leading-[16px] text-[#E4E4E7] transition-colors cursor-pointer">Edit</button>' +
                '<button type="button" data-order-id="' + order.id + '" data-order-kode="' + escapeHtml(order.kode) + '" data-order-pelanggan="' + escapeHtml(order.pelanggan) + '" class="btn-delete-order px-3 py-1.5 rounded-full bg-[#EF4444]/15 border border-[#EF4444]/30 hover:bg-[#EF4444]/25 font-semibold text-[12px] leading-[16px] text-[#F87171] transition-colors cursor-pointer">Hapus</button>' +
              '</div></td>' +
            '</tr>';
        });
        $tbody.html(html);
      }

      function fetchOrders() {
        $.ajax({
          url: 'api/order_api.php',
          method: 'GET',
          dataType: 'json',
          data: {
            action: 'list',
            status: 'all',
            search: $('#owner-orders-search').val()
          },
          success: function (res) {
            if (res && res.status === 200) {
              renderOrdersTable(res.data || []);
            } else {
              showToast((res && res.message) || 'Gagal memuat daftar pesanan.', 'error');
            }
          },
          error: function (xhr) {
            handleApiError(xhr, ownerLoginUrl, 'Gagal memuat daftar pesanan.');
          }
        });
      }

      $('#owner-orders-search').on('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(fetchOrders, 220);
      });

      function openEditOrderModalById(oid) {
        var order = ordersCache.find(function (o) { return Number(o.id) === oid; });
        if (!order) return;

        $('#edit-order-id').val(order.id);
        $('#edit-order-meta').text(order.kode + ' • ' + order.tipe + ' • ' + (order.area || 'Sidoarjo'));
        $('#edit-order-modal-title').text('Detail & Edit Pesanan ' + order.kode);
        $('#edit-order-pelanggan').val(order.pelanggan || '');
        $('#edit-order-hp').val(order.no_hp || '');
        $('#edit-order-alamat').val(order.alamat || '');
        $('#edit-order-waktu').val(order.waktu || '');
        $('#edit-order-catatan').val(order.catatan || '');
        $('#edit-order-pembayaran').val(normalizePaymentStatus(order.pembayaran));

        var proof = String(order.bukti_transfer || '').trim();
        if (proof !== '' && proof.indexOf('uploads/') === 0 && proof.indexOf('..') === -1) {
          $('#edit-order-proof-img').attr('src', proof);
          $('#edit-order-proof-img-wrap').removeClass('hidden');
          $('#edit-order-proof-link').attr('href', proof).removeClass('hidden');
          $('#edit-order-proof-empty').addClass('hidden');
        } else {
          $('#edit-order-proof-img').removeAttr('src');
          $('#edit-order-proof-img-wrap').addClass('hidden');
          $('#edit-order-proof-link').addClass('hidden');
          $('#edit-order-proof-empty').removeClass('hidden').text('Tidak ada bukti pembayaran terlampir.');
        }

        var itemsHtml = '';
        (order.items || []).forEach(function (it) {
          itemsHtml +=
            '<div class="py-2.5 flex items-center justify-between gap-4">' +
              '<div><p class="font-semibold text-[14px] leading-[20px] text-[#FFFFFF]">' + escapeHtml(it.menu) + ' (' + escapeHtml(it.varian) + ')</p><p class="font-normal text-[12px] leading-[16px] text-[#A1A1AA] tabular-nums">' + it.qty + ' × ' + formatRupiah(it.harga) + '</p></div>' +
              '<span class="font-semibold text-[14px] leading-[20px] text-[#FFFFFF] tabular-nums">' + formatRupiah(it.qty * it.harga) + '</span>' +
            '</div>';
        });
        $('#edit-order-items').html(itemsHtml);
        $('#edit-order-ongkir').text(Number(order.ongkir || 0) > 0 ? formatRupiah(order.ongkir) : 'Gratis');
        $('#edit-order-total').text(formatRupiah(order.total || 0));

        openModalById('edit-order-modal');
      }

      $(document).on('click', '.owner-order-row', function (e) {
        if ($(e.target).closest('.btn-delete-order, .order-status-select').length) return;
        openEditOrderModalById(Number($(this).data('order-id')));
      });

      $(document).on('click', '.order-status-select', function (e) {
        e.stopPropagation();
      });

      $(document).on('change', '.order-status-select', function (e) {
        e.stopPropagation();
        var $sel       = $(this);
        var oid        = Number($sel.data('order-id'));
        var nextStatus = $sel.val();
        var prevStatus = $sel.attr('data-prev-status') || nextStatus;
        if (!oid || !nextStatus) return;

        $sel.prop('disabled', true);
        $.ajax({
          url: 'api/order_api.php',
          method: 'POST',
          dataType: 'json',
          data: {
            action: 'update_status',
            order_id: oid,
            status: nextStatus
          },
          success: function (res) {
            if (res && res.status === 200) {
              $sel.attr('data-prev-status', nextStatus);
              $sel
                .removeClass('text-[#F87171] text-[#F5B041] text-[#4ADE80]')
                .addClass(getOrderStatusClass(nextStatus));
              if (res.data) {
                ordersCache = ordersCache.map(function (o) {
                  return Number(o.id) === oid ? res.data : o;
                });
              }
              showToast(res.message);
            } else {
              $sel.val(prevStatus);
              showToast((res && res.message) || 'Gagal memperbarui status pembayaran.', 'error');
            }
          },
          error: function (xhr) {
            $sel.val(prevStatus);
            handleApiError(xhr, ownerLoginUrl, 'Gagal memperbarui status pembayaran.');
          },
          complete: function () {
            $sel.prop('disabled', false).trigger('blur');
          }
        });
      });

      $(document).on('click', '.btn-edit-order', function (e) {
        e.stopPropagation();
        openEditOrderModalById(Number($(this).data('order-id')));
      });

      $(document).on('click', '.btn-delete-order', function (e) {
        e.stopPropagation();
        deleteOrderId = Number($(this).data('order-id'));
        var kode      = $(this).data('order-kode') || '';
        var pelanggan = $(this).data('order-pelanggan') || '';
        $('#delete-order-desc').text('Pesanan ' + kode + ' (' + pelanggan + ') akan dihapus permanen.');
        openModalById('delete-order-modal');
      });

      $('#btn-confirm-delete-order').on('click', function () {
        if (!deleteOrderId) return;
        var $btn = $(this);
        if ($btn.prop('disabled')) return;

        $btn.prop('disabled', true);
        $.ajax({
          url: 'api/order_api.php',
          method: 'POST',
          dataType: 'json',
          data: { action: 'delete', order_id: deleteOrderId },
          success: function (res) {
            closeModalById('delete-order-modal');
            if (res && res.status === 200) {
              showToast(res.message, 'warning');
              fetchOrders();
            } else {
              showToast((res && res.message) || 'Gagal menghapus pesanan.', 'error');
            }
          },
          error: function (xhr) {
            closeModalById('delete-order-modal');
            handleApiError(xhr, ownerLoginUrl, 'Gagal menghapus pesanan.');
          },
          complete: function () {
            $btn.prop('disabled', false);
          }
        });
      });

      $('#form-edit-order').on('submit', function (e) {
        e.preventDefault();
        var $submitBtn = $('#btn-save-order-edit');
        if ($submitBtn.prop('disabled')) return;

        var orderId    = Number($('#edit-order-id').val());
        var pelanggan  = $('#edit-order-pelanggan').val().trim();
        var noHp       = $('#edit-order-hp').val().trim();
        var alamat     = $('#edit-order-alamat').val().trim();
        var waktu      = $('#edit-order-waktu').val().trim();
        var pembayaran = $('#edit-order-pembayaran').val();
        var catatan    = $('#edit-order-catatan').val().trim();

        if (pelanggan === '') {
          showToast('Nama pelanggan wajib diisi.', 'error');
          $('#edit-order-pelanggan').trigger('focus');
          return;
        }
        if (noHp === '' || !isValidPhone(noHp)) {
          showToast('Nomor HP / WA wajib diisi dengan format valid (10–15 digit angka).', 'error');
          $('#edit-order-hp').trigger('focus');
          return;
        }
        if (alamat === '') {
          showToast('Alamat pelanggan wajib diisi.', 'error');
          $('#edit-order-alamat').trigger('focus');
          return;
        }
        if (waktu === '') {
          showToast('Waktu pesan/kirim wajib diisi.', 'error');
          $('#edit-order-waktu').trigger('focus');
          return;
        }

        $submitBtn.prop('disabled', true);
        $.ajax({
          url: 'api/order_api.php',
          method: 'POST',
          dataType: 'json',
          data: {
            action: 'update_order',
            order_id: orderId,
            pelanggan: pelanggan,
            no_hp: noHp,
            alamat: alamat,
            waktu: waktu,
            pembayaran: pembayaran,
            catatan: catatan
          },
          success: function (res) {
            if (res && res.status === 200) {
              closeModalById('edit-order-modal');
              if (res.data) {
                ordersCache = ordersCache.map(function (o) {
                  return Number(o.id) === Number(res.data.id) ? res.data : o;
                });
                renderOrdersTable(ordersCache);
              }
              showToast(res.message);
              fetchOrders();
            } else {
              showToast((res && res.message) || 'Gagal memperbarui pesanan.', 'error');
            }
          },
          error: function (xhr) {
            handleApiError(xhr, ownerLoginUrl, 'Gagal memperbarui pesanan.');
          },
          complete: function () {
            $submitBtn.prop('disabled', false);
          }
        });
      });

      function refreshWalkinTotal() {
        var opt = walkinOptions[Number($('#walkin-menu').val())] || null;
        var qty = Math.max(1, Number($('#walkin-qty').val() || 1));
        $('#walkin-total-preview').text(formatRupiah((opt ? opt.harga : 0) * qty));
      }

      $('#btn-open-walkin').on('click', function () {
        $('#form-walkin-order')[0].reset();
        $('#walkin-status').val(STATUS_DONE);
        $('#walkin-payment').val('COD');
        refreshWalkinTotal();
        openModalById('walkin-modal');
      });

      $('#walkin-menu, #walkin-qty').on('change input', refreshWalkinTotal);

      $('#form-walkin-order').on('submit', function (e) {
        e.preventDefault();
        var $submitBtn = $('#btn-submit-walkin');
        if ($submitBtn.prop('disabled')) return;

        var optIdx = $('#walkin-menu').val();
        var opt    = (optIdx !== '' && optIdx !== null) ? walkinOptions[Number(optIdx)] : null;
        if (!opt) {
          showToast('Tidak ada menu yang tersedia di katalog.', 'error');
          return;
        }

        var pelanggan = $('#walkin-customer').val().trim();
        var qty       = Number($('#walkin-qty').val());
        var noHp      = $('#walkin-phone').val().trim();
        var alamat    = $('#walkin-address').val().trim();

        if (pelanggan === '') {
          showToast('Nama pelanggan tidak boleh kosong.', 'error');
          $('#walkin-customer').trigger('focus');
          return;
        }
        if (!Number.isFinite(qty) || qty < 1) {
          showToast('Jumlah pesanan minimal 1.', 'error');
          $('#walkin-qty').trigger('focus');
          return;
        }
        if (noHp === '' || !isValidPhone(noHp)) {
          showToast('Nomor HP / WA wajib diisi dengan format valid (10–15 digit angka).', 'error');
          $('#walkin-phone').trigger('focus');
          return;
        }
        if (alamat === '') {
          showToast('Alamat pelanggan tidak boleh kosong.', 'error');
          $('#walkin-address').trigger('focus');
          return;
        }

        var fileInput = $('#walkin-proof-file')[0];
        if (fileInput && fileInput.files && fileInput.files.length > 0) {
          if (!validateImageFile(fileInput.files[0], 'bukti pembayaran')) {
            return;
          }
        }

        var fd = new FormData(this);
        fd.set('action', 'create_walkin');
        fd.set('menu_id', opt.menu_id);
        fd.set('menu_nama', opt.menu_nama);
        fd.set('varian_nama', opt.varian_nama);
        fd.set('harga', opt.harga);
        fd.set('qty', Math.floor(qty));

        $submitBtn.prop('disabled', true);
        $.ajax({
          url: 'api/order_api.php',
          method: 'POST',
          data: fd,
          processData: false,
          contentType: false,
          dataType: 'json',
          success: function (res) {
            if (res && (res.status === 200 || res.status === 201)) {
              closeModalById('walkin-modal');
              showToast(res.message);
              fetchOrders();
            } else {
              showToast((res && res.message) || 'Gagal mencatat pesanan walk-in.', 'error');
            }
          },
          error: function (xhr) {
            handleApiError(xhr, ownerLoginUrl, 'Gagal mencatat pesanan walk-in.');
          },
          complete: function () {
            $submitBtn.prop('disabled', false);
          }
        });
      });

      $('#edit-order-modal, #walkin-modal, #delete-order-modal').on('click', function (e) {
        if (e.target === this) closeModalById(this.id);
      });
    });
  </script>
</body>
</html>
