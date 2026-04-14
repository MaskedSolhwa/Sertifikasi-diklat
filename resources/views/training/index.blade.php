@extends('layouts.app')

@section('title', 'Jenjang Karir & Diklat')
@section('page-title', 'Jenjang Karir & Diklat')
@section('breadcrumb', 'Diklat → Riwayat Pelatihan')

@section('content')

<div style="display:grid; grid-template-columns:300px 1fr; gap:20px; align-items:start;">

    <!-- FILTER PANEL -->
    <div class="card">
        <div class="card-header"><div class="card-title">🔍 Filter</div></div>
        <div class="card-body">
            <form method="GET">
                <div class="form-group">
                    <label class="form-label">Pilih Karyawan</label>
                    <select name="user_id" class="form-control" onchange="this.form.submit()">
                        <option value="">— Pilih Karyawan —</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}" {{ request('user_id') == $emp->id ? 'selected' : '' }}>
                                {{ $emp->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @if(request('user_id'))
                <div class="form-group">
                    <label class="form-label">Level Diklat</label>
                    <select name="level" class="form-control" onchange="this.form.submit()">
                        <option value="">Semua Level</option>
                        <option value="dasar"     {{ request('level') == 'dasar' ? 'selected' : '' }}>Dasar</option>
                        <option value="menengah"  {{ request('level') == 'menengah' ? 'selected' : '' }}>Menengah</option>
                        <option value="lanjutan"  {{ request('level') == 'lanjutan' ? 'selected' : '' }}>Lanjutan</option>
                        <option value="spesialis" {{ request('level') == 'spesialis' ? 'selected' : '' }}>Spesialis</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Tampilan</label>
                    <select name="type" class="form-control" onchange="this.form.submit()">
                        <option value="">Semua</option>
                        <option value="wajib"   {{ request('type') == 'wajib' ? 'selected' : '' }}>Wajib</option>
                        <option value="opsional" {{ request('type') == 'opsional' ? 'selected' : '' }}>Opsional</option>
                    </select>
                </div>
                @endif
            </form>
        </div>
    </div>

    <!-- TIMELINE AREA -->
    <div>
        @if(!$selectedUser)
            <div class="card">
                <div class="empty-state" style="padding:60px 20px;">
                    <div class="empty-state-icon">📚</div>
                    <div class="empty-state-title">Pilih Karyawan</div>
                    <div class="empty-state-desc">Pilih nama karyawan di panel kiri untuk melihat riwayat diklat.</div>
                </div>
            </div>
        @else
            <!-- EMPLOYEE HEADER -->
            <div class="card" style="margin-bottom:16px;">
                <div class="card-body" style="padding:18px;">
                    <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px;">
                        <div style="display:flex; align-items:center; gap:14px;">
                            <div class="user-avatar" style="width:50px;height:50px;font-size:1.1rem;border-radius:50%;background:linear-gradient(135deg,var(--green-500),var(--gold));display:flex;align-items:center;justify-content:center;color:white;font-weight:800;">
                                {{ strtoupper(substr($selectedUser->name, 0, 2)) }}
                            </div>
                            <div>
                                <div style="font-size:1rem;font-weight:800;color:var(--gray-900);">{{ $selectedUser->name }}</div>
                                <div style="font-size:0.82rem;color:var(--gray-500);">{{ $selectedUser->position ?? '-' }} • {{ $selectedUser->department->name ?? '-' }}</div>
                            </div>
                        </div>
                        <button class="btn btn-primary" onclick="openModal('addTrainingModal')">+ Tambah Riwayat</button>
                    </div>
                </div>
            </div>

            <!-- TIMELINE -->
            <div class="card">
                <div class="card-header">
                    <div class="card-title">📚 Timeline Riwayat Diklat <span style="font-size:0.82rem;font-weight:400;color:var(--gray-400);">({{ $trainings->count() }} pelatihan)</span></div>
                </div>
                <div class="card-body">
                    @if($trainings->isEmpty())
                        <div class="empty-state" style="padding:40px 20px;">
                            <div class="empty-state-icon">📚</div>
                            <div class="empty-state-title">Belum Ada Riwayat Diklat</div>
                            <div class="empty-state-desc">Tambahkan riwayat pelatihan menggunakan tombol di atas.</div>
                        </div>
                    @else
                        <div style="position:relative;">
                            @foreach($trainings as $t)
                            <div style="display:flex; gap:16px; margin-bottom:20px;">
                                <div style="display:flex; flex-direction:column; align-items:center;">
                                    <div style="width:36px;height:36px;border-radius:50%;background:{{ $t->type === 'wajib' ? 'var(--green-100)' : 'var(--gold-light)' }};display:flex;align-items:center;justify-content:center;font-size:1rem;flex-shrink:0;border:2px solid {{ $t->type === 'wajib' ? 'var(--green-500)' : 'var(--gold)' }};">
                                        {{ match($t->level) { 'dasar'=>'🌱', 'menengah'=>'📗', 'lanjutan'=>'🏆', 'spesialis'=>'⭐', default=>'📚' } }}
                                    </div>
                                    @if(!$loop->last)<div style="width:2px;flex:1;background:var(--gray-200);margin-top:4px;min-height:20px;"></div>@endif
                                </div>
                                <div style="flex:1;padding:14px 16px;background:var(--gray-50);border-radius:10px;border:1px solid var(--gray-200);margin-bottom:4px;">
                                    <div style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:8px;margin-bottom:6px;">
                                        <div style="font-size:0.92rem;font-weight:700;color:var(--gray-900);">{{ $t->training_name }}</div>
                                        <div style="display:flex;gap:6px;">
                                            <span class="badge {{ $t->type === 'wajib' ? 'badge-aman' : 'badge-peringatan' }}">{{ ucfirst($t->type) }}</span>
                                            <span class="badge badge-aktif" style="background:#eff6ff;color:#1d4ed8;">{{ ucfirst($t->level) }}</span>
                                        </div>
                                    </div>
                                    <div style="font-size:0.8rem;color:var(--gray-500);display:flex;flex-wrap:wrap;gap:12px;">
                                        <span>📅 {{ \Carbon\Carbon::parse($t->start_date)->format('d M Y') }}{{ $t->end_date ? ' – ' . \Carbon\Carbon::parse($t->end_date)->format('d M Y') : '' }}</span>
                                        @if($t->organizer)<span>🏛 {{ $t->organizer }}</span>@endif
                                        @if($t->duration_hours)<span>⏱ {{ $t->duration_hours }} jam</span>@endif
                                        @if($t->location)<span>📍 {{ $t->location }}</span>@endif
                                    </div>
                                    @if($t->notes)<div style="font-size:0.78rem;color:var(--gray-400);margin-top:6px;font-style:italic;">{{ $t->notes }}</div>@endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>

<!-- ADD TRAINING MODAL -->
@if($selectedUser)
<div class="modal-overlay" id="addTrainingModal">
    <div class="modal">
        <div class="modal-header">
            <h3 class="modal-title">+ Tambah Riwayat Diklat</h3>
            <button class="modal-close" onclick="closeModal('addTrainingModal')">✕</button>
        </div>
        <div class="modal-body">
            <form id="trainingForm">
                @csrf
                <input type="hidden" name="user_id" value="{{ $selectedUser->id }}">
                <div class="form-group">
                    <label class="form-label">Nama Pelatihan *</label>
                    <input type="text" id="tr_name" name="training_name" class="form-control" required placeholder="Nama pelatihan/diklat">
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                    <div class="form-group">
                        <label class="form-label">Level Diklat *</label>
                        <select name="level" class="form-control" required>
                            <option value="dasar">Dasar</option>
                            <option value="menengah">Menengah</option>
                            <option value="lanjutan">Lanjutan</option>
                            <option value="spesialis">Spesialis</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tipe</label>
                        <select name="type" class="form-control">
                            <option value="wajib">Wajib</option>
                            <option value="opsional">Opsional</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tgl Mulai *</label>
                        <input type="date" name="start_date" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tgl Selesai</label>
                        <input type="date" name="end_date" class="form-control">
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                    <div class="form-group">
                        <label class="form-label">Penyelenggara</label>
                        <input type="text" name="organizer" class="form-control" placeholder="Nama institusi">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Durasi (jam)</label>
                        <input type="number" name="duration_hours" class="form-control" placeholder="40" min="1">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Lokasi</label>
                    <input type="text" name="location" class="form-control" placeholder="Kota/Tempat">
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" onclick="closeModal('addTrainingModal')">Batal</button>
            <button class="btn btn-primary" onclick="saveTraining()" id="saveTrBtn">💾 Simpan</button>
        </div>
    </div>
</div>
@endif

@endsection

@push('scripts')
<script>
function openModal(id) { document.getElementById(id).classList.add('active'); }
function closeModal(id) { document.getElementById(id).classList.remove('active'); }

async function saveTraining() {
    const btn = document.getElementById('saveTrBtn');
    btn.disabled = true; btn.textContent = 'Menyimpan...';
    const form = document.getElementById('trainingForm');
    const fd = new FormData(form);
    try {
        const res = await fetch('/diklat', { method:'POST', headers:{'X-CSRF-TOKEN':csrfToken,'Accept':'application/json'}, body: fd });
        const data = await res.json();
        if (data.success) { closeModal('addTrainingModal'); window.location.reload(); }
        else alert(data.message || 'Gagal menyimpan.');
    } catch(e) { alert('Koneksi gagal.'); }
    finally { btn.disabled = false; btn.textContent = '💾 Simpan'; }
}
</script>
@endpush
