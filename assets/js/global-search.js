/**
 * global-search.js
 * Taruh file ini di: assets/js/global-search.js
 * Include SETELAH layout.php
 */

(function () {
  const input     = document.getElementById('globalSearch');
  const topbar    = document.getElementById('topbar');
  if (!input) return;

  /* ── Buat elemen dropdown ── */
  const dropdown = document.createElement('div');
  dropdown.id = 'searchDropdown';
  dropdown.style.cssText = `
    display:none;
    position:absolute;
    top: calc(100% + 6px);
    right: 0;
    width: 480px;
    max-width: 95vw;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 8px 40px rgba(0,0,0,0.18);
    z-index: 9999;
    overflow: hidden;
    border: 1px solid #e9ecef;
    font-family: 'Inter', sans-serif;
  `;

  /* Wrapper relatif untuk posisi dropdown */
  const searchWrap = input.closest('.search-wrap');
  searchWrap.style.position = 'relative';
  searchWrap.appendChild(dropdown);

  let timer = null;
  let lastQ  = '';

  /* ── RENDER ── */
  function render(data) {
    if (!data || !data.results) { hide(); return; }
    const { results, query } = data;

    if (results.length === 0) {
      dropdown.innerHTML = `
        <div style="padding:28px;text-align:center;color:#aaa">
          <div style="font-size:32px;margin-bottom:8px">🔍</div>
          <div style="font-size:13px">Tidak ada hasil untuk <strong>"${escHtml(query)}"</strong></div>
        </div>`;
      show(); return;
    }

    const groups = { proyek: [], klien: [], progres: [], user: [] };
    results.forEach(r => groups[r.type]?.push(r));

    const groupMeta = {
      proyek:  { label: 'Data Proyek',        icon: '📁' },
      klien:   { label: 'Data Klien',          icon: '🏢' },
      progres: { label: 'Riwayat Progres',     icon: '📊' },
      user:    { label: 'Manajemen User',       icon: '👤' },
    };

    let html = `
      <div style="padding:10px 14px 8px;border-bottom:1px solid #f0f0f0;display:flex;justify-content:space-between;align-items:center">
        <span style="font-size:12px;color:#888">Hasil untuk <strong style="color:#212529">"${escHtml(query)}"</strong></span>
        <span style="font-size:11px;color:#aaa">${results.length} ditemukan</span>
      </div>`;

    Object.entries(groups).forEach(([type, items]) => {
      if (!items.length) return;
      const gm = groupMeta[type];
      html += `
        <div style="padding:8px 14px 2px">
          <div style="font-size:10px;font-weight:700;color:#aaa;letter-spacing:1px;text-transform:uppercase;margin-bottom:4px">
            ${gm.icon} ${gm.label}
          </div>
        </div>`;
      items.forEach(item => { html += renderItem(item, query); });
    });

    html += `
      <div style="padding:10px 14px;border-top:1px solid #f0f0f0;background:#fafafa">
        <a href="${escHtml(results[0]?.url ?? '#')}?search=${encodeURIComponent(query)}"
           style="font-size:12px;color:#1A73E8;text-decoration:none;display:flex;align-items:center;gap:4px">
          🔍 Lihat semua hasil pencarian →
        </a>
      </div>`;

    dropdown.innerHTML = html;
    show();
  }

  function renderItem(item, query) {
    const statusColors = {
      'Planning':  '#6c757d',
      'On Going':  '#1A73E8',
      'Selesai':   '#1cc88a',
      'admin':     '#e74a3b',
      'manager':   '#1cc88a',
    };
    const statusBg = {
      'Planning':  '#e9ecef',
      'On Going':  '#e3f0fd',
      'Selesai':   '#d1f2e4',
      'admin':     '#fde8e8',
      'manager':   '#d1f2e4',
    };

    const statusLabel = item.status
      ? `<span style="
            font-size:10px;font-weight:600;padding:2px 8px;border-radius:10px;
            background:${statusBg[item.status]??'#e9ecef'};
            color:${statusColors[item.status]??'#495057'}
         ">${item.status}</span>`
      : '';

    const progressBar = item.prog !== null
      ? `<div style="display:flex;align-items:center;gap:6px;margin-top:4px">
           <div style="flex:1;height:4px;background:#e9ecef;border-radius:2px;overflow:hidden">
             <div style="height:100%;width:${item.prog}%;background:${item.prog>=100?'#1cc88a':item.prog>=50?'#1A73E8':'#f4a100'};border-radius:2px"></div>
           </div>
           <span style="font-size:10px;color:#aaa;min-width:26px">${item.prog}%</span>
         </div>`
      : '';

    const hl = (str) => {
      if (!str) return '';
      const re = new RegExp(`(${escRegex(query)})`, 'gi');
      return escHtml(str).replace(re, '<mark style="background:#fff3cd;color:#212529;border-radius:2px;padding:0 1px">$1</mark>');
    };

    return `
      <a href="${escHtml(item.url)}" style="
         display:block;padding:8px 14px;text-decoration:none;color:inherit;
         transition:background .15s;border-radius:0
      " onmouseover="this.style.background='#f8f9fb'" onmouseout="this.style.background=''"
      onclick="closeSearch()">
        <div style="display:flex;align-items:flex-start;gap:10px">
          <div style="font-size:18px;margin-top:1px;flex-shrink:0">${item.icon}</div>
          <div style="flex:1;min-width:0">
            <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap">
              <span style="font-size:13px;font-weight:600;color:#212529">${hl(item.title)}</span>
              ${statusLabel}
              ${item.meta ? `<span style="font-size:11px;color:#aaa;margin-left:auto">${escHtml(item.meta)}</span>` : ''}
            </div>
            <div style="font-size:12px;color:#888;margin-top:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
              ${hl(item.subtitle)}
            </div>
            ${progressBar}
          </div>
        </div>
      </a>`;
  }

  /* ── UTILS ── */
  function escHtml(s) {
    if (!s && s !== 0) return '';
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
  }
  function escRegex(s) {
    return s.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
  }
  function show() { dropdown.style.display = 'block'; }
  function hide() { dropdown.style.display = 'none';  }

  window.closeSearch = function () { hide(); input.value = ''; };

  /* ── FETCH ── */
  function doSearch(q) {
    if (q === lastQ) return;
    lastQ = q;

    if (q.length < 2) { hide(); return; }

    // Loading state
    dropdown.innerHTML = `
      <div style="padding:24px;text-align:center;color:#aaa">
        <div style="font-size:13px">⏳ Mencari <strong style="color:#212529">"${escHtml(q)}"</strong>...</div>
      </div>`;
    show();

    fetch(`search.php?q=${encodeURIComponent(q)}`)
      .then(r => r.json())
      .then(render)
      .catch(() => {
        dropdown.innerHTML = `<div style="padding:20px;text-align:center;color:#e74a3b;font-size:13px">❌ Gagal melakukan pencarian</div>`;
        show();
      });
  }

  /* ── EVENTS ── */
  input.addEventListener('input', function () {
    clearTimeout(timer);
    const q = this.value.trim();
    if (q.length < 2) { hide(); lastQ = ''; return; }
    timer = setTimeout(() => doSearch(q), 280); // debounce 280ms
  });

  input.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') { closeSearch(); }
    if (e.key === 'Enter') {
      e.preventDefault();
      const q = this.value.trim();
      if (q) window.location.href = `proyek.php?search=${encodeURIComponent(q)}`;
    }
  });

  // Tutup dropdown kalau klik di luar
  document.addEventListener('click', function (e) {
    if (!searchWrap.contains(e.target)) hide();
  });

  // Buka lagi kalau fokus & ada value
  input.addEventListener('focus', function () {
    if (this.value.trim().length >= 2 && dropdown.innerHTML.trim()) show();
  });

})();