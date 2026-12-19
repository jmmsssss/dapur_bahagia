<?php
$pageTitle = $pageTitle ?? 'Dapur Bahagia — Dimsum Mentai Artisanal';
$pageDescription = $pageDescription ?? 'Sistem pemesanan dimsum mentai artisanal dan panel manajemen operasional Dapur Bahagia.';
?>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e($pageDescription) ?>" />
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

  window.iconSvg = function(name, cls, id) {
    var safeName = String(name || '').trim();
    if (!safeName) return '';
    var classes = 'material-symbols-outlined inline-flex items-center justify-center leading-none select-none align-middle ' + (cls || '');
    var idAttr = id ? ' id="' + String(id) + '"' : '';
    return '<span class="' + classes.trim() + '"' + idAttr + ' aria-hidden="true">' + safeName + '</span>';
  };

  window.setIconSvg = function($el, newName) {
    if (!$el || !$el.length) return;
    var safeName = String(newName || '').trim();
    if (!safeName) return;
    $el.text(safeName);
  };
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

  .hero-notch-shape {
    clip-path: url(#hero-notch);
  }
</style>