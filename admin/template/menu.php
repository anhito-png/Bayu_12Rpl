<!-- ══ SIDEBAR ══════════════════════════════════════════════ -->
<style>
  .app-sidebar {
    position: fixed;
    top: var(--header-h);
    left: 0;
    bottom: 0;
    width: var(--sidebar-w);
    background: var(--bg-surface);
    border-right: 1px solid var(--border);
    display: flex;
    flex-direction: column;
    z-index: 900;
  
    overflow: hidden;
    transition: transform var(--transition);
  }

  /* Brand */
  .sidebar-brand {
    padding: 20px 20px 16px;
    border-bottom: 1px solid var(--border);
    flex-shrink: 0;
  }
  .sidebar-brand a {
    display: flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
  }
  .brand-icon {
    width: 36px; height: 36px;
    background: var(--accent);
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
    box-shadow: 0 4px 16px rgba(79,124,255,0.35);
  }
  .brand-text {
    font-family: var(--font-display);
    font-size: 17px;
    font-weight: 700;
    color: var(--text-primary);
    letter-spacing: -0.3px;
  }
  .brand-text em {
    font-style: normal;
    color: var(--accent);
  }

  /* User card */
  .sidebar-user {
    padding: 14px 20px;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    gap: 10px;
    flex-shrink: 0;
  }
  .sidebar-user-avatar {
    width: 38px; height: 38px;
    border-radius: 10px;
    object-fit: cover;
    border: 2px solid rgba(79,124,255,0.3);
  }
  .sidebar-user-name { font-size: 13px; font-weight: 600; color: var(--text-primary); }
  .sidebar-user-role { font-size: 11px; color: var(--text-muted); }
  .sidebar-user-status {
    width: 8px; height: 8px;
    background: var(--accent-3);
    border-radius: 50%;
    border: 1.5px solid var(--bg-surface);
    position: absolute;
    bottom: 2px; right: 2px;
  }

  /* Nav */
  .sidebar-scroll {
    flex: 1;
    overflow-y: auto;
    padding: 14px 12px;
  }

  .nav-section-label {
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--text-dim);
    padding: 10px 8px 6px;
  }

  .nav-item { list-style: none; margin-bottom: 2px; }

  .nav-link-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 9px 10px;
    border-radius: var(--radius-sm);
    color: var(--text-muted);
    text-decoration: none;
    font-size: 13.5px;
    font-weight: 500;
    transition: var(--transition);
    cursor: pointer;
    position: relative;
    border: 1px solid transparent;
  }
  .nav-link-item:hover {
    background: rgba(255,255,255,0.04);
    color: var(--text-primary);
  }
  .nav-link-item.active {
    background: var(--accent-glow);
    color: var(--accent);
    border-color: rgba(79,124,255,0.2);
    font-weight: 600;
  }
  .nav-link-item.active .nav-icon-wrap { color: var(--accent); }

  .nav-icon-wrap {
    width: 30px; height: 30px;
    display: flex; align-items: center; justify-content: center;
    border-radius: 8px;
    font-size: 15px;
    flex-shrink: 0;
    background: rgba(255,255,255,0.04);
    transition: var(--transition);
  }
  .nav-link-item:hover .nav-icon-wrap,
  .nav-link-item.active .nav-icon-wrap {
    background: var(--accent-glow);
  }

  .nav-arrow {
    margin-left: auto;
    font-size: 11px;
    transition: transform var(--transition);
    color: var(--text-dim);
  }
  .nav-link-item[aria-expanded="true"] .nav-arrow { transform: rotate(90deg); }

  /* Treeview sub */
  .nav-treeview {
    list-style: none;
    padding: 3px 0 3px 20px;
    margin: 0;
  }
  .nav-treeview .nav-link-item {
    font-size: 13px;
    padding: 7px 10px;
    color: var(--text-muted);
  }
  .nav-treeview .nav-link-item::before {
    content: '';
    width: 6px; height: 6px;
    border-radius: 50%;
    background: var(--text-dim);
    flex-shrink: 0;
    transition: var(--transition);
  }
  .nav-treeview .nav-link-item:hover::before,
  .nav-treeview .nav-link-item.active::before {
    background: var(--accent);
  }

  /* Logout */
  .sidebar-logout {
    padding: 12px;
    border-top: 1px solid var(--border);
    flex-shrink: 0;
  }
  .logout-btn {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 9px 12px;
    border-radius: var(--radius-sm);
    background: rgba(242,91,91,0.08);
    border: 1px solid rgba(242,91,91,0.15);
    color: #f25b5b;
    text-decoration: none;
    font-size: 13.5px;
    font-weight: 500;
    transition: var(--transition);
    width: 100%;
  }
  .logout-btn:hover {
    background: rgba(242,91,91,0.15);
    border-color: rgba(242,91,91,0.3);
  }

  /* Collapse */
  .collapse { display: none; }
  .collapse.show { display: block; }
</style>

