@extends('layouts.app')

@section('title', 'Manajemen Akun Admin - Hunter Garage')

@section('content')
@php
  $akunList = $admins ?? ($users ?? ($akuns ?? collect()));
  $storeAkunUrl = url((request()->is('admin/*') ? '/admin/' : '/pembina/') . 'akun');
@endphp

<div class="hg-ak-page">
  @if(session('error'))
    <div class="hg-ak-alert-err">{{ session('error') }}</div>
  @endif
  @if($errors->any())
    <div class="hg-ak-alert-err">{{ $errors->first() }}</div>
  @endif

  {{-- Kartu 1: Buat Akun Admin Baru --}}
  <section class="hg-ak-card">
    <div class="hg-ak-head">
      <div>
        <h2 class="hg-ak-title">Buat Akun Admin Baru</h2>
        <p class="hg-ak-sub">Tambahkan akses operator kasir &amp; operasional Bengkel Hunter Garage.</p>
      </div>
      <span class="hg-ak-badge">{{ count($akunList) }} Akun</span>
    </div>

    <form method="POST" action="{{ $storeAkunUrl }}" class="hg-ak-form-box">
      @csrf
      <div class="hg-ak-grid-3">
        <div class="hg-ak-field">
          <label class="hg-ak-label" for="hgAkNama">Nama</label>
          <input type="text" id="hgAkNama" name="name" value="{{ old('name') }}" placeholder="Nama lengkap admin" class="hg-ak-control" required>
        </div>

        <div class="hg-ak-field">
          <label class="hg-ak-label" for="hgAkEmail">Email Login</label>
          <input type="email" id="hgAkEmail" name="email" value="{{ old('email') }}" placeholder="admin@huntergarage.local" class="hg-ak-control" required>
        </div>

        <div class="hg-ak-field">
          <label class="hg-ak-label" for="hgAkPassword">Password</label>
          <div class="hg-ak-pass-wrap">
            <input type="password" id="hgAkPassword" name="password" placeholder="Minimal 6 karakter" class="hg-ak-control hg-ak-pass-input" required>
            <button type="button" id="hgAkTogglePass" class="hg-ak-pass-btn" aria-label="Tampilkan atau sembunyikan password">Lihat</button>
          </div>
        </div>
      </div>

      <div class="hg-ak-actions">
        <button type="submit" class="hg-ak-submit">Tambah Akun Admin</button>
      </div>
    </form>
  </section>

  {{-- Kartu 2: Daftar Akun Admin --}}
  <section class="hg-ak-card">
    <div class="hg-ak-head">
      <div>
        <h2 class="hg-ak-title">Daftar Akun Admin</h2>
        <p class="hg-ak-sub">Kelola status aktif atau nonaktif akun admin yang terdaftar.</p>
      </div>
      <span class="hg-ak-badge">{{ count($akunList) }} Terdaftar</span>
    </div>

    <div class="hg-ak-table-box">
      <table class="hg-ak-table">
        <thead>
          <tr>
            <th>Nama</th>
            <th>Email</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($akunList as $acc)
            @php
              $accId = $acc->id ?? null;
              $accName = $acc->name ?? ($acc->nama ?? '-');
              $accEmail = $acc->email ?? '-';
              $isActive = isset($acc->is_active)
                  ? (bool) $acc->is_active
                  : (isset($acc->status) ? strtoupper((string) $acc->status) !== 'NONAKTIF' : true);
              $toggleUrl = $accId ? url('/pembina/akun/' . $accId . '/toggle') : null;
            @endphp
            <tr>
              <td class="hg-ak-bold">{{ $accName }}</td>
              <td class="hg-ak-dim">{{ $accEmail }}</td>
              <td>
                <span class="hg-ak-status {{ $isActive ? 'is-active' : 'is-inactive' }}">
                  {{ $isActive ? 'AKTIF' : 'NONAKTIF' }}
                </span>
              </td>
              <td>
                @if($toggleUrl)
                  <form method="POST" action="{{ $toggleUrl }}" style="display:inline;">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="hg-ak-toggle-btn">
                      {{ $isActive ? 'Nonaktifkan' : 'Aktifkan' }}
                    </button>
                  </form>
                @else
                  <span class="hg-ak-dim">-</span>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="hg-ak-empty">Belum ada akun admin terdaftar.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
</div>

