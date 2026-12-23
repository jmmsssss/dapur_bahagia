<?php
require_once __DIR__ . '/config/akses.php';
require_once __DIR__ . '/class/User.php';

if (is_logged_in()) {
    header('Location: ' . (is_owner() ? 'owner_orders.php' : 'index.php'));
    exit;
}

$alertMessage  = '';
$infoMessage   = (string) ($_SESSION['register_info'] ?? ''); //pesan notifikasi dari login_action ke register
$regIdentifier = trim((string) ($_SESSION['register_identifier'] ?? '')); //menyimpan riwayat email/username yang sebelumnya diketik di login page, supaya autofill di register page

unset($_SESSION['register_info'], $_SESSION['register_identifier']); //mengosongkan pesan dan riwayat pada session

$nama     = '';
$username = '';
$email    = '';

//cek apakah input username atau email
if ($regIdentifier !== '') {
    if (strpos($regIdentifier, '@') !== false) {
        $email = $regIdentifier;
    } else {
        $username = $regIdentifier;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') { // $_SERVER: permintaan HTTP saat ini (cek apakah html panggil POST atau tidak)
    $nama     = trim((string) ($_POST['nama'] ?? '')); // $_POST: ambil data dari input form html <form method="POST">
    $username = trim((string) ($_POST['username'] ?? ''));
    $email    = trim((string) ($_POST['email'] ?? ''));

    $userModel = new User();
    $res       = $userModel->register($_POST);

    if ($res['success'] && !empty($res['user'])) { // simpan data login ke server lewat session
        $newUser = $res['user'];
        $_SESSION['user_id']  = (int) $newUser['id'];
        $_SESSION['username'] = (string) $newUser['username'];
        $_SESSION['nama']     = (string) $newUser['nama'];
        $_SESSION['email']    = (string) $newUser['email'];
        $_SESSION['role']     = (string) $newUser['role'];

        header('Location: index.php');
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
<body class="sandstone-auth-bg text-white font-normal min-h-screen relative overflow-x-hidden flex items-center justify-center px-4 sm:px-6 pt-20 pb-10 sm:py-12">
  <a
    href="index.php"
    class="fixed top-4 left-4 sm:top-6 sm:left-6 z-20 inline-flex items-center gap-2 px-4 sm:px-5 py-2 sm:py-2.5 rounded-full bg-nori-dark border border-nori-border text-nori-muted hover:text-white hover:border-[#4E6E52] transition-colors font-semibold text-xs"
  >
    <?= icon_svg('arrow_back', 'text-base') ?>
    <span>Beranda</span>
  </a>

  <main class="relative z-10 w-full max-w-[500px]">
    <div class="w-full rounded-2xl bg-nori-surface border border-nori-border p-6 sm:p-10 flex flex-col gap-5 sm:gap-6">
      <div class="flex flex-col gap-2.5">
        <h1 class="font-semibold text-2xl sm:text-3xl text-[#FCF9F2]">
          Register
        </h1>
        <p class="font-normal text-sm text-nori-muted">
          Buat akun Dapur Bahagia baru untuk mulai memesan
        </p>
      </div>

      <?php if ($infoMessage !== ''): ?>
        <div class="rounded-2xl border border-amber-accent/50 bg-amber-accent/15 p-4 flex items-start gap-2.5" role="status">
          <?= icon_svg('info', 'text-lg text-amber-accent mt-0.5') ?>
          <p class="font-normal text-xs text-white">
            <?= e($infoMessage) ?>
          </p>
        </div>
      <?php endif; ?>

      <div id="register-alert-box" class="rounded-2xl border border-[#C62828] bg-[#C62828]/20 p-4 <?= $alertMessage !== '' ? 'block' : 'hidden' ?>" role="alert">
        <p id="register-alert-text" class="font-normal text-xs text-white">
          <?= e($alertMessage) ?>
        </p>
      </div>

      <form id="register-form" action="register.php" method="POST" class="flex flex-col gap-5" novalidate>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <label class="flex flex-col gap-2">
            <span class="font-normal text-xs text-nori-muted pl-1">
              Nama Lengkap
            </span>
            <div class="relative flex items-center">
              <?= icon_svg('person', 'absolute left-4 text-[#A9BEB0] text-xl') ?>
              <input
                type="text"
                name="nama"
                id="reg-nama"
                value="<?= e($nama) ?>"
                placeholder="Contoh: Raka Pratama"
                required
                class="w-full rounded-full bg-nori-dark/90 border border-nori-border pl-12 pr-4 py-3.5 text-sm text-white placeholder:text-[#7E9686] focus:border-terracotta focus:ring-1 focus:ring-terracotta outline-none transition-colors"
              />
            </div>
          </label>

          <label class="flex flex-col gap-2">
            <span class="font-normal text-xs text-nori-muted pl-1">
              Username
            </span>
            <div class="relative flex items-center">
              <?= icon_svg('alternate_email', 'absolute left-4 text-[#A9BEB0] text-xl') ?>
              <input
                type="text"
                name="username"
                id="reg-username"
                value="<?= e($username) ?>"
                placeholder="rakapratama"
                required
                class="w-full rounded-full bg-nori-dark/90 border border-nori-border pl-12 pr-4 py-3.5 text-sm text-white placeholder:text-[#7E9686] focus:border-terracotta focus:ring-1 focus:ring-terracotta outline-none transition-colors"
              />
            </div>
          </label>
        </div>

        <label class="flex flex-col gap-2">
          <span class="font-normal text-xs text-nori-muted pl-1">
            Email
          </span>
          <div class="relative flex items-center">
            <?= icon_svg('mail', 'absolute left-4 text-[#A9BEB0] text-xl') ?>
            <input
              type="email"
              name="email"
              id="reg-email"
              value="<?= e($email) ?>"
              placeholder="nama@email.com"
              inputmode="email"
              required
              class="w-full rounded-full bg-nori-dark/90 border border-nori-border pl-12 pr-5 py-3.5 text-sm text-white placeholder:text-[#7E9686] focus:border-terracotta focus:ring-1 focus:ring-terracotta outline-none transition-colors"
            />
          </div>
        </label>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <label class="flex flex-col gap-2">
            <span class="font-normal text-xs text-nori-muted pl-1">
              Password
            </span>
            <div class="relative flex items-center">
              <?= icon_svg('key', 'absolute left-4 text-[#A9BEB0] text-xl') ?>
              <input
                type="password"
                name="password"
                id="reg-password"
                placeholder="Min. 8 karakter"
                required
                class="w-full rounded-full bg-nori-dark/90 border border-nori-border pl-12 pr-11 py-3.5 text-sm text-white placeholder:text-[#7E9686] focus:border-terracotta focus:ring-1 focus:ring-terracotta outline-none transition-colors"
              />
              <button
                type="button"
                id="btn-toggle-reg-pw"
                aria-label="Tampilkan password"
                class="absolute right-4 text-[#A9BEB0] hover:text-white transition-colors cursor-pointer"
              >
                <?= icon_svg('visibility_off', 'text-xl') ?>
              </button>
            </div>
          </label>

          <label class="flex flex-col gap-2">
            <span class="font-normal text-xs text-nori-muted pl-1">
              Konfirmasi
            </span>
            <div class="relative flex items-center">
              <?= icon_svg('key', 'absolute left-4 text-[#A9BEB0] text-xl') ?>
              <input
                type="password"
                name="confirm_password"
                id="reg-confirm-password"
                placeholder="Ulangi password"
                required
                class="w-full rounded-full bg-nori-dark/90 border border-nori-border pl-12 pr-4 py-3.5 text-sm text-white placeholder:text-[#7E9686] focus:border-terracotta focus:ring-1 focus:ring-terracotta outline-none transition-colors"
              />
            </div>
          </label>
        </div>

        <button
          type="submit"
          class="w-full inline-flex items-center justify-center gap-2 px-6 py-4 rounded-full bg-terracotta text-white hover:bg-terracotta-hover transition-colors mt-2 cursor-pointer"
        >
          <span class="font-semibold text-sm">Register</span>
        </button>
      </form>

      <div class="text-center pt-1">
        <p class="font-normal text-xs text-nori-muted">
          Sudah punya akun?
          <a href="login.php" class="font-semibold text-xs text-amber-accent hover:underline ml-1">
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
        var nama     = $('#reg-nama').val().trim(); // val() buat ambil nilai dari class reg-nama
        var username = $('#reg-username').val().trim(); // trim() buat hapus spasi kosong di awal & akhir
        var email    = $('#reg-email').val().trim();
        var password = $('#reg-password').val();
        var confirm  = $('#reg-confirm-password').val();

        if (nama === '' || username === '' || email === '' || password.trim() === '' || confirm.trim() === '') {
          e.preventDefault();
          showRegisterError('Data tidak lengkap. Harap isi seluruh kolom wajib.');
          return false;
        }

        var atPos  = email.indexOf('@'); // cek keberadaan index (kalo gaada, hasil -1)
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

      $('#btn-toggle-reg-pw').on('click', function () { //toggle show/hide password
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
