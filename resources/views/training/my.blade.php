@extends('layouts.app')
@section('title', 'Riwayat Diklat Saya')
@section('page-title', 'Riwayat Diklat Saya')
@section('breadcrumb', 'Menu Saya → Riwayat Diklat')
@section('content')
<div class="card">
    <div class="card-header"><div class="card-title">📚 Timeline Riwayat Diklat Saya</div></div>
    <div class="card-body">
        @if($trainings->isEmpty())
            <div class="empty-state"><div class="empty-state-icon">📚</div><div class="empty-state-title">Belum Ada Riwayat Diklat</div></div>
        @else
        @foreach($trainings as $t)
        <div style="display:flex;gap:14px;margin-bottom:16px;">
            <div style="width:34px;height:34px;border-radius:50%;background:var(--green-100);display:flex;align-items:center;justify-content:center;font-size:1rem;flex-shrink:0;border:2px solid var(--green-500);">
                {{ match($t->level){'dasar'=>'🌱','menengah'=>'📗','lanjutan'=>'🏆','spesialis'=>'⭐',default=>'📚'} }}
            </div>
            <div style="flex:1;padding:12px 14px;background:var(--gray-50);border-radius:10px;border:1px solid var(--gray-200);">
                <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:6px;margin-bottom:4px;">
                    <div style="font-size:0.9rem;font-weight:700;">{{ $t->training_name }}</div>
                    <div style="display:flex;gap:6px;">
                        <span class="badge {{ $t->type==='wajib'?'badge-aman':'badge-peringatan' }}">{{ ucfirst($t->type) }}</span>
                        <span class="badge" style="background:#eff6ff;color:#1d4ed8;">{{ ucfirst($t->level) }}</span>
                    </div>
                </div>
                <div style="font-size:0.78rem;color:var(--gray-500);display:flex;flex-wrap:wrap;gap:10px;">
                    <span>📅 {{ \Carbon\Carbon::parse($t->start_date)->format('d M Y') }}</span>
                    @if($t->organizer)<span>🏛 {{ $t->organizer }}</span>@endif
                    @if($t->duration_hours)<span>⏱ {{ $t->duration_hours }} jam</span>@endif
                    @if($t->location)<span>📍 {{ $t->location }}</span>@endif
                </div>
            </div>
        </div>
        @endforeach
        @endif
    </div>
</div>
@endsection