<aside class="app-sidebar">

  <!-- Brand -->
  <div class="sidebar-brand">
    <a href="hal_admin.php">
      <div class="brand-icon">🎓</div>
      <span class="brand-text">Admin<em>.</em></span>
    </a>
  </div>

  <!-- User card -->
  <div class="sidebar-user">
    <div style="position:relative;flex-shrink:0">
      <img src="./assets/img/user2-160x160.jpg" class="sidebar-user-avatar" alt="User" />
      <div class="sidebar-user-status"></div>
    </div>
    <div>
      <div class="sidebar-user-name">Bayu Setiawan</div>
      <div class="sidebar-user-role">Administrator</div>
    </div>
  </div>

  <!-- Navigation -->
  <div class="sidebar-scroll">

    <div class="nav-section-label">Utama</div>
    <ul style="list-style:none;padding:0;margin:0">

      <!-- Dashboard -->
      <li class="nav-item">
        <a href="hal_admin.php" class="nav-link-item active">
          <span class="nav-icon-wrap"><i class="bi bi-grid-1x2"></i></span>
          Dashboard
        </a>
      </li>

    </ul>

    <div class="nav-section-label" style="margin-top:8px">Konten</div>
    <ul style="list-style:none;padding:0;margin:0">

      <!-- Berita -->
      <li class="nav-item">
        <a href="#berita-sub" class="nav-link-item" data-bs-toggle="collapse" role="button" aria-expanded="false">
          <span class="nav-icon-wrap"><i class="bi bi-newspaper"></i></span>
          Berita
          <i class="bi bi-chevron-right nav-arrow"></i>
        </a>
        <div class="collapse" id="berita-sub">
          <ul class="nav-treeview">
            <li class="nav-item"><a href="input_berita.php" class="nav-link-item">Tambah Berita</a></li>
            <li class="nav-item"><a href="data_berita.php"  class="nav-link-item">Data Berita</a></li>
          </ul>
        </div>
      </li>

      <!-- Galeri -->
      <li class="nav-item">
        <a href="#galeri-sub" class="nav-link-item" data-bs-toggle="collapse" role="button" aria-expanded="false">
          <span class="nav-icon-wrap"><i class="bi bi-images"></i></span>
          Galeri
          <i class="bi bi-chevron-right nav-arrow"></i>
        </a>
        <div class="collapse" id="galeri-sub">
          <ul class="nav-treeview">
            <li class="nav-item"><a href="input_galeri.php" class="nav-link-item">Tambah Galeri</a></li>
            <li class="nav-item"><a href="data_galeri.php"  class="nav-link-item">Data Galeri</a></li>
          </ul>
        </div>
      </li>

    </ul>

    <div class="nav-section-label" style="margin-top:8px">Data</div>
    <ul style="list-style:none;padding:0;margin:0">

      <!-- Guru -->
      <li class="nav-item">
        <a href="#guru-sub" class="nav-link-item" data-bs-toggle="collapse" role="button" aria-expanded="false">
          <span class="nav-icon-wrap"><i class="bi bi-person-badge"></i></span>
          Guru
          <i class="bi bi-chevron-right nav-arrow"></i>
        </a>
        <div class="collapse" id="guru-sub">
          <ul class="nav-treeview">
            <li class="nav-item"><a href="input_guru.php" class="nav-link-item">Tambah Guru</a></li>
            <li class="nav-item"><a href="data_guru.php"  class="nav-link-item">Data Guru</a></li>
          </ul>
        </div>
      </li>

      <!-- Kontak -->
      <li class="nav-item">
        <a href="#kontak-sub" class="nav-link-item" data-bs-toggle="collapse" role="button" aria-expanded="false">
          <span class="nav-icon-wrap"><i class="bi bi-telephone"></i></span>
          Kontak
          <i class="bi bi-chevron-right nav-arrow"></i>
        </a>
        <div class="collapse" id="kontak-sub">
          <ul class="nav-treeview">
            <li class="nav-item"><a href="input_kontak.php" class="nav-link-item">Tambah Kontak</a></li>
            <li class="nav-item"><a href="data_kontak.php"  class="nav-link-item">Data Kontak</a></li>
          </ul>
        </div>
      </li>

      <!-- Profil Sekolah -->
      <li class="nav-item">
        <a href="#profil-sub" class="nav-link-item" data-bs-toggle="collapse" role="button" aria-expanded="false">
          <span class="nav-icon-wrap"><i class="bi bi-building"></i></span>
          Profil Sekolah
          <i class="bi bi-chevron-right nav-arrow"></i>
        </a>
        <div class="collapse" id="profil-sub">
          <ul class="nav-treeview">
            <li class="nav-item"><a href="input_profil.php" class="nav-link-item">Tambah Profil</a></li>
            <li class="nav-item"><a href="data_profil.php"  class="nav-link-item">Data Profil</a></li>
          </ul>
        </div>
      </li>

    </ul>
  </div>

  <!-- Logout -->
  <div class="sidebar-logout">
    <a href="logout.php" class="logout-btn">
      <i class="bi bi-box-arrow-right"></i>
      Keluar dari Sistem
    </a>
  </div>

</aside>

<!-- Sidebar Bootstrap JS (collapse) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script>
  // Sync chevron with collapse state
  document.querySelectorAll('[data-bs-toggle="collapse"]').forEach(function(trigger) {
    var target = document.querySelector(trigger.getAttribute('href'));
    if (!target) return;
    target.addEventListener('show.bs.collapse', function() { trigger.setAttribute('aria-expanded','true'); });
    target.addEventListener('hide.bs.collapse', function() { trigger.setAttribute('aria-expanded','false'); });
  });
</script>