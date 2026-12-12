@extends('layouts.app')

@section('content')
@php
    $allUsers = \Illuminate\Support\Facades\DB::table('users')->orderBy('id')->get();
    $hariIndo = ['Sunday'=>'Minggu','Monday'=>'Senin','Tuesday'=>'Selasa','Wednesday'=>'Rabu','Thursday'=>'Kamis','Friday'=>'Jumat','Saturday'=>'Sabtu'];
    $bulanIndo = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
    $fmtCreated = function ($ts) use ($hariIndo, $bulanIndo) {
        if (!$ts) return ['tgl' => 'Terdaftar Awal Sistem', 'jam' => '-'];
        $d = \Carbon\Carbon::parse($ts)->timezone('Asia/Makassar');
        return [
            'tgl' => ($hariIndo[$d->format('l')] ?? $d->format('l')) . ', ' . $d->format('d') . ' ' . ($bulanIndo[(int)$d->format('n')] ?? '') . ' ' . $d->format('Y'),
            'jam' => 'Pukul ' . $d->format('H:i:s') . ' WITA',
        ];
    };
@endphp

<style>
  #hgCreateAkunForm { display: block !important; width: 100% !important; }
  #hgCreateAkunForm .hg-ak-grid-3 {
    display: grid !important;
    grid-template-columns: repeat(3, 1fr) !important;
    gap: 14px !important;
    margin-bottom: 14px !important;
  }
  #hgCreateAkunForm .hg-ak-grid-2 {
    display: grid !important;
    grid-template-columns: 260px 1fr !important;
    gap: 14px !important;
    margin-bottom: 16px !important;
  }
  @media (max-width: 900px) {
    #hgCreateAkunForm .hg-ak-grid-3,
    #hgCreateAkunForm .hg-ak-grid-2 {
      grid-template-columns: 1fr !important;
    }
  }
  #hgCreateAkunForm label {
    display: block !important;
    font-size: 12.5px !important;
    font-weight: 700 !important;
    color: #1e3a8a !important;
    margin-bottom: 6px !important;
  }
  #hgCreateAkunForm input[type="text"],
  #hgCreateAkunForm input[type="email"],
  #hgCreateAkunForm input[type="password"] {
    display: block !important;
    width: 100% !important;
    height: 41px !important;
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
      @if(session('new_account_card'))
    @php $nac = session('new_account_card'); @endphp
    <div style="background:#f0fdf4;border:1px solid #86efac;border-radius:16px;padding:18px 20px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:14px;">
      <div style="flex:1;min-width:250px;">
        <div style="font-size:14.5px;font-weight:800;color:#14532d;">
          Kartu Akses &amp; Ucapan Selamat Siap Dibagikan ke {{ $nac['name'] }} ({{ $nac['wa'] }})
        </div>
        <div style="font-size:12.5px;color:#166534;margin-top:3px;">
          Email: <strong>{{ $nac['email'] }}</strong> • Password: <strong>{{ $nac['pass'] }}</strong>
        </div>
      </div>
      <div style="display:flex;flex-wrap:wrap;gap:8px;">
        <button type="button" onclick="navigator.clipboard.writeText(@js($nac['message']));this.textContent='✓ Tersalin!';setTimeout(()=>this.textContent='Salin Ucapan & Info Akun',2000);"
          style="height:38px;padding:0 15px;border-radius:10px;border:1px solid #86efac;background:#ffffff;color:#15803d;font-size:12.5px;font-weight:800;cursor:pointer;">
          Salin Ucapan &amp; Info Akun
        </button>
        @if(!empty($nac['wa_url']))
          <a href="{{ $nac['wa_url'] }}" target="_blank" rel="noopener"
            style="display:inline-flex;align-items:center;height:38px;padding:0 16px;border-radius:10px;background:#16a34a;color:#ffffff;font-size:12.5px;font-weight:800;text-decoration:none;">
            Kirim via WhatsApp ↗
          </a>
        @endif
      </div>
    </div>
  @endif
  @if(session('error'))
    <div style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:13px 18px;border-radius:14px;font-size:13.5px;font-weight:700;">
      {{ session('error') }}
    </div>
  @endif
  @if($errors->any())
    <div style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:13px 18px;border-radius:14px;font-size:13px;font-weight:700;">
      {{ $errors->first() }}
    </div>
  @endif

    {{-- KARTU 1: BUAT AKUN ADMIN BARU --}}
  <div style="background:#ffffff;border:1px solid rgba(37,99,235,0.16);border-radius:20px;padding:24px 26px;box-shadow:0 12px 28px rgba(30,58,138,0.08);">
    <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;padding-bottom:14px;margin-bottom:18px;border-bottom:1px solid rgba(37,99,235,0.14);">
      <div>
        <h2 style="margin:0 0 4px 0;font-size:18px;font-weight:800;color:#0f172a;">Buat Akun Admin Baru</h2>
        <p style="margin:0;font-size:12.5px;color:#475569;">Tambahkan akses operator kasir &amp; operasional Bengkel Hunter Garage lengkap dengan No. WhatsApp (+62), alamat, dan password.</p>
      </div>
      <span style="display:inline-flex;align-items:center;padding:5px 13px;border-radius:999px;background:#eff6ff;color:#1d4ed8;border:1px solid rgba(37,99,235,0.24);font-size:12px;font-weight:800;">
        {{ $allUsers->count() }} Akun
      </span>
    </div>

    <form id="hgCreateAkunForm" action="{{ url('/pembina/akun-crud/store') }}" method="POST">
      @csrf
      <div class="hg-ak-grid-3">
        <div>
          <label for="ak_name">Nama Lengkap *</label>
          <input id="ak_name" type="text" name="name" required placeholder="Contoh: Rina Sari">
        </div>
        <div>
          <label for="ak_email">Email Login *</label>
          <input id="ak_email" type="email" name="email" required placeholder="admin2@huntergarage.local">
        </div>
        <div>
          <label for="ak_pass">Password *</label>
          <div style="position:relative;">
            <input id="ak_pass" type="password" name="password" required minlength="6" placeholder="Minimal 6 karakter" style="padding-right:65px !important;">
            <button type="button" onclick="const inp=document.getElementById('ak_pass');const show=inp.type==='password';inp.type=show?'text':'password';this.textContent=show?'Tutup':'Lihat';" style="position:absolute;right:7px;top:5px;height:31px;padding:0 11px;border-radius:8px;border:1px solid #cbd5e1;background:#f8fafc;color:#334155;font-size:12px;font-weight:700;cursor:pointer;">
              Lihat
            </button>
          </div>
        </div>
      </div>

      <div class="hg-ak-grid-2">
        <div>
          <label for="ak_wa">No. WhatsApp *</label>
          <div style="display:flex;align-items:stretch;width:100%;height:41px;border:1px solid #bfdbfe;border-radius:11px;overflow:hidden;background:#ffffff;box-sizing:border-box;">
            <span style="display:inline-flex;align-items:center;padding:0 11px;background:#eff6ff;color:#1d4ed8;font-weight:800;font-size:13px;border-right:1px solid #bfdbfe;">+62</span>
            <input id="ak_wa" type="tel" name="no_wa" oninput="this.value=this.value.replace(/[^0-9]/g,'').replace(/^0+/,'');" required placeholder="81234567890" style="flex:1 !important;width:100% !important;height:100% !important;border:0 !important;padding:8px 11px !important;outline:none !important;">
          </div>
        </div>
        <div>
          <label for="ak_alamat">Alamat Rumah *</label>
          <input id="ak_alamat" type="text" name="alamat" required placeholder="Contoh: Jl. A. Yani Km. 35, Banjarbaru">
        </div>
      </div>

      <button type="submit" style="width:100%;height:42px;border-radius:11px;border:0;background:linear-gradient(135deg,#3b82f6,#2563eb);color:#ffffff;font-weight:800;font-size:13.5px;cursor:pointer;box-shadow:0 8px 18px rgba(37,99,235,0.24);">
        Tambah Akun Admin
      </button>
    </form>
  </div>

  {{-- KARTU 2: DAFTAR AKUN TERDAFTAR (SINKRON DENGAN PROFIL ADMIN) --}}
  <div style="background:#ffffff;border:1px solid rgba(37,99,235,0.16);border-radius:20px;padding:24px 26px;box-shadow:0 12px 28px rgba(30,58,138,0.08);">
    <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;padding-bottom:14px;margin-bottom:16px;border-bottom:1px solid rgba(37,99,235,0.14);">
      <div>
        <h2 style="margin:0 0 4px 0;font-size:18px;font-weight:800;color:#0f172a;">Daftar Akun Terdaftar</h2>
        <p style="margin:0;font-size:12.5px;color:#475569;">Menampilkan foto profil, tanggal pembuatan, email, nomor WhatsApp, alamat rumah, dan password secara real-time dari data akun.</p>
      </div>
      <span style="display:inline-flex;align-items:center;padding:5px 13px;border-radius:999px;background:#eff6ff;color:#1d4ed8;border:1px solid rgba(37,99,235,0.24);font-size:12px;font-weight:800;">
        {{ $allUsers->count() }} Terdaftar
      </span>
    </div>

    <div style="overflow-x:auto;border-radius:14px;border:1px solid rgba(37,99,235,0.16);">
      <table style="width:100%;border-collapse:collapse;">
        <thead>
          <tr style="background:#eff6ff;color:#1e3a8a;font-size:11.5px;font-weight:800;text-transform:uppercase;text-align:left;">
            <th style="padding:12px 14px;">Foto &amp; Nama Akun</th>
            <th style="padding:12px 14px;">Dibuat Kapan</th>
            <th style="padding:12px 14px;">Email &amp; No. WA</th>
            <th style="padding:12px 14px;">Alamat Rumah</th>
            <th style="padding:12px 14px;">Password</th>
            <th style="padding:12px 14px;">Status</th>
            <th style="padding:12px 14px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($allUsers as $u)
            @php
              $roleStr = strtoupper($u->role ?? 'ADMIN');
              $isSelf = (int) $u->id === (int) auth()->id();
              $isActive = (bool) ($u->is_active ?? 1);
              $createdInfo = $fmtCreated($u->created_at ?? null);
              $fotoUrl = null;
              foreach (['foto', 'avatar', 'photo', 'profile_photo_path'] as $fc) {
                  if (!empty($u->$fc)) {
                      $fotoUrl = asset($u->$fc);
                      break;
                  }
              }
              $initial = strtoupper(substr(trim($u->name ?? 'A'), 0, 1));
              $waRaw = trim((string) ($u->no_wa ?? ''));
              $waDigits = preg_replace('/[^0-9]/', '', $waRaw);
              if (str_starts_with($waDigits, '0')) $waDigits = '62' . substr($waDigits, 1);
              if ($waDigits !== '' && !str_starts_with($waDigits, '62')) $waDigits = '62' . $waDigits;
              $waDisplay = $waDigits !== '' ? ('+' . $waDigits) : '';
              $hasPlain = !empty($u->password_info);
              $detailPayload = [
                  'name'    => $u->name,
                  'role'    => $roleStr,
                  'email'   => $u->email,
                  'no_wa'   => $waDisplay ?: 'Belum diisi',
                  'alamat'  => (!empty($u->alamat) && $u->alamat !== '-') ? $u->alamat : 'Belum diisi',
                  'created' => $createdInfo['tgl'] . ' (' . $createdInfo['jam'] . ')',
                  'pass'    => $hasPlain ? $u->password_info : 'Terenkripsi (Klik Edit untuk set password baru)',
                  'status'  => $isActive ? 'AKTIF' : 'NONAKTIF',
                  'foto'    => $fotoUrl ?: '',
                  'initial' => $initial,
              ];
            @endphp
            <tr style="border-bottom:1px solid rgba(37,99,235,0.10);font-size:13px;color:#0f172a;">
              <td style="padding:12px 14px;min-width:195px;">
                <div style="display:flex;align-items:center;gap:11px;">
                  @if($fotoUrl)
                    <img src="{{ $fotoUrl }}" alt="{{ $u->name }}" style="width:44px;height:44px;border-radius:12px;object-fit:cover;border:1px solid #bfdbfe;flex-shrink:0;">
                  @else
                    <div style="width:44px;height:44px;border-radius:12px;background:#eff6ff;border:1px solid #bfdbfe;color:#1d4ed8;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:16px;flex-shrink:0;">
                      {{ $initial }}
                    </div>
                  @endif
                  <div>
                    <div style="font-weight:800;color:#0f172a;">{{ $u->name }}</div>
                    <span style="display:inline-block;margin-top:3px;padding:2px 9px;border-radius:999px;font-size:10.5px;font-weight:800;{{ $roleStr === 'PEMBINA' ? 'background:#fef3c7;color:#b45309;' : 'background:#eff6ff;color:#1d4ed8;' }}">
                      {{ $roleStr }}
                    </span>
                  </div>
                </div>
              </td>
              <td style="padding:12px 14px;min-width:185px;">
                <div style="font-weight:700;color:#1e3a8a;">{{ $createdInfo['tgl'] }}</div>
                <div style="font-size:11.5px;color:#64748b;">{{ $createdInfo['jam'] }}</div>
              </td>
              <td style="padding:12px 14px;min-width:195px;">
                <div style="color:#334155;font-weight:600;">{{ $u->email }}</div>
                @if($waDisplay !== '')
                  @php
                    $waInviteText = "Halo *{$u->name}*! 👋\n\n"
                      . "Selamat bergabung & semangat bertugas di *Bengkel Hunter Garage & Hunter Shop*! 🔧🏍️\n\n"
                      . "📋 *Detail Akses Akun Anda:*\n"
                      . "• *Nama:* {$u->name}\n"
                      . "• *Role:* {$roleStr}\n"
                      . "• *Email Login:* {$u->email}\n"
                      . ($hasPlain ? "• *Password:* {$u->password_info}\n" : "")
                      . "• *Link Login:* " . url('/login') . "\n\n"
                      . "Semangat bekerja dan berikan pelayanan terbaik untuk pelanggan Hunter Garage! 💪🔥";
                    $waInviteUrl = 'https://wa.me/' . $waDigits . '?text=' . rawurlencode($waInviteText);
                  @endphp
                  <div style="margin-top:3px;display:flex;flex-wrap:wrap;align-items:center;gap:6px;">
                    <a href="{{ $waInviteUrl }}" target="_blank" rel="noopener" title="Kirim detail akun & ucapan semangat ke WhatsApp" style="font-size:12px;font-weight:800;color:#059669;text-decoration:none;">
                      WA: {{ $waDisplay }}
                    </a>
                    <a href="{{ $waInviteUrl }}" target="_blank" rel="noopener" style="padding:2px 8px;border-radius:6px;background:#ecfdf5;border:1px solid #6ee7b7;color:#047857;font-size:10.5px;font-weight:800;text-decoration:none;">Kirim Info WA</a>
                  </div>
                @else
                  <div style="font-size:12px;color:#94a3b8;margin-top:3px;">WA: Belum diisi</div>
                @endif
              </td>
              <td style="padding:12px 14px;min-width:180px;color:#334155;">
                {{ !empty($u->alamat) && $u->alamat !== '-' ? $u->alamat : 'Belum diisi' }}
              </td>
              <td style="padding:12px 14px;min-width:165px;">
                @if($hasPlain)
                  <div style="display:flex;align-items:center;gap:6px;">
                    <code id="pw_mask_{{ $u->id }}" data-real="{{ $u->password_info }}" data-shown="0" style="background:#f1f5f9;padding:3px 8px;border-radius:7px;font-size:12px;color:#0f172a;">••••••••</code>
                    <button type="button" onclick="const el=document.getElementById('pw_mask_{{ $u->id }}');const sh=el.getAttribute('data-shown')==='1';el.textContent=sh?'••••••••':el.getAttribute('data-real');el.setAttribute('data-shown',sh?'0':'1');this.textContent=sh?'Lihat':'Tutup';" style="padding:3px 8px;border-radius:7px;border:1px solid #cbd5e1;background:#ffffff;color:#334155;font-size:11px;font-weight:700;cursor:pointer;">
                      Lihat
                    </button>
                  </div>
                @else
                  <span style="font-size:11.5px;color:#64748b;">Terenkripsi (Edit untuk set)</span>
                @endif
              </td>
              <td style="padding:12px 14px;">
                <span style="padding:4px 10px;border-radius:999px;font-size:11px;font-weight:800;{{ $isActive ? 'background:#ecfdf5;color:#047857;' : 'background:#fee2e2;color:#b91c1c;' }}">
                  {{ $isActive ? 'AKTIF' : 'NONAKTIF' }}
                </span>
              </td>
              <td style="padding:12px 14px;white-space:nowrap;">
                <button type="button"
                  data-detail="{{ json_encode($detailPayload) }}"
                  onclick="openAkunDetailModal(this)"
                  style="padding:5px 11px;border-radius:8px;border:1px solid #cbd5e1;background:#f8fafc;color:#0f172a;font-size:12px;font-weight:700;cursor:pointer;margin-right:4px;">
                  Detail
                </button>
                <button type="button"
                  data-id="{{ $u->id }}"
                  data-payload="{{ json_encode(['name' => $u->name, 'email' => $u->email, 'no_wa' => $waDisplay, 'alamat' => $u->alamat ?? '', 'pass' => $u->password_info ?? '']) }}"
                  onclick="openAkunEditModal(this)"
                  style="padding:5px 11px;border-radius:8px;border:1px solid #bfdbfe;background:#eff6ff;color:#1d4ed8;font-size:12px;font-weight:700;cursor:pointer;margin-right:4px;">
                  Edit
                </button>
                @if(!$isSelf)
                  <form action="{{ url('/pembina/akun-crud/' . $u->id . '/toggle') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" style="padding:5px 11px;border-radius:8px;border:1px solid #cbd5e1;background:#ffffff;color:#334155;font-size:12px;font-weight:700;cursor:pointer;margin-right:4px;">
                      {{ $isActive ? 'Nonaktifkan' : 'Aktifkan' }}
                    </button>
                  </form>
                  <form action="{{ url('/pembina/akun-crud/' . $u->id . '/delete') }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus akun {{ $u->name }} secara permanen?')">
                    @csrf
                    <button type="submit" style="padding:5px 11px;border-radius:8px;border:1px solid #fecaca;background:#fef2f2;color:#b91c1c;font-size:12px;font-weight:700;cursor:pointer;">
                      Hapus
                    </button>
                  </form>
                @endif
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>

