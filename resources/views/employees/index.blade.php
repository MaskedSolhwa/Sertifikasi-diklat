@extends('layouts.app')

@section('title', 'Data Karyawan')
@section('page-title', 'Data Karyawan')
@section('breadcrumb', 'Manajemen → Data Karyawan')

@section('content')

{{-- Base URL for JS fetch (fixes XAMPP subdirectory issue) --}}
<script>const APP_BASE = "{{ url('') }}";</script>

<div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:20px; flex-wrap:wrap; gap:12px;">
    <form method="GET" style="display:flex; gap:8px; flex-wrap:wrap;">
        <input type="text" name="search" class="form-control" style="width:220px;"
            placeholder="🔍 Cari nama / email / NIP..." value="{{ request('search') }}">
        <select name="department" class="form-control" style="width:160px;">
            <option value="">Semua Unit</option>
            @foreach($departments as $dept)
                <option value="{{ $dept->id }}" {{ request('department') == $dept->id ? 'selected' : '' }}>
                    {{ $dept->name }}
                </option>
            @endforeach
        </select>
        <select name="status" class="form-control" style="width:130px;">
            <option value="">Semua Status</option>
            <option value="aktif"  {{ request('status') == 'aktif'  ? 'selected' : '' }}>Aktif</option>
            <option value="resign" {{ request('status') == 'resign' ? 'selected' : '' }}>Resign</option>
            <option value="cuti"   {{ request('status') == 'cuti'   ? 'selected' : '' }}>Cuti</option>
        </select>
        <button type="submit" class="btn btn-primary">Cari</button>
        @if(request()->anyFilled(['search','department','status']))
            <a href="{{ route('employees.index') }}" class="btn btn-secondary">Reset</a>
        @endif
    </form>
    <button class="btn btn-primary" onclick="openModal('addEmployeeModal')">+ Tambah Karyawan</button>
</div>

