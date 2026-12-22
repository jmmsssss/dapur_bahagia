/**
 * Utilitas JavaScript bersama — Dapur Bahagia
 */

window.escapeHtml = function (str) {
  return String(str ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#039;');
};

window.formatRupiah = function (num) {
  return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
};

window.showToast = function (message, type = 'success') {
  const $container = $('#toast-container');
  if (!$container.length) return;

  const isOwner = window.DB_THEME === 'owner';
  const surfaceCls = isOwner
    ? 'bg-owner-surface border-white/20'
    : 'bg-nori-surface border-nori-border';
  const closeCls = isOwner
    ? 'text-zinc-400 hover:text-white'
    : 'text-nori-muted hover:text-white';

  const styles = {
    success: { icon: 'check_circle', color: 'text-green-400' },
    error: { icon: 'error', color: 'text-red-400' },
    info: { icon: 'info', color: 'text-amber-accent' },
  };
  const { icon, color } = styles[type] || styles.info;

  const $toast = $(
    `<div role="status" class="pointer-events-auto rounded-xl border px-4 py-3 flex items-center gap-3 text-white ${surfaceCls}">
      ${iconSvg(icon, 'text-xl ' + color)}
      <p class="font-semibold text-sm flex-1"></p>
      <button type="button" aria-label="Tutup notifikasi" class="${closeCls} flex shrink-0">
        ${iconSvg('close', 'text-base')}
      </button>
    </div>`
  );

  $toast.find('p').text(message);
  $toast.find('button').on('click', () => $toast.remove());
  $container.append($toast);

  setTimeout(() => $toast.fadeOut(200, () => $toast.remove()), 3200);
};

window.openModalById = function (id) {
  $('#' + id).removeClass('hidden').addClass('flex');
};

window.closeModalById = function (id) {
  $('#' + id).removeClass('flex').addClass('hidden');
};

window.updateCartBadge = function (count) {
  $('.js-cart-count').text(Math.max(0, Number(count || 0)));
};

window.isValidPhone = function (phone) {
  const trimmed = String(phone ?? '').trim();
  if (!/^[\d\s+-]+$/.test(trimmed)) return false;
  const digits = trimmed.replace(/\D/g, '');
  return digits.length >= 10 && digits.length <= 15;
};

window.getOrderStatusClass = function (status) {
  if (['Belum Bayar', 'Belum Dibayar'].includes(status)) return 'text-red-400';
  if (['Selesai', 'Lunas & Selesai'].includes(status)) return 'text-green-400';
  return 'text-amber-accent';
};

window.validateImageFile = function (file, label = 'file gambar', maxBytes = 2 * 1024 * 1024) {
  if (!file) return false;
  if (!/\.(jpe?g|png|webp)$/i.test(String(file.name || ''))) {
    showToast(`Format ${label} harus JPG, JPEG, PNG, atau WEBP.`, 'error');
    return false;
  }
  if (file.size <= 0 || file.size > maxBytes) {
    showToast(`Ukuran ${label} maksimal ${Math.round(maxBytes / (1024 * 1024))}MB.`, 'error');
    return false;
  }
  return true;
};

window.handleApiError = function (xhr, loginRedirectUrl = 'login.php', fallbackMessage = 'Terjadi kesalahan pada server.') {
  if (xhr?.status === 401) {
    window.location.href = loginRedirectUrl;
    return true;
  }
  showToast(xhr?.responseJSON?.message || fallbackMessage, 'error');
  return false;
};

$(function () {
  // Toggle navigasi mobile
  $('#btn-mobile-nav-toggle').on('click', function () {
    const $panel = $('#mobile-nav-panel');
    const willOpen = $panel.hasClass('hidden');
    $panel.toggleClass('hidden flex');
    $(this).attr('aria-expanded', String(willOpen));
    setIconSvg($('#mobile-nav-icon'), willOpen ? 'close' : 'menu');
  });

  // Modal logout customer & owner
  $('#btn-open-user-logout').on('click', () => openModalById('user-logout-modal'));
  $('#btn-open-owner-logout').on('click', () => openModalById('owner-logout-modal'));

  $(document).on('click', '[data-close-modal]', function () {
    closeModalById($(this).data('close-modal'));
  });

  $(document).on('click', '.modal-backdrop-close, #user-logout-modal, #owner-logout-modal', function (e) {
    if (e.target === this) {
      $(this).removeClass('flex').addClass('hidden');
    }
  });
});