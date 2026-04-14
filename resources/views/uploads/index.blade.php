@extends('layouts.app')

@section('title', 'Upload Data Sertifikasi')
@section('page-title', 'Upload Data')
@section('breadcrumb', 'Diklat → Upload Data Sertifikasi')

@section('content')

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:24px;">

    <!-- SINGLE UPLOAD -->
    <div class="card">
        <div class="card-header">
            <div class="card-title">📤 Upload Sertifikasi Tunggal</div>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('upload.single') }}" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label class="form-label">Pilih Staf *</label>
                    <select name="user_id" class="form-control" required>
                        <option value="">— Pilih Staf —</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->name }} ({{ $emp->department->name ?? '-' }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Jenis Sertifikasi *</label>
                    <select name="certification_type_id" class="form-control" required>
                        <option value="">— Pilih Jenis —</option>
                        @foreach($certificationTypes as $ct)
                            <option value="{{ $ct->id }}">{{ $ct->name }} (berlaku {{ $ct->validity_years }} thn)</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Tanggal Terbit *</label>
                    <input type="date" name="issue_date" class="form-control" required>
                    <small style="color:var(--gray-400);font-size:0.75rem;">Tanggal kadaluarsa dihitung otomatis sesuai masa berlaku jenis sertifikasi.</small>
                </div>
                <div class="form-group">
                    <label class="form-label">No. Sertifikat</label>
                    <input type="text" name="cert_number" class="form-control" placeholder="Opsional">
                </div>
                <div class="form-group">
                    <label class="form-label">File Sertifikat <span style="color:var(--gray-400)">(PDF/JPG/PNG, maks 5MB)</span></label>
                    <input type="file" name="file" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;">💾 Simpan Sertifikasi</button>
            </form>
        </div>
    </div>

    <!-- BULK UPLOAD -->
    <div class="card">
        <div class="card-header">
            <div class="card-title">📊 Upload Massal (Excel/CSV)</div>
        </div>
        <div class="card-body">
            <div style="padding:20px;background:var(--gray-50);border-radius:10px;border:2px dashed var(--gray-300);text-align:center;margin-bottom:16px;">
                <div style="font-size:2rem;margin-bottom:8px;">📂</div>
                <div style="font-size:0.88rem;font-weight:600;color:var(--gray-600);margin-bottom:4px;">Format file: .xlsx atau .csv</div>
                <div style="font-size:0.78rem;color:var(--gray-400);">Download template terlebih dahulu</div>
            </div>

            <a href="{{ route('upload.template') }}" class="btn btn-secondary" style="width:100%;justify-content:center;margin-bottom:14px;">
                ⬇ Download Template Excel
            </a>

            <form method="POST" action="{{ route('upload.bulk') }}" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label class="form-label">Pilih File Excel/CSV *</label>
                    <input type="file" name="bulk_file" class="form-control" accept=".xlsx,.csv,.xls" required>
                </div>
                <button type="submit" class="btn btn-gold" style="width:100%;">📤 Upload Massal</button>
            </form>

            <div style="margin-top:14px;padding:12px;background:#fef9c3;border-radius:8px;font-size:0.78rem;color:#a16207;">
                <strong>📌 Panduan:</strong><br>
                Kolom wajib: NIP/Email, Jenis Sertifikasi, Tanggal Terbit.<br>
                Gunakan nama jenis sertifikasi persis seperti di sistem.
            </div>
        </div>
    </div>

</div>

<!-- UPLOAD HISTORY -->
<div class="card">
    <div class="card-header">
        <div class="card-title">📋 Riwayat Upload Terbaru</div>
    </div>
    <div class="table-wrapper">
        @if($uploadLogs->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon">📋</div>
                <div class="empty-state-title">Belum Ada Riwayat Upload</div>
            </div>
        @else
        <table>
            <thead>
                <tr>
                    <th>Waktu Upload</th>
                    <th>Uploader</th>
                    <th>Tipe</th>
                    <th>File</th>
                    <th>Jml Record</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($uploadLogs as $log)
                <tr>
                    <td style="font-size:0.82rem;">{{ $log->created_at->format('d M Y H:i') }}</td>
                    <td style="font-size:0.83rem;font-weight:600;">{{ $log->uploader->name ?? '-' }}</td>
                    <td><span class="badge badge-aktif">{{ strtoupper($log->upload_type) }}</span></td>
                    <td style="font-size:0.8rem;color:var(--gray-500);">{{ $log->original_filename ?? '-' }}</td>
                    <td style="font-weight:700;text-align:center;">{{ $log->record_count }}</td>
                    <td>
                        <span class="badge {{ $log->status === 'success' ? 'badge-aman' : 'badge-kadaluarsa' }}">
                            {{ ucfirst($log->status) }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
</div>
@endsection