<div class="card">
    <div class="card-header">
        <div class="card-title">👥 Daftar Karyawan
            <span style="font-weight:400; color:var(--gray-400); font-size:0.82rem;">({{ $employees->total() }} total)</span>
        </div>
        <a href="{{ route('certifications.export') }}" class="btn btn-sm btn-secondary">⬇ Export CSV</a>
    </div>
    <div class="table-wrapper">
        @if($employees->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon">👥</div>
                <div class="empty-state-title">Tidak Ada Data Karyawan</div>
            </div>
        @else
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama / NIP</th>
                    <th>Email</th>
                    <th>Unit / Jabatan</th>
                    <th>Tgl Masuk</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($employees as $i => $emp)
                <tr>
                    <td style="color:var(--gray-400);font-size:0.78rem;">{{ $employees->firstItem() + $i }}</td>
                    <td>
                        <div style="font-weight:700;color:var(--gray-900);">{{ $emp->name }}</div>
                        <div style="font-size:0.75rem;color:var(--gray-400);">{{ $emp->nip ?? 'NIP belum diisi' }}</div>
                    </td>
                    <td style="font-size:0.83rem;">{{ $emp->email }}</td>
                    <td>
                        <div style="font-size:0.83rem;font-weight:600;">{{ $emp->department->name ?? '-' }}</div>
                        <div style="font-size:0.75rem;color:var(--gray-400);">{{ $emp->position ?? '-' }}</div>
                    </td>
                    <td style="font-size:0.82rem;">
                        {{ $emp->join_date ? \Carbon\Carbon::parse($emp->join_date)->format('d M Y') : '-' }}
                    </td>
                    <td><span class="badge badge-{{ $emp->status }}">{{ ucfirst($emp->status) }}</span></td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <button class="btn btn-sm btn-secondary" onclick="viewEmployee({{ $emp->id }})" title="Detail">👁</button>
                            <button class="btn btn-sm btn-secondary" onclick="editEmployee({{ $emp->id }}, '{{ addslashes($emp->name) }}', '{{ $emp->email }}', '{{ $emp->phone }}', '{{ $emp->nip }}', {{ $emp->department_id ?? 'null' }}, '{{ addslashes($emp->position) }}', '{{ $emp->join_date }}', '{{ $emp->status }}')" title="Edit">✏</button>
                            <button class="btn btn-sm btn-danger" onclick="deleteEmployee({{ $emp->id }}, '{{ addslashes($emp->name) }}')" title="Hapus">🗑</button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
    @if($employees->hasPages())
    <div style="padding:16px 22px;border-top:1px solid var(--gray-100);">
        {{ $employees->links() }}
    </div>
    @endif
</div>

{{-- ADD/EDIT MODAL --}}
<div class="modal-overlay" id="addEmployeeModal">
    <div class="modal">
        <div class="modal-header">
            <h3 class="modal-title" id="modalTitle">+ Tambah Karyawan</h3>
            <button class="modal-close" onclick="closeModal('addEmployeeModal')">✕</button>
        </div>
        <div class="modal-body">
            <input type="hidden" id="employeeId" value="">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                <div class="form-group" style="grid-column:span 2;">
                    <label class="form-label">Nama Lengkap *</label>
                    <input type="text" id="emp_name" class="form-control" placeholder="Dr. Nama Lengkap" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Email *</label>
                    <input type="email" id="emp_email" class="form-control" placeholder="email@hermina-ciputat.com" required>
                </div>
                <div class="form-group">
                    <label class="form-label">No. Telepon</label>
                    <input type="text" id="emp_phone" class="form-control" placeholder="08xxxxxxxxxx">
                </div>
                <div class="form-group">
                    <label class="form-label">NIP</label>
                    <input type="text" id="emp_nip" class="form-control" placeholder="XXX-000">
                </div>
                <div class="form-group">
                    <label class="form-label">Unit / Departemen *</label>
                    <select id="emp_department" class="form-control" required>
                        <option value="">— Pilih Unit —</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Jabatan *</label>
                    <input type="text" id="emp_position" class="form-control" placeholder="Perawat / Dokter / dll" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Tanggal Masuk</label>
                    <input type="date" id="emp_join_date" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select id="emp_status" class="form-control">
                        <option value="aktif">Aktif</option>
                        <option value="cuti">Cuti</option>
                        <option value="resign">Resign</option>
                    </select>
                </div>
            </div>
            <div id="formError" style="display:none;padding:10px 12px;background:#fef2f2;border:1px solid #fecaca;border-radius:8px;color:#b91c1c;font-size:0.83rem;margin-top:8px;"></div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" onclick="closeModal('addEmployeeModal')">Batal</button>
            <button class="btn btn-primary" onclick="saveEmployee()" id="saveBtn">💾 Simpan</button>
        </div>
    </div>
</div>

{{-- DETAIL MODAL --}}
<div class="modal-overlay" id="detailModal">
    <div class="modal" style="max-width:600px;">
        <div class="modal-header">
            <h3 class="modal-title">Detail Karyawan</h3>
            <button class="modal-close" onclick="closeModal('detailModal')">✕</button>
        </div>
        <div class="modal-body" id="detailContent">
            <div style="text-align:center;padding:40px;color:var(--gray-400);">Memuat...</div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// APP_BASE is set inline above via Blade to handle XAMPP subdirectory paths

function openModal(id)  { document.getElementById(id).classList.add('active'); }
function closeModal(id) { document.getElementById(id).classList.remove('active'); }

function resetForm() {
    document.getElementById('employeeId').value = '';
    ['emp_name','emp_email','emp_phone','emp_nip','emp_position','emp_join_date'].forEach(id => {
        document.getElementById(id).value = '';
    });
    document.getElementById('emp_department').value = '';
    document.getElementById('emp_status').value = 'aktif';
    document.getElementById('formError').style.display = 'none';
    document.getElementById('modalTitle').textContent = '+ Tambah Karyawan';
}

function editEmployee(id, name, email, phone, nip, dept, position, joinDate, status) {
    resetForm();
    document.getElementById('employeeId').value    = id;
    document.getElementById('emp_name').value      = name;
    document.getElementById('emp_email').value     = email;
    document.getElementById('emp_phone').value     = phone || '';
    document.getElementById('emp_nip').value       = nip || '';
    document.getElementById('emp_position').value  = position || '';
    document.getElementById('emp_join_date').value = joinDate || '';
    document.getElementById('emp_status').value    = status || 'aktif';
    if (dept) document.getElementById('emp_department').value = dept;
    document.getElementById('modalTitle').textContent = '✏ Edit Karyawan';
    openModal('addEmployeeModal');
}

async function saveEmployee() {
    const btn = document.getElementById('saveBtn');
    btn.disabled = true; btn.textContent = 'Menyimpan...';

    const id  = document.getElementById('employeeId').value;
    const url = id ? `${APP_BASE}/karyawan/${id}` : `${APP_BASE}/karyawan`;

    const body = {
        _token:        csrfToken,
        name:          document.getElementById('emp_name').value,
        email:         document.getElementById('emp_email').value,
        phone:         document.getElementById('emp_phone').value,
        nip:           document.getElementById('emp_nip').value,
        department_id: document.getElementById('emp_department').value,
        position:      document.getElementById('emp_position').value,
        join_date:     document.getElementById('emp_join_date').value,
        status:        document.getElementById('emp_status').value,
        ...(id ? { _method: 'PUT' } : {}),
    };

    try {
        const res  = await fetch(url, {
            method: 'POST',  // always POST, _method spoofing for PUT
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            body: JSON.stringify(body)
        });
        const data = await res.json();
        if (data.success) {
            closeModal('addEmployeeModal');
            window.location.reload();
        } else {
            const errEl = document.getElementById('formError');
            errEl.style.display = 'block';
            errEl.textContent   = data.message || 'Terjadi kesalahan.';
        }
    } catch(e) {
        const errEl = document.getElementById('formError');
        errEl.style.display = 'block';
        errEl.textContent   = 'Koneksi gagal. Coba lagi.';
    } finally {
        btn.disabled = false; btn.textContent = '💾 Simpan';
    }
}

async function viewEmployee(id) {
    openModal('detailModal');
    document.getElementById('detailContent').innerHTML =
        '<div style="text-align:center;padding:40px;color:var(--gray-400);">Memuat...</div>';

    try {
        const res  = await fetch(`${APP_BASE}/karyawan/${id}`, {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
        });

        if (!res.ok) throw new Error('Server error: ' + res.status);

        const data = await res.json();
        const emp  = data.employee;
        const s    = data.certStats;

        document.getElementById('detailContent').innerHTML = `
            <div style="display:flex;align-items:center;gap:14px;margin-bottom:18px;padding:14px;background:var(--gray-50);border-radius:10px;">
                <div class="user-avatar" style="width:48px;height:48px;font-size:1rem;border-radius:50%;background:linear-gradient(135deg,var(--green-500),var(--gold));display:flex;align-items:center;justify-content:center;color:white;font-weight:800;flex-shrink:0;">
                    ${emp.name.substring(0,2).toUpperCase()}
                </div>
                <div>
                    <div style="font-size:1rem;font-weight:800;color:var(--gray-900);">${emp.name}</div>
                    <div style="font-size:0.82rem;color:var(--gray-500);">${emp.position||'-'} &bull; ${emp.department?.name||'-'}</div>
                    <div style="font-size:0.78rem;color:var(--gray-400);">${emp.email}</div>
                </div>
            </div>
            <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:8px;margin-bottom:16px;">
                ${[['Total',s.total,'var(--gray-900)','var(--gray-50)'],['Aman',s.aman,'#2e8b57','var(--green-100)'],
                   ['Mendesak',s.mendesak,'#c2410c','#fff3e0'],['Kadaluarsa',s.kadaluarsa,'#dc2626','#fef2f2']]
                  .map(([l,v,c,bg]) => `<div style="text-align:center;padding:10px;background:${bg};border-radius:8px;">
                      <div style="font-size:1.4rem;font-weight:800;color:${c};">${v}</div>
                      <div style="font-size:0.7rem;color:${c};font-weight:600;">${l}</div>
                  </div>`).join('')}
            </div>
            <div style="font-weight:700;font-size:0.85rem;margin-bottom:8px;color:var(--gray-700);">📋 Sertifikasi</div>
            ${emp.certifications.length === 0
                ? '<div style="color:var(--gray-400);font-size:0.83rem;text-align:center;padding:16px;">Belum ada sertifikasi.</div>'
                : emp.certifications.map(c => `
                    <div style="display:flex;align-items:center;justify-content:space-between;padding:9px 11px;background:var(--gray-50);border-radius:7px;margin-bottom:5px;border:1px solid var(--gray-200);">
                        <div>
                            <div style="font-size:0.83rem;font-weight:600;">${c.certification_type?.name||'-'}</div>
                            <div style="font-size:0.73rem;color:var(--gray-400);">Exp: ${c.expiry_date}</div>
                        </div>
                        <span class="badge badge-${c.status||'aman'}">${c.status||'aman'}</span>
                    </div>`).join('')
            }`;
    } catch(e) {
        document.getElementById('detailContent').innerHTML =
            `<div style="color:red;padding:16px;text-align:center;">❌ Gagal memuat data: ${e.message}</div>`;
    }
}

async function deleteEmployee(id, name) {
    if (!confirm(`Hapus karyawan "${name}"?\nSemua sertifikasi terkait juga akan terhapus.`)) return;
    try {
        const res  = await fetch(`${APP_BASE}/karyawan/${id}`, {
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
