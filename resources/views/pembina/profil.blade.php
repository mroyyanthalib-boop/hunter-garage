@extends('layouts.app')

@section('content')
@php
    $me = \Illuminate\Support\Facades\DB::table('users')->where('id', auth()->id())->first();
    $roleBadge = strtoupper($me->role ?? 'ADMIN');
    $fotoUrl = null;
    foreach (['foto', 'avatar', 'photo', 'profile_photo_path'] as $fc) {
        if (!empty($me->$fc)) {
            $fotoUrl = asset($me->$fc);
            break;
        }
    }
    $initials = strtoupper(substr(trim($me->name ?? 'A'), 0, 1));
    $postUrl = request()->is('pembina*') ? url('/pembina/profil-update') : url('/admin/profil-update');
@endphp

<style>
  #hgProfilEditForm { display: block !important; width: 100% !important; }
  #hgProfilEditForm .hg-pr-grid {
    display: grid !important;
    grid-template-columns: 1fr 1fr !important;
    gap: 15px !important;
    margin-bottom: 15px !important;
  }
  @media (max-width: 768px) {
    #hgProfilEditForm .hg-pr-grid {
      grid-template-columns: 1fr !important;
    }
  }
  #hgProfilEditForm label {
    display: block !important;
    font-size: 12.5px !important;
    font-weight: 700 !important;
    color: #1e3a8a !important;
    margin-bottom: 6px !important;
  }
  #hgProfilEditForm input[type="text"],
  #hgProfilEditForm input[type="email"],
  #hgProfilEditForm input[type="password"],
  #hgProfilEditForm input[type="file"] {
    display: block !important;
    width: 100% !important;
    height: 42px !important;
    padding: 8px 13px !important;
    border-radius: 11px !important;
    border: 1px solid #bfdbfe !important;
    background: #ffffff !important;
    color: #0f172a !important;
    font-size: 13.5px !important;
    box-sizing: border-box !important;
  }
</style>

