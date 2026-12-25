// BAGIAN JAMES
window.escapeHtml = function (str) { // anti-XSS
  return String(str ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#039;');
};

window.formatRupiah = function (num) { //cegah output NaN dan meng-format ribuan indo
  return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
};

window.showToast = function (message, type = 'success') { //notifikasi setelah aksi AJAX/validasi gagal
  const $container = $('#toast-container');
  if (!$container.length) return;

  const styles = {
    success: { icon: 'check_circle', color: 'text-green-400' },
    error: { icon: 'error', color: 'text-red-400' },
    info: { icon: 'info', color: 'text-amber-accent' },
  };
  const { icon, color } = styles[type] || styles.info;

  const $toast = $(
    `<div role="status" class="pointer-events-auto rounded-xl border border-white/20 bg-zinc-900 px-4 py-3 flex items-center gap-3 text-white">
      ${iconSvg(icon, 'text-xl ' + color)}
      <p class="font-semibold text-sm flex-1"></p>
      <button type="button" aria-label="Tutup notifikasi" class="text-zinc-400 hover:text-white flex shrink-0">
        ${iconSvg('close', 'text-base')}
      </button>
    </div>`
  );

  $toast.find('p').text(message);
  $toast.find('button').on('click', () => $toast.remove());
  $container.append($toast);

  setTimeout(() => $toast.remove(), 3200);
};

// notifikasi pop-up sebelum aksi saat butuh konfirmasi user
window.openModalById = function (id) {
  $('#' + id).removeClass('hidden').addClass('flex');
};
window.closeModalById = function (id) {
  $('#' + id).removeClass('flex').addClass('hidden');
};

window.updateCartBadge = function (count) { //perbarui angka pada jumlah item keranjang agar tetap sinkron dengan jumlah terbaru
  $('.js-cart-count').text(Math.max(0, Number(count || 0)));
};

window.handleApiError = function (xhr, loginRedirectUrl = 'login.php', fallbackMessage = 'Terjadi kesalahan pada server.') {
  if (xhr?.status === 401) {
    window.location.href = loginRedirectUrl || 'login.php';
    return true;
  }
  showToast(xhr?.responseJSON?.message || fallbackMessage, 'error');
  return false;
};

$(function () {
  // Toggle navigasi mobile (header.php)
  $('#btn-mobile-nav-toggle').on('click', function () {
    const $panel = $('#mobile-nav-panel');
    const willOpen = $panel.hasClass('hidden');
    $panel.toggleClass('hidden flex');
    $(this).attr('aria-expanded', String(willOpen));
    setIconSvg($('#mobile-nav-icon'), willOpen ? 'close' : 'menu');
  });

  // Modal logout customer (header.php) & owner (owner_sidebar.php)
  $('#btn-open-user-logout').on('click', () => openModalById('user-logout-modal'));
  $('#btn-open-owner-logout').on('click', () => openModalById('owner-logout-modal'));

  $(document).on('click', '[data-close-modal]', function () {
    closeModalById($(this).data('close-modal'));
  });
});

// =========================================================================
// BAGIAN LIAN & JODY
// =========================================================================
window.isValidPhone = function (phone) {
  const trimmed = String(phone ?? '').trim();
  if (trimmed === '') return false;
  let digits = '';
  for (let i = 0; i < trimmed.length; i++) {
    const ch = trimmed.charAt(i);
    if (ch >= '0' && ch <= '9') {
      digits += ch;
    } else if (ch !== ' ' && ch !== '-' && ch !== '+') {
      return false;
    }
  }
  return digits.length >= 10 && digits.length <= 15;
};

window.getOrderStatusClass = function (status) {
  if (['Belum Bayar', 'Belum Dibayar'].includes(status)) return 'text-red-400';
  if (['Selesai', 'Lunas & Selesai'].includes(status)) return 'text-green-400';
  return 'text-amber-accent';
};

window.validateImageFile = function (file, label = 'file gambar', maxBytes = 2 * 1024 * 1024) {
  if (!file) return false;
  const name = String(file.name || '').toLowerCase();
  const dotIdx = name.lastIndexOf('.');
  const ext = dotIdx !== -1 ? name.substring(dotIdx + 1) : '';
  if (ext !== 'jpg' && ext !== 'jpeg' && ext !== 'png' && ext !== 'webp') {
    showToast(`Format ${label} harus JPG, JPEG, PNG, atau WEBP.`, 'error');
    return false;
  }
  if (file.size <= 0 || file.size > maxBytes) {
    showToast(`Ukuran ${label} maksimal ${Math.round(maxBytes / (1024 * 1024))}MB.`, 'error');
    return false;
  }
  return true;
};