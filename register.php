<?php
require_once __DIR__ . '/config/akses.php';
require_once __DIR__ . '/class/User.php';

if (is_logged_in()) {
    header('Location: ' . (is_owner() ? 'owner_orders.php' : 'landing.php'));
    exit;
}

$alertMessage  = '';
$infoMessage   = (string) ($_SESSION['register_info'] ?? '');
$regIdentifier = trim((string) ($_SESSION['register_identifier'] ?? ''));
unset($_SESSION['register_info'], $_SESSION['register_identifier']);

$nama     = '';
$username = '';
$email    = '';

if ($regIdentifier !== '') {
    if (strpos($regIdentifier, '@') !== false) {
        $email = $regIdentifier;
    } else {
        $username = $regIdentifier;
    }
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $nama     = trim((string) ($_POST['nama'] ?? ''));
    $username = trim((string) ($_POST['username'] ?? ''));
    $email    = trim((string) ($_POST['email'] ?? ''));

    $userModel = new User();
    $res       = $userModel->register($_POST);

    if ($res['success'] && !empty($res['user'])) {
        $newUser = $res['user'];
        $_SESSION['user_id']  = (int) $newUser['id'];
        $_SESSION['username'] = (string) $newUser['username'];
        $_SESSION['nama']     = (string) $newUser['nama'];
        $_SESSION['email']    = (string) $newUser['email'];
        $_SESSION['role']     = (string) $newUser['role'];

        header('Location: landing.php?registered=1');
        exit;
    }

    $alertMessage = (string) ($res['message'] ?? 'Registrasi gagal.');
}

$pageTitle = 'Register — Dapur Bahagia';
?>
<!doctype html>
<html lang="id">
<head>
  <?php require __DIR__ . '/includes/styles.php'; ?>