<style>
  .hg-ak-page {
    display: flex !important;
    flex-direction: column !important;
    gap: 24px !important;
  }

  .hg-ak-alert-err {
    padding: 12px 16px;
    border-radius: 12px;
    background: #fef2f2;
    border: 1px solid #fca5a5;
    color: #991b1b;
    font-size: 13px;
    font-weight: 700;
  }

  .hg-ak-card {
    background: #ffffff !important;
    border: 1px solid rgba(37, 99, 235, 0.16) !important;
    border-radius: 20px !important;
    padding: 24px 26px !important;
    box-shadow: 0 12px 28px rgba(30, 58, 138, 0.08) !important;
    margin-bottom: 0 !important;
  }

  .hg-ak-head {
    display: flex !important;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding-bottom: 15px;
    margin-bottom: 18px;
    border-bottom: 1px solid rgba(37, 99, 235, 0.14);
  }

  .hg-ak-title {
    margin: 0 0 4px 0 !important;
    padding: 0 !important;
    border: 0 !important;
    font-size: 18px !important;
    font-weight: 800 !important;
    color: #0f172a !important;
  }

  .hg-ak-sub {
    margin: 0 !important;
    font-size: 13px !important;
    color: #475569 !important;
  }

  .hg-ak-badge {
    display: inline-flex;
    align-items: center;
    padding: 5px 13px;
    border-radius: 999px;
    background: #eff6ff;
    color: #1d4ed8;
    border: 1px solid rgba(37, 99, 235, 0.24);
    font-size: 12px;
    font-weight: 800;
  }

  form.hg-ak-form-box {
    display: block !important;
    float: none !important;
    width: 100% !important;
    margin: 0 !important;
    padding: 18px 20px !important;
    border-radius: 16px !important;
    background: linear-gradient(135deg, #eff6ff 0%, #f8faff 100%) !important;
    border: 1px solid rgba(37, 99, 235, 0.16) !important;
    box-sizing: border-box !important;
  }

  .hg-ak-grid-3 {
    display: grid !important;
    grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
    gap: 14px 16px !important;
    align-items: start;
  }

  .hg-ak-field {
    display: flex !important;
    flex-direction: column !important;
    gap: 6px !important;
    min-width: 0;
  }

  .hg-ak-label {
    display: block !important;
    margin: 0 !important;
    font-size: 12.5px !important;
    font-weight: 700 !important;
    color: #1e3a8a !important;
  }

  .hg-ak-control {
    display: block !important;
    width: 100% !important;
    height: 38px !important;
    padding: 8px 12px !important;
    border-radius: 10px !important;
    border: 1px solid rgba(37, 99, 235, 0.26) !important;
    background: #ffffff !important;
    color: #0f172a !important;
    font-size: 13px !important;
    box-sizing: border-box !important;
  }

  .hg-ak-control:focus {
    outline: none !important;
    border-color: #2563eb !important;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.16) !important;
  }

  .hg-ak-pass-wrap {
    position: relative;
    display: flex;
    align-items: center;
    width: 100%;
  }

  .hg-ak-pass-input {
    padding-right: 54px !important;
  }

  button.hg-ak-pass-btn {
    position: absolute !important;
    right: 6px !important;
    top: 50% !important;
    transform: translateY(-50%) !important;
    height: 26px !important;
    padding: 0 8px !important;
    margin: 0 !important;
    border: 0 !important;
    border-radius: 7px !important;
    background: #eff6ff !important;
    color: #1d4ed8 !important;
    font-size: 11px !important;
    font-weight: 700 !important;
    box-shadow: none !important;
    cursor: pointer;
  }

  button.hg-ak-pass-btn:hover {
    background: #dbeafe !important;
  }

  .hg-ak-actions {
    display: flex !important;
    justify-content: flex-end !important;
    margin-top: 16px !important;
    padding-top: 14px;
    border-top: 1px solid rgba(37, 99, 235, 0.12);
  }

  button.hg-ak-submit {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: auto !important;
    min-width: 175px !important;
    height: 38px !important;
    padding: 0 20px !important;
    border-radius: 10px !important;
    border: 0 !important;
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%) !important;
    color: #ffffff !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    cursor: pointer;
    box-shadow: 0 8px 18px rgba(37, 99, 235, 0.24) !important;
    transition: transform 0.15s ease, box-shadow 0.15s ease;
  }

  button.hg-ak-submit:hover {
    transform: translateY(-1px);
    box-shadow: 0 11px 22px rgba(37, 99, 235, 0.32) !important;
  }

  .hg-ak-table-box {
    overflow-x: auto;
    border-radius: 14px;
    border: 1px solid rgba(37, 99, 235, 0.16);
  }

  .hg-ak-table {
    width: 100% !important;
    margin: 0 !important;
    border: 0 !important;
    border-radius: 0 !important;
    background: #ffffff !important;
  }

  .hg-ak-status {
    display: inline-flex;
    padding: 3px 10px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 800;
  }

  .hg-ak-status.is-active {
    background: #dbeafe;
    color: #1e3a8a;
  }

  .hg-ak-status.is-inactive {
    background: #f1f5f9;
    color: #475569;
  }

  button.hg-ak-toggle-btn {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: auto !important;
    height: 30px !important;
    padding: 0 12px !important;
    border-radius: 8px !important;
    border: 1px solid rgba(37, 99, 235, 0.24) !important;
    background: #eff6ff !important;
    color: #1d4ed8 !important;
    font-size: 11.5px !important;
    font-weight: 700 !important;
    box-shadow: none !important;
    cursor: pointer;
  }

  button.hg-ak-toggle-btn:hover {
    background: #dbeafe !important;
  }

  .hg-ak-bold { font-weight: 700; color: #0f172a; }
  .hg-ak-dim { color: #475569; }
  .hg-ak-empty { text-align: center; padding: 24px 14px !important; color: #64748b !important; font-size: 13px !important; }

  @media (max-width: 900px) {
    .hg-ak-grid-3 { grid-template-columns: 1fr !important; }
    .hg-ak-actions { justify-content: stretch !important; }
    button.hg-ak-submit { width: 100% !important; }
  }
</style>

<script>
  (function () {
    const passInput = document.getElementById('hgAkPassword');
    const toggleBtn = document.getElementById('hgAkTogglePass');
    if (passInput && toggleBtn) {
      toggleBtn.addEventListener('click', function () {
        const isPass = passInput.getAttribute('type') === 'password';
        passInput.setAttribute('type', isPass ? 'text' : 'password');
        toggleBtn.textContent = isPass ? 'Sembunyi' : 'Lihat';
      });
    }
  })();
</script>




@endsection