{{-- MODAL DETAIL KARTU IDENTITAS AKUN & FOTO PROFIL --}}
<div id="hgAkunDetailBackdrop" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,0.55);backdrop-filter:blur(3px);z-index:100001;align-items:center;justify-content:center;padding:18px;">
  <div style="background:#ffffff;border:1px solid rgba(37,99,235,0.22);border-radius:22px;max-width:480px;width:100%;padding:24px 26px;box-shadow:0 24px 48px rgba(15,23,42,0.26);">
    <div style="display:flex;align-items:center;justify-content:space-between;padding-bottom:14px;margin-bottom:16px;border-bottom:1px solid rgba(37,99,235,0.14);">
      <h3 style="margin:0;font-size:17px;font-weight:800;color:#0f172a;">Detail Lengkap Identitas Akun</h3>
      <button type="button" onclick="document.getElementById('hgAkunDetailBackdrop').style.display='none'" style="width:32px;height:32px;border-radius:9px;border:1px solid #cbd5e1;background:#f8fafc;color:#334155;font-weight:800;cursor:pointer;">✕</button>
    </div>

    <div style="display:flex;align-items:center;gap:16px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:16px;padding:15px;margin-bottom:16px;">
      <img id="det_ak_foto" src="" alt="Foto Profil" style="display:none;width:72px;height:72px;border-radius:16px;object-fit:cover;border:2px solid #bfdbfe;">
      <div id="det_ak_init" style="width:72px;height:72px;border-radius:16px;background:#eff6ff;border:1px solid #bfdbfe;color:#1d4ed8;display:flex;align-items:center;justify-content:center;font-size:26px;font-weight:800;">A</div>
      <div>
        <div id="det_ak_name" style="font-size:17px;font-weight:800;color:#0f172a;"></div>
        <div id="det_ak_email" style="font-size:13px;color:#475569;margin-top:2px;"></div>
        <div style="margin-top:6px;">
          <span id="det_ak_role" style="padding:3px 10px;border-radius:999px;background:#eff6ff;color:#1d4ed8;font-size:11px;font-weight:800;"></span>
          <span id="det_ak_status" style="padding:3px 10px;border-radius:999px;background:#ecfdf5;color:#047857;font-size:11px;font-weight:800;margin-left:4px;"></span>
        </div>
      </div>
    </div>

    <div style="display:flex;flex-direction:column;gap:10px;font-size:13px;color:#0f172a;">
      <div style="display:flex;justify-content:space-between;padding:9px 12px;background:#f8fafc;border-radius:10px;">
        <span style="color:#64748b;font-weight:600;">No. WhatsApp</span>
        <strong id="det_ak_wa" style="color:#059669;"></strong>
      </div>
      <div style="display:flex;justify-content:space-between;gap:12px;padding:9px 12px;background:#f8fafc;border-radius:10px;">
        <span style="color:#64748b;font-weight:600;flex-shrink:0;">Alamat Rumah</span>
        <strong id="det_ak_alamat" style="text-align:right;"></strong>
      </div>
      <div style="display:flex;justify-content:space-between;gap:12px;padding:9px 12px;background:#f8fafc;border-radius:10px;">
        <span style="color:#64748b;font-weight:600;flex-shrink:0;">Dibuat Pada</span>
        <strong id="det_ak_created" style="text-align:right;color:#1e3a8a;"></strong>
      </div>
      <div style="display:flex;justify-content:space-between;gap:12px;padding:9px 12px;background:#f8fafc;border-radius:10px;">
        <span style="color:#64748b;font-weight:600;flex-shrink:0;">Password</span>
        <code id="det_ak_pass" style="background:#ffffff;padding:2px 8px;border-radius:6px;border:1px solid #cbd5e1;font-weight:700;"></code>
      </div>
    </div>

    <div style="display:flex;justify-content:flex-end;margin-top:16px;">
      <button type="button" onclick="document.getElementById('hgAkunDetailBackdrop').style.display='none'" style="height:39px;padding:0 20px;border-radius:10px;border:0;background:#2563eb;color:#ffffff;font-weight:800;cursor:pointer;">Tutup</button>
    </div>
  </div>
