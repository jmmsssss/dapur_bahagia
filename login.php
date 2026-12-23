<?php
require_once __DIR__ . '/config/akses.php';

if (is_logged_in()) {
    header('Location: ' . (is_owner() ? 'owner_orders.php' : 'index.php'));
    exit;
}

//cek role (owner/customer). kalo blm dibuat, maka '' === 'owner' false, maka tersimpan 'customer'
$selectedRole  = ($_SESSION['login_role'] ?? '') === 'owner' ? 'owner' : 'customer';
$alertMessage  = (string) ($_SESSION['login_error'] ?? '');
$prefillEmail  = (string) ($_SESSION['login_email'] ?? '');

unset($_SESSION['login_error'], $_SESSION['login_role'], $_SESSION['login_email']); //bersihkan variabel2 session

$pageTitle = 'Login — Dapur Bahagia';
?>
<!doctype html>
<html lang="id">
<head>
  <?php require __DIR__ . '/includes/styles.php'; ?>
</head>
<body class="sandstone-auth-bg text-white font-normal min-h-screen relative overflow-x-hidden flex items-center justify-center px-4 sm:px-6 pt-20 pb-10 sm:py-12">

  <!-- Minimal Back Link -->
  <a
    href="index.php"
    class="fixed top-4 left-4 sm:top-6 sm:left-6 z-20 inline-flex items-center gap-2 px-4 sm:px-5 py-2 sm:py-2.5 rounded-full bg-nori-dark border border-nori-border text-nori-muted hover:text-white hover:border-[#4E6E52] transition-colors font-semibold text-xs"
  >
    <?= icon_svg('arrow_back', 'text-base') ?>
    <span>Beranda</span>
  </a>

  <main class="relative z-10 w-full max-w-[460px]">
    <div class="w-full rounded-2xl bg-nori-surface border border-nori-border p-6 sm:p-10 flex flex-col gap-5 sm:gap-6">
      <!-- Header + Unified Role Switcher -->
      <div class="flex flex-col gap-2.5">
        <div class="flex flex-wrap items-center justify-between gap-3">
          <h1 class="font-semibold text-2xl sm:text-3xl text-[#FCF9F2]">
            Login
          </h1>
          <div class="inline-flex items-center gap-1 p-1 rounded-full bg-nori-dark border border-nori-border" role="tablist" aria-label="Pilih tipe akun">
            <button
              type="button"
              role="tab"
              data-role="customer"
              aria-selected="<?= $selectedRole === 'customer' ? 'true' : 'false' ?>"
              class="role-tab cursor-pointer px-3.5 py-2 rounded-full border font-semibold text-sm leading-none transition-colors whitespace-nowrap <?= $selectedRole === 'customer'
                  ? 'border-white bg-white/15 text-white'
                  : 'border-transparent text-zinc-200 hover:text-white hover:border-white/40' ?>"
            >
              Pelanggan
            </button>
            <button
              type="button"
              role="tab"
              data-role="owner"
              aria-selected="<?= $selectedRole === 'owner' ? 'true' : 'false' ?>"
              class="role-tab cursor-pointer px-3.5 py-2 rounded-full border font-semibold text-sm leading-none transition-colors whitespace-nowrap <?= $selectedRole === 'owner'
                  ? 'border-white bg-white/15 text-white'
                  : 'border-transparent text-zinc-200 hover:text-white hover:border-white/40' ?>"
            >
              Owner
            </button>
          </div>
        </div>
        <p id="login-subtitle" class="font-normal text-sm text-nori-muted">
          <?= $selectedRole === 'customer' ? 'Masuk ke akun Dapur Bahagia Anda terlebih dahulu' : 'Masuk ke panel Owner Dapur Bahagia' ?>
        </p>
      </div>

      <!-- Alert Container -->
      <div id="login-alert-box" class="rounded-2xl border border-[#C62828] bg-[#C62828]/20 p-4 flex-col gap-1 <?= $alertMessage !== '' ? 'flex' : 'hidden' ?>" role="alert">
        <p id="login-alert-text" class="font-normal text-xs text-white">
          <?= e($alertMessage) ?>
        </p>
      </div>

      <form id="login-form" action="login_action.php" method="POST" class="flex flex-col gap-5" novalidate>
        <input type="hidden" name="role" id="login-role-input" value="<?= e($selectedRole) ?>" />
        <label class="flex flex-col gap-2">
          <span id="login-id-label" class="font-normal text-xs text-nori-muted pl-1">
            <?= $selectedRole === 'customer' ? 'Email atau Username' : 'Email atau Username Owner' ?>
          </span>
          <div class="relative flex items-center">
            <?= icon_svg($selectedRole === 'customer' ? 'person' : 'badge', 'absolute left-4 text-[#A9BEB0] text-xl', 'login-id-icon') ?>
            <input
              type="text"
              name="identifier"
              id="login-identifier"
              value="<?= e($prefillEmail) ?>"
              placeholder="email@contoh.com atau username"
              required
              class="w-full rounded-full bg-nori-dark/90 border border-nori-border pl-12 pr-5 py-3.5 text-sm text-white placeholder:text-[#7E9686] focus:border-terracotta focus:ring-1 focus:ring-terracotta outline-none transition-colors"
            />
          </div>
        </label>

        <label class="flex flex-col gap-2">
          <span class="font-normal text-xs text-nori-muted pl-1">
            Password
          </span>
          <div class="relative flex items-center">
            <?= icon_svg('key', 'absolute left-4 text-[#A9BEB0] text-xl') ?>
            <input
              type="password"
              name="password"
              id="login-password"
              placeholder="••••••••"
              autocomplete="current-password"
              required
              class="w-full rounded-full bg-nori-dark/90 border border-nori-border pl-12 pr-12 py-3.5 text-sm text-white placeholder:text-[#7E9686] focus:border-terracotta focus:ring-1 focus:ring-terracotta outline-none transition-colors"
            />
            <button
              type="button"
              id="btn-toggle-pw"
              aria-label="Tampilkan password"
              class="absolute right-4 text-[#A9BEB0] hover:text-white transition-colors cursor-pointer"
            >
              <?= icon_svg('visibility_off', 'text-xl') ?>
            </button>
          </div>
        </label>

        <button
          type="submit"
          id="btn-login-submit"
          class="w-full inline-flex items-center justify-center gap-2 px-6 py-4 rounded-full bg-terracotta text-white hover:bg-terracotta-hover transition-colors mt-2 cursor-pointer"
        >
          <span id="login-submit-label" class="font-semibold text-sm">
            <?= $selectedRole === 'customer' ? 'Login' : 'Login Owner' ?>
          </span>
        </button>
      </form>

      <div id="register-cta-wrap" class="text-center pt-1 <?= $selectedRole === 'owner' ? 'hidden' : '' ?>">
        <p class="font-normal text-xs text-nori-muted">
          Belum punya akun?
          <a href="register.php" class="font-semibold text-xs text-amber-accent hover:underline ml-1">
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

      $('.role-tab').on('click', function () { //cari button dengan class role-tab, this merujuk pada tombol yg barusan diklik (role-tab)
        var nextRole = $(this).data('role'); //ambil role dari data-role="lalala"
        hideLoginError();
        $('#login-role-input').val(nextRole); //mengubah value pada input ber-id #login-role-input menjadi nextRole

        $('.role-tab').each(function () { //cek semua tombol berclass role-tab satu per satu (looping), disini this itu kyk 'i'
          var isSelected = $(this).data('role') === nextRole; //periksa apakah role sesuai dengan nextRole
          $(this).attr('aria-selected', isSelected ? 'true' : 'false'); //cocokkan aria-selected (penanda tekan role di front-end)
          if (isSelected) {
            $(this)
              .removeClass('border-transparent text-zinc-200')
              .addClass('border-white bg-white/15 text-white');
          } else {
            $(this)
              .removeClass('border-white bg-white/15 text-white')
              .addClass('border-transparent text-zinc-200');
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
          $('#register-cta-wrap').removeClass('hidden'); //sembunyikan tulisan "Belum punya akun? Daftar di sini"
        }
      });

      $('#login-form').on('submit', function (e) {
        var identifier = $('#login-identifier').val().trim();
        var password   = $('#login-password').val();

        if (identifier === '' || password.trim() === '') {
          e.preventDefault();
          showLoginError('Email/Username dan Password tidak boleh kosong.');
          if (identifier === '') {
            $('#login-identifier').trigger('focus'); // .trigger('focus') kayak efek klik input button, tapi dari jquery (supaya diisi)
          } else {
            $('#login-password').trigger('focus');
          }
          return false;
        }

        if (identifier.indexOf('@') !== -1) { //kalo identifiernya berupa email, verifikasi format email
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

      $('#btn-toggle-pw').on('click', function () { //toggle show/hide password
        var $pw = $('#login-password');
        var isHidden = $pw.attr('type') === 'password';
        $pw.attr('type', isHidden ? 'text' : 'password');
        setIconSvg($(this).find('.material-symbols-outlined'), isHidden ? 'visibility' : 'visibility_off');
      });
    });
  </script>
</body>
</html>
