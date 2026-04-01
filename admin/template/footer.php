</div><!-- end page-body -->
</div><!-- end main-layout -->

<!-- ══ FOOTER ══════════════════════════════════════════════ -->
<style>
  .app-footer {
    background: var(--bg-surface);
    border-top: 1px solid var(--border);
    padding: 14px 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 12.5px;
    color: var(--text-dim);
    flex-shrink: 0;
  }
  .footer-copy { display: flex; align-items: center; gap: 6px; }
  .footer-dot {
    width: 4px; height: 4px;
    background: var(--text-dim);
    border-radius: 50%;
  }
  .footer-brand {
    font-family: var(--font-display);
    color: var(--accent);
    font-weight: 700;
    font-size: 13px;
  }
  .footer-version {
    background: var(--bg-elevated);
    border: 1px solid var(--border);
    padding: 3px 9px;
    border-radius: 99px;
    font-size: 11px;
    color: var(--text-muted);
  }
  @media (max-width: 576px) {
    .footer-right { display: none; }
  }
</style>

<footer class="app-footer">
  <div class="footer-copy">
    <span class="footer-brand">Admin.</span>
    <div class="footer-dot"></div>
    <span>&copy; <?= date('Y') ?> Hak Cipta Dilindungi</span>
  </div>
  <div class="footer-right">
    <span class="footer-version">v1.0.0</span>
  </div>
</footer>

</div><!-- end app-wrapper -->

<!-- ══ SCRIPTS ══════════════════════════════════════════════ -->
<script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.min.js"
  integrity="sha256-+vh8GkaU7C9/wbSLIcwq82tQ2wTf44aOHA8HlBMwRI8=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/js/jsvectormap.min.js"
  integrity="sha256-/t1nN2956BT869E6H4V1dnt0X5pAQHPytli+1nTZm2Y=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/maps/world.js"
  integrity="sha256-XPpPaZlU8S/HWf7FZLAncLg2SAkP8ScUTII89x9D3lY=" crossorigin="anonymous"></script>
<script src="./js/adminlte.js"></script>

<script>
  // OverlayScrollbars on sidebar
  document.addEventListener('DOMContentLoaded', () => {
    const sw = document.querySelector('.sidebar-scroll');
    if (sw && window.OverlayScrollbarsGlobal?.OverlayScrollbars) {
      OverlayScrollbarsGlobal.OverlayScrollbars(sw, {
        scrollbars: { theme: 'os-theme-light', autoHide: 'leave', clickScroll: true },
      });
    }
  });

  // Revenue chart
  if (document.querySelector('#revenue-chart')) {
    new ApexCharts(document.querySelector('#revenue-chart'), {
      series: [
        { name: 'Barang Digital', data: [28,48,40,19,86,27,90] },
        { name: 'Elektronik',     data: [65,59,80,81,56,55,40] },
      ],
      chart: { height: 280, type: 'area', toolbar: { show: false }, background: 'transparent', foreColor: '#6b7594' },
      theme: { mode: 'dark' },
      colors: ['#4f7cff','#a78bfa'],
      legend: { show: false },
      dataLabels: { enabled: false },
      stroke: { curve: 'smooth', width: 2 },
      fill: { type: 'gradient', gradient: { opacityFrom: 0.3, opacityTo: 0 } },
      grid: { borderColor: 'rgba(255,255,255,0.04)', strokeDashArray: 4 },
      xaxis: {
        type: 'datetime',
        categories: ['2023-01-01','2023-02-01','2023-03-01','2023-04-01','2023-05-01','2023-06-01','2023-07-01'],
        axisBorder: { show: false }, axisTicks: { show: false },
      },
      tooltip: { theme: 'dark', x: { format: 'MMMM yyyy' } },
    }).render();
  }

  // World map
  if (document.querySelector('#world-map')) {
    new jsVectorMap({
      selector: '#world-map',
      map: 'world',
      backgroundColor: 'transparent',
      regionStyle: {
        initial: { fill: '#1a2035', stroke: '#0b0e17', strokeWidth: 0.5 },
        hover:   { fill: '#4f7cff', fillOpacity: 0.7 },
      },
    });
  }

  // Sparklines
  const spBase = {
    chart: { type: 'area', height: 48, sparkline: { enabled: true }, background: 'transparent' },
    stroke: { curve: 'smooth', width: 2 },
    fill: { type: 'gradient', gradient: { opacityFrom: 0.25, opacityTo: 0 } },
    yaxis: { min: 0 },
    theme: { mode: 'dark' },
    tooltip: { theme: 'dark' },
  };
  ['#sparkline-1','#sparkline-2','#sparkline-3'].forEach((sel, i) => {
    const el = document.querySelector(sel);
    if (!el) return;
    const colors = ['#4f7cff','#a78bfa','#34d399'];
    const data = [
      [1000,1200,920,927,931,1027,819,930,1021],
      [515,519,520,522,652,810,370,627,319,630,921],
      [15,19,20,22,33,27,31,27,19,30,21],
    ];
    new ApexCharts(el, { ...spBase, colors: [colors[i]], series: [{ data: data[i] }] }).render();
  });
</script>

</body>
</html>