</div>

{{-- MODAL EDIT AKUN & RESET PASSWORD --}}
<style>
  #hgAkunEditBackdrop * {
    box-sizing: border-box !important;
  }
  #hgAkunEditForm {
    display: block !important;
    width: 100% !important;
    max-width: 100% !important;
    text-align: left !important;
  }
  #hgAkunEditForm .hg-eak-field {
    display: block !important;
    width: 100% !important;
    margin-bottom: 13px !important;
    text-align: left !important;
  }
  #hgAkunEditForm .hg-eak-grid {
    display: grid !important;
    grid-template-columns: 1fr 1fr !important;
    gap: 12px !important;
    width: 100% !important;
    margin-bottom: 13px !important;
    text-align: left !important;
  }
  @media (max-width: 600px) {
    #hgAkunEditForm .hg-eak-grid {
      grid-template-columns: 1fr !important;
    }
  }
  #hgAkunEditForm label {
    display: block !important;
    width: 100% !important;
    font-size: 12px !important;
    font-weight: 700 !important;
    color: #1e3a8a !important;
    margin-bottom: 5px !important;
    text-align: left !important;
  }
  #hgAkunEditForm input[type="text"],
  #hgAkunEditForm input[type="email"] {
    display: block !important;
    width: 100% !important;
    max-width: 100% !important;
    height: 40px !important;
    padding: 8px 12px !important;
    border-radius: 10px !important;
    border: 1px solid #bfdbfe !important;
    background: #ffffff !important;
    color: #0f172a !important;
    font-size: 13px !important;
  }
  #hgAkunEditForm .hg-eak-wa-wrap {
    display: flex !important;
    align-items: stretch !important;
    width: 100% !important;
    height: 40px !important;
    border: 1px solid #bfdbfe !important;
    border-radius: 10px !important;
    overflow: hidden !important;
    background: #ffffff !important;
  }
  #hgAkunEditForm .hg-eak-wa-prefix {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    padding: 0 11px !important;
    background: #eff6ff !important;
    color: #1d4ed8 !important;
    font-weight: 800 !important;
    font-size: 13px !important;
    border-right: 1px solid #bfdbfe !important;
    flex-shrink: 0 !important;
  }
  #hgAkunEditForm .hg-eak-wa-wrap input {
    flex: 1 !important;
    width: 100% !important;
    height: 100% !important;
    border: 0 !important;
    border-radius: 0 !important;
    padding: 8px 11px !important;
    font-size: 13px !important;
    color: #0f172a !important;
    outline: none !important;
  }
  #hgAkunEditForm .hg-eak-actions {
    display: flex !important;
    flex-direction: row !important;
    align-items: center !important;
    justify-content: flex-end !important;
    gap: 10px !important;
    width: 100% !important;
    margin-top: 18px !important;
    padding-top: 14px !important;
    border-top: 1px solid #e2e8f0 !important;
  }
