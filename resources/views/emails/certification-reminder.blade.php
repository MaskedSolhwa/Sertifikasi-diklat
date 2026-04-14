<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
body { font-family: 'Segoe UI', sans-serif; background:#f4f7f6; margin:0; padding:0; }
.wrapper { max-width:560px; margin:30px auto; }
.header { background:linear-gradient(135deg,#1a4731,#2e8b57); padding:28px 32px; border-radius:16px 16px 0 0; text-align:center; }
.header h1 { color:white; font-size:1.3rem; margin:0 0 4px; }
.header p { color:rgba(255,255,255,0.7); font-size:0.82rem; margin:0; }
.body { background:white; padding:28px 32px; }
.alert-box { padding:16px; border-radius:10px; margin-bottom:20px; font-size:0.9rem; }
.alert-mendesak   { background:#fff3e0; border-left:4px solid #e05c1a; color:#7c2d12; }
.alert-kadaluarsa { background:#fef2f2; border-left:4px solid #dc2626; color:#7f1d1d; }
.alert-peringatan { background:#fef9c3; border-left:4px solid #f0b429; color:#713f12; }
.info-row { display:flex; justify-content:space-between; padding:10px 0; border-bottom:1px solid #f3f4f6; font-size:0.88rem; }
.info-label { color:#6b7280; font-weight:500; }
.info-value { color:#111827; font-weight:700; }
.btn { display:inline-block; background:#2e8b57; color:white; padding:12px 24px; border-radius:8px; text-decoration:none; font-weight:700; font-size:0.88rem; margin-top:20px; }
.footer { background:#f9fafb; padding:16px 32px; border-radius:0 0 16px 16px; text-align:center; font-size:0.75rem; color:#9ca3af; }
</style>
</head>
<body>
<div class="wrapper">
    <div class="header">
        <h1>🏥 RS Hermina Ciputat</h1>
        <p>Sistem Informasi Diklat & Sertifikasi</p>
    </div>
    <div class="body">
        <p style="font-size:0.95rem;color:#374151;margin-bottom:16px;">
            Kepada Yth. <strong>{{ $certification->user->name }}</strong>,
        </p>

        @php
            $alertClass = match($reminderType) {
                'kadaluarsa' => 'alert-kadaluarsa',
                'h30'        => 'alert-mendesak',
                default      => 'alert-peringatan',
            };
            $alertMsg = match($reminderType) {
                'h180'       => '🔔 Sertifikasi Anda akan kadaluarsa dalam <strong>6 bulan</strong> ke depan.',
                'h90'        => '⚡ Sertifikasi Anda akan kadaluarsa dalam <strong>3 bulan</strong> ke depan.',
                'h30'        => '🔥 <strong>Perhatian!</strong> Sertifikasi Anda akan kadaluarsa dalam <strong>30 hari</strong>!',
                'kadaluarsa' => '🚨 <strong>Sertifikasi Anda telah KADALUARSA hari ini.</strong> Segera perpanjang!',
                default      => 'Notifikasi sertifikasi.',
            };
        @endphp

        <div class="alert-box {{ $alertClass }}">{!! $alertMsg !!}</div>

        <div>
            <div class="info-row">
                <span class="info-label">Jenis Sertifikasi</span>
                <span class="info-value">{{ $certification->certificationType->name }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">No. Sertifikat</span>
                <span class="info-value">{{ $certification->cert_number ?? '-' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Tanggal Terbit</span>
                <span class="info-value">{{ \Carbon\Carbon::parse($certification->issue_date)->format('d F Y') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Tanggal Kadaluarsa</span>
                <span class="info-value" style="color:{{ $daysRemaining <= 30 ? '#dc2626' : '#111827' }}">
                    {{ \Carbon\Carbon::parse($certification->expiry_date)->format('d F Y') }}
                </span>
            </div>
            <div class="info-row" style="border:none;">
                <span class="info-label">Sisa Hari</span>
                <span class="info-value" style="color:{{ $daysRemaining <= 0 ? '#dc2626' : ($daysRemaining <= 30 ? '#c2410c' : '#a16207') }}">
                    {{ $daysRemaining > 0 ? $daysRemaining . ' hari' : 'KADALUARSA' }}
                </span>
            </div>
        </div>

        <p style="font-size:0.84rem;color:#6b7280;margin-top:16px;line-height:1.6;">
            Harap segera melakukan perpanjangan sertifikasi kepada bagian HRD atau penyelenggara terkait.
            Sertifikasi yang kadaluarsa dapat mempengaruhi legalitas praktik dan kualifikasi kerja Anda.
        </p>

        <a href="{{ config('app.url') }}/dashboard" class="btn">Lihat Detail Sertifikasi →</a>
    </div>
    <div class="footer">
        Email ini dikirim otomatis oleh Sistem Diklat RS Hermina Ciputat.<br>
        Hubungi HRD: <strong>{{ config('mail.from.address') }}</strong><br><br>
        <em>© {{ date('Y') }} RS Hermina Ciputat — Divisi HRD</em>
    </div>
</div>
</body>
</html>
