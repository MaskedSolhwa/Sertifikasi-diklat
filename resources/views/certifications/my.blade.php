@extends('layouts.app')
@section('title', 'Sertifikasi Saya')
@section('page-title', 'Sertifikasi Saya')
@section('breadcrumb', 'Menu Saya → Sertifikasi')
@section('content')
<div class="card">
    <div class="card-header"><div class="card-title">🎓 Daftar Sertifikasi Saya</div></div>
    <div class="table-wrapper">
        @if($certs->isEmpty())
            <div class="empty-state"><div class="empty-state-icon">🎓</div><div class="empty-state-title">Belum Ada Sertifikasi</div><div class="empty-state-desc">Hubungi HRD untuk mengunggah sertifikasi Anda.</div></div>
        @else
        <table>
            <thead><tr><th>Jenis Sertifikasi</th><th>No. Sertifikat</th><th>Tgl Terbit</th><th>Kadaluarsa</th><th>Sisa Hari</th><th>Status</th><th>File</th></tr></thead>
            <tbody>
                @foreach($certs as $cert)
                <tr>
                    <td><div style="font-weight:700;">{{ $cert->certificationType->name }}</div>@if($cert->certificationType->is_mandatory)<span style="font-size:0.68rem;background:#fef3c7;color:#a16207;padding:1px 5px;border-radius:4px;font-weight:700;">WAJIB</span>@endif</td>
                    <td style="font-size:0.82rem;font-family:monospace;">{{ $cert->cert_number ?? '-' }}</td>
                    <td style="font-size:0.82rem;">{{ \Carbon\Carbon::parse($cert->issue_date)->format('d M Y') }}</td>
                    <td style="font-size:0.82rem;">{{ \Carbon\Carbon::parse($cert->expiry_date)->format('d M Y') }}</td>
                    <td>@php $dr=$cert->days_remaining; @endphp<span style="font-weight:700;color:{{ $dr<0?'#dc2626':($dr<=30?'#c2410c':($dr<=90?'#a16207':'#2e8b57')) }}">{{ $dr>=0?$dr.' hari':'Lewat '.abs($dr).' hari' }}</span></td>
                    <td><span class="badge badge-{{ $cert->status }}">{{ ucfirst($cert->status) }}</span></td>
                    <td>@if($cert->file_path)<a href="{{ route('certifications.download',$cert->id) }}" class="btn btn-sm btn-secondary">📥 Unduh</a>@else<span style="color:var(--gray-400);font-size:0.8rem;">-</span>@endif</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
</div>
@endsection
