<?php
require_once __DIR__ . '/config/akses.php';
cek_owner();
require_once __DIR__ . '/class/Menu.php';

$menuModel = new Menu();
$menus     = $menuModel->getAllWithVariants('', 'all');

$ownerToolbarHtml =
    '<div class="relative w-full sm:w-72 glass-surface rounded-xl">'
    . icon_svg('search', 'text-[#A1A1AA] text-[18px] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none')
    . '<input type="text" id="owner-menu-search" placeholder="Cari menu atau varian..." aria-label="Cari menu" class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-transparent border-0 text-[#FFFFFF] placeholder:text-[#A1A1AA] font-normal text-[14px] leading-[20px] focus:outline-none focus:ring-1 focus:ring-[#D95221] transition-colors" />'
    . '</div>'
    . '<button type="button" id="btn-open-add-menu" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-[#D95221] text-[#FFFFFF] hover:bg-[#C0461A] font-semibold text-[12px] leading-[16px] transition-colors whitespace-nowrap shrink-0 cursor-pointer w-full sm:w-auto">'
    . icon_svg('add', 'text-[18px]')
    . '<span>Tambah Menu</span>'
    . '</button>';
$pageTitle = 'Kelola Menu — Owner Dapur Bahagia';
?>
<!doctype html>
<html lang="id">
<head>
  <?php require __DIR__ . '/includes/styles.php'; ?>