</head>
<body class="sandstone-auth-bg text-[#FFFFFF] font-normal min-h-screen relative overflow-x-hidden flex items-center justify-center px-4 sm:px-6 pt-20 pb-10 sm:py-12">
  <a
    href="landing.php"
    class="fixed top-4 left-4 sm:top-6 sm:left-6 2xl:top-9 2xl:left-12 z-20 inline-flex items-center gap-2 px-4 sm:px-5 py-2 sm:py-2.5 rounded-full bg-[#14261B] border border-[#2C4A37] text-[#D5E0D8] hover:text-[#FFFFFF] hover:border-[#4E6E52] transition-colors duration-100 font-semibold text-[12px] leading-[16px]"
  >
    <?= icon_svg('arrow_back', 'text-[16px]') ?>
    <span>Beranda</span>
  </a>

  <main class="relative z-10 w-full max-w-[500px] 2xl:max-w-[620px]">
    <div class="w-full rounded-2xl bg-[#1B3123] border border-[#365C45] p-6 sm:p-10 2xl:p-14 flex flex-col gap-5 sm:gap-6 2xl:gap-7">
      <div class="flex flex-col gap-2.5">
        <h1 class="font-semibold text-[28px] sm:text-[34px] 2xl:text-[42px] leading-tight tracking-[-0.01em] text-[#FCF9F2]">
          Register
        </h1>
        <p class="font-normal text-[14px] leading-[20px] 2xl:text-[17px] text-[#D5E0D8]">
          Buat akun Dapur Bahagia baru untuk mulai memesan
        </p>
      </div>

      <?php if ($infoMessage !== ''): ?>
        <div class="rounded-2xl border border-[#F5B041]/50 bg-[#F5B041]/15 p-4 flex items-start gap-2.5" role="status">
          <?= icon_svg('info', 'text-[18px] text-[#F5B041] mt-0.5') ?>
          <p class="font-normal text-[12px] leading-[16px] 2xl:text-[14px] text-[#FFFFFF]">
            <?= e($infoMessage) ?>
          </p>
        </div>
      <?php endif; ?>

      <div id="register-alert-box" class="rounded-2xl border border-[#C62828] bg-[#C62828]/20 p-4 <?= $alertMessage !== '' ? 'block' : 'hidden' ?>" role="alert">
        <p id="register-alert-text" class="font-normal text-[12px] leading-[16px] 2xl:text-[14px] text-[#FFFFFF]">
          <?= e($alertMessage) ?>
        </p>
      </div>

      <form id="register-form" action="register.php" method="POST" class="flex flex-col gap-5" novalidate>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 2xl:gap-5">
          <label class="flex flex-col gap-2">
            <span class="font-normal text-[12px] leading-[16px] 2xl:text-[15px] text-[#D5E0D8] pl-1">
              Nama Lengkap
            </span>
            <div class="relative flex items-center">
              <?= icon_svg('person', 'absolute left-4 text-[#A9BEB0] text-[22px]') ?>
              <input
                type="text"
                name="nama"
                id="reg-nama"
                value="<?= e($nama) ?>"
                placeholder="Contoh: Raka Pratama"
                required
                class="w-full rounded-full bg-[#14251A]/90 border border-[#2C4A37] pl-12 pr-4 py-3.5 2xl:py-4 text-[14px] leading-[20px] 2xl:text-[16px] text-[#FFFFFF] placeholder:text-[#7E9686] focus:border-[#D95221] focus:ring-1 focus:ring-[#D95221] outline-none transition-colors"
              />
            </div>
          </label>

          <label class="flex flex-col gap-2">
            <span class="font-normal text-[12px] leading-[16px] 2xl:text-[15px] text-[#D5E0D8] pl-1">
              Username
            </span>
            <div class="relative flex items-center">
              <?= icon_svg('alternate_email', 'absolute left-4 text-[#A9BEB0] text-[22px]') ?>
              <input
                type="text"
                name="username"
                id="reg-username"
                value="<?= e($username) ?>"
                placeholder="rakapratama"
                required
                class="w-full rounded-full bg-[#14251A]/90 border border-[#2C4A37] pl-12 pr-4 py-3.5 2xl:py-4 text-[14px] leading-[20px] 2xl:text-[16px] text-[#FFFFFF] placeholder:text-[#7E9686] focus:border-[#D95221] focus:ring-1 focus:ring-[#D95221] outline-none transition-colors"
              />
            </div>
          </label>
        </div>

        <label class="flex flex-col gap-2">
          <span class="font-normal text-[12px] leading-[16px] 2xl:text-[15px] text-[#D5E0D8] pl-1">
            Email
          </span>
          <div class="relative flex items-center">
            <?= icon_svg('mail', 'absolute left-4 text-[#A9BEB0] text-[22px]') ?>
            <input
              type="email"
              name="email"
              id="reg-email"
              value="<?= e($email) ?>"
              placeholder="nama@email.com"
              inputmode="email"
              required
              class="w-full rounded-full bg-[#14251A]/90 border border-[#2C4A37] pl-12 pr-5 py-3.5 2xl:py-4 text-[14px] leading-[20px] 2xl:text-[16px] text-[#FFFFFF] placeholder:text-[#7E9686] focus:border-[#D95221] focus:ring-1 focus:ring-[#D95221] outline-none transition-colors"
            />
          </div>
        </label>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 2xl:gap-5">
          <label class="flex flex-col gap-2">
            <span class="font-normal text-[12px] leading-[16px] 2xl:text-[15px] text-[#D5E0D8] pl-1">
              Password
            </span>
            <div class="relative flex items-center">
              <?= icon_svg('key', 'absolute left-4 text-[#A9BEB0] text-[22px]') ?>
              <input
                type="password"
                name="password"
                id="reg-password"
                placeholder="Min. 8 karakter"
                required
                class="w-full rounded-full bg-[#14251A]/90 border border-[#2C4A37] pl-12 pr-11 py-3.5 2xl:py-4 text-[14px] leading-[20px] 2xl:text-[16px] text-[#FFFFFF] placeholder:text-[#7E9686] focus:border-[#D95221] focus:ring-1 focus:ring-[#D95221] outline-none transition-colors"
              />
              <button
                type="button"
                id="btn-toggle-reg-pw"
                aria-label="Tampilkan password"
                class="absolute right-4 text-[#A9BEB0] hover:text-[#FFFFFF] transition-colors cursor-pointer"
              >
                <?= icon_svg('visibility_off', 'text-[20px]') ?>
              </button>
            </div>
          </label>

          <label class="flex flex-col gap-2">
            <span class="font-normal text-[12px] leading-[16px] 2xl:text-[15px] text-[#D5E0D8] pl-1">
              Konfirmasi
            </span>
            <div class="relative flex items-center">
              <?= icon_svg('key', 'absolute left-4 text-[#A9BEB0] text-[22px]') ?>
              <input
                type="password"
                name="confirm_password"
                id="reg-confirm-password"
                placeholder="Ulangi password"
                required
                class="w-full rounded-full bg-[#14251A]/90 border border-[#2C4A37] pl-12 pr-4 py-3.5 2xl:py-4 text-[14px] leading-[20px] 2xl:text-[16px] text-[#FFFFFF] placeholder:text-[#7E9686] focus:border-[#D95221] focus:ring-1 focus:ring-[#D95221] outline-none transition-colors"
              />
            </div>
          </label>
        </div>

        <button
          type="submit"
          class="w-full inline-flex items-center justify-center gap-2 px-6 py-4 rounded-full bg-[#D95221] text-[#FFFFFF] hover:bg-[#C0461A] transition-colors duration-100 mt-2 cursor-pointer"
        >
          <span class="font-semibold text-[14px] leading-[20px] 2xl:text-[17px]">Register</span>
        </button>
      </form>

      <div class="text-center pt-1">
        <p class="font-normal text-[12px] leading-[16px] 2xl:text-[15px] text-[#D5E0D8]">
          Sudah punya akun?
          <a href="login.php" class="font-semibold text-[12px] leading-[16px] 2xl:text-[15px] text-[#F5B041] hover:underline ml-1">
            Masuk di sini
          </a>
        </p>
      </div>
    </div>
  </main>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="assets/app.js"></script>
  <script>
    $(function () {
      function showRegisterError(msg) {
        $('#register-alert-text').text(msg);
        $('#register-alert-box').removeClass('hidden').addClass('block');
      }

      function hideRegisterError() {
        $('#register-alert-box').removeClass('block').addClass('hidden');
      }

      $('#register-form').on('submit', function (e) {
        var nama     = $('#reg-nama').val().trim();
        var username = $('#reg-username').val().trim();
        var email    = $('#reg-email').val().trim();
        var password = $('#reg-password').val();
        var confirm  = $('#reg-confirm-password').val();

        if (nama === '' || username === '' || email === '' || password.trim() === '' || confirm.trim() === '') {
          e.preventDefault();
          showRegisterError('Data tidak lengkap. Harap isi seluruh kolom wajib.');
          return false;
        }

        var atPos  = email.indexOf('@');
        var dotPos = email.lastIndexOf('.');
        var hasSpace = email.indexOf(' ') !== -1;
        if (hasSpace || atPos < 1 || dotPos <= atPos + 1 || dotPos >= email.length - 1) {
          e.preventDefault();
          showRegisterError('Format email tidak valid.');
          $('#reg-email').trigger('focus');
          return false;
        }

        if (password.length < 8) {
          e.preventDefault();
          showRegisterError('Data tidak lengkap: Password minimal 8 karakter.');
          $('#reg-password').trigger('focus');
          return false;
        }

        if (password !== confirm) {
          e.preventDefault();
          showRegisterError('Konfirmasi password tidak cocok.');
          $('#reg-confirm-password').trigger('focus');
          return false;
        }

        hideRegisterError();
      });

      $('#btn-toggle-reg-pw').on('click', function () {
        var $pw = $('#reg-password');
        var $cf = $('#reg-confirm-password');
        var isHidden = $pw.attr('type') === 'password';
        $pw.attr('type', isHidden ? 'text' : 'password');
        $cf.attr('type', isHidden ? 'text' : 'password');
        setIconSvg($(this).find('.material-symbols-outlined'), isHidden ? 'visibility' : 'visibility_off');
      });
    });
  </script>
</body>
</html>
