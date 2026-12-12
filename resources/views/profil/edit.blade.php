@extends('layouts.app')
@section('title', 'Edit Profil')
@section('greeting', 'Edit Profil')
@section('content')
    @php
        $isPembina = ($user->role ?? '') === 'pembina';
        $actionRoute = $isPembina ? route('pembina.profil.update') : route('admin.profil.update');
        $backRoute = $isPembina ? route('pembina.dashboard') : route('admin.dashboard');
        $fotoFile = !empty($user->foto) ? basename((string) $user->foto) : null;
        $fotoUrl = $fotoFile ? asset('images/profil/' . $fotoFile) . '?t=' . time() : null;
    @endphp

    <style>
        .pw-wrap { position: relative; display: flex; align-items: center; }
        .pw-wrap input { padding-right: 42px; }
        .pw-toggle {
            position: absolute; right: 10px; top: 50%; transform: translateY(-50%);
            background: transparent; border: none; color: #475569; cursor: pointer;
            padding: 4px; display: inline-flex; align-items: center; justify-content: center;
            border-radius: 8px;
        }
        .pw-toggle:hover { color: #2563eb; background: #eff6ff; }
    </style>

    <div class="soft-card" style="max-width:740px;">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:16px;">
            <div>
                <h2 style="margin:0;font-size:18px;">Profil Akun</h2>
                <div style="font-size:12px;color:#64748b;">Ubah foto profil, nama, email, atau password akun.</div>
            </div>
            <a href="{{ $backRoute }}" class="btn btn-soft">Kembali</a>
        </div>

        <form id="profilForm" method="POST" action="{{ $actionRoute }}">
            @csrf
            @method('PUT')
            <input type="hidden" name="foto_b64" id="fotoB64Input">

            <div style="display:flex;align-items:center;gap:16px;flex-wrap:wrap;background:#eff6ff;border:1px solid #bfdbfe;border-radius:14px;padding:14px;margin-bottom:16px;">
                <div style="width:82px;height:82px;border-radius:16px;overflow:hidden;border:2px solid #3b82f6;background:#ffffff;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    @if($fotoUrl)
                        <img id="profilPreviewImg" src="{{ $fotoUrl }}" alt="{{ $user->name }}" style="width:100%;height:100%;object-fit:cover;display:block;">
                    @else
                        <img id="profilPreviewImg" src="" alt="{{ $user->name }}" style="width:100%;height:100%;object-fit:cover;display:none;">
                        <span id="profilPreviewInitial" style="font-weight:700;font-size:22px;color:#2563eb;">{{ strtoupper(substr($user->name ?? 'HG', 0, 2)) }}</span>
                    @endif
                </div>
                <div style="flex:1;min-width:220px;">
                    <div style="font-size:14px;font-weight:700;color:#0f172a;">{{ $user->name }}</div>
                    <div style="font-size:12px;color:#475569;margin-bottom:8px;">{{ $user->email }} · <span class="badge">{{ strtoupper($user->role) }}</span></div>
                    <div class="field" style="margin:0;">
                        <label for="fotoInput">Foto Profil</label>
                        <input type="file" id="fotoInput" accept="image/*" style="display:block;width:100%;padding:7px;background:#ffffff;border:1px solid #93c5fd;border-radius:10px;">
                    </div>
                </div>
            </div>

            <div class="form-grid-2">
                <div class="field">
                    <label>Nama</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
                </div>
                <div class="field">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
                </div>
                <div class="field">
                    <label>Password Baru (Opsional)</label>
                    <div class="pw-wrap">
                        <input type="password" id="newPassword" name="password" placeholder="Kosongkan jika tidak diubah">
                        <button type="button" class="pw-toggle" data-target="newPassword" aria-label="Tampilkan atau sembunyikan password baru">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                        </button>
                    </div>
                </div>
                <div class="field">
                    <label>Konfirmasi Password Baru</label>
                    <div class="pw-wrap">
                        <input type="password" id="confirmPassword" name="password_confirmation" placeholder="Ulangi password baru">
                        <button type="button" class="pw-toggle" data-target="confirmPassword" aria-label="Tampilkan atau sembunyikan konfirmasi password">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                        </button>
                    </div>
                </div>
            </div>

            <div style="display:flex;gap:10px;margin-top:8px;">
                <button type="submit" class="btn">Simpan</button>
                <a href="{{ $backRoute }}" class="btn btn-soft">Batal</a>
            </div>
        </form>
    </div>

    <script>
        (function () {
            var inp = document.getElementById('fotoInput');
            var b64 = document.getElementById('fotoB64Input');
            var img = document.getElementById('profilPreviewImg');
            var init = document.getElementById('profilPreviewInitial');

            if (inp) {
                inp.addEventListener('change', function () {
                    var file = this.files && this.files[0];
                    if (!file) return;
                    var reader = new FileReader();
                    reader.onload = function (ev) {
                        var im = new Image();
                        im.onload = function () {
                            var maxSide = 320;
                            var w = im.width, h = im.height;
                            if (w > maxSide || h > maxSide) {
                                if (w >= h) { h = Math.round((h * maxSide) / w); w = maxSide; }
                                else { w = Math.round((w * maxSide) / h); h = maxSide; }
                            }
                            var canvas = document.createElement('canvas');
                            canvas.width = w;
                            canvas.height = h;
                            var ctx = canvas.getContext('2d');
                            ctx.drawImage(im, 0, 0, w, h);
                            var out = canvas.toDataURL('image/jpeg', 0.55);
                            if (b64) b64.value = out;
                            if (img) {
                                img.src = out;
                                img.style.display = 'block';
                            }
                            if (init) init.style.display = 'none';
                        };
                        im.src = ev.target.result;
                    };
                    reader.readAsDataURL(file);
                });
            }

            document.querySelectorAll('.pw-toggle[data-target]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var target = document.getElementById(this.dataset.target);
                    if (!target) return;
                    target.type = target.type === 'password' ? 'text' : 'password';
                });
            });
        })();
    </script>
@endsection