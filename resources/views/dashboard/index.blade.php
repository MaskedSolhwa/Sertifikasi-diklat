@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('breadcrumb', 'Ringkasan Sistem Sertifikasi')

@section('content')

<!-- STAT CARDS -->
<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-top">
            <div class="stat-icon blue">📋</div>
        </div>
        <div class="stat-number">{{ number_format($stats['total_certifications']) }}</div>
        <div class="stat-label">Total Sertifikasi</div>
    </div>
    <div class="stat-card">
        <div class="stat-top">
            <div class="stat-icon green">👥</div>
        </div>
        <div class="stat-number">{{ number_format($stats['total_staff']) }}</div>
        <div class="stat-label">Total Staf Aktif</div>
    </div>
    <div class="stat-card">
        <div class="stat-top">
            <div class="stat-icon green">✅</div>
        </div>
        <div class="stat-number" style="color:#2e8b57;">{{ number_format($stats['aman']) }}</div>
        <div class="stat-label">Aman (H &gt; 6 Bln)</div>
    </div>
    <div class="stat-card">
        <div class="stat-top">
            <div class="stat-icon yellow">⚡</div>
        </div>
        <div class="stat-number" style="color:#a16207;">{{ number_format($stats['peringatan']) }}</div>
        <div class="stat-label">Peringatan (H-3~6 Bln)</div>
    </div>
    <div class="stat-card">
        <div class="stat-top">
            <div class="stat-icon orange">🔥</div>
        </div>
        <div class="stat-number" style="color:#c2410c;">{{ number_format($stats['mendesak']) }}</div>
        <div class="stat-label">Mendesak (H-1~3 Bln)</div>
    </div>
    <div class="stat-card">
        <div class="stat-top">
            <div class="stat-icon red">💀</div>
        </div>
        <div class="stat-number" style="color:#dc2626;">{{ number_format($stats['kadaluarsa']) }}</div>
        <div class="stat-label">Kadaluarsa</div>
    </div>
</div>

<!-- BOTTOM GRID -->
<div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">

    <!-- PRIORITAS -->
    <div class="card" style="grid-column: span 1;">
        <div class="card-header">
            <div class="card-title">🚨 Daftar Prioritas</div>
            <a href="{{ route('certifications.index') }}?status=mendesak" class="btn btn-sm btn-secondary">Lihat Semua</a>
        </div>
        <div class="table-wrapper">
            @if($prioritas->isEmpty())
                <div class="empty-state">
                    <div class="empty-state-icon">🎉</div>
                    <div class="empty-state-title">Tidak Ada Yang Mendesak</div>
                    <div class="empty-state-desc">Semua sertifikasi masih aman.</div>
                </div>
            @else
            <table>
                <thead>
                    <tr>
                        <th>Nama Staf</th>
                        <th>Sertifikasi</th>
                        <th>Kadaluarsa</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($prioritas as $cert)
                    <tr>
                        <td>
                            <div style="font-weight:600; color:var(--gray-900);">{{ $cert->user->name }}</div>
                            <div style="font-size:0.75rem; color:var(--gray-400);">{{ $cert->user->department->name ?? '-' }}</div>
                        </td>
                        <td style="font-size:0.83rem;">{{ $cert->certificationType->name }}</td>
                        <td style="font-size:0.83rem;">
                            <div>{{ \Carbon\Carbon::parse($cert->expiry_date)->format('d M Y') }}</div>
                            <div style="font-size:0.72rem; color:var(--gray-400);">
                                {{ $cert->days_remaining >= 0 ? 'Sisa ' . $cert->days_remaining . ' hari' : 'Lewat ' . abs($cert->days_remaining) . ' hari' }}
                            </div>
                        </td>
                        <td>
                            @php
                                $statusClass = match($cert->status) {
                                    'aman' => 'badge-aman',
                                    'peringatan' => 'badge-peringatan',
                                    'mendesak' => 'badge-mendesak',
                                    default => 'badge-kadaluarsa'
                                };
                                $statusLabel = match($cert->status) {
                                    'aman' => 'Aman',
                                    'peringatan' => 'Peringatan',
                                    'mendesak' => 'Mendesak',
                                    default => 'Kadaluarsa'
                                };
                            @endphp
                            <span class="badge {{ $statusClass }}">{{ $statusLabel }}</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>
    </div>

    <!-- PER DEPARTEMEN -->
    <div class="card" style="grid-column: span 1;">
        <div class="card-header">
            <div class="card-title">🏥 Ringkasan Per Unit</div>
        </div>
        <div class="card-body" style="padding:14px;">
            @foreach($perDepartemen as $dept)
            <div style="padding:12px; border-radius:10px; background:var(--gray-50); margin-bottom:10px; border:1px solid var(--gray-200);">
                <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:8px;">
                    <div>
                        <div style="font-weight:700; font-size:0.87rem; color:var(--gray-900);">{{ $dept->name }}</div>
                        <div style="font-size:0.72rem; color:var(--gray-400);">{{ $dept->staff_count }} staf aktif</div>
                    </div>
                    @if($dept->cert_kadaluarsa > 0)
                        <span class="badge badge-kadaluarsa">{{ $dept->cert_kadaluarsa }} Kadaluarsa</span>
                    @elseif($dept->cert_mendesak > 0)
                        <span class="badge badge-mendesak">{{ $dept->cert_mendesak }} Mendesak</span>
                    @else
                        <span class="badge badge-aman">Aman</span>
                    @endif
                </div>
                @php
                    $total = $dept->cert_aman + $dept->cert_peringatan + $dept->cert_mendesak + $dept->cert_kadaluarsa;
                    $safePercent = $total > 0 ? round(($dept->cert_aman / $total) * 100) : 100;
                @endphp
                <div class="progress-bar">
                    <div class="progress-fill" style="width:{{ $safePercent }}%; background:linear-gradient(90deg, var(--green-500), var(--green-600));"></div>
                </div>
                <div style="display:flex; gap:12px; margin-top:6px; font-size:0.72rem; color:var(--gray-500);">
                    <span style="color:#2e8b57;">✓ {{ $dept->cert_aman }} Aman</span>
                    @if($dept->cert_peringatan > 0)<span style="color:#a16207;">⚡ {{ $dept->cert_peringatan }} Peringatan</span>@endif
                    @if($dept->cert_mendesak > 0)<span style="color:#c2410c;">🔥 {{ $dept->cert_mendesak }} Mendesak</span>@endif
                    @if($dept->cert_kadaluarsa > 0)<span style="color:#dc2626;">💀 {{ $dept->cert_kadaluarsa }} Kadaluarsa</span>@endif
                </div>
            </div>
            @endforeach
        </div>
    </div>

</div>
@endsection
