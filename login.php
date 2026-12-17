<?php
require_once __DIR__ . '/config/akses.php';

if (is_logged_in()) {
    header('Location: ' . (is_owner() ? 'owner_orders.php' : 'landing.php'));
    exit;
}

$selectedRole  = ($_SESSION['login_role'] ?? ($_GET['role'] ?? 'customer')) === 'owner' ? 'owner' : 'customer';
$alertMessage  = (string) ($_SESSION['login_error'] ?? '');
$prefillEmail  = (string) ($_SESSION['login_email'] ?? '');
$redirectParam = sanitize_local_redirect((string) ($_GET['redirect'] ?? ''), '');

unset($_SESSION['login_error'], $_SESSION['login_role'], $_SESSION['login_email']);

$pageTitle = 'Login — Dapur Bahagia';
?>
<!doctype html>
<html lang="id">
<head>
  <?php require __DIR__ . '/includes/styles.php'; ?>
</head>
<body class="sandstone-auth-bg text-[#FFFFFF] font-normal min-h-screen relative overflow-x-hidden flex items-center justify-center px-4 sm:px-6 pt-20 pb-10 sm:py-12">

  <!-- Minimal Back Link -->
  <a
    href="landing.php"
    class="fixed top-4 left-4 sm:top-6 sm:left-6 2xl:top-9 2xl:left-12 z-20 inline-flex items-center gap-2 px-4 sm:px-5 py-2 sm:py-2.5 rounded-full bg-[#14261B] border border-[#2C4A37] text-[#D5E0D8] hover:text-[#FFFFFF] hover:border-[#4E6E52] transition-colors duration-100 font-semibold text-[12px] leading-[16px]"
  >
    <?= icon_svg('arrow_back', 'text-[16px]') ?>
    <span>Beranda</span>
  </a>

  <main class="relative z-10 w-full max-w-[460px] 2xl:max-w-[560px]">
    <div class="w-full rounded-2xl bg-[#1B3123] border border-[#365C45] p-6 sm:p-10 2xl:p-14 flex flex-col gap-5 sm:gap-6 2xl:gap-7">
      <!-- Header + Unified Role Switcher -->
      <div class="flex flex-col gap-2.5">
        <div class="flex flex-wrap items-center justify-between gap-3">
          <h1 class="font-semibold text-[28px] sm:text-[34px] 2xl:text-[42px] leading-tight tracking-[-0.01em] text-[#FCF9F2]">
            Login
          </h1>
          <div class="inline-flex items-center gap-1 p-1 rounded-full bg-[#14251A] border border-[#2C4A37]" role="tablist" aria-label="Pilih tipe akun">
            <button
              type="button"
              role="tab"
              data-role="customer"
              aria-selected="<?= $selectedRole === 'customer' ? 'true' : 'false' ?>"
              class="role-tab cursor-pointer px-3.5 py-2 rounded-full border font-semibold text-[13px] leading-none transition-colors duration-100 whitespace-nowrap <?= $selectedRole === 'customer'
                  ? 'border-[#FFFFFF] bg-[#FFFFFF]/15 text-[#FFFFFF]'
                  : 'border-transparent text-[#D4D4D8] hover:text-[#FFFFFF] hover:border-[#FFFFFF]/40' ?>"
            >
              Pelanggan
            </button>
            <button
              type="button"
              role="tab"
              data-role="owner"
              aria-selected="<?= $selectedRole === 'owner' ? 'true' : 'false' ?>"
              class="role-tab cursor-pointer px-3.5 py-2 rounded-full border font-semibold text-[13px] leading-none transition-colors duration-100 whitespace-nowrap <?= $selectedRole === 'owner'
                  ? 'border-[#FFFFFF] bg-[#FFFFFF]/15 text-[#FFFFFF]'
                  : 'border-transparent text-[#D4D4D8] hover:text-[#FFFFFF] hover:border-[#FFFFFF]/40' ?>"
            >
              Owner
            </button>
          </div>
        </div>
        <p id="login-subtitle" class="font-normal text-[14px] leading-[20px] 2xl:text-[17px] text-[#D5E0D8]">
          <?= $selectedRole === 'customer' ? 'Masuk ke akun Dapur Bahagia Anda terlebih dahulu' : 'Masuk ke panel Owner Dapur Bahagia' ?>
        </p>
      </div>

      <!-- Alert Container -->
      <div id="login-alert-box" class="rounded-2xl border border-[#C62828] bg-[#C62828]/20 p-4 flex-col gap-1 <?= $alertMessage !== '' ? 'flex' : 'hidden' ?>" role="alert">
        <p id="login-alert-text" class="font-normal text-[12px] leading-[16px] 2xl:text-[14px] text-[#FFFFFF]">
          <?= e($alertMessage) ?>
        </p>
      </div>

      <form id="login-form" action="login_action.php" method="POST" class="flex flex-col gap-5" novalidate>
        <input type="hidden" name="role" id="login-role-input" value="<?= e($selectedRole) ?>" />
        <input type="hidden" name="redirect" value="<?= e($redirectParam) ?>" />

        <label class="flex flex-col gap-2">
          <span id="login-id-label" class="font-normal text-[12px] leading-[16px] 2xl:text-[15px] text-[#D5E0D8] pl-1">
            <?= $selectedRole === 'customer' ? 'Email atau Username' : 'Email atau Username Owner' ?>
          </span>
          <div class="relative flex items-center">
            <?= icon_svg($selectedRole === 'customer' ? 'person' : 'badge', 'absolute left-4 text-[#A9BEB0] text-[22px]', 'login-id-icon') ?>
            <input
              type="text"
              name="identifier"
              id="login-identifier"
              value="<?= e($prefillEmail) ?>"
              placeholder="email@contoh.com atau username"
              required
              class="w-full rounded-full bg-[#14251A]/90 border border-[#2C4A37] pl-12 pr-5 py-3.5 2xl:py-4 text-[14px] leading-[20px] 2xl:text-[16px] text-[#FFFFFF] placeholder:text-[#7E9686] focus:border-[#D95221] focus:ring-1 focus:ring-[#D95221] outline-none transition-colors"
            />
          </div>
        </label>

        <label class="flex flex-col gap-2">
          <span class="font-normal text-[12px] leading-[16px] 2xl:text-[15px] text-[#D5E0D8] pl-1">
            Password
          </span>
          <div class="relative flex items-center">
            <?= icon_svg('key', 'absolute left-4 text-[#A9BEB0] text-[22px]') ?>
            <input
              type="password"
              name="password"
              id="login-password"
              placeholder="••••••••"
              autocomplete="current-password"
              required
              class="w-full rounded-full bg-[#14251A]/90 border border-[#2C4A37] pl-12 pr-12 py-3.5 2xl:py-4 text-[14px] leading-[20px] 2xl:text-[16px] text-[#FFFFFF] placeholder:text-[#7E9686] focus:border-[#D95221] focus:ring-1 focus:ring-[#D95221] outline-none transition-colors"
            />
            <button
              type="button"
              id="btn-toggle-pw"
              aria-label="Tampilkan password"
              class="absolute right-4 text-[#A9BEB0] hover:text-[#FFFFFF] transition-colors cursor-pointer"
            >
              <?= icon_svg('visibility_off', 'text-[22px]') ?>
            </button>
          </div>
        </label>

        <button
          type="submit"
          id="btn-login-submit"
          class="w-full inline-flex items-center justify-center gap-2 px-6 py-4 rounded-full bg-[#D95221] text-[#FFFFFF] hover:bg-[#C0461A] transition-colors duration-100 mt-2 cursor-pointer"
        >
          <span id="login-submit-label" class="font-semibold text-[14px] leading-[20px] 2xl:text-[17px]">
            <?= $selectedRole === 'customer' ? 'Login' : 'Login Owner' ?>
          </span>
        </button>
      </form>

      <div id="register-cta-wrap" class="text-center pt-1 <?= $selectedRole === 'owner' ? 'hidden' : '' ?>">
        <p class="font-normal text-[12px] leading-[16px] 2xl:text-[15px] text-[#D5E0D8]">
          Belum punya akun?
          <a href="register.php" class="font-semibold text-[12px] leading-[16px] 2xl:text-[15px] text-[#F5B041] hover:underline ml-1">
            Daftar di sini
          </a>
        </p>
      </div>
    </div>
  </main>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="assets/app.js"></script>
  <script>
    $(function () {
      function showLoginError(msg) {
        $('#login-alert-text').text(msg);
        $('#login-alert-box').removeClass('hidden').addClass('flex');
      }

      function hideLoginError() {
        $('#login-alert-box').removeClass('flex').addClass('hidden');
      }

      $('.role-tab').on('click', function () {
        var nextRole = $(this).data('role');
        hideLoginError();
        $('#login-role-input').val(nextRole);

        $('.role-tab').each(function () {
          var isSelected = $(this).data('role') === nextRole;
          $(this).attr('aria-selected', isSelected ? 'true' : 'false');
          if (isSelected) {
            $(this)
              .removeClass('border-transparent text-[#D4D4D8]')
              .addClass('border-[#FFFFFF] bg-[#FFFFFF]/15 text-[#FFFFFF]');
          } else {
            $(this)
              .removeClass('border-[#FFFFFF] bg-[#FFFFFF]/15 text-[#FFFFFF]')
              .addClass('border-transparent text-[#D4D4D8]');
          }
        });

        if (nextRole === 'owner') {
          $('#login-subtitle').text('Masuk ke panel Owner Dapur Bahagia');
          $('#login-id-label').text('Email atau Username Owner');
          setIconSvg($('#login-id-icon'), 'badge');
          $('#login-submit-label').text('Login Owner');
          $('#register-cta-wrap').addClass('hidden');
        } else {
          $('#login-subtitle').text('Masuk ke akun Dapur Bahagia Anda terlebih dahulu');
          $('#login-id-label').text('Email atau Username');
          setIconSvg($('#login-id-icon'), 'person');
          $('#login-submit-label').text('Login');
          $('#register-cta-wrap').removeClass('hidden');
        }
      });

      $('#login-form').on('submit', function (e) {
        var identifier = $('#login-identifier').val().trim();
        var password   = $('#login-password').val();

        if (identifier === '' || password.trim() === '') {
          e.preventDefault();
          showLoginError('Email/Username dan Password tidak boleh kosong.');
          if (identifier === '') {
            $('#login-identifier').trigger('focus');
          } else {
            $('#login-password').trigger('focus');
          }
          return false;
        }

        if (identifier.indexOf('@') !== -1) {
          var atPos  = identifier.indexOf('@');
          var dotPos = identifier.lastIndexOf('.');
          var hasSpace = identifier.indexOf(' ') !== -1;
          if (hasSpace || atPos < 1 || dotPos <= atPos + 1 || dotPos >= identifier.length - 1) {
            e.preventDefault();
            showLoginError('Format email tidak valid.');
            $('#login-identifier').trigger('focus');
            return false;
          }
        }

        hideLoginError();
      });

      $('#btn-toggle-pw').on('click', function () {
        var $pw = $('#login-password');
        var isHidden = $pw.attr('type') === 'password';
        $pw.attr('type', isHidden ? 'text' : 'password');
        setIconSvg($(this).find('.material-symbols-outlined'), isHidden ? 'visibility' : 'visibility_off');
      });
    });
  </script>
</body>
</html>
