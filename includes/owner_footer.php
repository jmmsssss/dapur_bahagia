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
