<?php
require_once __DIR__ . '/config/akses.php';
cek_login();
require_once __DIR__ . '/class/Order.php';

$userId     = (int) current_user_id();
$orderModel = new Order();
$orders     = $orderModel->getAllWithItems('all', '', $userId, false);

$pageTitle = 'Pesanan Saya — Dapur Bahagia';
?>
<!doctype html>
<html lang="id">
<head>
  <?php require __DIR__ . '/includes/styles.php'; ?>
</head>
<body class="sandstone-bg text-[#231F1D] font-normal min-h-screen flex flex-col">
  <?php
    $activeNav = 'orders';
    require __DIR__ . '/includes/header.php';
  ?>

  <main class="flex-1 max-w-[1440px] 2xl:max-w-[1640px] w-full mx-auto px-4 sm:px-6 lg:px-14 py-6 sm:py-10 flex flex-col gap-5 sm:gap-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
      <div>
        <h1 class="font-semibold text-[24px] leading-[32px] sm:text-[32px] sm:leading-[40px] tracking-[-0.25px] text-[#1B3123]">
          Riwayat Pesanan Saya
        </h1>
        <p class="font-normal text-[13px] sm:text-[14px] leading-[20px] text-[#231F1D] mt-1">
          Pantau status seluruh pesanan Anda. Klik baris pesanan untuk melihat detail.
        </p>
      </div>

      <div class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-3 w-full lg:w-auto">
        <div class="relative w-full sm:w-64 rounded-xl bg-[#1B3123] border border-[#2C4A37]">
          <?= icon_svg('search', 'text-[#C8D8CE] text-[18px] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none') ?>
          <input
            type="text"
            id="orders-search"
            placeholder="Cari ID atau menu..."
            aria-label="Cari pesanan"
            class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-transparent border-0 text-[#FFFFFF] placeholder:text-[#C8D8CE] font-normal text-[14px] leading-[20px] focus:outline-none focus:ring-1 focus:ring-[#D95221]"
          />
        </div>

        <a
          href="menu.php"
          class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-full bg-[#D95221] text-[#FFFFFF] hover:bg-[#C0461A] transition-colors whitespace-nowrap shrink-0 w-full sm:w-auto"
        >
          <span class="font-semibold text-[12px] leading-[16px]">Pesan Dimsum Lagi</span>
          <?= icon_svg('arrow_forward', 'text-[16px]') ?>
        </a>
      </div>
    </div>

    <!-- Read-Only Orders Table -->
    <section class="flex flex-col gap-4">
      <div class="w-full overflow-x-auto bg-[#1B3123] border border-[#2C4A37] rounded-2xl">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="border-b border-[#2C4A37]">
              <th scope="col" class="px-4 sm:px-6 py-3.5 sm:py-4 text-[#C8D8CE] font-semibold text-[12px] leading-[16px] whitespace-nowrap">ID Pesanan</th>
              <th scope="col" class="px-4 sm:px-6 py-3.5 sm:py-4 text-[#C8D8CE] font-semibold text-[12px] leading-[16px] whitespace-nowrap">Ringkasan Menu</th>
              <th scope="col" class="px-4 sm:px-6 py-3.5 sm:py-4 text-[#C8D8CE] font-semibold text-[12px] leading-[16px] whitespace-nowrap">Pembayaran</th>
              <th scope="col" class="px-4 sm:px-6 py-3.5 sm:py-4 text-[#C8D8CE] font-semibold text-[12px] leading-[16px] whitespace-nowrap">Waktu</th>
              <th scope="col" class="px-4 sm:px-6 py-3.5 sm:py-4 text-[#C8D8CE] font-semibold text-[12px] leading-[16px] whitespace-nowrap">Status</th>
              <th scope="col" class="px-4 sm:px-6 py-3.5 sm:py-4 text-right text-[#C8D8CE] font-semibold text-[12px] leading-[16px] whitespace-nowrap">Total</th>
            </tr>
          </thead>
          <tbody id="customer-orders-tbody" class="divide-y divide-[#2C4A37]">
            <?php if (empty($orders)): ?>
              <tr>
                <td colspan="6" class="px-4 sm:px-6 py-10 text-center font-normal text-[14px] leading-[20px] text-[#C8D8CE]">
                  Tidak ada riwayat pesanan yang cocok.
                </td>
              </tr>
            <?php else: ?>
              <?php foreach ($orders as $order): ?>
                <?php
                  $statusTextClass = Order::getStatusTextClass((string) $order['status']);
                  $summaryParts    = [];
                  foreach ($order['items'] as $it) {
                      $summaryParts[] = $it['menu'] . ' (' . $it['varian'] . ') × ' . $it['qty'];
                  }
                ?>
                <tr data-order-id="<?= (int) $order['id'] ?>" class="order-row cursor-pointer hover:bg-[#243F2E] transition-colors">
                  <td class="px-4 sm:px-6 py-3.5 sm:py-4 font-mono text-[13px] leading-[18px] text-[#FFFFFF] tabular-nums whitespace-nowrap"><?= e($order['kode']) ?></td>
                  <td class="px-4 sm:px-6 py-3.5 sm:py-4 font-normal text-[12px] leading-[16px] text-[#FFFFFF] min-w-[200px]"><?= e(implode(', ', $summaryParts)) ?></td>
                  <td class="px-4 sm:px-6 py-3.5 sm:py-4 font-normal text-[12px] leading-[16px] text-[#D5E0D8] whitespace-nowrap"><?= e($order['pembayaran']) ?></td>
                  <td class="px-4 sm:px-6 py-3.5 sm:py-4 font-normal text-[12px] leading-[16px] text-[#C8D8CE] whitespace-nowrap"><?= e($order['waktu']) ?></td>
                  <td class="px-4 sm:px-6 py-3.5 sm:py-4 whitespace-nowrap font-semibold text-[12px] leading-[16px] <?= $statusTextClass ?>"><?= e($order['status']) ?></td>
                  <td class="px-4 sm:px-6 py-3.5 sm:py-4 text-right font-semibold text-[14px] leading-[20px] text-[#FFFFFF] tabular-nums whitespace-nowrap"><?= e(format_rupiah($order['total'])) ?></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </section>
  </main>

  <!-- Read-Only Slide-Over Drawer: Detail Pesanan -->
  <div
    id="customer-order-drawer"
    class="fixed inset-0 z-50 bg-[#0D1A12]/80 hidden justify-end modal-backdrop-close"
    role="dialog"
    aria-modal="true"
  >
    <div class="w-full max-w-lg bg-[#1B3123] border-l border-[#2C4A37] h-full overflow-y-auto p-5 sm:p-6 lg:p-7 text-[#FFFFFF] flex flex-col gap-5">
      <div class="flex items-start justify-between gap-4 border-b border-[#2C4A37] pb-4">
        <div>
          <p class="font-normal text-[12px] leading-[16px] text-[#C8D8CE]">Detail Pesanan</p>
          <h2 id="drawer-order-code" class="font-mono text-[18px] sm:text-[20px] leading-7 text-[#F5B041] tabular-nums"></h2>
        </div>
        <button type="button" data-close-modal="customer-order-drawer" aria-label="Tutup detail pesanan" class="w-9 h-9 rounded-full bg-[#14251A] border border-[#2C4A37] text-[#D5E0D8] hover:text-[#FFFFFF] hover:bg-[#243F2E] inline-flex items-center justify-center transition-colors cursor-pointer">
          <?= icon_svg('close', 'text-[18px]') ?>
        </button>
      </div>

      <div class="flex flex-col gap-3 text-[13px] sm:text-[14px] leading-[20px] bg-[#14251A] border border-[#2C4A37] rounded-xl p-4">
        <div class="flex justify-between gap-4">
          <span class="text-[#C8D8CE]">Status</span>
          <span id="drawer-order-status" class="font-semibold text-right"></span>
        </div>
        <div class="flex justify-between gap-4">
          <span class="text-[#C8D8CE]">Metode Pembayaran</span>
          <span id="drawer-order-payment" class="text-[#FFFFFF] text-right"></span>
        </div>
        <div class="flex justify-between gap-4">
          <span class="text-[#C8D8CE]">Waktu Pesan</span>
          <span id="drawer-order-time" class="text-[#FFFFFF] text-right"></span>
        </div>
        <div class="flex justify-between gap-4">
          <span class="text-[#C8D8CE]">Catatan</span>
          <span id="drawer-order-notes" class="text-[#D5E0D8] text-right max-w-[60%]"></span>
        </div>
      </div>

      <div class="flex flex-col gap-1.5 bg-[#14251A] border border-[#2C4A37] rounded-xl p-4">
        <p class="font-semibold text-[11px] leading-[14px] uppercase tracking-wider text-[#C8D8CE]">Penerima &amp; Alamat Pengiriman</p>
        <p id="drawer-order-recipient" class="font-semibold text-[13px] leading-[18px] text-[#FFFFFF]"></p>
        <p id="drawer-order-address" class="font-normal text-[12px] leading-[18px] text-[#D5E0D8]"></p>
      </div>

      <div class="flex flex-col gap-2.5">
        <p class="font-semibold text-[11px] leading-[14px] uppercase tracking-wider text-[#C8D8CE]">Item Pesanan</p>
        <div id="drawer-order-items" class="flex flex-col divide-y divide-[#2C4A37] bg-[#14251A] border border-[#2C4A37] rounded-xl px-4"></div>
        <div class="flex justify-between items-center pt-2">
          <span class="text-[#C8D8CE] font-normal text-[14px] leading-[20px]">Ongkos Kirim Kurir Sidoarjo</span>
          <span id="drawer-order-ongkir" class="font-semibold text-[14px] leading-[20px] text-[#FFFFFF] tabular-nums"></span>
        </div>
        <div class="flex justify-between items-center pt-2 border-t border-[#2C4A37]">
          <span class="text-[#FFFFFF] font-semibold text-[16px] leading-[24px]">Total Pembayaran</span>
          <span id="drawer-order-total" class="font-semibold text-[22px] leading-7 text-[#F5B041] tabular-nums"></span>
        </div>
      </div>

      <div id="drawer-pay-action" class="hidden pt-2 mt-auto">
        <a
          id="drawer-pay-link"
          href="payment.php"
          class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full bg-[#D95221] text-[#FFFFFF] hover:bg-[#C0461A] transition-colors duration-100"
        >
          <span class="font-semibold text-[14px] leading-[20px]">Bayar Sekarang</span>
          <?= icon_svg('arrow_forward', 'text-[16px]') ?>
        </a>
      </div>
    </div>
  </div>

  <?php
    $footerVariant = 'compact';
    $compactLinks  = [
        ['label' => 'Katalog', 'href' => 'menu.php'],
        ['label' => 'Keranjang', 'href' => 'keranjang.php'],
    ];
    require __DIR__ . '/includes/footer.php';
  ?>

  <script>
    $(function () {
      var ordersCache   = <?= json_encode($orders, JSON_UNESCAPED_UNICODE) ?>;
      var STATUS_UNPAID = <?= json_encode(Order::STATUS_UNPAID, JSON_UNESCAPED_UNICODE) ?>;
      var searchTimer   = null;

      function renderOrdersTable(list) {
        ordersCache = list || [];
        var $tbody = $('#customer-orders-tbody');
        if (ordersCache.length === 0) {
          $tbody.html('<tr><td colspan="6" class="px-4 sm:px-6 py-10 text-center font-normal text-[14px] leading-[20px] text-[#C8D8CE]">Tidak ada riwayat pesanan yang cocok.</td></tr>');
          return;
        }
        var rowsHtml = '';
        ordersCache.forEach(function (order) {
          var statusTextClass = getOrderStatusClass(order.status);
          var summary = (order.items || []).map(function (it) {
            return it.menu + ' (' + it.varian + ') × ' + it.qty;
          }).join(', ');
          rowsHtml +=
            '<tr data-order-id="' + order.id + '" class="order-row cursor-pointer hover:bg-[#243F2E] transition-colors">' +
              '<td class="px-4 sm:px-6 py-3.5 sm:py-4 font-mono text-[13px] leading-[18px] text-[#FFFFFF] tabular-nums whitespace-nowrap">' + escapeHtml(order.kode) + '</td>' +
              '<td class="px-4 sm:px-6 py-3.5 sm:py-4 font-normal text-[12px] leading-[16px] text-[#FFFFFF] min-w-[200px]">' + escapeHtml(summary) + '</td>' +
              '<td class="px-4 sm:px-6 py-3.5 sm:py-4 font-normal text-[12px] leading-[16px] text-[#D5E0D8] whitespace-nowrap">' + escapeHtml(order.pembayaran) + '</td>' +
              '<td class="px-4 sm:px-6 py-3.5 sm:py-4 font-normal text-[12px] leading-[16px] text-[#C8D8CE] whitespace-nowrap">' + escapeHtml(order.waktu) + '</td>' +
              '<td class="px-4 sm:px-6 py-3.5 sm:py-4 whitespace-nowrap font-semibold text-[12px] leading-[16px] ' + statusTextClass + '">' + escapeHtml(order.status) + '</td>' +
              '<td class="px-4 sm:px-6 py-3.5 sm:py-4 text-right font-semibold text-[14px] leading-[20px] text-[#FFFFFF] tabular-nums whitespace-nowrap">' + formatRupiah(order.total) + '</td>' +
            '</tr>';
        });
        $tbody.html(rowsHtml);
      }

      function fetchOrders() {
        $.ajax({
          url: 'api/order_api.php',
          method: 'GET',
          dataType: 'json',
          data: {
            action: 'list',
            scope: 'customer',
            status: 'all',
            search: $('#orders-search').val()
          },
          success: function (res) {
            if (res && res.status === 200) {
              renderOrdersTable(res.data || []);
            } else {
              showToast((res && res.message) || 'Gagal memuat riwayat pesanan.', 'error');
            }
          },
          error: function (xhr) {
            handleApiError(xhr, 'login.php?redirect=pesanan.php', 'Gagal memuat riwayat pesanan.');
          }
        });
      }

      $('#orders-search').on('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(fetchOrders, 220);
      });

      $(document).on('click', '.order-row', function () {
        var oid   = Number($(this).data('order-id'));
        var order = ordersCache.find(function (o) { return Number(o.id) === oid; });
        if (!order) return;

        var statusTextClass = getOrderStatusClass(order.status);
        var isUnpaid        = (order.status === STATUS_UNPAID || order.status === 'Belum Dibayar');
        var isTransfer      = String(order.pembayaran || '').toLowerCase().indexOf('transfer') !== -1;

        $('#drawer-order-code').text(order.kode);
        $('#drawer-order-status')
          .attr('class', 'font-semibold text-right ' + statusTextClass)
          .text(order.status);
        $('#drawer-order-payment').text(order.pembayaran);
        $('#drawer-order-time').text(order.waktu);
        $('#drawer-order-notes').text(order.catatan || '-');

        var recipientText = (order.pelanggan || '-');
        if (order.no_hp) {
          recipientText += ' • ' + order.no_hp;
        }
        $('#drawer-order-recipient').text(recipientText);
        $('#drawer-order-address').text(order.alamat || '-');

        var itemsHtml = '';
        (order.items || []).forEach(function (it) {
          itemsHtml +=
            '<div class="py-3 flex items-center justify-between gap-4">' +
              '<div>' +
                '<p class="font-normal text-[14px] leading-[20px] text-[#FFFFFF]">' + escapeHtml(it.menu) + ' (' + escapeHtml(it.varian) + ')</p>' +
                '<p class="font-normal text-[12px] leading-[16px] text-[#C8D8CE] tabular-nums">' + it.qty + ' × ' + formatRupiah(it.harga) + '</p>' +
              '</div>' +
              '<span class="font-mono text-[13px] leading-[18px] text-[#FFFFFF] tabular-nums">' + formatRupiah(it.qty * it.harga) + '</span>' +
            '</div>';
        });
        $('#drawer-order-items').html(itemsHtml);
        $('#drawer-order-ongkir').text(Number(order.ongkir || 0) > 0 ? formatRupiah(order.ongkir) : 'Gratis');
        $('#drawer-order-total').text(formatRupiah(order.total || 0));

        if (isUnpaid && isTransfer) {
          $('#drawer-pay-link').attr('href', 'payment.php?order_id=' + encodeURIComponent(order.id));
          $('#drawer-pay-action').removeClass('hidden');
        } else {
          $('#drawer-pay-action').addClass('hidden');
        }

        openModalById('customer-order-drawer');
      });
    });
  </script>
</body>
</html>
