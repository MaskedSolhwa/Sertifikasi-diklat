@extends('layouts.app')

@section('title', 'Data Sertifikasi')
@section('page-title', 'Data Sertifikasi')
@section('breadcrumb', 'Manajemen → Sertifikasi')

@section('content')

{{-- Base URL for JS fetch (fixes XAMPP subdirectory path issue) --}}
<script>const APP_BASE = "{{ url('') }}";</script>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:12px;">
    <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap;">
        <input type="text" name="search" class="form-control" style="width:200px;"
            placeholder="🔍 Cari nama staf..." value="{{ request('search') }}">
        <select name="department" class="form-control" style="width:150px;">
            <option value="">Semua Unit</option>
            @foreach($departments as $dept)
                <option value="{{ $dept->id }}" {{ request('department') == $dept->id ? 'selected' : '' }}>
                    {{ $dept->name }}
                </option>
            @endforeach
        </select>
        <select name="status" class="form-control" style="width:150px;">
            <option value="">Semua Status</option>
            <option value="aman"       {{ request('status')=='aman'       ? 'selected':'' }}>✅ Aman</option>
            <option value="peringatan" {{ request('status')=='peringatan' ? 'selected':'' }}>⚡ Peringatan</option>
            <option value="mendesak"   {{ request('status')=='mendesak'   ? 'selected':'' }}>🔥 Mendesak</option>
            <option value="kadaluarsa" {{ request('status')=='kadaluarsa' ? 'selected':'' }}>💀 Kadaluarsa</option>
        </select>
        <button type="submit" class="btn btn-primary">Filter</button>
        @if(request()->anyFilled(['search','department','status']))
            <a href="{{ route('certifications.index') }}" class="btn btn-secondary">Reset</a>
        @endif
    </form>
    <div style="display:flex;gap:8px;">
        <a href="{{ route('certifications.export') }}" class="btn btn-secondary">⬇ Export CSV</a>
        <button class="btn btn-primary" onclick="openModal('addCertModal')">+ Tambah Sertifikasi</button>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="card-title">🎓 Daftar Sertifikasi
            <span style="font-weight:400;color:var(--gray-400);font-size:0.82rem;">({{ $certifications->total() }} data)</span>
        </div>
    </div>
    <div class="table-wrapper">
        @if($certifications->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon">🎓</div>
                <div class="empty-state-title">Tidak Ada Data Sertifikasi</div>
            </div>
        @else
        <table>
            <thead>
                <tr>
                    <th>No</th><th>Staf</th><th>Unit</th><th>Jenis Sertifikasi</th>
                    <th>No. Sertifikat</th><th>Tgl Terbit</th><th>Kadaluarsa</th>
                    <th>Sisa Hari</th><th>Status</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($certifications as $i => $cert)
                <tr>
                    <td style="color:var(--gray-400);font-size:0.78rem;">{{ $certifications->firstItem() + $i }}</td>
                    <td>
                        <div style="font-weight:700;color:var(--gray-900);font-size:0.87rem;">{{ $cert->user->name }}</div>
                        <div style="font-size:0.73rem;color:var(--gray-400);">{{ $cert->user->nip ?? '-' }}</div>
                    </td>
                    <td style="font-size:0.82rem;">{{ $cert->user->department->name ?? '-' }}</td>
                    <td>
                        <div style="font-size:0.84rem;font-weight:600;">{{ $cert->certificationType->name }}</div>
                        @if($cert->certificationType->is_mandatory)
                            <span style="font-size:0.67rem;background:#fef3c7;color:#a16207;padding:1px 5px;border-radius:4px;font-weight:700;">WAJIB</span>
                        @endif
                    </td>
                    <td style="font-size:0.81rem;font-family:monospace;">{{ $cert->cert_number ?? '-' }}</td>
                    <td style="font-size:0.81rem;">{{ \Carbon\Carbon::parse($cert->issue_date)->format('d M Y') }}</td>
                    <td style="font-size:0.81rem;">{{ \Carbon\Carbon::parse($cert->expiry_date)->format('d M Y') }}</td>
                    <td>
                        @php $dr = $cert->days_remaining; @endphp
                        <span style="font-size:0.82rem;font-weight:700;color:{{ $dr<0?'#dc2626':($dr<=30?'#c2410c':($dr<=90?'#a16207':'#2e8b57')) }}">
                            {{ $dr >= 0 ? $dr.' hari' : 'Lewat '.abs($dr).' hari' }}
                        </span>
                    </td>
                    <td><span class="badge badge-{{ $cert->status }}">{{ ucfirst($cert->status) }}</span></td>
                    <td>
                        <div style="display:flex;gap:5px;">
                            @if($cert->file_path)
                                <a href="{{ route('certifications.download', $cert->id) }}" class="btn btn-sm btn-secondary" title="Download">📥</a>
                            @endif
                            <button class="btn btn-sm btn-danger" onclick="deleteCert({{ $cert->id }})" title="Hapus">🗑</button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
    @if($certifications->hasPages())
    <div style="padding:16px 22px;border-top:1px solid var(--gray-100);">
        {{ $certifications->links() }}
    </div>
    @endif
</div>

{{-- ADD CERT MODAL --}}
<div class="modal-overlay" id="addCertModal">
    <div class="modal">
        <div class="modal-header">
            <h3 class="modal-title">+ Tambah Sertifikasi</h3>
            <button class="modal-close" onclick="closeModal('addCertModal')">✕</button>
        </div>
        <div class="modal-body">
            <form id="certForm" method="POST" action="{{ route('certifications.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label class="form-label">Staf *</label>
                    <select name="user_id" class="form-control" required onchange="autofillUnit(this)">
                        <option value="">— Pilih Staf —</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}" data-unit="{{ $emp->department->name ?? '-' }}">
                                {{ $emp->name }} ({{ $emp->department->name ?? '-' }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Unit (otomatis)</label>
                    <input type="text" id="certUnit" class="form-control" readonly
                        placeholder="Terisi otomatis saat memilih staf"
                        style="background:var(--gray-50);">
                </div>
                <div class="form-group">
                    <label class="form-label">Jenis Sertifikasi *</label>
                    <select name="certification_type_id" class="form-control" required>
                        <option value="">— Pilih Jenis —</option>
                        @foreach($certificationTypes as $ct)
                            <option value="{{ $ct->id }}">{{ $ct->name }} ({{ $ct->validity_years }} thn)</option>
                        @endforeach
                    </select>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                    <div class="form-group">
                        <label class="form-label">Tanggal Terbit *</label>
                        <input type="date" name="issue_date" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">No. Sertifikat</label>
                        <input type="text" name="cert_number" class="form-control" placeholder="Opsional">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Upload File <span style="color:var(--gray-400)">(PDF/JPG/PNG, maks 5MB)</span></label>
                    <input type="file" name="file" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                </div>
                <div class="form-group">
                    <label class="form-label">Catatan</label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="Opsional..."></textarea>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" onclick="closeModal('addCertModal')">Batal</button>
            <button class="btn btn-primary" onclick="document.getElementById('certForm').submit()">💾 Simpan</button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function openModal(id)  { document.getElementById(id).classList.add('active'); }
function closeModal(id) { document.getElementById(id).classList.remove('active'); }

function autofillUnit(sel) {
    const opt = sel.options[sel.selectedIndex];
    document.getElementById('certUnit').value = opt.dataset.unit || '';
}

async function deleteCert(id) {
    if (!confirm('Hapus data sertifikasi ini?')) return;
    try {
        // FIX: use APP_BASE + POST with _method=DELETE for XAMPP compatibility
        const res  = await fetch(`${APP_BASE}/sertifikasi/${id}`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            body: JSON.stringify({ _method: 'DELETE', _token: csrfToken })
        });
        const data = await res.json();
        if (data.success) window.location.reload();
        else alert('Error: ' + (data.message || 'Gagal menghapus.'));
    } catch(e) { alert('Koneksi gagal: ' + e.message); }
}
</script>
@endpush