</style>

<div id="hgAkunEditBackdrop" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,0.55);backdrop-filter:blur(3px);z-index:100002;align-items:center;justify-content:center;padding:18px;">
  <div style="background:#ffffff;border:1px solid rgba(37,99,235,0.22);border-radius:20px;max-width:520px;width:100%;padding:24px 26px;box-shadow:0 24px 48px rgba(15,23,42,0.26);text-align:left;">
    <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;padding-bottom:14px;margin-bottom:16px;border-bottom:1px solid rgba(37,99,235,0.14);">
      <div>
        <h3 style="margin:0 0 4px 0;font-size:17.5px;font-weight:800;color:#0f172a;">Edit Data Akun &amp; Password</h3>
        <p style="margin:0;font-size:12.5px;color:#475569;">Perbarui nama, email, nomor WhatsApp, alamat, atau ganti password baru.</p>
      </div>
      <button type="button" onclick="document.getElementById('hgAkunEditBackdrop').style.display='none'" style="width:34px !important;min-width:34px !important;height:34px !important;padding:0 !important;border-radius:10px;border:1px solid #cbd5e1;background:#f8fafc;color:#334155;font-weight:800;font-size:14px;display:inline-flex;align-items:center;justify-content:center;cursor:pointer;flex-shrink:0;">✕</button>
    </div>

    <form id="hgAkunEditForm" method="POST">
      @csrf
      <div class="hg-eak-field">
        <label for="eak_name">Nama Lengkap *</label>
        <input type="text" name="name" id="eak_name" required>
      </div>

      <div class="hg-eak-grid">
        <div>
          <label for="eak_email">Email Login *</label>
          <input type="email" name="email" id="eak_email" required>
        </div>
        <div>
          <label for="eak_wa">No. WhatsApp</label>
          <div class="hg-eak-wa-wrap">
            <span class="hg-eak-wa-prefix">+62</span>
            <input type="tel" name="no_wa" id="eak_wa" oninput="this.value=this.value.replace(/[^0-9]/g,'').replace(/^0+/,'');" placeholder="81234567890">
          </div>
        </div>
      </div>

      <div class="hg-eak-field">
        <label for="eak_alamat">Alamat Lengkap</label>
        <input type="text" name="alamat" id="eak_alamat" placeholder="Contoh: Jl. Taruna Praja Raya, Banjarbaru">
      </div>

      <div class="hg-eak-field" style="margin-bottom:0 !important;">
        <label for="eak_pass">Password Baru (Kosongkan jika tidak ingin mengubah)</label>
        <input type="text" name="password" id="eak_pass" minlength="6" placeholder="Isi password baru minimal 6 karakter...">
      </div>

      <div class="hg-eak-actions">
        <button type="button" onclick="document.getElementById('hgAkunEditBackdrop').style.display='none'" style="height:40px;padding:0 18px;border-radius:10px;border:1px solid #cbd5e1;background:#ffffff;color:#334155;font-size:13px;font-weight:700;cursor:pointer;width:auto !important;">Batal</button>
        <button type="submit" style="height:40px;padding:0 22px;border-radius:10px;border:0;background:linear-gradient(135deg,#3b82f6,#2563eb);color:#ffffff;font-size:13px;font-weight:800;cursor:pointer;box-shadow:0 6px 16px rgba(37,99,235,0.24);width:auto !important;">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