</head>
<body>
  <?php
    $ownerActiveTab  = 'menu';
    $ownerBreadcrumb = 'Menu';
    $ownerPageTitle  = 'Kelola Menu';
    require __DIR__ . '/includes/owner_sidebar.php';
  ?>

  <!-- Minimalist Menu Table -->
  <section class="flex flex-col gap-4">
    <div class="w-full overflow-x-auto glass-surface rounded-2xl">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="border-b border-[#FFFFFF]/10">
            <th scope="col" class="px-4 sm:px-6 py-3.5 sm:py-4 text-[#D4D4D8] font-semibold text-[12px] leading-[16px] whitespace-nowrap">Menu</th>
            <th scope="col" class="px-4 sm:px-6 py-3.5 sm:py-4 text-[#D4D4D8] font-semibold text-[12px] leading-[16px] whitespace-nowrap">Varian</th>
            <th scope="col" class="px-4 sm:px-6 py-3.5 sm:py-4 text-[#D4D4D8] font-semibold text-[12px] leading-[16px] whitespace-nowrap">Harga Dasar</th>
            <th scope="col" class="px-4 sm:px-6 py-3.5 sm:py-4 text-right text-[#D4D4D8] font-semibold text-[12px] leading-[16px] whitespace-nowrap">Aksi</th>
          </tr>
        </thead>
        <tbody id="owner-menu-tbody" class="divide-y divide-[#FFFFFF]/10">
          <?php if (empty($menus)): ?>
            <tr>
              <td colspan="4" class="px-4 sm:px-6 py-10 text-center font-normal text-[14px] leading-[20px] text-[#A1A1AA]">
                Tidak ada menu yang ditemukan.
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($menus as $menu): ?>
              <?php $variants = $menu['varian'] ?? []; ?>
              <tr data-menu-id="<?= (int) $menu['id'] ?>" class="owner-menu-row cursor-pointer hover:bg-[#FFFFFF]/[0.05] transition-colors">
                <td class="px-4 sm:px-6 py-3.5 sm:py-4">
                  <div class="flex items-center gap-3 sm:gap-3.5">
                    <img
                      src="<?= e($menu['owner_foto'] ?: $menu['foto']) ?>"
                      alt="<?= e($menu['nama']) ?>"
                      class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl object-cover shrink-0 bg-[#160807] border border-[#FFFFFF]/10 safe-img"
                    />
                    <div class="min-w-0">
                      <p class="font-semibold text-[14px] leading-[20px] text-[#FFFFFF] truncate"><?= e($menu['nama']) ?></p>
                      <p class="font-normal text-[12px] leading-[16px] text-[#A1A1AA] truncate max-w-[180px] sm:max-w-xs"><?= e($menu['subtitle'] ?: $menu['deskripsi']) ?></p>
                    </div>
                  </div>
                </td>
                <td class="px-4 sm:px-6 py-3.5 sm:py-4 min-w-[200px]">
                  <div class="flex flex-wrap items-center gap-x-2.5 gap-y-1 font-normal text-[12px] leading-[16px]">
                    <?php foreach ($variants as $vIdx => $v): ?>
                      <?php $varLabel = $v['tambahan'] > 0 ? $v['nama'] . ' (+' . format_rupiah($v['tambahan']) . ')' : $v['nama']; ?>
                      <span class="text-[#E4E4E7]">
                        <?= e($varLabel) ?><?= $vIdx < count($variants) - 1 ? ',' : '' ?>
                      </span>
                    <?php endforeach; ?>
                  </div>
                </td>
                <td class="px-4 sm:px-6 py-3.5 sm:py-4 font-semibold text-[14px] leading-[20px] text-[#FFFFFF] tabular-nums whitespace-nowrap">
                  <?= e(format_rupiah($menu['harga'])) ?>
                </td>
                <td class="px-4 sm:px-6 py-3.5 sm:py-4 text-right whitespace-nowrap">
                  <div class="inline-flex items-center gap-2">
                    <button type="button" data-menu-id="<?= (int) $menu['id'] ?>" class="btn-edit-menu px-3 py-1.5 rounded-full bg-[#160807] border border-[#FFFFFF]/15 hover:bg-[#FFFFFF]/10 font-semibold text-[12px] leading-[16px] text-[#E4E4E7] transition-colors cursor-pointer">
                      Edit
                    </button>
                    <button type="button" data-menu-id="<?= (int) $menu['id'] ?>" data-menu-nama="<?= e($menu['nama']) ?>" class="btn-delete-menu px-3 py-1.5 rounded-full bg-[#EF4444]/15 border border-[#EF4444]/30 hover:bg-[#EF4444]/25 font-semibold text-[12px] leading-[16px] text-[#F87171] transition-colors cursor-pointer">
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

  <!-- Centered Dialog: Tambah Menu Baru -->
  <div id="add-menu-modal" class="fixed inset-0 z-50 bg-[#0C0504]/80 hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="add-menu-dialog-title">
    <form id="form-add-menu" enctype="multipart/form-data" class="w-full max-w-[540px] max-h-[90vh] overflow-y-auto rounded-2xl glass-surface-dialog p-5 sm:p-6 flex flex-col gap-5" novalidate>
      <input type="hidden" name="action" value="create" />
      <div class="flex items-start justify-between gap-4">
        <div class="flex flex-col gap-1">
          <h2 id="add-menu-dialog-title" class="font-semibold text-[20px] leading-7 text-[#FFFFFF]">Tambah Menu Baru</h2>
          <p class="font-normal text-[14px] leading-[20px] text-[#D4D4D8]">Tambahkan menu dimsum atau mentai baru ke katalog menu.</p>
        </div>
        <button type="button" data-close-modal="add-menu-modal" aria-label="Tutup dialog" class="w-8 h-8 rounded-full inline-flex items-center justify-center text-[#A1A1AA] hover:text-[#FFFFFF] hover:bg-[#FFFFFF]/10 transition-colors shrink-0 cursor-pointer">
          <?= icon_svg('close', 'text-[20px]') ?>
        </button>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
        <div class="sm:col-span-2 flex flex-col gap-1.5">
          <label for="add-menu-name" class="font-semibold text-[12px] leading-[16px] text-[#FFFFFF]">Nama Menu</label>
          <input id="add-menu-name" name="nama" type="text" required placeholder="Contoh: Dimsum Ayam Mentai" class="w-full rounded-xl bg-[#160A08] border border-[#FFFFFF]/15 px-3.5 py-2.5 font-normal text-[14px] leading-[20px] text-[#FFFFFF] placeholder:text-[#71717A] focus:border-[#D95221] focus:ring-1 focus:ring-[#D95221] outline-none" />
        </div>
        <div class="flex flex-col gap-1.5">
          <label for="add-menu-price" class="font-semibold text-[12px] leading-[16px] text-[#FFFFFF]">Harga (Rp)</label>
          <input id="add-menu-price" name="harga" type="number" min="1" step="500" required value="35000" class="w-full rounded-xl bg-[#160A08] border border-[#FFFFFF]/15 px-3.5 py-2.5 font-semibold text-[14px] leading-[20px] text-[#FFFFFF] tabular-nums focus:border-[#D95221] focus:ring-1 focus:ring-[#D95221] outline-none" />
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div class="flex flex-col gap-1.5">
          <label for="add-menu-portion" class="font-semibold text-[12px] leading-[16px] text-[#FFFFFF]">Isi per Kemasan</label>
          <select id="add-menu-portion" name="portion" class="w-full rounded-xl bg-[#160A08] border border-[#FFFFFF]/15 px-3.5 py-2.5 font-normal text-[14px] leading-[20px] text-[#FFFFFF] focus:border-[#D95221] focus:ring-1 focus:ring-[#D95221] outline-none">
            <option value="6 pcs" class="bg-[#1D0706]">6 pcs / box</option>
            <option value="10 pcs" class="bg-[#1D0706]">10 pcs / box</option>
            <option value="12 pcs" class="bg-[#1D0706]">12 pcs / box</option>
            <option value="1 porsi" class="bg-[#1D0706]">1 porsi mangkuk</option>
          </select>
        </div>
        <div class="flex flex-col gap-1.5">
          <label for="add-photo-file" class="font-semibold text-[12px] leading-[16px] text-[#FFFFFF]">Foto Menu (Opsional)</label>
          <input id="add-photo-file" name="foto_file" type="file" accept="image/png,image/jpeg,image/webp" class="w-full px-3 py-2 rounded-xl bg-[#160A08] border border-[#FFFFFF]/15 text-[#E4E4E7] font-normal text-[12px] file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-[#D95221] file:text-[#FFFFFF] file:text-[11px] file:font-semibold cursor-pointer" />
        </div>
      </div>

      <div class="flex flex-col gap-1.5">
        <label for="add-menu-desc" class="font-semibold text-[12px] leading-[16px] text-[#FFFFFF]">Deskripsi Singkat (Opsional)</label>
        <input id="add-menu-desc" name="deskripsi" type="text" placeholder="Dimsum ayam udang kukus dengan saus mentai gurih..." class="w-full rounded-xl bg-[#160A08] border border-[#FFFFFF]/15 px-3.5 py-2.5 font-normal text-[14px] leading-[20px] text-[#FFFFFF] placeholder:text-[#71717A] focus:border-[#D95221] focus:ring-1 focus:ring-[#D95221] outline-none" />
      </div>

      <div class="flex flex-col gap-2.5 pt-2 border-t border-[#FFFFFF]/10">
        <div class="flex items-center justify-between">
          <span class="font-semibold text-[12px] leading-[16px] text-[#FFFFFF]">Varian Menu (Minimal 1)</span>
          <button type="button" id="btn-add-create-variant-row" class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-[#160807] border border-[#FFFFFF]/15 hover:bg-[#FFFFFF]/10 font-semibold text-[12px] leading-[16px] text-[#FF8A4D] transition-colors cursor-pointer">
            <?= icon_svg('add', 'text-[15px]') ?>
            <span>Tambah Varian</span>
          </button>
        </div>
        <div id="add-variants-container" class="flex flex-col gap-2"></div>
      </div>

      <div class="flex items-center justify-end gap-2.5 pt-2">
        <button type="button" data-close-modal="add-menu-modal" class="px-4 py-2 rounded-full bg-[#160807] border border-[#FFFFFF]/15 hover:bg-[#2F1A17] text-[#E4E4E7] font-semibold text-[12px] leading-[16px] transition-colors cursor-pointer">Batal</button>
        <button type="submit" class="px-5 py-2 rounded-full bg-[#D95221] hover:bg-[#C0461A] text-[#FFFFFF] font-semibold text-[12px] leading-[16px] transition-colors cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">Simpan Menu</button>
      </div>
    </form>
  </div>

  <!-- Slide-Over Drawer: Edit Menu + Varian -->
  <div id="edit-menu-drawer" class="fixed inset-0 z-50 bg-[#0C0504]/80 hidden justify-end" role="dialog" aria-modal="true" aria-labelledby="drawer-menu-title">
    <div class="w-full max-w-lg bg-[#241210] border-l border-[#FFFFFF]/15 h-full overflow-y-auto p-5 sm:p-6 lg:p-7 text-[#FFFFFF] flex flex-col justify-between gap-6">
      <form id="form-edit-menu" enctype="multipart/form-data" class="flex flex-col gap-5" novalidate>
        <input type="hidden" name="action" value="update" />
        <input type="hidden" name="id" id="edit-menu-id" />
        <div class="flex items-start justify-between gap-4 border-b border-[#FFFFFF]/10 pb-4">
          <div>
            <p class="font-normal text-[12px] leading-[16px] text-[#A1A1AA]">Manajemen Katalog Menu</p>
            <h2 id="drawer-menu-title" class="font-semibold text-[20px] leading-7 text-[#FFFFFF]">Edit Menu</h2>
          </div>
          <button type="button" data-close-modal="edit-menu-drawer" aria-label="Tutup panel" class="w-8 h-8 rounded-full bg-[#160807] border border-[#FFFFFF]/15 text-[#A1A1AA] hover:text-[#FFFFFF] inline-flex items-center justify-center cursor-pointer">
            <?= icon_svg('close', 'text-[18px]') ?>
          </button>
        </div>

        <div class="flex flex-col gap-4">
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div class="sm:col-span-2 flex flex-col gap-1.5">
              <label for="edit-nama-menu" class="font-semibold text-[12px] leading-[16px] text-[#FFFFFF]">Nama Menu</label>
              <input id="edit-nama-menu" name="nama" type="text" required class="w-full px-3.5 py-2.5 rounded-xl bg-[#160807] border border-[#FFFFFF]/15 text-[#FFFFFF] font-normal text-[14px] leading-[20px] focus:border-[#D95221] focus:ring-1 focus:ring-[#D95221] outline-none" />
            </div>
            <div class="flex flex-col gap-1.5">
              <label for="edit-harga-menu" class="font-semibold text-[12px] leading-[16px] text-[#FFFFFF]">Harga Dasar (Rp)</label>
              <input id="edit-harga-menu" name="harga" type="number" min="1" step="500" required class="w-full px-3.5 py-2.5 rounded-xl bg-[#160807] border border-[#FFFFFF]/15 text-[#FFFFFF] font-semibold text-[14px] leading-[20px] tabular-nums focus:border-[#D95221] focus:ring-1 focus:ring-[#D95221] outline-none" />
            </div>
          </div>

          <div class="flex flex-col gap-1.5">
            <label for="edit-subtitle-menu" class="font-semibold text-[12px] leading-[16px] text-[#FFFFFF]">Subtitle / Kemasan</label>
            <input id="edit-subtitle-menu" name="subtitle" type="text" placeholder="Dimsum Kukus • Saus mentai" class="w-full px-3.5 py-2.5 rounded-xl bg-[#160807] border border-[#FFFFFF]/15 text-[#FFFFFF] font-normal text-[14px] leading-[20px] focus:border-[#D95221] focus:ring-1 focus:ring-[#D95221] outline-none" />
          </div>

          <div class="flex flex-col gap-1.5">
            <label for="edit-photo-file" class="font-semibold text-[12px] leading-[16px] text-[#FFFFFF]">Foto Menu (Opsional)</label>
            <input id="edit-photo-file" name="foto_file" type="file" accept="image/png,image/jpeg,image/webp" class="w-full px-3 py-2 rounded-xl bg-[#160807] border border-[#FFFFFF]/15 text-[#E4E4E7] font-normal text-[12px] file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-[#D95221] file:text-[#FFFFFF] file:text-[11px] file:font-semibold cursor-pointer" />
          </div>

          <div class="flex flex-col gap-1.5">
            <label for="edit-deskripsi-menu" class="font-semibold text-[12px] leading-[16px] text-[#FFFFFF]">Deskripsi Menu</label>
            <textarea id="edit-deskripsi-menu" name="deskripsi" rows="2" class="w-full px-3.5 py-2.5 rounded-xl bg-[#160807] border border-[#FFFFFF]/15 text-[#FFFFFF] font-normal text-[14px] leading-[20px] focus:border-[#D95221] focus:ring-1 focus:ring-[#D95221] outline-none overflow-hidden resize-none"></textarea>
          </div>

          <div class="flex flex-col gap-2.5 pt-2 border-t border-[#FFFFFF]/10">
            <div class="flex items-center justify-between">
              <span class="font-semibold text-[12px] leading-[16px] text-[#FFFFFF]">Varian Menu (Minimal 1)</span>
              <button type="button" id="btn-add-variant-row" class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-[#160807] border border-[#FFFFFF]/15 hover:bg-[#FFFFFF]/10 font-semibold text-[12px] leading-[16px] text-[#FF8A4D] transition-colors cursor-pointer">
                <?= icon_svg('add', 'text-[15px]') ?>
                <span>Tambah Varian</span>
              </button>
            </div>
            <div id="edit-variants-container" class="flex flex-col gap-2"></div>
          </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-[#FFFFFF]/10">
          <button type="button" data-close-modal="edit-menu-drawer" class="px-4 py-2.5 rounded-full bg-[#160807] border border-[#FFFFFF]/15 hover:bg-[#2F1A17] text-[#E4E4E7] font-semibold text-[12px] leading-[16px] transition-colors cursor-pointer">Batal</button>
          <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#D95221] text-[#FFFFFF] hover:bg-[#C0461A] font-semibold text-[12px] leading-[16px] transition-colors cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">Simpan Menu</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Delete Confirmation Modal -->
  <div id="delete-menu-modal" class="fixed inset-0 z-50 bg-[#0C0504]/80 hidden items-center justify-center p-4" role="dialog" aria-modal="true">
    <div class="w-full max-w-sm max-h-[90vh] overflow-y-auto glass-surface-dialog rounded-2xl p-5 sm:p-6 text-[#FFFFFF] flex flex-col gap-4">
      <div class="flex items-center gap-3">
        <span class="w-10 h-10 rounded-full bg-[#EF4444]/15 text-[#F87171] inline-flex items-center justify-center shrink-0">
          <?= icon_svg('delete', 'text-[20px]') ?>
        </span>
        <div>
          <h3 class="font-semibold text-[16px] leading-[24px] text-[#FFFFFF]">Hapus Menu?</h3>
          <p id="delete-menu-desc" class="font-normal text-[12px] leading-[16px] text-[#D4D4D8]"></p>
        </div>
      </div>
      <div class="flex items-center justify-end gap-2.5 pt-2">
        <button type="button" data-close-modal="delete-menu-modal" class="px-4 py-2 rounded-full bg-[#160807] border border-[#FFFFFF]/15 hover:bg-[#2F1A17] text-[#E4E4E7] font-semibold text-[12px] leading-[16px] cursor-pointer">Batal</button>
        <button type="button" id="btn-confirm-delete-menu" class="px-4 py-2 rounded-full bg-[#EF4444] hover:bg-[#DC2626] text-[#FFFFFF] font-semibold text-[12px] leading-[16px] cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">Hapus</button>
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
      var menusCache       = <?= json_encode($menus, JSON_UNESCAPED_UNICODE) ?>;
      var deleteMenuId     = null;
      var searchTimer      = null;
      var ownerLoginUrl    = 'login.php?role=owner&redirect=owner_menu.php';

      function renderMenuTable(list) {
        menusCache = list || [];
        var $tbody = $('#owner-menu-tbody');
        if (menusCache.length === 0) {
          $tbody.html('<tr><td colspan="4" class="px-4 sm:px-6 py-10 text-center font-normal text-[14px] leading-[20px] text-[#A1A1AA]">Tidak ada menu yang sesuai dengan pencarian.</td></tr>');
          return;
        }
        var html = '';
        menusCache.forEach(function (menu) {
          var variants = Array.isArray(menu.varian) ? menu.varian : [];

          var variantsHtml = variants.map(function (v, idx) {
            var lbl   = Number(v.tambahan || 0) > 0 ? v.nama + ' (+' + formatRupiah(v.tambahan) + ')' : v.nama;
            var comma = idx < variants.length - 1 ? ',' : '';
            return '<span class="text-[#E4E4E7]">' + escapeHtml(lbl) + comma + '</span>';
          }).join('');

          var imgClass = 'w-10 h-10 sm:w-11 sm:h-11 rounded-xl object-cover shrink-0 bg-[#160807] border border-[#FFFFFF]/10 safe-img';

          html +=
            '<tr data-menu-id="' + menu.id + '" class="owner-menu-row cursor-pointer hover:bg-[#FFFFFF]/[0.05] transition-colors">' +
              '<td class="px-4 sm:px-6 py-3.5 sm:py-4"><div class="flex items-center gap-3 sm:gap-3.5">' +
                '<img src="' + escapeHtml(menu.owner_foto || menu.foto) + '" alt="' + escapeHtml(menu.nama) + '" class="' + imgClass + '" />' +
                '<div class="min-w-0">' +
                  '<p class="font-semibold text-[14px] leading-[20px] text-[#FFFFFF] truncate">' + escapeHtml(menu.nama) + '</p>' +
                  '<p class="font-normal text-[12px] leading-[16px] text-[#A1A1AA] truncate max-w-[180px] sm:max-w-xs">' + escapeHtml(menu.subtitle || menu.deskripsi) + '</p>' +
                '</div>' +
              '</div></td>' +
              '<td class="px-4 sm:px-6 py-3.5 sm:py-4 min-w-[200px]"><div class="flex flex-wrap items-center gap-x-2.5 gap-y-1 font-normal text-[12px] leading-[16px]">' + variantsHtml + '</div></td>' +
              '<td class="px-4 sm:px-6 py-3.5 sm:py-4 font-semibold text-[14px] leading-[20px] text-[#FFFFFF] tabular-nums whitespace-nowrap">' + formatRupiah(menu.harga) + '</td>' +
              '<td class="px-4 sm:px-6 py-3.5 sm:py-4 text-right whitespace-nowrap"><div class="inline-flex items-center gap-2">' +
                '<button type="button" data-menu-id="' + menu.id + '" class="btn-edit-menu px-3 py-1.5 rounded-full bg-[#160807] border border-[#FFFFFF]/15 hover:bg-[#FFFFFF]/10 font-semibold text-[12px] leading-[16px] text-[#E4E4E7] transition-colors cursor-pointer">Edit</button>' +
                '<button type="button" data-menu-id="' + menu.id + '" data-menu-nama="' + escapeHtml(menu.nama) + '" class="btn-delete-menu px-3 py-1.5 rounded-full bg-[#EF4444]/15 border border-[#EF4444]/30 hover:bg-[#EF4444]/25 font-semibold text-[12px] leading-[16px] text-[#F87171] transition-colors cursor-pointer">Hapus</button>' +
              '</div></td>' +
            '</tr>';
        });
        $tbody.html(html);
      }

      function fetchMenus() {
        $.ajax({
          url: 'api/menu_api.php',
          method: 'GET',
          dataType: 'json',
          data: { action: 'list', search: $('#owner-menu-search').val() },
          success: function (res) {
            if (res && res.status === 200) {
              renderMenuTable(res.data || []);
            } else {
              showToast((res && res.message) || 'Gagal memuat daftar menu.', 'error');
            }
          },
          error: function (xhr) {
            handleApiError(xhr, ownerLoginUrl, 'Gagal memuat daftar menu.');
          }
        });
      }

      $('#owner-menu-search').on('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(fetchMenus, 220);
      });

      function autoSizeTextarea(el) {
        if (!el) return;
        el.style.height = 'auto';
        el.style.height = el.scrollHeight + 'px';
      }

      function appendVariantRow($container, nama, tambahan, deskripsi) {
        var $row = $(
          '<div class="variant-row grid grid-cols-12 gap-2 items-center">' +
            '<input type="text" class="var-nama col-span-12 sm:col-span-5 px-3 py-2 rounded-lg bg-[#160807] border border-[#FFFFFF]/15 text-[#FFFFFF] placeholder:text-[#71717A] font-normal text-[12px] leading-[16px] outline-none" placeholder="Nama varian" />' +
            '<input type="number" min="0" step="500" class="var-tambahan col-span-9 sm:col-span-5 px-3 py-2 rounded-lg bg-[#160807] border border-[#FFFFFF]/15 text-[#FFFFFF] font-semibold text-[12px] leading-[16px] tabular-nums outline-none" placeholder="+Harga" />' +
            '<input type="hidden" class="var-desc" />' +
            '<button type="button" aria-label="Hapus varian" class="btn-del-var col-span-3 sm:col-span-2 py-2 rounded-full bg-[#EF4444]/15 border border-[#EF4444]/30 text-[#F87171] hover:bg-[#EF4444]/25 inline-flex items-center justify-center cursor-pointer">' + iconSvg('close', 'text-[16px]') + '</button>' +
          '</div>'
        );
        $row.find('.var-nama').val(nama || '');
        $row.find('.var-tambahan').val(tambahan || 0);
        $row.find('.var-desc').val(deskripsi || '');
        $container.append($row);
      }

      function collectVariants($container) {
        var variants = [];
        $container.find('.variant-row').each(function () {
          var vNama = $(this).find('.var-nama').val().trim();
          var vTamb = Number($(this).find('.var-tambahan').val() || 0);
          var vDesc = $(this).find('.var-desc').val() || '';
          if (vNama) {
            variants.push({
              nama: vNama,
              tambahan: Math.max(0, vTamb),
              deskripsi: vDesc
            });
          }
        });
        return variants;
      }

      function validateMenuPayload($form, $variantsContainer) {
        var namaVal  = ($form.find('input[name="nama"]').val() || '').trim();
        var hargaVal = Number($form.find('input[name="harga"]').val());

        if (namaVal === '') {
          showToast('Nama menu wajib diisi.', 'error');
          $form.find('input[name="nama"]').trigger('focus');
          return null;
        }
        if (!Number.isFinite(hargaVal) || hargaVal <= 0) {
          showToast('Harga menu harus lebih besar dari 0.', 'error');
          $form.find('input[name="harga"]').trigger('focus');
          return null;
        }

        var variants = collectVariants($variantsContainer);
        if (variants.length < 1) {
          showToast('Minimal harus terdapat 1 varian menu yang valid.', 'error');
          return null;
        }

        var fileInput = $form.find('input[name="foto_file"]')[0];
        if (fileInput && fileInput.files && fileInput.files.length > 0) {
          if (!validateImageFile(fileInput.files[0], 'foto menu')) {
            return null;
          }
        }

        return variants;
      }

      $('#btn-open-add-menu').on('click', function () {
        $('#form-add-menu')[0].reset();
        $('#add-variants-container').empty();
        appendVariantRow($('#add-variants-container'), 'Original', 0, '');
        openModalById('add-menu-modal');
      });

      $('#btn-add-create-variant-row').on('click', function () {
        appendVariantRow($('#add-variants-container'), '', 0, '');
      });

      $('#form-add-menu').on('submit', function (e) {
        e.preventDefault();
        var $form      = $(this);
        var $submitBtn = $form.find('button[type="submit"]');
        if ($submitBtn.prop('disabled')) return;

        var variants = validateMenuPayload($form, $('#add-variants-container'));
        if (!variants) return;

        var fd = new FormData(this);
        fd.set('variants', JSON.stringify(variants));

        $submitBtn.prop('disabled', true);
        $.ajax({
          url: 'api/menu_api.php',
          method: 'POST',
          data: fd,
          processData: false,
          contentType: false,
          dataType: 'json',
          success: function (res) {
            if (res && (res.status === 200 || res.status === 201)) {
              closeModalById('add-menu-modal');
              showToast(res.message);
              fetchMenus();
            } else {
              showToast((res && res.message) || 'Gagal menambah menu.', 'error');
            }
          },
          error: function (xhr) {
            handleApiError(xhr, ownerLoginUrl, 'Gagal menyimpan menu.');
          },
          complete: function () {
            $submitBtn.prop('disabled', false);
          }
        });
      });

      function openEditMenuById(id) {
        var menu = menusCache.find(function (m) { return Number(m.id) === id; });
        if (!menu) return;

        $('#edit-menu-id').val(menu.id);
        $('#drawer-menu-title').text('Edit Menu: ' + menu.nama);
        $('#edit-nama-menu').val(menu.nama);
        $('#edit-harga-menu').val(menu.harga);
        $('#edit-subtitle-menu').val(menu.subtitle || '');
        $('#edit-deskripsi-menu').val(menu.deskripsi || '');
        $('#edit-photo-file').val('');

        $('#edit-variants-container').empty();
        (menu.varian || []).forEach(function (v) {
          appendVariantRow($('#edit-variants-container'), v.nama, v.tambahan, v.deskripsi);
        });
        openModalById('edit-menu-drawer');
        autoSizeTextarea($('#edit-deskripsi-menu')[0]);
      }

      $(document).on('click', '.owner-menu-row', function (e) {
        if ($(e.target).closest('.btn-delete-menu').length) return;
        openEditMenuById(Number($(this).data('menu-id')));
      });

      $(document).on('click', '.btn-edit-menu', function (e) {
        e.stopPropagation();
        openEditMenuById(Number($(this).data('menu-id')));
      });

      $('#edit-deskripsi-menu').on('input', function () {
        autoSizeTextarea(this);
      });

      $('#btn-add-variant-row').on('click', function () {
        appendVariantRow($('#edit-variants-container'), '', 0, '');
      });

      $(document).on('click', '.btn-del-var', function () {
        $(this).closest('.variant-row').remove();
      });

      $('#form-edit-menu').on('submit', function (e) {
        e.preventDefault();
        var $form      = $(this);
        var $submitBtn = $form.find('button[type="submit"]');
        if ($submitBtn.prop('disabled')) return;

        var variants = validateMenuPayload($form, $('#edit-variants-container'));
        if (!variants) return;

        var fd = new FormData(this);
        fd.set('variants', JSON.stringify(variants));

        $submitBtn.prop('disabled', true);
        $.ajax({
          url: 'api/menu_api.php',
          method: 'POST',
          data: fd,
          processData: false,
          contentType: false,
          dataType: 'json',
          success: function (res) {
            if (res && res.status === 200) {
              closeModalById('edit-menu-drawer');
              showToast(res.message);
              fetchMenus();
            } else {
              showToast((res && res.message) || 'Gagal memperbarui menu.', 'error');
            }
          },
          error: function (xhr) {
            handleApiError(xhr, ownerLoginUrl, 'Gagal memperbarui menu.');
          },
          complete: function () {
            $submitBtn.prop('disabled', false);
          }
        });
      });

      $(document).on('click', '.btn-delete-menu', function (e) {
        e.stopPropagation();
        deleteMenuId = $(this).data('menu-id');
        var nama     = $(this).data('menu-nama');
        $('#delete-menu-desc').text('"' + nama + '" akan dihapus permanen dari daftar menu.');
        openModalById('delete-menu-modal');
      });

      $('#btn-confirm-delete-menu').on('click', function () {
        if (!deleteMenuId) return;
        var $btn = $(this);
        if ($btn.prop('disabled')) return;

        $btn.prop('disabled', true);
        $.ajax({
          url: 'api/menu_api.php',
          method: 'POST',
          dataType: 'json',
          data: { action: 'delete', id: deleteMenuId },
          success: function (res) {
            closeModalById('delete-menu-modal');
            if (res && res.status === 200) {
              showToast(res.message, 'warning');
              fetchMenus();
            } else {
              showToast((res && res.message) || 'Gagal menghapus menu.', 'error');
            }
          },
          error: function (xhr) {
            closeModalById('delete-menu-modal');
            handleApiError(xhr, ownerLoginUrl, 'Gagal menghapus menu.');
          },
          complete: function () {
            $btn.prop('disabled', false);
          }
        });
      });

      $('#add-menu-modal, #edit-menu-drawer, #delete-menu-modal').on('click', function (e) {
        if (e.target === this) closeModalById(this.id);
      });
    });
  </script>
</body>
</html>
