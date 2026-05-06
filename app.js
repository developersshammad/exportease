// ExportEase - Main JavaScript

document.addEventListener('DOMContentLoaded', function () {

  // ── Mobile Sidebar Toggle ──
  const sidebar  = document.querySelector('.sidebar');
  const overlay  = document.querySelector('.sidebar-overlay');
  const menuBtn  = document.querySelector('.mobile-menu-btn');
  const closeBtn = document.querySelector('.sidebar-close');

  function openSidebar() {
    sidebar?.classList.add('open');
    overlay?.classList.add('visible');
    document.body.style.overflow = 'hidden';
  }
  function closeSidebar() {
    sidebar?.classList.remove('open');
    overlay?.classList.remove('visible');
    document.body.style.overflow = '';
  }
  menuBtn?.addEventListener('click', openSidebar);
  closeBtn?.addEventListener('click', closeSidebar);
  overlay?.addEventListener('click', closeSidebar);

  // ── Auto-dismiss alerts ──
  document.querySelectorAll('.alert').forEach(alert => {
    setTimeout(() => {
      alert.style.transition = 'opacity 0.5s';
      alert.style.opacity = '0';
      setTimeout(() => alert.remove(), 500);
    }, 4000);
  });

  // ── Tabs ──
  document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', function () {
      const group = this.closest('[data-tabs]') || document;
      group.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
      group.querySelectorAll('.tab-pane').forEach(p => p.style.display = 'none');
      this.classList.add('active');
      const target = document.querySelector(this.dataset.target);
      if (target) target.style.display = 'block';
    });
  });
  // Show first tab by default
  document.querySelectorAll('.tabs').forEach(tabs => {
    const first = tabs.querySelector('.tab-btn');
    if (first && !tabs.querySelector('.tab-btn.active')) {
      first.click();
    }
  });

  // ── Export Form: quantity update ──
  const qtyInput   = document.getElementById('quantity');
  const unitPrice  = document.getElementById('unit_price_display');
  const totalPreview = document.getElementById('total_preview');

  if (qtyInput && unitPrice) {
    qtyInput.addEventListener('input', function () {
      const price = parseFloat(unitPrice.dataset.price || 0);
      const qty   = parseInt(this.value) || 1;
      if (totalPreview) totalPreview.textContent = '$' + (price * qty).toFixed(2);
    });
  }

  // ── Product info fetch on change ──
  const productSelect = document.getElementById('product_id');
  const productInfo   = document.getElementById('product-info');

  if (productSelect && productInfo) {
    productSelect.addEventListener('change', function () {
      const option = this.options[this.selectedIndex];
      if (this.value) {
        productInfo.style.display = 'flex';
        productInfo.querySelector('.p-name').textContent  = option.text;
        productInfo.querySelector('.p-price').textContent = '$' + parseFloat(option.dataset.price || 0).toFixed(2);
        productInfo.querySelector('.p-unit').textContent  = '/' + (option.dataset.unit || 'unit');
        productInfo.querySelector('.p-cat').textContent   = option.dataset.category || '';
        productInfo.querySelector('.p-hs').textContent    = option.dataset.hs || '';
        if (unitPrice) unitPrice.dataset.price = option.dataset.price || 0;
        if (qtyInput)  qtyInput.dispatchEvent(new Event('input'));
      } else {
        productInfo.style.display = 'none';
      }
    });
  }

  // ── Country flag emoji ──
  function countryToFlag(code) {
    if (!code || code.length !== 3) return '🌐';
    const twoLetter = {
      'USA': 'US', 'GBR': 'GB', 'DEU': 'DE', 'UAE': 'AE', 'CHN': 'CN',
      'SAU': 'SA', 'CAN': 'CA', 'AUS': 'AU', 'FRA': 'FR', 'JPN': 'JP',
      'NLD': 'NL', 'TUR': 'TR'
    };
    const cc = twoLetter[code];
    if (!cc) return '🌐';
    return cc.toUpperCase().replace(/./g, c => String.fromCodePoint(c.charCodeAt(0) + 127397));
  }

  document.querySelectorAll('[data-country-code]').forEach(el => {
    el.textContent = countryToFlag(el.dataset.countryCode);
  });

  // ── Number formatting on load ──
  document.querySelectorAll('[data-format-currency]').forEach(el => {
    const val = parseFloat(el.textContent);
    if (!isNaN(val)) el.textContent = '$' + val.toFixed(2);
  });

  // ── Confirm delete ──
  document.querySelectorAll('[data-confirm]').forEach(btn => {
    btn.addEventListener('click', function (e) {
      if (!confirm(this.dataset.confirm || 'Are you sure?')) {
        e.preventDefault();
      }
    });
  });

  // ── Admin table search ──
  const searchInput = document.getElementById('table-search');
  const tableBody   = document.querySelector('[data-searchable]');
  if (searchInput && tableBody) {
    searchInput.addEventListener('input', function () {
      const q = this.value.toLowerCase();
      tableBody.querySelectorAll('tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
      });
    });
  }

  // ── Cost calculator live update ──
  const calcForm    = document.getElementById('calc-form');
  const calcResult  = document.getElementById('calc-result');
  if (calcForm) {
    calcForm.addEventListener('submit', function (e) {
      e.preventDefault();
      const fd  = new FormData(this);
      calcResult?.classList.remove('d-none');
      calcResult && (calcResult.innerHTML = '<div style="text-align:center;padding:20px;color:#666">⏳ Calculating...</div>');
      fetch('get_estimate.php', { method: 'POST', body: fd })
        .then(r => r.json())
        .then(data => {
          if (calcResult && data.html) calcResult.innerHTML = data.html;
        })
        .catch(() => {
          if (calcResult) calcResult.innerHTML = '<div class="alert alert-danger">Failed to fetch estimate.</div>';
        });
    });
  }

  // ── Print button ──
  document.querySelectorAll('.btn-print').forEach(btn => {
    btn.addEventListener('click', () => window.print());
  });

  // ── Animate numbers ──
  function animateNumber(el) {
    const target = parseFloat(el.dataset.target || el.textContent.replace(/[^0-9.]/g, ''));
    const isCurr = el.dataset.currency === 'true';
    const duration = 800;
    const start = performance.now();
    function step(now) {
      const progress = Math.min((now - start) / duration, 1);
      const ease     = 1 - Math.pow(1 - progress, 3);
      const value    = target * ease;
      el.textContent = isCurr ? '$' + value.toFixed(2) : Math.round(value).toLocaleString();
      if (progress < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
  }
  document.querySelectorAll('[data-animate-number]').forEach(animateNumber);

});
