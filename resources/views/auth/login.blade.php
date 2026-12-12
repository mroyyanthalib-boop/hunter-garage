<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Login — Bengkel Hunter Garage &amp; Hunter Shop</title>
  <link rel="icon" type="image/jpeg" href="{{ asset('images/hunter-logo1.jpg') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    :root {
      --primary: #2563eb;
      --primary-dark: #1d4ed8;
      --text-main: #0f172a;
      --text-muted: #64748b;
    }

    body {
      font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
      min-height: 100vh;
      background: linear-gradient(135deg, #e0ecff 0%, #f1f5f9 50%, #dbeafe 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
      color: var(--text-main);
      overflow-x: hidden;
    }

    .bg-orb-1, .bg-orb-2 {
      position: fixed;
      border-radius: 999px;
      filter: blur(70px);
      z-index: 0;
      pointer-events: none;
    }
    .bg-orb-1 {
      width: 380px;
      height: 380px;
      background: rgba(37, 99, 235, 0.16);
      top: -90px;
      left: -80px;
    }
    .bg-orb-2 {
      width: 340px;
      height: 340px;
      background: rgba(14, 165, 233, 0.15);
      bottom: -80px;
      right: -60px;
    }

    .login-shell {
      position: relative;
      z-index: 1;
      width: 100%;
      max-width: 980px;
      background: #ffffff;
      border-radius: 26px;
      border: 1px solid rgba(37, 99, 235, 0.15);
      box-shadow: 0 28px 65px rgba(15, 23, 42, 0.14);
      display: grid;
      grid-template-columns: 1.12fr 0.95fr;
      overflow: hidden;
      animation: cardRise 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    @keyframes cardRise {
      from { opacity: 0; transform: translateY(16px) scale(0.985); }
      to { opacity: 1; transform: translateY(0) scale(1); }
    }

    /* PANEL KIRI: SLOGAN & VISI MISI BENGKEL HUNTER GARAGE */
    .brand-panel {
      position: relative;
      background: linear-gradient(155deg, #090f24 0%, #13224a 52%, #1d4ed8 100%);
      color: #ffffff;
      padding: 36px 36px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      overflow: hidden;
    }

    .brand-panel::before {
      content: "";
      position: absolute;
      inset: 0;
      background-image: radial-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px);
      background-size: 20px 20px;
      opacity: 0.55;
      pointer-events: none;
    }

    .brand-top {
      position: relative;
      z-index: 1;
    }

    .brand-logo-wrap {
      display: flex;
      align-items: center;
      gap: 14px;
      margin-bottom: 18px;
    }

    .brand-logo-img {
      width: 64px;
      height: 64px;
      border-radius: 17px;
      object-fit: cover;
      border: 2px solid rgba(255, 255, 255, 0.3);
      box-shadow: 0 12px 26px rgba(0, 0, 0, 0.35);
      background: #0f172a;
      flex-shrink: 0;
    }

    .brand-pill {
      display: inline-flex;
      align-items: center;
      padding: 4px 11px;
      border-radius: 999px;
      background: rgba(255, 255, 255, 0.12);
      border: 1px solid rgba(255, 255, 255, 0.2);
      font-size: 10.5px;
      font-weight: 700;
      letter-spacing: 0.04em;
      text-transform: uppercase;
      color: #bfdbfe;
      margin-bottom: 5px;
    }

    .brand-title {
      font-size: 22px;
      font-weight: 800;
      line-height: 1.2;
      letter-spacing: -0.02em;
    }

    /* SLOGAN BENGKEL */
    .slogan-box {
      background: linear-gradient(135deg, rgba(59, 130, 246, 0.24), rgba(14, 165, 233, 0.16));
      border-left: 3.5px solid #60a5fa;
      border-radius: 12px;
      padding: 12px 15px;
      margin-bottom: 18px;
    }

    .slogan-label {
      font-size: 10px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.06em;
      color: #93c5fd;
      margin-bottom: 3px;
    }

    .slogan-quote {
      font-size: 13.5px;
      font-weight: 700;
      font-style: italic;
      line-height: 1.45;
      color: #ffffff;
    }

    /* VISI & MISI */
    .vm-card {
      background: rgba(255, 255, 255, 0.08);
      border: 1px solid rgba(255, 255, 255, 0.14);
      backdrop-filter: blur(6px);
      border-radius: 14px;
      padding: 13px 15px;
      margin-bottom: 12px;
    }

    .vm-heading {
      font-size: 11px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: #93c5fd;
      margin-bottom: 5px;
    }

    .vm-text {
      font-size: 12.5px;
      line-height: 1.55;
      color: #e2e8f0;
    }

    .misi-list {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 7px;
      margin-top: 4px;
    }

    .misi-list li {
      font-size: 12px;
      line-height: 1.48;
      color: #e2e8f0;
      display: flex;
      align-items: flex-start;
      gap: 8px;
    }

    .misi-badge {
      padding: 1px 7px;
      border-radius: 6px;
      background: rgba(96, 165, 250, 0.25);
      color: #bfdbfe;
      font-size: 10px;
      font-weight: 800;
      flex-shrink: 0;
      margin-top: 2px;
    }

    .brand-footer {
      position: relative;
      z-index: 1;
      margin-top: 18px;
      padding-top: 14px;
      border-top: 1px solid rgba(255, 255, 255, 0.14);
      font-size: 11px;
      color: #93c5fd;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 8px;
    }

    /* PANEL KANAN: FORM LOGIN BERSIH */
    .form-panel {
      padding: 42px 38px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      background: #ffffff;
    }

    .mobile-logo-header {
      display: none;
      align-items: center;
      gap: 12px;
      margin-bottom: 18px;
    }

    .mobile-logo-header img {
      width: 48px;
      height: 48px;
      border-radius: 13px;
      object-fit: cover;
      border: 1.5px solid #bfdbfe;
    }

    .form-header {
      margin-bottom: 24px;
    }

    .form-header h2 {
      font-size: 22px;
      font-weight: 800;
      color: #0f172a;
      letter-spacing: -0.02em;
      margin-bottom: 6px;
    }

    .form-header p {
      font-size: 13px;
      color: var(--text-muted);
      line-height: 1.5;
    }

    .alert-box {
      padding: 11px 14px;
      border-radius: 12px;
      font-size: 12.5px;
      font-weight: 600;
      margin-bottom: 16px;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .alert-info {
      background: #eff6ff;
      border: 1px solid #bfdbfe;
      color: #1e40af;
    }

    .alert-error {
      background: #fef2f2;
      border: 1px solid #fecaca;
      color: #b91c1c;
    }

    .form-group {
      margin-bottom: 17px;
    }

    .form-group label {
      display: block;
      font-size: 12.5px;
      font-weight: 700;
      color: #1e3a8a;
      margin-bottom: 6px;
    }

    .input-wrap {
      position: relative;
      display: flex;
      align-items: center;
    }

    .input-icon {
      position: absolute;
      left: 13px;
      color: #64748b;
      display: flex;
      align-items: center;
      pointer-events: none;
    }

    .form-control {
      width: 100%;
      height: 45px;
      padding: 10px 14px 10px 40px;
      border-radius: 12px;
      border: 1.5px solid #dbeafe;
      background: #f8fafc;
      color: #0f172a;
      font-family: inherit;
      font-size: 13.5px;
      font-weight: 500;
      transition: all 0.2s ease;
    }

    .form-control:focus {
      outline: none;
      background: #ffffff;
      border-color: var(--primary);
      box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
    }

    .toggle-pass-btn {
      position: absolute;
      right: 10px;
      background: transparent;
      border: 0;
      color: #64748b;
      font-size: 12px;
      font-weight: 700;
      padding: 5px 8px;
      border-radius: 8px;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 4px;
      transition: color 0.15s, background 0.15s;
    }

    .toggle-pass-btn:hover {
      color: var(--primary);
      background: #eff6ff;
    }

    .remember-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 22px;
      font-size: 12.5px;
      color: #475569;
    }

    .remember-label {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      cursor: pointer;
      font-weight: 600;
      user-select: none;
    }

    .remember-label input[type="checkbox"] {
      width: 16px;
      height: 16px;
      accent-color: var(--primary);
      border-radius: 4px;
      cursor: pointer;
    }

    .btn-submit {
      width: 100%;
      height: 46px;
      border: 0;
      border-radius: 12px;
      background: linear-gradient(135deg, #3b82f6 0%, #2563eb 55%, #1d4ed8 100%);
      color: #ffffff;
      font-family: inherit;
      font-size: 14px;
      font-weight: 800;
      letter-spacing: 0.01em;
      cursor: pointer;
      box-shadow: 0 10px 22px rgba(37, 99, 235, 0.28);
      transition: transform 0.16s ease, box-shadow 0.16s ease;
    }

    .btn-submit:hover {
      transform: translateY(-1px);
      box-shadow: 0 14px 26px rgba(37, 99, 235, 0.34);
    }

    .btn-submit:active {
      transform: translateY(0);
    }

    .login-security-note {
      margin-top: 22px;
      padding-top: 16px;
      border-top: 1px solid #f1f5f9;
      text-align: center;
      font-size: 11.5px;
      color: #94a3b8;
    }

        @media (max-width: 820px) {
      body {
        padding: calc(16px + env(safe-area-inset-top, 0px)) 14px calc(24px + env(safe-area-inset-bottom, 0px)) 14px;
        align-items: flex-start;
      }
      .login-shell {
        grid-template-columns: 1fr;
        max-width: 440px;
        border-radius: 22px;
      }
      .brand-panel {
        display: block;
        padding: 22px 20px;
      }
      .brand-logo-wrap {
        margin-bottom: 12px;
      }
      .brand-logo-img {
        width: 50px;
        height: 50px;
        border-radius: 14px;
      }
      .brand-title {
        font-size: 19px;
      }
      .slogan-box {
        margin-bottom: 0;
        padding: 10px 12px;
      }
      .slogan-quote {
        font-size: 12.5px;
      }
      .vm-card,
      .brand-footer {
        display: none;
      }
      .mobile-logo-header {
        display: none;
      }
      .form-panel {
        padding: 24px 20px 26px 20px;
      }
      .form-header {
        margin-bottom: 18px;
      }
      .form-header h2 {
        font-size: 19px;
      }
      .form-control {
        font-size: 16px;
        height: 46px;
      }
      .btn-submit {
        height: 48px;
        font-size: 15px;
      }
    }
  </style>
</head>
<body>
  <div class="bg-orb-1"></div>
  <div class="bg-orb-2"></div>

  <div class="login-shell">
    {{-- PANEL KIRI: LOGO, SLOGAN & VISI MISI BENGKEL HUNTER GARAGE --}}
    <div class="brand-panel">
      <div class="brand-top">
        <div class="brand-logo-wrap">
          <img src="{{ asset('images/hunter-logo1.jpg') }}" alt="Logo Hunter Garage" class="brand-logo-img">
          <div>
            <span class="brand-pill">Bengkel &amp; Sparepart</span>
            <h1 class="brand-title">Hunter Garage</h1>
          </div>
        </div>

        {{-- SLOGAN BENGKEL --}}
        <div class="slogan-box">
          <div class="slogan-label">Slogan Bengkel</div>
          <div class="slogan-quote">
            “Bersih Bengkelnya, Jujur Kerjanya, Disiplin Waktunya — Solusi Perawatan Kendaraan Terpercaya.”
          </div>
        </div>

        {{-- VISI BENGKEL --}}
        <div class="vm-card">
          <div class="vm-heading">Visi Bengkel</div>
          <p class="vm-text">
            Menjadi bengkel kendaraan dan pusat sparepart terdepan yang unggul dalam kualitas pelayanan, transparan, dan terpercaya melalui budaya kerja yang bersih, jujur, serta disiplin tinggi.
          </p>
        </div>

        {{-- MISI BENGKEL --}}
        <div class="vm-card" style="margin-bottom:0;">
          <div class="vm-heading">Misi Utama</div>
          <ul class="misi-list">
            <li>
              <span class="misi-badge">KEBERSIHAN</span>
              <span>Menjaga area kerja, peralatan mekanik, dan kendaraan pelanggan tetap bersih, rapi, dan nyaman.</span>
            </li>
            <li>
              <span class="misi-badge">KEJUJURAN</span>
              <span>Memberikan diagnosa kerusakan, penggantian sparepart, dan rincian biaya secara transparan tanpa rekayasa.</span>
            </li>
            <li>
              <span class="misi-badge">DISIPLIN</span>
              <span>Bekerja sesuai standar operasional (SOP), tepat waktu dalam pengerjaan servis, dan tertib dalam pencatatan stok maupun kas.</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="brand-footer">
        <span>Jl. Taruna Praja Raya, Banjarbaru Utara</span>
        <span>&copy; {{ date('Y') }} Hunter Garage</span>
      </div>
    </div>

    {{-- PANEL KANAN: FORM LOGIN --}}
    <div class="form-panel">
      <div class="mobile-logo-header">
        <img src="{{ asset('images/hunter-logo1.jpg') }}" alt="Logo Hunter Garage">
        <div>
          <strong style="display:block;font-size:17px;font-weight:800;color:#0f172a;">Hunter Garage</strong>
          <span style="font-size:12px;color:#64748b;">Bersih • Jujur • Disiplin</span>
        </div>
      </div>

      <div class="form-header">
        <h2>Selamat Datang Kembali</h2>
        <p>Silakan masuk menggunakan akun <strong>Admin</strong> atau <strong>Pembina</strong> Anda.</p>
      </div>

      @if (session('status'))
        <div class="alert-box alert-info">
          <span>{{ session('status') }}</span>
        </div>
      @endif

      @if ($errors->any())
        <div class="alert-box alert-error">
          <span>{{ $errors->first() }}</span>
        </div>
      @endif

      <form id="hgLoginForm" method="POST" action="{{ url('/login') }}">
        @csrf
        <div class="form-group">
          <label for="email">Email Login</label>
          <div class="input-wrap">
            <span class="input-icon">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="2" y="4" width="20" height="16" rx="3"/>
                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
              </svg>
            </span>
            <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="Masukkan email akun Anda...">
          </div>
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <div class="input-wrap">
            <span class="input-icon">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="11" width="18" height="11" rx="2"/>
                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
              </svg>
            </span>
            <input id="password" type="password" name="password" class="form-control" required autocomplete="current-password" placeholder="Masukkan password Anda..." style="padding-right: 76px;">
            <button type="button" class="toggle-pass-btn" onclick="toggleLoginPassword(this)">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                <circle cx="12" cy="12" r="3"/>
              </svg>
              <span>Lihat</span>
            </button>
          </div>
        </div>

        <div class="remember-row">
          <label class="remember-label" for="remember_me">
            <input id="remember_me" type="checkbox" name="remember">
            <span>Ingat sesi login saya</span>
          </label>
        </div>

        <button type="submit" id="hgLoginSubmitBtn" class="btn-submit">
          Masuk ke Sistem
        </button>
      </form>

      <div class="login-security-note">
        Sistem Operasional &amp; Manajemen Internal Bengkel Hunter Garage
      </div>
    </div>
  </div>

  <script>
    function toggleLoginPassword(btn) {
      const inp = document.getElementById('password');
      const lbl = btn.querySelector('span');
      const isHidden = inp.type === 'password';
      inp.type = isHidden ? 'text' : 'password';
      if (lbl) lbl.textContent = isHidden ? 'Tutup' : 'Lihat';
    }

    document.getElementById('hgLoginForm').addEventListener('submit', function () {
      const btn = document.getElementById('hgLoginSubmitBtn');
      btn.textContent = 'Memverifikasi Akun...';
      btn.style.opacity = '0.85';
    });
  </script>
</body>
</html>