<div style="display:flex;flex-direction:column;gap:22px;">
  @if(session('success'))
    <div style="background:#ecfdf5;border:1px solid #6ee7b7;color:#065f46;padding:13px 18px;border-radius:14px;font-size:13.5px;font-weight:700;">
      {{ session('success') }}
    </div>
  @endif
  @if($errors->any())
    <div style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:13px 18px;border-radius:14px;font-size:13px;font-weight:700;">
      {{ $errors->first() }}
    </div>
  @endif

  {{-- KARTU 1: RINGKASAN IDENTITAS AKUN --}}
  <div style="background:#ffffff;border:1px solid rgba(37,99,235,0.16);border-radius:20px;padding:24px 26px;box-shadow:0 12px 28px rgba(30,58,138,0.08);">
    <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;padding-bottom:16px;margin-bottom:18px;border-bottom:1px solid rgba(37,99,235,0.14);">
      <div>
        <h2 style="margin:0 0 4px 0;font-size:18px;font-weight:800;color:#0f172a;">Profil Akun</h2>
        <p style="margin:0;font-size:12.5px;color:#475569;">Kelola identitas akun, foto profil, kontak WhatsApp, alamat rumah, dan kredensial login Bengkel Hunter Garage.</p>
      </div>
      <span style="display:inline-flex;align-items:center;padding:5px 14px;border-radius:999px;background:#eff6ff;color:#1d4ed8;border:1px solid rgba(37,99,235,0.24);font-size:12px;font-weight:800;">
        {{ $roleBadge }}
      </span>
    </div>

    <div style="display:flex;flex-wrap:wrap;align-items:center;gap:18px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:16px;padding:18px 20px;">
      @if($fotoUrl)
        <img src="{{ $fotoUrl }}" alt="Foto Profil" style="width:68px;height:68px;border-radius:16px;object-fit:cover;border:2px solid #bfdbfe;">
      @else
        <div style="width:68px;height:68px;border-radius:16px;background:#eff6ff;border:1px solid #bfdbfe;color:#1d4ed8;display:flex;align-items:center;justify-content:center;font-size:24px;font-weight:800;">
          {{ $initials }}
        </div>
      @endif

      <div style="flex:1;min-width:220px;">
        <div style="font-size:17px;font-weight:800;color:#0f172a;">{{ $me->name }}</div>
        <div style="font-size:13px;color:#475569;margin-top:2px;">{{ $me->email }}</div>
        <div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:8px;">
          <span style="padding:3px 10px;border-radius:999px;background:#eff6ff;color:#1d4ed8;font-size:11px;font-weight:800;">Role: {{ $roleBadge }}</span>
          <span style="padding:3px 10px;border-radius:999px;background:#ecfdf5;color:#047857;font-size:11px;font-weight:800;">
            WA: {{ !empty($me->no_wa) && $me->no_wa !== '-' ? $me->no_wa : 'Belum diisi' }}
          </span>
          <span style="padding:3px 10px;border-radius:999px;background:#f1f5f9;color:#334155;font-size:11px;font-weight:700;">
            Alamat: {{ !empty($me->alamat) && $me->alamat !== '-' ? $me->alamat : 'Belum diisi' }}
          </span>
        </div>
      </div>
    </div>
  </div>

  {{-- KARTU 2: EDIT PROFIL, NO WA, ALAMAT RUMAH & KEAMANAN --}}
  <div style="background:#ffffff;border:1px solid rgba(37,99,235,0.16);border-radius:20px;padding:24px 26px;box-shadow:0 12px 28px rgba(30,58,138,0.08);">
    <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;padding-bottom:14px;margin-bottom:18px;border-bottom:1px solid rgba(37,99,235,0.14);">
      <div>
        <h2 style="margin:0 0 4px 0;font-size:18px;font-weight:800;color:#0f172a;">Edit Profil &amp; Keamanan</h2>
        <p style="margin:0;font-size:12.5px;color:#475569;">Perbarui nama, email login, nomor WhatsApp, alamat rumah, foto profil, atau password akun (otomatis terdata di Kelola Akun Pembina).</p>
      </div>
      <span style="display:inline-flex;align-items:center;padding:5px 13px;border-radius:999px;background:#eff6ff;color:#1d4ed8;border:1px solid rgba(37,99,235,0.24);font-size:12px;font-weight:800;">
        Pengaturan
      </span>
    </div>

    <form id="hgProfilEditForm" action="{{ $postUrl }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="hg-pr-grid">
        <div>
          <label for="pr_name">Nama Lengkap *</label>
          <input id="pr_name" type="text" name="name" value="{{ old('name', $me->name) }}" required>
        </div>
        <div>
          <label for="pr_email">Email Login *</label>
          <input id="pr_email" type="email" name="email" value="{{ old('email', $me->email) }}" required>
        </div>
      </div>

      <div class="hg-pr-grid">
        <div>
          <label for="pr_wa">No. WhatsApp *</label>
          <input id="pr_wa" type="text" name="no_wa" value="{{ old('no_wa', ($me->no_wa ?? '') !== '-' ? ($me->no_wa ?? '') : '') }}" required placeholder="Contoh: 081234567890">
        </div>
        <div>
          <label for="pr_alamat">Alamat Rumah *</label>
          <input id="pr_alamat" type="text" name="alamat" value="{{ old('alamat', ($me->alamat ?? '') !== '-' ? ($me->alamat ?? '') : '') }}" required placeholder="Contoh: Jl. Taruna Praja Raya No. 12, Banjarbaru">
        </div>
      </div>

      <div class="hg-pr-grid">
        <div>
          <label for="pr_foto">Foto Profil (JPG/PNG/WEBP, maks 2MB)</label>
          <input id="pr_foto" type="file" name="foto" accept="image/jpeg,image/png,image/webp">
        </div>
        <div>
          <label for="pr_pass">Password Baru (Kosongkan jika tidak diganti)</label>
          <div style="position:relative;">
            <input id="pr_pass" type="password" name="password" minlength="6" placeholder="Minimal 6 karakter..." style="padding-right:76px !important;">
            <button type="button" onclick="const inp=document.getElementById('pr_pass');const show=inp.type==='password';inp.type=show?'text':'password';this.textContent=show?'Sembunyi':'Lihat';" style="position:absolute;right:7px;top:5px;height:32px;padding:0 11px;border-radius:8px;border:1px solid #cbd5e1;background:#f8fafc;color:#334155;font-size:12px;font-weight:700;cursor:pointer;">
              Lihat
            </button>
          </div>
        </div>
      </div>

      <button type="submit" style="width:100%;height:42px;border-radius:11px;border:0;background:linear-gradient(135deg,#3b82f6,#2563eb);color:#ffffff;font-weight:800;font-size:13.5px;cursor:pointer;box-shadow:0 8px 18px rgba(37,99,235,0.24);">
        Simpan Profil
      </button>
    </form>
  </div>
</div>
@endsection