<script>
function openAkunDetailModal(btn) {
  const d = JSON.parse(btn.getAttribute('data-detail') || '{}');
  const img = document.getElementById('det_ak_foto');
  const init = document.getElementById('det_ak_init');
  if (d.foto) {
    img.src = d.foto;
    img.style.display = 'block';
    init.style.display = 'none';
  } else {
    img.style.display = 'none';
    init.textContent = d.initial || 'A';
    init.style.display = 'flex';
  }
  document.getElementById('det_ak_name').textContent = d.name || '-';
  document.getElementById('det_ak_email').textContent = d.email || '-';
  document.getElementById('det_ak_role').textContent = 'Role: ' + (d.role || 'ADMIN');
  document.getElementById('det_ak_status').textContent = d.status || 'AKTIF';
  document.getElementById('det_ak_wa').textContent = d.no_wa || 'Belum diisi';
  document.getElementById('det_ak_alamat').textContent = d.alamat || 'Belum diisi';
  document.getElementById('det_ak_created').textContent = d.created || '-';
  document.getElementById('det_ak_pass').textContent = d.pass || '-';
  document.getElementById('hgAkunDetailBackdrop').style.display = 'flex';
}

function openAkunEditModal(btn) {
  const id = btn.getAttribute('data-id');
  const d = JSON.parse(btn.getAttribute('data-payload') || '{}');
  const form = document.getElementById('hgAkunEditForm');
  form.action = '/pembina/akun-crud/' + id + '/update';
  document.getElementById('eak_name').value = d.name || '';
  document.getElementById('eak_email').value = d.email || '';
  document.getElementById('eak_wa').value = (d.no_wa && d.no_wa !== '-') ? String(d.no_wa).replace(/^(\+62|62|0)+/, '') : '';
  document.getElementById('eak_alamat').value = (d.alamat && d.alamat !== '-') ? d.alamat : '';
  document.getElementById('eak_pass').value = '';
  document.getElementById('hgAkunEditBackdrop').style.display = 'flex';
}
</script>
@endsection