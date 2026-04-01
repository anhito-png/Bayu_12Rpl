<?php include "template/header.php"; ?>
<?php include "template/menu.php"; ?>

<!-- ══ PAGE BODY ══════════════════════════════════════════ -->
<div class="page-body">

<style>
  /* Page content */
  .page-content { padding: 28px 28px 0; flex: 1; }

  /* Page header */
  .page-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    margin-bottom: 28px;
    flex-wrap: wrap;
    gap: 16px;
  }
  .page-title {
    font-family: var(--font-display);
    font-size: 24px;
    font-weight: 700;
    color: var(--text-primary);
    letter-spacing: -0.5px;
  }
  .page-subtitle { font-size: 13px; color: var(--text-muted); margin-top: 3px; }
  .breadcrumb {
    display: flex; align-items: center; gap: 6px;
    list-style: none; padding: 0; margin: 0;
    font-size: 12.5px;
  }
  .breadcrumb-item a { color: var(--text-muted); text-decoration: none; }
  .breadcrumb-item a:hover { color: var(--accent); }
  .breadcrumb-item + .breadcrumb-item::before { content: '/'; color: var(--text-dim); }
  .breadcrumb-item.active { color: var(--accent); }

  /* Stat cards */
  .stat-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 16px;
    margin-bottom: 24px;
  }
  .stat-card {
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 20px;
    position: relative;
    overflow: hidden;
    transition: var(--transition);
    cursor: default;
  }
  .stat-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    background: var(--card-accent);
    border-radius: var(--radius) var(--radius) 0 0;
  }
  .stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 40px rgba(0,0,0,0.25);
    border-color: rgba(255,255,255,0.1);
  }
  .stat-top { display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 16px; }
  .stat-label { font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.07em; color: var(--text-muted); }
  .stat-icon {
    width: 40px; height: 40px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 18px;
    background: var(--card-accent-bg);
    color: var(--card-accent);
  }
  .stat-value {
    font-family: var(--font-display);
    font-size: 28px;
    font-weight: 700;
    color: var(--text-primary);
    letter-spacing: -1px;
    line-height: 1;
  }
  .stat-change {
    display: inline-flex; align-items: center; gap: 4px;
    font-size: 12px; font-weight: 500;
    padding: 3px 8px;
    border-radius: 99px;
    margin-top: 8px;
  }
  .stat-change.up   { background: rgba(52,211,153,0.12); color: #34d399; }
  .stat-change.down { background: rgba(242,91,91,0.12);  color: #f25b5b; }
  .stat-sparkline { margin-top: 14px; }

  /* Cards */
  .dash-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 16px;
    margin-bottom: 24px;
  }
  @media (max-width: 960px) { .dash-grid { grid-template-columns: 1fr; } }

  .dash-card {
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    overflow: hidden;
  }
  .dash-card-header {
    display: flex; align-items: center; justify-content: space-between;
    padding: 18px 20px 14px;
    border-bottom: 1px solid var(--border);
  }
  .dash-card-title {
    font-family: var(--font-display);
    font-size: 15px;
    font-weight: 700;
    color: var(--text-primary);
  }
  .dash-card-sub { font-size: 12px; color: var(--text-muted); margin-top: 2px; }
  .dash-card-body { padding: 20px; }

  /* Legend */
  .chart-legend { display: flex; gap: 16px; flex-wrap: wrap; }
  .legend-dot {
    width: 8px; height: 8px;
    border-radius: 50%;
    flex-shrink: 0;
  }
  .legend-item { display: flex; align-items: center; gap: 6px; font-size: 12px; color: var(--text-muted); }

  /* Activity list */
  .activity-list { display: flex; flex-direction: column; gap: 0; }
  .activity-item {
    display: flex; align-items: flex-start; gap: 12px;
    padding: 14px 0;
    border-bottom: 1px solid var(--border);
  }
  .activity-item:last-child { border-bottom: none; }
  .activity-dot {
    width: 36px; height: 36px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 14px;
    flex-shrink: 0;
  }
  .activity-text { font-size: 13px; color: var(--text-primary); }
  .activity-meta { font-size: 11.5px; color: var(--text-muted); margin-top: 3px; }

  /* Table card */
  .table-card {
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    overflow: hidden;
    margin-bottom: 24px;
  }
  .data-table { width: 100%; border-collapse: collapse; }
  .data-table th {
    padding: 11px 18px;
    text-align: left;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: var(--text-dim);
    background: var(--bg-elevated);
    border-bottom: 1px solid var(--border);
  }
  .data-table td {
    padding: 13px 18px;
    font-size: 13.5px;
    color: var(--text-muted);
    border-bottom: 1px solid rgba(255,255,255,0.03);
    vertical-align: middle;
  }
  .data-table tbody tr:last-child td { border-bottom: none; }
  .data-table tbody tr:hover td { background: rgba(255,255,255,0.02); color: var(--text-primary); }

  .badge-pill {
    display: inline-flex; align-items: center;
    padding: 3px 10px;
    border-radius: 99px;
    font-size: 11px;
    font-weight: 600;
  }
  .badge-success { background: rgba(52,211,153,0.12); color: #34d399; }
  .badge-warn    { background: rgba(245,166,35,0.12);  color: #f5a623; }
  .badge-info    { background: rgba(79,124,255,0.12);  color: var(--accent); }

  .map-container { height: 220px; }

  /* Quick actions */
  .quick-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
    gap: 12px;
    margin-bottom: 24px;
  }
  .quick-btn {
    display: flex; flex-direction: column; align-items: center; gap: 10px;
    padding: 18px 12px;
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    color: var(--text-muted);
    text-decoration: none;
    font-size: 13px;
    font-weight: 500;
    transition: var(--transition);
    text-align: center;
  }
  .quick-btn:hover {
    border-color: var(--accent);
    background: var(--accent-glow);
    color: var(--accent);
    transform: translateY(-2px);
  }
  .quick-btn i { font-size: 22px; }
</style>

<main class="page-content">

  <!-- Page Header -->
  <div class="page-header">
    <div>
      <h1 class="page-title">Dashboard</h1>
      <p class="page-subtitle">Selamat datang kembali, Alexander 👋</p>
    </div>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="#">Beranda</a></li>
      <li class="breadcrumb-item active">Dashboard</li>
    </ol>
  </div>

  <!-- Stat Cards -->
  <div class="stat-grid">
    <div class="stat-card" style="--card-accent:#4f7cff;--card-accent-bg:rgba(79,124,255,0.12)">
      <div class="stat-top">
        <div class="stat-label">Total Berita</div>
        <div class="stat-icon"><i class="bi bi-newspaper"></i></div>
      </div>
      <div class="stat-value">148</div>
      <span class="stat-change up"><i class="bi bi-arrow-up-short"></i>12% bulan ini</span>
      <div class="stat-sparkline" id="sparkline-1"></div>
    </div>

    <div class="stat-card" style="--card-accent:#a78bfa;--card-accent-bg:rgba(167,139,250,0.12)">
      <div class="stat-top">
        <div class="stat-label">Galeri</div>
        <div class="stat-icon"><i class="bi bi-images"></i></div>
      </div>
      <div class="stat-value">64</div>
      <span class="stat-change up"><i class="bi bi-arrow-up-short"></i>8 baru</span>
      <div class="stat-sparkline" id="sparkline-2"></div>
    </div>

    <div class="stat-card" style="--card-accent:#34d399;--card-accent-bg:rgba(52,211,153,0.12)">
      <div class="stat-top">
        <div class="stat-label">Guru Aktif</div>
        <div class="stat-icon"><i class="bi bi-person-badge"></i></div>
      </div>
      <div class="stat-value">32</div>
      <span class="stat-change down"><i class="bi bi-arrow-down-short"></i>2 cuti</span>
      <div class="stat-sparkline" id="sparkline-3"></div>
    </div>

    <div class="stat-card" style="--card-accent:#f5a623;--card-accent-bg:rgba(245,166,35,0.12)">
      <div class="stat-top">
        <div class="stat-label">Pesan Masuk</div>
        <div class="stat-icon" style="color:#f5a623"><i class="bi bi-chat-dots"></i></div>
      </div>
      <div class="stat-value">17</div>
      <span class="stat-change up" style="background:rgba(245,166,35,0.1);color:#f5a623"><i class="bi bi-arrow-up-short"></i>5 belum dibaca</span>
    </div>
  </div>

  <!-- Charts Row -->
  <div class="dash-grid">
    <!-- Revenue chart -->
    <div class="dash-card">
      <div class="dash-card-header">
        <div>
          <div class="dash-card-title">Statistik Kunjungan</div>
          <div class="dash-card-sub">Performa 7 bulan terakhir</div>
        </div>
        <div class="chart-legend">
          <div class="legend-item"><div class="legend-dot" style="background:#4f7cff"></div>Berita</div>
          <div class="legend-item"><div class="legend-dot" style="background:#a78bfa"></div>Galeri</div>
        </div>
      </div>
      <div class="dash-card-body">
        <div id="revenue-chart"></div>
      </div>
    </div>

    <!-- Activity -->
    <div class="dash-card">
      <div class="dash-card-header">
        <div>
          <div class="dash-card-title">Aktivitas Terbaru</div>
          <div class="dash-card-sub">Update hari ini</div>
        </div>
      </div>
      <div class="dash-card-body" style="padding:0 20px">
        <div class="activity-list">
          <div class="activity-item">
            <div class="activity-dot" style="background:rgba(79,124,255,0.12);color:var(--accent)"><i class="bi bi-newspaper"></i></div>
            <div>
              <div class="activity-text">Berita baru ditambahkan</div>
              <div class="activity-meta"><i class="bi bi-clock me-1"></i>10 menit lalu · Ahmad</div>
            </div>
          </div>
          <div class="activity-item">
            <div class="activity-dot" style="background:rgba(52,211,153,0.12);color:#34d399"><i class="bi bi-person-plus"></i></div>
            <div>
              <div class="activity-text">Guru baru didaftarkan</div>
              <div class="activity-meta"><i class="bi bi-clock me-1"></i>1 jam lalu · Sistem</div>
            </div>
          </div>
          <div class="activity-item">
            <div class="activity-dot" style="background:rgba(167,139,250,0.12);color:#a78bfa"><i class="bi bi-image"></i></div>
            <div>
              <div class="activity-text">5 foto galeri diunggah</div>
              <div class="activity-meta"><i class="bi bi-clock me-1"></i>2 jam lalu · Budi</div>
            </div>
          </div>
          <div class="activity-item">
            <div class="activity-dot" style="background:rgba(245,166,35,0.12);color:#f5a623"><i class="bi bi-chat-dots"></i></div>
            <div>
              <div class="activity-text">3 pesan kontak masuk</div>
              <div class="activity-meta"><i class="bi bi-clock me-1"></i>4 jam lalu · Sistem</div>
            </div>
          </div>
          <div class="activity-item">
            <div class="activity-dot" style="background:rgba(242,91,91,0.12);color:#f25b5b"><i class="bi bi-trash"></i></div>
            <div>
              <div class="activity-text">Berita lama dihapus</div>
              <div class="activity-meta"><i class="bi bi-clock me-1"></i>Kemarin · Admin</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Quick Actions -->
  <div style="margin-bottom:16px">
    <div class="dash-card-title" style="margin-bottom:14px">Aksi Cepat</div>
  </div>
  <div class="quick-grid">
    <a href="input_berita.php" class="quick-btn"><i class="bi bi-plus-circle"></i>Tambah Berita</a>
    <a href="input_galeri.php" class="quick-btn"><i class="bi bi-image-fill"></i>Upload Galeri</a>
    <a href="input_guru.php"   class="quick-btn"><i class="bi bi-person-plus"></i>Tambah Guru</a>
    <a href="data_kontak.php"  class="quick-btn"><i class="bi bi-inbox"></i>Lihat Kontak</a>
    <a href="input_profil.php" class="quick-btn"><i class="bi bi-building"></i>Edit Profil</a>
  </div>

  <!-- Data Table -->
  <div class="table-card">
    <div class="dash-card-header">
      <div>
        <div class="dash-card-title">Berita Terbaru</div>
        <div class="dash-card-sub">5 entri terbaru</div>
      </div>
      <a href="data_berita.php" style="font-size:13px;color:var(--accent);text-decoration:none">
        Lihat Semua <i class="bi bi-arrow-right"></i>
      </a>
    </div>
    <table class="data-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Judul</th>
          <th>Kategori</th>
          <th>Tanggal</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <tr><td>1</td><td>Pengumuman Ujian Semester</td><td>Akademik</td><td>31 Mar 2026</td><td><span class="badge-pill badge-success">Aktif</span></td></tr>
        <tr><td>2</td><td>Kegiatan Pramuka Akhir Tahun</td><td>Kegiatan</td><td>28 Mar 2026</td><td><span class="badge-pill badge-success">Aktif</span></td></tr>
        <tr><td>3</td><td>Pendaftaran Siswa Baru 2026</td><td>Pendaftaran</td><td>25 Mar 2026</td><td><span class="badge-pill badge-warn">Draft</span></td></tr>
        <tr><td>4</td><td>Hasil Lomba Sains Nasional</td><td>Prestasi</td><td>20 Mar 2026</td><td><span class="badge-pill badge-success">Aktif</span></td></tr>
        <tr><td>5</td><td>Libur Idul Fitri 2026</td><td>Informasi</td><td>15 Mar 2026</td><td><span class="badge-pill badge-info">Terjadwal</span></td></tr>
      </tbody>
    </table>
  </div>

</main>

<?php include "template/footer.php"; ?>