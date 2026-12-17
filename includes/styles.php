<?php
$pageTitle = $pageTitle ?? 'Dapur Bahagia — Dimsum Mentai Artisanal';
$pageDescription = $pageDescription ?? 'Sistem pemesanan dimsum mentai artisanal dan panel manajemen operasional Dapur Bahagia.';
?>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e($pageDescription) ?>" />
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
        },
      },
    },
  };

  window.__svgIconCache = window.__svgIconCache || {};
  window.__svgIconPending = window.__svgIconPending || {};

  function applySvgDataToElement(el, entry) {
    if (!el || !entry) return;
    if (entry.viewBox) {
      el.setAttribute('viewBox', entry.viewBox);
    }
    while (el.firstChild) {
      el.removeChild(el.firstChild);
    }
    for (var i = 0; i < entry.nodes.length; i++) {
      el.appendChild(document.importNode(entry.nodes[i], true));
    }
  }

  function ensureIconLoaded(safeName) {
    if (!safeName) return Promise.resolve(null);
    if (window.__svgIconCache[safeName]) {
      return Promise.resolve(window.__svgIconCache[safeName]);
    }
    var existingSvg = document.querySelector('svg[data-icon-name="' + safeName + '"]');
    if (existingSvg && existingSvg.childNodes.length > 0) {
      var nodes = [];
      for (var i = 0; i < existingSvg.childNodes.length; i++) {
        nodes.push(existingSvg.childNodes[i].cloneNode(true));
      }
      window.__svgIconCache[safeName] = {
        viewBox: existingSvg.getAttribute('viewBox') || '0 0 24 24',
        inner: existingSvg.innerHTML,
        nodes: nodes,
      };
      return Promise.resolve(window.__svgIconCache[safeName]);
    }
    if (window.__svgIconPending[safeName]) {
      return window.__svgIconPending[safeName];
    }

    window.__svgIconPending[safeName] = fetch('images/icons/' + safeName + '.svg')
      .then(function (res) {
        if (!res.ok) throw new Error('Icon not found');
        return res.text();
      })
      .then(function (svgText) {
        var doc = new DOMParser().parseFromString(svgText, 'image/svg+xml');
        var root = doc && doc.documentElement;
        if (!root || root.nodeName.toLowerCase() !== 'svg') return null;

        var nodes = [];
        for (var i = 0; i < root.childNodes.length; i++) {
          nodes.push(root.childNodes[i]);
        }
        var entry = {
          viewBox: root.getAttribute('viewBox') || '0 0 24 24',
          inner: root.innerHTML || '',
          nodes: nodes,
        };
        window.__svgIconCache[safeName] = entry;
        delete window.__svgIconPending[safeName];
        return entry;
      })
      .catch(function () {
        delete window.__svgIconPending[safeName];
        return null;
      });

    return window.__svgIconPending[safeName];
  }

  function hydratePendingIcons(safeName) {
    ensureIconLoaded(safeName).then(function (entry) {
      if (!entry) return;
      var targets = document.querySelectorAll('svg[data-icon-name="' + safeName + '"]');
      for (var i = 0; i < targets.length; i++) {
        if (targets[i].childNodes.length === 0) {
          applySvgDataToElement(targets[i], entry);
        }
      }
    });
  }

  window.iconSvg = function (name, extraClass, id) {
    var safe = String(name || '').replace(/[^a-z0-9_]/gi, '');
    if (!safe) return '';
    var cls = 'inline-block w-[1em] h-[1em] shrink-0 align-middle' + (extraClass ? ' ' + extraClass : '');
    var idAttr = id ? ' id="' + String(id).replace(/"/g, '&quot;') + '"' : '';
    var cached = window.__svgIconCache[safe];
    if (!cached) {
      setTimeout(function () { hydratePendingIcons(safe); }, 0);
    }
    var viewBox = cached ? cached.viewBox : '0 0 24 24';
    var inner = cached ? cached.inner : '';
    return '<svg' + idAttr + ' data-icon-name="' + safe + '" class="' + cls + '" viewBox="' + viewBox + '" fill="currentColor" aria-hidden="true">' + inner + '</svg>';
  };

  window.setIconSvg = function ($el, newName) {
    if (!$el || !$el.length) return;
    var safe = String(newName || '').replace(/[^a-z0-9_]/gi, '');
    if (!safe) return;
    $el.attr('data-icon-name', safe);
    ensureIconLoaded(safe).then(function (entry) {
      if (!entry) return;
      $el.each(function () {
        if (this.getAttribute('data-icon-name') === safe) {
          applySvgDataToElement(this, entry);
        }
      });
    });
  };
</script>
<style>
  html, body {
    font-family: "Segoe UI", system-ui, -apple-system, BlinkMacSystemFont, Roboto, Arial, sans-serif;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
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
