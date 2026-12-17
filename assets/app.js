/**
 * Utilitas JavaScript bersama — Dapur Bahagia
 * Menyediakan sanitasi HTML, format Rupiah, toast notifikasi, modal, badge keranjang,
 * validasi nomor/gambar, dan fallback gambar.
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

window.showToast = function (message, type) {
  var toastType = type || 'success';
  var $container = $('#toast-container');
  if (!$container.length) return;

  var isOwnerTheme = window.DB_THEME === 'owner';
  var surfaceCls = isOwnerTheme
    ? 'bg-[#241210] border-[#FFFFFF]/20'
    : 'bg-[#1B3123] border-[#365C45]';
  var closeCls = isOwnerTheme
    ? 'text-[#A1A1AA] hover:text-[#FFFFFF]'
    : 'text-[#C8D8CE] hover:text-[#FFFFFF]';

  var icon = toastType === 'success' ? 'check_circle' : (toastType === 'error' ? 'error' : 'info');
  var color = toastType === 'success' ? 'text-[#4ADE80]' : (toastType === 'error' ? 'text-[#F87171]' : 'text-[#F5B041]');

  var $toast = $(
    '<div role="status" class="pointer-events-auto rounded-xl border px-4 py-3.5 flex items-center gap-3 text-[#FFFFFF] ' + surfaceCls + '">' +
      iconSvg(icon, 'text-[20px] ' + color) +
      '<p class="font-semibold text-[13px] leading-[18px] text-[#FFFFFF] flex-1"></p>' +
      '<button type="button" aria-label="Tutup notifikasi" class="' + closeCls + ' inline-flex items-center justify-center shrink-0 cursor-pointer">' +
        iconSvg('close', 'text-[16px]') +
      '</button>' +
    '</div>'
  );
  $toast.find('p').text(message);
  $toast.find('button').on('click', function () {
    $toast.remove();
  });
  $container.append($toast);
  setTimeout(function () {
    $toast.fadeOut(200, function () { $(this).remove(); });
  }, 3200);
};

window.openModalById = function (id) {
  $('#' + id).removeClass('hidden').addClass('flex');
};

window.closeModalById = function (id) {
  $('#' + id).removeClass('flex').addClass('hidden');
};

window.updateCartBadge = function (count) {
  var safeCount = Math.max(0, Number(count || 0));
  $('.js-cart-count').text(safeCount);
  $('#header-cart-badge').text(safeCount);
};

window.isValidPhone = function (phone) {
  var trimmed = String(phone || '').trim();
  if (trimmed === '') return false;
  var digits = '';
  for (var i = 0; i < trimmed.length; i++) {
    var ch = trimmed.charAt(i);
    if (ch >= '0' && ch <= '9') {
      digits += ch;
    } else if (ch !== ' ' && ch !== '-' && ch !== '+') {
      return false;
    }
  }
  return digits.length >= 10 && digits.length <= 15;
};

window.getOrderStatusClass = function (status) {
  if (status === 'Belum Bayar' || status === 'Belum Dibayar') return 'text-[#F87171]';
  if (status === 'Selesai' || status === 'Lunas & Selesai') return 'text-[#4ADE80]';
  return 'text-[#F5B041]';
};

window.validateImageFile = function (file, label, maxBytes) {
  if (!file) return false;
  var name = String(file.name || '').toLowerCase();
  var limit = maxBytes || (2 * 1024 * 1024);
  var itemLabel = label || 'file gambar';
  var dotIdx = name.lastIndexOf('.');
  var ext = dotIdx !== -1 ? name.substring(dotIdx + 1) : '';
  if (ext !== 'jpg' && ext !== 'jpeg' && ext !== 'png' && ext !== 'webp') {
    showToast('Format ' + itemLabel + ' harus JPG, JPEG, PNG, atau WEBP.', 'error');
    return false;
  }
  if (file.size <= 0 || file.size > limit) {
    var maxMb = Math.round(limit / (1024 * 1024));
    showToast('Ukuran ' + itemLabel + ' maksimal ' + maxMb + 'MB.', 'error');
    return false;
  }
  return true;
};

window.handleApiError = function (xhr, loginRedirectUrl, fallbackMessage) {
  if (xhr && xhr.status === 401) {
    window.location.href = loginRedirectUrl || 'login.php';
    return true;
  }
  var msg = (xhr && xhr.responseJSON && xhr.responseJSON.message) || fallbackMessage || 'Terjadi kesalahan pada server.';
  showToast(msg, 'error');
  return false;
};

$(function () {
  // Fallback untuk gambar yang gagal dimuat
  $(document).on('error', 'img.safe-img', function () {
    var $img = $(this);
    if ($img.data('fallbackApplied')) return;
    $img.data('fallbackApplied', true);

    var safeCls = escapeHtml($img.attr('class') || '');
    if (window.DB_THEME === 'owner') {
      $img.replaceWith(
        '<div class="' + safeCls + ' bg-[#160807] flex items-center justify-center text-[#94949E] border border-[#FFFFFF]/10">' +
          iconSvg('restaurant', 'text-[18px]') +
        '</div>'
      );
    } else {
      $img.replaceWith(
        '<div class="' + safeCls + ' bg-gradient-to-br from-[#284734] via-[#1B3123] to-[#14251A] flex flex-col items-center justify-center p-4 text-center border border-[#365C45]/50">' +
          iconSvg('restaurant', 'text-[#F5B041] text-[28px] mb-1') +
          '<span class="text-[11px] font-medium text-[#D5E0D8] leading-tight">' + escapeHtml($img.attr('alt') || 'Dapur Bahagia') + '</span>' +
        '</div>'
      );
    }
  });

  // Toggle navigasi mobile
  $('#btn-mobile-nav-toggle').on('click', function () {
    var $panel = $('#mobile-nav-panel');
    var isOpen = !$panel.hasClass('hidden');
    if (isOpen) {
      $panel.addClass('hidden').removeClass('flex');
      $(this).attr('aria-expanded', 'false');
      setIconSvg($('#mobile-nav-icon'), 'menu');
    } else {
      $panel.removeClass('hidden').addClass('flex');
      $(this).attr('aria-expanded', 'true');
      setIconSvg($('#mobile-nav-icon'), 'close');
    }
  });

  // Modal logout customer & owner
  $('#btn-open-user-logout').on('click', function () {
    openModalById('user-logout-modal');
  });
  $('#btn-open-owner-logout').on('click', function () {
    openModalById('owner-logout-modal');
  });

  $(document).on('click', '[data-close-modal]', function () {
    closeModalById($(this).data('close-modal'));
  });

  $(document).on('click', '.modal-backdrop-close, #user-logout-modal, #owner-logout-modal', function (e) {
    if (e.target === this) {
      $(this).removeClass('flex').addClass('hidden');
    }
  });
});
