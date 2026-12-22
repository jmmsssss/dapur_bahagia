<!-- styling lewat head (sering dipakai) -->
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?></title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                fontFamily: {
                    sans: ['"Segoe UI"', 'system-ui', '-apple-system', 'BlinkMacSystemFont', 'Roboto', 'Arial', 'sans-serif'],
                    display: ['"Segoe UI"', 'system-ui', '-apple-system', 'BlinkMacSystemFont', 'Roboto', 'Arial', 'sans-serif'],
                    mono: ['ui-monospace', 'SFMono-Regular', 'Menlo', 'Monaco', 'Consolas', '"Liberation Mono"', 'monospace'],
                    script: ['"Segoe Script"', '"Brush Script MT"', 'Georgia', 'cursive'],
                },
                colors: {
                    terracotta: '#D95221',
                    'terracotta-hover': '#C0461A',
                    'amber-accent': '#F5B041',
                    'sandstone-base': '#FCF9F2',
                    'nori-surface': '#1B3123',
                    'nori-dark': '#14261B',
                    'nori-hover': '#243F2E',
                    'nori-border': '#2C4A37',
                    'nori-muted': '#D5E0D8',
                    'nori-backdrop': '#0D1A12',
                    'owner-surface': '#241210',
                    'owner-hover': '#2F1A17',
                },
            },
        },
    };

    // iconSvg ditempel di window supaya bisa dipanggil dari file JS manapun tanpa perlu import
    window.iconSvg = function(name, cls, id) {
        var safeName = String(name || '').trim(); //paksa name jadi teks dan hapus spasi di awal/akhir. jika kosong, ubah ke ''
        if (!safeName) return ''; //jika nama kosong

        var classes = 'material-symbols-outlined inline-flex items-center justify-center leading-none select-none align-middle ' + (cls || ''); //gabungkan class dari cdn dengan class tailwind dan class tambahan opsional (cls)
        var idAttr = id ? ' id="' + String(id) + '"' : ''; //tambahkan id jika diberi parameter id
        return '<span class="' + classes.trim() + '"' + idAttr + ' aria-hidden="true">' + safeName + '</span>' //kembalikan ikon
    }

    window.setIconSvg = function($el, newName) { //pengganti icon yg sudah tampil di halaman
        // $el: konversi penamaan variabel untuk elemen jQuery
        if (!$el || !$el.length) return; // jika tidak ditemukan di HTML

        var safeName = String(newName || '').trim();
        if (!safeName) return; // cek kosong

        $el.text(safeName); // method jQuery utk ganti isi elemen html (cth: <span>) dengan nama (icon) baru
        //Note: icon dari cdn google itu berdasarkan nama diantara <span>, jadi kalo beda nama bakal beda icon
    }
</script>

<style>
    .material-symbols-outlined {
        font-size: inherit;
        line-height: 1;
        vertical-align: middle;
    }

    html,
    body {
        font-family: "Segoe UI", system-ui, -apple-system, BlinkMacSystemFont, Roboto, Arial, sans-serif;
    }

    .nori-bg {
        background-color: #1B3123;
        background-image:
            linear-gradient(rgba(20, 39, 27, 0.85), rgba(27, 49, 35, 0.9)),
            url('images/noribg.jpg');
        background-size: cover;
        background-position: center;
    }

    .sandstone-bg,
    .sandstone-auth-bg {
        background-color: #EFE2CE;
        background-image:
            linear-gradient(rgba(247, 239, 224, 0.32), rgba(235, 221, 198, 0.42)),
            url('images/sandstonebg.jpg');
        background-size: cover;
        background-position: center;
    }

    .nori-canvas {
        position: relative;
        background-color: #1D0706;
        background-image: url('images/darkwoodbg.jpg');
        background-repeat: repeat;
        background-size: 512px 512px;
        overflow-x: hidden;
    }

    .glass-surface {
        position: relative;
        background-color: #241210;
        border: 1px solid rgba(255, 255, 255, 0.14);
    }

    .glass-surface-dialog {
        position: relative;
        background-color: #241210;
        border: 1px solid rgba(255, 255, 255, 0.18);
    }
</style>