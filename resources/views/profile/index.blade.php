@extends('layouts.app')

@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')
@section('breadcrumb', 'Pengaturan → Profil')

@section('content')

<div style="max-width:700px;">

    <!-- PROFILE INFO -->
    <div class="card" style="margin-bottom:20px;">
        <div class="card-header">
            <div class="card-title">👤 Informasi Akun</div>
        </div>
        <div class="card-body">
            <!-- Avatar -->
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:24px; padding:16px; background:var(--gray-50); border-radius:12px;">
                <div class="user-avatar" style="width:60px;height:60px;font-size:1.3rem;border-radius:50%;background:linear-gradient(135deg, var(--green-500), var(--gold));display:flex;align-items:center;justify-content:center;color:white;font-weight:800;">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
                <div>
                    <div style="font-size:1.1rem;font-weight:800;color:var(--gray-900);">{{ $user->name }}</div>
                    <div style="font-size:0.82rem;color:var(--gray-500);">{{ $user->role === 'hrd_admin' ? 'HRD Administrator' : 'Karyawan' }}</div>
                    <div style="font-size:0.78rem;color:var(--gray-400);">{{ $user->department->name ?? '-' }} • {{ $user->position ?? '-' }}</div>
                </div>
            </div>

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf @method('PUT')
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                    <div class="form-group" style="grid-column:span 2;">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" value="{{ $user->email }}" disabled style="background:var(--gray-50);">
                    </div>
                    <div class="form-group">
                        <label class="form-label">No. Telepon</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" placeholder="08xxxxxxxxxx">
                    </div>
                </div>
                @if($errors->any())<div class="alert-flash error" style="margin-bottom:14px;">{{ $errors->first() }}</div>@endif
                <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>
            </form>
        </div>
    </div>

    <!-- CHANGE PASSWORD -->
    <div class="card" style="margin-bottom:20px;">
        <div class="card-header">
            <div class="card-title">🔒 Ubah Password</div>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('profile.password') }}">
                @csrf @method('PUT')
                <div class="form-group">
                    <label class="form-label">Password Saat Ini *</label>
                    <input type="password" name="current_password" class="form-control" required placeholder="Masukkan password lama">
                </div>
                <div class="form-group">
                    <label class="form-label">Password Baru * <span style="color:var(--gray-400)">(min. 8 karakter)</span></label>
                    <input type="password" name="password" class="form-control" required placeholder="Password baru">
                </div>
                <div class="form-group">
                    <label class="form-label">Konfirmasi Password Baru *</label>
                    <input type="password" name="password_confirmation" class="form-control" required placeholder="Ulangi password baru">
                </div>
                <button type="submit" class="btn btn-primary">🔑 Update Password</button>
            </form>
        </div>
    </div>

    <!-- NOTIFICATION SETTINGS (HRD Only) -->
    @if($user->role === 'hrd_admin' && isset($contact))
    <div class="card">
        <div class="card-header">
            <div class="card-title">🔔 Pengaturan Notifikasi</div>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('notification.settings.update') }}">
                @csrf @method('PUT')
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:16px;">
                    <div class="form-group">
                        <label class="form-label">No. WhatsApp HRD</label>
                        <input type="text" name="whatsapp" class="form-control" value="{{ $contact->whatsapp }}" placeholder="6281xxxxxxxx (format internasional)">
                    </div>
                    <div class="form-group">
                        <label class="form-label">No. Telepon/SMS HRD</label>
                        <input type="text" name="phone" class="form-control" value="{{ $contact->phone }}" placeholder="08xxxxxxxxxx">
                    </div>
                </div>

                <div style="background:var(--gray-50);border-radius:10px;padding:16px;margin-bottom:16px;">
                    <div style="font-size:0.82rem;font-weight:700;color:var(--gray-700);margin-bottom:12px;">Channel Notifikasi</div>
                    <div style="display:flex;flex-direction:column;gap:8px;">
                        @foreach(['email_notifications'=>'📧 Email','sms_notifications'=>'📱 SMS','whatsapp_notifications'=>'💬 WhatsApp'] as $key=>$label)
                        <label style="display:flex;align-items:center;gap:10px;cursor:pointer;">
                            <input type="checkbox" name="{{ $key }}" value="1" {{ $contact->{$key} ? 'checked' : '' }} style="accent-color:var(--green-600);width:16px;height:16px;">
                            <span style="font-size:0.85rem;color:var(--gray-700);">{{ $label }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <div style="background:var(--gray-50);border-radius:10px;padding:16px;margin-bottom:16px;">
                    <div style="font-size:0.82rem;font-weight:700;color:var(--gray-700);margin-bottom:12px;">Waktu Pengiriman</div>
                    <div style="display:flex;flex-direction:column;gap:8px;">
                        @foreach(['notify_h180'=>'⏰ H-6 Bulan sebelum kadaluarsa','notify_h90'=>'⏰ H-3 Bulan sebelum kadaluarsa','notify_h30'=>'🔥 H-1 Bulan sebelum kadaluarsa','notify_expired'=>'💀 Saat tanggal kadaluarsa','notify_new_upload'=>'📤 Saat ada upload baru'] as $key=>$label)
                        <label style="display:flex;align-items:center;gap:10px;cursor:pointer;">
                            <input type="checkbox" name="{{ $key }}" value="1" {{ $contact->{$key} ? 'checked' : '' }} style="accent-color:var(--green-600);width:16px;height:16px;">
                            <span style="font-size:0.85rem;color:var(--gray-700);">{{ $label }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <div style="padding:12px;background:#fef9c3;border-radius:8px;font-size:0.78rem;color:#a16207;margin-bottom:16px;">
                    <strong>📌 Cron Job:</strong> Tambahkan baris ini ke crontab server:<br>
                    <code style="background:rgba(0,0,0,0.08);padding:3px 6px;border-radius:4px;font-size:0.76rem;">* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1</code>
                </div>

                <button type="submit" class="btn btn-primary">💾 Simpan Pengaturan</button>
            </form>
        </div>
    </div>
    @endif

</div>
@endsection
