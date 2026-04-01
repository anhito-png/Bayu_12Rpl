<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="color-scheme" content="dark" />
  <title>Admin Panel</title>

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Syne:wght@600;700;800&display=swap" rel="stylesheet">

  <!-- Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" crossorigin="anonymous" />

  <!-- OverlayScrollbars -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css" crossorigin="anonymous" />

  <!-- AdminLTE -->
  <link rel="stylesheet" href="./assets/dist/css/adminlte.css" />

  <!-- ApexCharts -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.css"
    integrity="sha256-4MX+61mt9NVvvuPjUWdUdyfZfxSB1/Rf9WtqRHgG5S0=" crossorigin="anonymous" />

  <!-- jsVectorMap -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/css/jsvectormap.min.css"
    integrity="sha256-+uGLJmmTKOqBr+2E6KDYs/NRsHxSkONXFHUL0fy2O/4=" crossorigin="anonymous" />

  <style>
    :root {
      --bg-base:       #0b0e17;
      --bg-surface:    #111520;
      --bg-elevated:   #161c2d;
      --bg-card:       #1a2035;
      --border:        rgba(255,255,255,0.06);
      --accent:        #4f7cff;
      --accent-glow:   rgba(79,124,255,0.18);
      --accent-2:      #a78bfa;
      --accent-3:      #34d399;
      --text-primary:  #e8ecf5;
      --text-muted:    #6b7594;
      --text-dim:      #3d4666;
      --radius:        14px;
      --radius-sm:     8px;
      --font-display:  'Syne', sans-serif;
      --font-body:     'DM Sans', sans-serif;
      --sidebar-w:     260px;
      --header-h:      62px;
      --transition:    0.22s cubic-bezier(0.4,0,0.2,1);
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    html, body {
      background: var(--bg-base);
      color: var(--text-primary);
      font-family: var(--font-body);
      font-size: 14px;
      line-height: 1.6;
      -webkit-font-smoothing: antialiased;
      min-height: 100vh;
    }

    /* ── SCROLLBAR ─────────────────────────── */
    ::-webkit-scrollbar { width: 5px; height: 5px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: var(--text-dim); border-radius: 99px; }

    /* ── LAYOUT ────────────────────────────── */
    .app-wrapper {
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    /* ── HEADER / NAVBAR ───────────────────── */
    .app-header {
      position: fixed;
      top: 0; left: 0; right: 0;
      height: var(--header-h);
      z-index: 1000;
      background: rgba(11,14,23,0.82) !important;
      backdrop-filter: blur(18px) saturate(1.6);
      -webkit-backdrop-filter: blur(18px) saturate(1.6);
      border-bottom: 1px solid var(--border) !important;
      display: flex;
      align-items: center;
      padding: 0 20px;
      gap: 12px;
    }

    .app-header .container-fluid {
      display: flex;
      align-items: center;
      width: 100%;
      padding: 0;
    }

    /* Sidebar toggle */
    .sidebar-toggle-btn {
      width: 36px; height: 36px;
      display: flex; align-items: center; justify-content: center;
      background: transparent;
      border: 1px solid var(--border);
      border-radius: var(--radius-sm);
      color: var(--text-muted);
      cursor: pointer;
      transition: var(--transition);
      font-size: 16px;
      text-decoration: none;
    }
    .sidebar-toggle-btn:hover {
      background: var(--accent-glow);
      border-color: var(--accent);
      color: var(--accent);
    }

    /* Brand in header (mobile) */
    .header-brand {
      font-family: var(--font-display);
      font-size: 17px;
      font-weight: 700;
      color: var(--text-primary);
      text-decoration: none;
      letter-spacing: -0.3px;
    }
    .header-brand span { color: var(--accent); }

    /* Nav pill links */
    .header-nav-link {
      color: var(--text-muted);
      text-decoration: none;
      font-size: 13px;
      font-weight: 500;
      padding: 5px 12px;
      border-radius: 99px;
      transition: var(--transition);
      display: flex; align-items: center; gap: 6px;
    }
    .header-nav-link:hover {
      color: var(--text-primary);
      background: rgba(255,255,255,0.05);
    }

    /* Icon action buttons */
    .icon-btn {
      position: relative;
      width: 36px; height: 36px;
      display: flex; align-items: center; justify-content: center;
      color: var(--text-muted);
      border-radius: var(--radius-sm);
      border: 1px solid transparent;
      text-decoration: none;
      transition: var(--transition);
      cursor: pointer;
      font-size: 16px;
    }
    .icon-btn:hover {
      color: var(--text-primary);
      background: rgba(255,255,255,0.05);
      border-color: var(--border);
    }

    /* Badge */
    .icon-badge {
      position: absolute;
      top: 4px; right: 4px;
      width: 16px; height: 16px;
      border-radius: 99px;
      font-size: 9px;
      font-weight: 700;
      display: flex; align-items: center; justify-content: center;
      border: 1.5px solid var(--bg-base);
      line-height: 1;
    }
    .badge-danger  { background: #f25b5b; color: #fff; }
    .badge-warning { background: #f5a623; color: #000; }

    /* Dropdowns */
    .dropdown-menu {
      background: var(--bg-elevated) !important;
      border: 1px solid var(--border) !important;
      border-radius: var(--radius) !important;
      box-shadow: 0 20px 60px rgba(0,0,0,0.5) !important;
      padding: 8px !important;
      min-width: 260px;
      animation: dropIn 0.18s ease;
    }
    @keyframes dropIn {
      from { opacity: 0; transform: translateY(-8px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    .dropdown-item {
      border-radius: var(--radius-sm) !important;
      color: var(--text-muted) !important;
      padding: 9px 12px !important;
      font-size: 13px;
      transition: var(--transition);
    }
    .dropdown-item:hover {
      background: rgba(79,124,255,0.1) !important;
      color: var(--text-primary) !important;
    }
    .dropdown-divider {
      border-color: var(--border) !important;
      margin: 4px 0 !important;
    }
    .dropdown-header-label {
      font-size: 11px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      color: var(--text-dim);
      padding: 6px 12px 4px;
    }

    /* Msg item */
    .msg-item { display: flex; align-items: center; gap: 10px; }
    .msg-avatar {
      width: 36px; height: 36px;
      border-radius: 10px;
      background: var(--bg-card);
      overflow: hidden; flex-shrink: 0;
      display: flex; align-items: center; justify-content: center;
      font-weight: 700; font-size: 13px; color: var(--accent);
    }
    .msg-avatar img { width: 100%; height: 100%; object-fit: cover; }
    .msg-name { font-size: 13px; font-weight: 500; color: var(--text-primary); }
    .msg-preview { font-size: 12px; color: var(--text-muted); }
    .msg-time { font-size: 11px; color: var(--text-dim); margin-top: 2px; }

    /* User menu */
    .user-trigger {
      display: flex; align-items: center; gap: 9px;
      text-decoration: none;
      padding: 5px 10px 5px 6px;
      border-radius: 99px;
      border: 1px solid var(--border);
      transition: var(--transition);
    }
    .user-trigger:hover { background: rgba(255,255,255,0.04); border-color: rgba(255,255,255,0.12); }
    .user-avatar {
      width: 28px; height: 28px;
      border-radius: 50%;
      object-fit: cover;
    }
    .user-name { font-size: 13px; font-weight: 500; color: var(--text-primary); }

    .user-dropdown-header {
      display: flex; align-items: center; gap: 12px;
      padding: 12px;
      border-bottom: 1px solid var(--border);
      margin-bottom: 8px;
    }
    .user-dropdown-avatar {
      width: 44px; height: 44px;
      border-radius: 12px; object-fit: cover;
    }
    .user-dropdown-name { font-weight: 600; font-size: 14px; color: var(--text-primary); }
    .user-dropdown-role { font-size: 12px; color: var(--text-muted); }

    .dropdown-footer-link {
      display: block;
      text-align: center;
      font-size: 12px;
      color: var(--accent);
      padding: 8px;
      border-top: 1px solid var(--border);
      margin-top: 4px;
      text-decoration: none;
    }
    .dropdown-footer-link:hover { color: #7fa3ff; }

    /* Signout btn inside dropdown */
    .btn-signout {
      width: 100%;
      background: rgba(242,91,91,0.1);
      border: 1px solid rgba(242,91,91,0.2);
      color: #f25b5b;
      border-radius: var(--radius-sm);
      padding: 8px 12px;
      font-size: 13px;
      cursor: pointer;
      transition: var(--transition);
      display: flex; align-items: center; gap: 8px;
      text-decoration: none;
      margin-top: 4px;
    }
    .btn-signout:hover { background: rgba(242,91,91,0.18); }

    /* ── MAIN CONTENT AREA ─────────────────── */
    .main-layout {
      display: flex;
      padding-top: var(--header-h);
      min-height: 100vh;
    }

    /* ── PAGE BODY ─────────────────────────── */
    .page-body {
      margin-left: var(--sidebar-w);
      flex: 1;
      min-height: calc(100vh - var(--header-h));
      display: flex;
      flex-direction: column;
      transition: margin-left var(--transition);
    }

    /* ── UTILITIES ─────────────────────────── */
    .ms-auto { margin-left: auto; }
    .d-flex   { display: flex; }
    .align-center { align-items: center; }
    .gap-8 { gap: 8px; }
    .gap-4 { gap: 4px; }
    .d-md-none { display: none; }
    @media (max-width: 768px) {
      .d-md-none { display: flex; }
      .d-md-show { display: none !important; }
      .page-body { margin-left: 0; }
    }
  </style>
</head>
<body>
<div class="app-wrapper">

  <!-- ══ HEADER ══════════════════════════════════════════════ -->
  <header class="app-header">
    <div class="container-fluid">

      <!-- Left -->
      <div class="d-flex align-center gap-8">
        <a href="#" class="sidebar-toggle-btn" data-lte-toggle="sidebar" title="Toggle Sidebar">
          <i class="bi bi-layout-sidebar"></i>
        </a>
        <a href="hal_admin.php" class="header-brand d-md-none">
          Admin<span>.</span>
        </a>
        <a href="#" class="header-nav-link d-md-show"><i class="bi bi-house"></i> Beranda</a>
        <a href="#" class="header-nav-link d-md-show"><i class="bi bi-headset"></i> Kontak</a>
      </div>

      <!-- Right -->
      <div class="d-flex align-center gap-8 ms-auto">

        <!-- Search -->
        <a href="#" class="icon-btn" title="Cari">
          <i class="bi bi-search"></i>
        </a>

        <!-- Messages -->
        <div class="dropdown">
          <a href="#" class="icon-btn" data-bs-toggle="dropdown" title="Pesan">
            <i class="bi bi-chat-dots"></i>
            <span class="icon-badge badge-danger">3</span>
          </a>
          <div class="dropdown-menu dropdown-menu-end">
            <div class="dropdown-header-label">Pesan Masuk</div>
            <?php
            $messages = [
              ['name'=>'Brad Diesel','preview'=>'Call me whenever you can...','time'=>'4 jam lalu','star'=>'danger','initial'=>'BD'],
              ['name'=>'John Pierce','preview'=>'I got your message bro','time'=>'4 jam lalu','star'=>'muted','initial'=>'JP'],
              ['name'=>'Nora Silvester','preview'=>'The subject goes here','time'=>'4 jam lalu','star'=>'warning','initial'=>'NS'],
            ];
            foreach($messages as $i => $m):
            ?>
            <?php if($i>0): ?><div class="dropdown-divider"></div><?php endif; ?>
            <a href="#" class="dropdown-item">
              <div class="msg-item">
                <div class="msg-avatar"><?= $m['initial'] ?></div>
                <div>
                  <div class="msg-name"><?= $m['name'] ?></div>
                  <div class="msg-preview"><?= $m['preview'] ?></div>
                  <div class="msg-time"><i class="bi bi-clock me-1"></i><?= $m['time'] ?></div>
                </div>
              </div>
            </a>
            <?php endforeach; ?>
            <a href="#" class="dropdown-footer-link">Lihat Semua Pesan <i class="bi bi-arrow-right"></i></a>
          </div>
        </div>

        <!-- Notifications -->
        <div class="dropdown">
          <a href="#" class="icon-btn" data-bs-toggle="dropdown" title="Notifikasi">
            <i class="bi bi-bell"></i>
            <span class="icon-badge badge-warning">15</span>
          </a>
          <div class="dropdown-menu dropdown-menu-end">
            <div class="dropdown-header-label">15 Notifikasi</div>
            <a href="#" class="dropdown-item"><i class="bi bi-envelope me-2" style="color:var(--accent)"></i>4 pesan baru<span style="float:right;font-size:11px;color:var(--text-dim)">3 mnt</span></a>
            <div class="dropdown-divider"></div>
            <a href="#" class="dropdown-item"><i class="bi bi-people me-2" style="color:var(--accent-2)"></i>8 permintaan teman<span style="float:right;font-size:11px;color:var(--text-dim)">12 jam</span></a>
            <div class="dropdown-divider"></div>
            <a href="#" class="dropdown-item"><i class="bi bi-file-earmark me-2" style="color:var(--accent-3)"></i>3 laporan baru<span style="float:right;font-size:11px;color:var(--text-dim)">2 hari</span></a>
            <a href="#" class="dropdown-footer-link">Lihat Semua <i class="bi bi-arrow-right"></i></a>
          </div>
        </div>

        <!-- Fullscreen -->
        <a href="#" class="icon-btn" data-lte-toggle="fullscreen" title="Layar Penuh">
          <i class="bi bi-arrows-fullscreen"></i>
        </a>

        <!-- User -->
        <div class="dropdown">
          <a href="#" class="user-trigger" data-bs-toggle="dropdown">
            <img src="./assets/img/user2-160x160.jpg" class="user-avatar" alt="User" />
            <span class="user-name d-md-show">Alexander</span>
            <i class="bi bi-chevron-down d-md-show" style="font-size:11px;color:var(--text-dim)"></i>
          </a>
          <div class="dropdown-menu dropdown-menu-end" style="min-width:220px">
            <div class="user-dropdown-header">
              <img src="./assets/img/user2-160x160.jpg" class="user-dropdown-avatar" alt="" />
              <div>
                <div class="user-dropdown-name">Alexander Pierce</div>
                <div class="user-dropdown-role">Web Developer</div>
              </div>
            </div>
            <a href="#" class="dropdown-item"><i class="bi bi-person me-2"></i> Profil Saya</a>
            <a href="#" class="dropdown-item"><i class="bi bi-gear me-2"></i> Pengaturan</a>
            <div class="dropdown-divider"></div>
            <a href="logout.php" class="btn-signout"><i class="bi bi-box-arrow-right"></i> Keluar</a>
          </div>
        </div>

      </div>
    </div>
  </header>

  <!-- Main layout wrapper -->
  <div class="main-layout">
    