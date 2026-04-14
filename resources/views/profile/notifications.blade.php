@extends('layouts.app')

@section('title', 'Pengaturan Notifikasi')
@section('page-title', 'Pengaturan Notifikasi')
@section('breadcrumb', 'Sistem → Pengaturan Notifikasi')

@section('content')
<div style="max-width:680px;">

    @if(session('success'))
        <div class="alert-flash success" style="margin-bottom:20px;">✓ {{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert-flash error" style="margin-bottom:20px;">⚠ {{ $errors->first() }}</div>
    @endif

    <div class="card">
        <div class="card-header">
            <div class="card-title">🔔 Pengaturan Notifikasi Otomatis</div>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('notification.settings.update') }}">
                @csrf
                @method('PUT')

                {{-- Kontak --}}
                <div style="background:var(--gray-50);border-radius:12px;padding:18px;margin-bottom:20px;border:1px solid var(--gray-200);">
                    <div style="font-size:0.88rem;font-weight:700;color:var(--gray-700);margin-bottom:14px;">📞 Kontak Penerima</div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                        <div class="form-group" style="margin-bottom:0;">
                            <label class="form-label">No. WhatsApp HRD</label>
                            <input type="text" name="whatsapp" class="form-control"
                                value="{{ old('whatsapp', $contact->whatsapp ?? '') }}"
                                placeholder="628xxxxxxxxxx">
                        </div>
                        <div class="form-group" style="margin-bottom:0;">
                            <label class="form-label">No. Telepon / SMS</label>
                            <input type="text" name="phone" class="form-control"
                                value="{{ old('phone', $contact->phone ?? '') }}"
                                placeholder="08xxxxxxxxxx">
                        </div>
                    </div>
                </div>

                {{-- Channel --}}
                <div style="background:var(--gray-50);border-radius:12px;padding:18px;margin-bottom:20px;border:1px solid var(--gray-200);">
                    <div style="font-size:0.88rem;font-weight:700;color:var(--gray-700);margin-bottom:14px;">📡 Channel Pengiriman</div>
                    <div style="display:flex;flex-direction:column;gap:8px;">
                        @foreach([
                            'email_notifications'    => ['📧', 'Email', 1],
                            'sms_notifications'      => ['📱', 'SMS', 0],
                            'whatsapp_notifications' => ['💬', 'WhatsApp', 0],
                        ] as $key => [$icon, $label, $default])
                        <label style="display:flex;align-items:center;gap:12px;cursor:pointer;padding:10px 14px;background:white;border-radius:8px;border:1px solid var(--gray-200);">
                            <input type="checkbox" name="{{ $key }}" value="1"
                                {{ old($key, $contact->{$key} ?? $default) ? 'checked' : '' }}
                                style="accent-color:var(--green-600);width:17px;height:17px;flex-shrink:0;">
                            <span style="font-size:0.86rem;color:var(--gray-700);">{{ $icon }} {{ $label }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                {{-- Waktu --}}
                <div style="background:var(--gray-50);border-radius:12px;padding:18px;margin-bottom:20px;border:1px solid var(--gray-200);">
                    <div style="font-size:0.88rem;font-weight:700;color:var(--gray-700);margin-bottom:14px;">⏰ Kapan Notifikasi Dikirim</div>
                    <div style="display:flex;flex-direction:column;gap:8px;">
                        @foreach([
                            'notify_h180'     => ['🟢', 'H-6 Bulan (180 hari) sebelum kadaluarsa', 'Peringatan dini'],
                            'notify_h90'      => ['🟡', 'H-3 Bulan (90 hari) sebelum kadaluarsa',  'Mulai proses perpanjangan'],
                            'notify_h30'      => ['🔴', 'H-1 Bulan (30 hari) — MENDESAK',           'Segera perpanjang!'],
                            'notify_expired'  => ['💀', 'Tepat saat tanggal kadaluarsa',             'Notifikasi final'],
                            'notify_new_upload' => ['📤', 'Saat ada upload sertifikasi baru',        'Konfirmasi unggahan baru'],
                        ] as $key => [$icon, $title, $desc])
                        <label style="display:flex;align-items:flex-start;gap:12px;cursor:pointer;padding:11px 14px;background:white;border-radius:8px;border:1px solid var(--gray-200);">
                            <input type="checkbox" name="{{ $key }}" value="1"
                                {{ old($key, $contact->{$key} ?? 1) ? 'checked' : '' }}
                                style="accent-color:var(--green-600);width:17px;height:17px;flex-shrink:0;margin-top:2px;">
                            <div>
                                <div style="font-size:0.86rem;font-weight:600;color:var(--gray-800);">{{ $icon }} {{ $title }}</div>
                                <div style="font-size:0.75rem;color:var(--gray-400);margin-top:2px;">{{ $desc }}</div>
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>

                <div style="padding:14px 16px;background:#fef9c3;border:1px solid #fde047;border-radius:10px;margin-bottom:20px;">
                    <div style="font-size:0.82rem;font-weight:700;color:#a16207;margin-bottom:6px;">⚙ Setup Cron Job</div>
                    <div style="font-size:0.78rem;color:#92400e;line-height:1.6;">
                        Tambahkan ke crontab server untuk pengiriman otomatis pukul 07:00 WIB:<br>
                        <code style="display:block;background:rgba(0,0,0,0.08);padding:6px 10px;border-radius:6px;margin-top:6px;font-size:0.74rem;word-break:break-all;">
                            * * * * * cd /path/to/hermina-diklat && php artisan schedule:run >> /dev/null 2>&1
                        </code>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:12px;">
                    💾 Simpan Pengaturan Notifikasi
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
