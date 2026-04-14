@extends('layouts.app')

@section('title', 'Beranda Saya')
@section('page-title', 'Beranda')
@section('breadcrumb', 'Selamat Datang, {{ auth()->user()->name }}')

@section('content')

<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:20px;">
    <div class="stat-card">
        <div class="stat-icon blue">🎓</div>
        <div class="stat-number">{{ $certs->count() }}</div>
        <div class="stat-label">Total Sertifikasi</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange">🔥</div>
        <div class="stat-number" style="color:#c2410c;">{{ $mendesak->count() }}</div>
        <div class="stat-label">Segera Diperbarui</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red">💀</div>
        <div class="stat-number" style="color:#dc2626;">{{ $kadaluarsa->count() }}</div>
        <div class="stat-label">Kadaluarsa</div>
    </div>
</div>

@if($kadaluarsa->count() > 0)
<div class="alert-flash error" style="margin-bottom:16px;">
    ⚠ <strong>Perhatian!</strong> {{ $kadaluarsa->count() }} sertifikasi Anda sudah kadaluarsa. Segera hubungi HRD.
</div>
@endif

<div class="card">
    <div class="card-header">
        <div class="card-title">🎓 Sertifikasi Saya</div>
    </div>
    <div class="table-wrapper">
        @if($certs->isEmpty())
            <div class="empty-state"><div class="empty-state-icon">🎓</div><div class="empty-state-title">Belum Ada Sertifikasi</div></div>
        @else
        <table>
            <thead><tr><th>Jenis Sertifikasi</th><th>Tgl Terbit</th><th>Kadaluarsa</th><th>Sisa Hari</th><th>Status</th></tr></thead>
            <tbody>
                @foreach($certs as $cert)
                <tr>
                    <td style="font-weight:600;">{{ $cert->certificationType->name }}</td>
                    <td style="font-size:0.82rem;">{{ \Carbon\Carbon::parse($cert->issue_date)->format('d M Y') }}</td>
                    <td style="font-size:0.82rem;">{{ \Carbon\Carbon::parse($cert->expiry_date)->format('d M Y') }}</td>
                    <td>
                        @php $dr = $cert->days_remaining; @endphp
                        <span style="font-weight:700;color:{{ $dr<0?'#dc2626':($dr<=30?'#c2410c':($dr<=90?'#a16207':'#2e8b57')) }}">
                            {{ $dr>=0 ? $dr.' hari' : 'Lewat '.abs($dr).' hari' }}
                        </span>
                    </td>
                    <td><span class="badge badge-{{ $cert->status }}">{{ ucfirst($cert->status) }}</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
</div>
@endsection
