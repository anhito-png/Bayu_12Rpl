<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login | Admin Panel</title>

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Syne:wght@600;700;800&display=swap" rel="stylesheet">

  <!-- Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" crossorigin="anonymous" />

  <style>
    :root {
      --bg-base:      #0b0e17;
      --bg-surface:   #111520;
      --bg-card:      #161c2d;
      --bg-elevated:  #1a2035;
      --border:       rgba(255,255,255,0.07);
      --accent:       #4f7cff;
      --accent-glow:  rgba(79,124,255,0.18);
      --accent-2:     #34d399;
      --text-primary: #e8ecf5;
      --text-muted:   #6b7594;
      --text-dim:     #3d4666;
      --radius:       16px;
      --radius-sm:    10px;
      --font-display: 'Syne', sans-serif;
      --font-body:    'DM Sans', sans-serif;
      --transition:   0.22s cubic-bezier(0.4,0,0.2,1);
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      background: var(--bg-base);
      font-family: var(--font-body);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      -webkit-font-smoothing: antialiased;
      position: relative;
      overflow: hidden;
    }

    /* Background blobs */
    .bg-blob {
      position: fixed;
      border-radius: 50%;
      filter: blur(90px);
      opacity: 0.12;
      pointer-events: none;
      z-index: 0;
    }
    .blob-1 { width: 500px; height: 500px; background: var(--accent); top: -120px; right: -100px; }
    .blob-2 { width: 400px; height: 400px; background: #a78bfa; bottom: -80px; left: -80px; }
    .blob-3 { width: 260px; height: 260px; background: var(--accent-2); top: 50%; left: 50%; transform: translate(-50%,-50%); opacity: 0.06; }

    /* Grid noise overlay */
    body::before {
      content: '';
      position: fixed; inset: 0;
      background-image:
        linear-gradient(rgba(255,255,255,0.015) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.015) 1px, transparent 1px);
      background-size: 40px 40px;
      z-index: 0;
      pointer-events: none;
    }

    /* ── CARD ────────────────────────────── */
    .login-wrapper {
      position: relative;
      z-index: 1;
      width: 100%;
      max-width: 440px;
      padding: 20px;
      animation: fadeUp 0.5s ease both;
    }
    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(24px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    .login-card {
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 36px 36px 32px;
      box-shadow: 0 40px 100px rgba(0,0,0,0.5), 0 0 0 1px rgba(255,255,255,0.03) inset;
    }

    /* Logo */
    .login-brand {
      text-align: center;
      margin-bottom: 28px;
    }
    .brand-icon {
      width: 52px; height: 52px;
      background: var(--accent);
      border-radius: 14px;
      display: inline-flex; align-items: center; justify-content: center;
      font-size: 24px;
      margin: 0 auto 14px;
      box-shadow: 0 8px 30px rgba(79,124,255,0.4);
    }
    .brand-title {
      font-family: var(--font-display);
      font-size: 22px;
      font-weight: 700;
      color: var(--text-primary);
      letter-spacing: -0.4px;
    }
    .brand-title em { font-style: normal; color: var(--accent); }
    .brand-sub {
      font-size: 13px;
      color: var(--text-muted);
      margin-top: 4px;
    }

    /* ── ROLE TOGGLE ─────────────────────── */
    .role-toggle {
      display: grid;
      grid-template-columns: 1fr 1fr;
      background: var(--bg-surface);
      border: 1px solid var(--border);
      border-radius: var(--radius-sm);
      padding: 4px;
      margin-bottom: 26px;
      gap: 4px;
    }
    .role-btn {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 7px;
      padding: 10px 12px;
      border-radius: 8px;
      font-size: 13.5px;
      font-weight: 500;
      color: var(--text-muted);
      cursor: pointer;
      transition: var(--transition);
      border: 1px solid transparent;
      background: transparent;
      font-family: var(--font-body);
      user-select: none;
    }
    .role-btn i { font-size: 15px; }
    .role-btn:hover { color: var(--text-primary); background: rgba(255,255,255,0.04); }
    .role-btn.active {
      background: var(--bg-card);
      color: var(--text-primary);
      border-color: var(--border);
      box-shadow: 0 2px 12px rgba(0,0,0,0.3);
    }
    .role-btn.active i { color: var(--accent); }

    /* Role badge shown inside form */
    .role-badge {
      display: inline-flex; align-items: center; gap: 6px;
      padding: 4px 12px;
      border-radius: 99px;
      font-size: 12px;
      font-weight: 600;
      margin-bottom: 18px;
      transition: var(--transition);
    }
    .role-badge.admin { background: rgba(79,124,255,0.12); color: var(--accent); border: 1px solid rgba(79,124,255,0.2); }
    .role-badge.user  { background: rgba(52,211,153,0.12); color: var(--accent-2); border: 1px solid rgba(52,211,153,0.2); }

    /* ── FORM ────────────────────────────── */
    .form-group { margin-bottom: 16px; }
    .form-label {
      display: block;
      font-size: 12.5px;
      font-weight: 600;
      color: var(--text-muted);
      margin-bottom: 6px;
      text-transform: uppercase;
      letter-spacing: 0.06em;
    }
    .input-wrap {
      position: relative;
      display: flex;
      align-items: center;
    }
    .input-icon {
      position: absolute;
      left: 13px;
      color: var(--text-dim);
      font-size: 15px;
      pointer-events: none;
      transition: var(--transition);
    }
    .form-input {
      width: 100%;
      background: var(--bg-elevated);
      border: 1px solid var(--border);
      border-radius: var(--radius-sm);
      color: var(--text-primary);
      font-family: var(--font-body);
      font-size: 14px;
      padding: 11px 42px 11px 38px;
      outline: none;
      transition: var(--transition);
    }
    .form-input::placeholder { color: var(--text-dim); }
    .form-input:focus {
      border-color: var(--accent);
      background: var(--bg-card);
      box-shadow: 0 0 0 3px var(--accent-glow);
    }
    .form-input:focus ~ .input-icon,
    .input-wrap:focus-within .input-icon { color: var(--accent); }

    /* Password toggle */
    .pwd-toggle {
      position: absolute;
      right: 13px;
      color: var(--text-dim);
      font-size: 15px;
      cursor: pointer;
      transition: var(--transition);
      background: none; border: none; padding: 0;
      line-height: 1;
    }
    .pwd-toggle:hover { color: var(--text-muted); }

    /* Remember me */
    .form-check-row {
      display: flex; align-items: center; justify-content: space-between;
      margin-bottom: 22px;
      font-size: 13px;
    }
    .check-label {
      display: flex; align-items: center; gap: 8px;
      color: var(--text-muted);
      cursor: pointer;
      user-select: none;
    }
    .check-input {
      width: 16px; height: 16px;
      accent-color: var(--accent);
      cursor: pointer;
    }
    .forgot-link {
      color: var(--accent);
      text-decoration: none;
      font-size: 13px;
      font-weight: 500;
      transition: var(--transition);
    }
    .forgot-link:hover { color: #7fa3ff; text-decoration: underline; }

    /* Submit button */
    .btn-submit {
      width: 100%;
      background: var(--accent);
      color: #fff;
      border: none;
      border-radius: var(--radius-sm);
      padding: 12px;
      font-family: var(--font-display);
      font-size: 15px;
      font-weight: 700;
      cursor: pointer;
      transition: var(--transition);
      display: flex; align-items: center; justify-content: center; gap: 8px;
      box-shadow: 0 6px 24px rgba(79,124,255,0.35);
      letter-spacing: 0.01em;
    }
    .btn-submit:hover {
      background: #3d6aee;
      box-shadow: 0 8px 30px rgba(79,124,255,0.5);
      transform: translateY(-1px);
    }
    .btn-submit:active { transform: translateY(0); }

    /* User submit */
    .role-user .btn-submit {
      background: var(--accent-2);
      box-shadow: 0 6px 24px rgba(52,211,153,0.3);
    }
    .role-user .btn-submit:hover {
      background: #28c98a;
      box-shadow: 0 8px 30px rgba(52,211,153,0.45);
    }

    /* Divider */
    .divider {
      display: flex; align-items: center; gap: 12px;
      margin: 20px 0;
      color: var(--text-dim);
      font-size: 12px;
    }
    .divider::before, .divider::after {
      content: ''; flex: 1;
      height: 1px; background: var(--border);
    }

    /* Register link */
    .register-link {
      text-align: center;
      font-size: 13px;
      color: var(--text-muted);
    }
    .register-link a {
      color: var(--accent);
      text-decoration: none;
      font-weight: 600;
      transition: var(--transition);
    }
    .register-link a:hover { color: #7fa3ff; }

    /* Alert error (PHP will inject) */
    .alert-error {
      background: rgba(242,91,91,0.1);
      border: 1px solid rgba(242,91,91,0.2);
      border-radius: var(--radius-sm);
      color: #f25b5b;
      font-size: 13px;
      padding: 10px 14px;
      margin-bottom: 18px;
      display: flex; align-items: center; gap: 8px;
    }

    /* ── FORM PANEL TRANSITION ───────────── */
    .form-panel { display: none; }
    .form-panel.active { display: block; animation: fadeIn 0.2s ease; }
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

    /* Footer note */
    .login-footer {
      text-align: center;
      margin-top: 20px;
      font-size: 11.5px;
      color: var(--text-dim);
    }
  </style>
</head>
<body>

  <!-- Background -->
  <div class="bg-blob blob-1"></div>
  <div class="bg-blob blob-2"></div>
  <div class="bg-blob blob-3"></div>

  <div class="login-wrapper">
    <div class="login-card" id="loginCard">

      <!-- Brand -->
      <div class="login-brand">
        <div class="brand-icon">🎓</div>
        <div class="brand-title">Login<em>.</em></div>
        <div class="brand-sub">Sistem Informasi Sekolah</div>
      </div>

      <?php if (!empty($error)): ?>
      <div class="alert-error"><i class="bi bi-exclamation-circle"></i><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <!-- Role Toggle -->
      <div class="role-toggle" role="tablist" aria-label="Pilih peran">
        <button class="role-btn active" id="tab-admin" role="tab" aria-selected="true"
          onclick="switchRole('admin')">
          <i class="bi bi-shield-lock"></i> Admin
        </button>
        <button class="role-btn" id="tab-user" role="tab" aria-selected="false"
          onclick="switchRole('user')">
          <i class="bi bi-person"></i> Pengguna
        </button>
      </div>

      <!-- ── ADMIN FORM ── -->
      <div class="form-panel active" id="panel-admin" role="tabpanel">
        <span class="role-badge admin"><i class="bi bi-shield-check"></i> Masuk Admin</span>
        <form action="proses_login.php" method="POST" class="role-admin">
          <input type="hidden" name="role" value="admin" />

          <div class="form-group">
            <label class="form-label" for="admin-username">Username</label>
            <div class="input-wrap">
              <i class="bi bi-person input-icon"></i>
              <input type="text" id="admin-username" name="username"
                class="form-input" placeholder="Masukkan username" autocomplete="username" required />
            </div>
          </div>

          <div class="form-group">
            <label class="form-label" for="admin-password">Password</label>
            <div class="input-wrap">
              <i class="bi bi-lock input-icon"></i>
              <input type="password" id="admin-password" name="password"
                class="form-input" placeholder="Masukkan password" autocomplete="current-password" required />
              <button type="button" class="pwd-toggle" onclick="togglePwd('admin-password', this)" tabindex="-1">
                <i class="bi bi-eye-slash"></i>
              </button>
            </div>
          </div>

          <div class="form-check-row">
            <label class="check-label">
              <input type="checkbox" name="remember" value="1" class="check-input" />
              Ingat saya
            </label>
            <a href="lupa_password.php" class="forgot-link">Lupa password?</a>
          </div>

          <button type="submit" class="btn-submit">
            <i class="bi bi-shield-lock"></i> Masuk Admin
          </button>
        </form>
      </div>

      <!-- ── USER FORM ── -->
      <div class="form-panel" id="panel-user" role="tabpanel">
        <span class="role-badge user"><i class="bi bi-person-check"></i> Masuk sebagai Pengguna</span>
        <form action="proses_login.php" method="POST" class="role-user">
          <input type="hidden" name="role" value="user" />

          <div class="form-group">
            <label class="form-label" for="user-username">Username</label>
            <div class="input-wrap">
              <i class="bi bi-person input-icon"></i>
              <input type="text" id="user-username" name="username"
                class="form-input" placeholder="Masukkan username" autocomplete="username" required />
            </div>
          </div>

          <div class="form-group">
            <label class="form-label" for="user-password">Password</label>
            <div class="input-wrap">
              <i class="bi bi-lock input-icon"></i>
              <input type="password" id="user-password" name="password"
                class="form-input" placeholder="Masukkan password" autocomplete="current-password" required />
              <button type="button" class="pwd-toggle" onclick="togglePwd('user-password', this)" tabindex="-1">
                <i class="bi bi-eye-slash"></i>
              </button>
            </div>
          </div>

          <div class="form-check-row">
            <label class="check-label">
              <input type="checkbox" name="remember" value="1" class="check-input" />
              Ingat saya
            </label>
            <a href="lupa_password.php" class="forgot-link">Lupa password?</a>
          </div>

          <button type="submit" class="btn-submit">
            <i class="bi bi-box-arrow-in-right"></i> Masuk sebagai Pengguna
          </button>

          <div class="divider">atau</div>

          <div class="register-link">
            Belum punya akun? <a href="register.php">Daftar Disini</a>
          </div>
        </form>
      </div>

    </div>

    <div class="login-footer">
      &copy; <?= date('Y') ?> Sistem Informasi Sekolah &mdash; Hak Cipta Dilindungi
    </div>
  </div>

  <script>
    function switchRole(role) {
      // Toggle buttons
      document.getElementById('tab-admin').classList.toggle('active', role === 'admin');
      document.getElementById('tab-user').classList.toggle('active', role === 'user');
      // Toggle panels
      document.getElementById('panel-admin').classList.toggle('active', role === 'admin');
      document.getElementById('panel-user').classList.toggle('active', role === 'user');
      // Focus first input
      const active = document.getElementById('panel-' + role);
      const firstInput = active.querySelector('input[type="text"]');
      if (firstInput) setTimeout(() => firstInput.focus(), 50);
    }

    function togglePwd(inputId, btn) {
      const input = document.getElementById(inputId);
      const icon = btn.querySelector('i');
      if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye';
      } else {
        input.type = 'password';
        icon.className = 'bi bi-eye-slash';
      }
    }

    // If PHP sets a role via query param, auto-switch
    (function() {
      const params = new URLSearchParams(window.location.search);
      const r = params.get('role');
      if (r === 'user' || r === 'admin') switchRole(r);
    })();
  </script>

</body>
</html>