<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Certification;
use App\Models\CertificationType;
use App\Models\User;
use App\Models\Department;
use App\Models\UploadLog;
use Maatwebsite\Excel\Facades\Excel;

class CertificationController extends Controller
{
    public function index(Request $request)
    {
        $query = Certification::with(['user.department', 'certificationType'])
            ->whereHas('user', fn($q) => $q->where('status', 'aktif'));

        if ($request->filled('search')) {
            $s = $request->search;
            $query->whereHas('user', fn($q) => $q->where('name', 'like', "%$s%")->orWhere('nip', 'like', "%$s%"));
        }

        if ($request->filled('department')) {
            $query->whereHas('user', fn($q) => $q->where('department_id', $request->department));
        }

        if ($request->filled('status')) {
            $today = now()->toDateString();
            match ($request->status) {
                'aman'       => $query->where('expiry_date', '>', now()->addMonths(6)),
                'peringatan' => $query->whereBetween('expiry_date', [now()->addMonths(3)->addDay(), now()->addMonths(6)]),
                'mendesak'   => $query->whereBetween('expiry_date', [now()->addDay(), now()->addMonths(3)]),
                'kadaluarsa' => $query->where('expiry_date', '<', $today),
                default      => null,
            };
        }

        $certifications     = $query->orderBy('expiry_date', 'asc')->paginate(20)->withQueryString();
        $certificationTypes = CertificationType::orderBy('name')->get();
        $departments        = Department::orderBy('name')->get();
        $employees          = User::where('role', 'karyawan')->where('status', 'aktif')->orderBy('name')->get();

        return view('certifications.index', compact('certifications', 'certificationTypes', 'departments', 'employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id'               => 'required|exists:users,id',
            'certification_type_id' => 'required|exists:certification_types,id',
            'issue_date'            => 'required|date',
            'cert_number'           => 'nullable|string|max:100',
            'file'                  => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'notes'                 => 'nullable|string',
        ]);

        $certType  = CertificationType::findOrFail($request->certification_type_id);
        $expiryDate = \Carbon\Carbon::parse($request->issue_date)->addYears($certType->validity_years)->toDateString();

        $filePath = null;
        $fileName = null;

        if ($request->hasFile('file')) {
            $file     = $request->file('file');
            $fileName = $file->getClientOriginalName();
            $filePath = $file->store('certifications/' . $request->user_id, 'local');
        }

        $cert = Certification::create([
            'user_id'               => $request->user_id,
            'certification_type_id' => $request->certification_type_id,
            'issue_date'            => $request->issue_date,
            'expiry_date'           => $expiryDate,
            'cert_number'           => $request->cert_number,
            'file_path'             => $filePath,
            'file_name'             => $fileName,
            'notes'                 => $request->notes,
            'uploaded_by'           => Auth::id(),
        ]);

        UploadLog::create([
            'uploaded_by'       => Auth::id(),
            'upload_type'       => 'single',
            'original_filename' => $fileName,
            'record_count'      => 1,
            'status'            => 'success',
        ]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Sertifikasi berhasil ditambahkan.']);
        }

        return redirect()->route('certifications.index')
            ->with('success', 'Sertifikasi berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $cert = Certification::findOrFail($id);

        $request->validate([
            'issue_date'  => 'required|date',
            'cert_number' => 'nullable|string|max:100',
            'file'        => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $certType   = $cert->certificationType;
        $expiryDate = \Carbon\Carbon::parse($request->issue_date)->addYears($certType->validity_years)->toDateString();

        if ($request->hasFile('file')) {
            if ($cert->file_path) Storage::disk('local')->delete($cert->file_path);
            $file     = $request->file('file');
            $cert->file_name = $file->getClientOriginalName();
            $cert->file_path = $file->store('certifications/' . $cert->user_id, 'local');
        }

        $cert->update([
            'issue_date'  => $request->issue_date,
            'expiry_date' => $expiryDate,
            'cert_number' => $request->cert_number,
            'notes'       => $request->notes,
        ]);

        return response()->json(['success' => true, 'message' => 'Sertifikasi berhasil diperbarui.']);
    }

    public function destroy($id)
    {
        $cert = Certification::findOrFail($id);
        if ($cert->file_path) Storage::disk('local')->delete($cert->file_path);
        $cert->delete();

        return response()->json(['success' => true, 'message' => 'Sertifikasi berhasil dihapus.']);
    }

    public function download($id)
    {
        $cert = Certification::findOrFail($id);

        if (!$cert->file_path || !Storage::disk('local')->exists($cert->file_path)) {
            abort(404, 'File tidak ditemukan.');
        }

        return Storage::disk('local')->download($cert->file_path, $cert->file_name);
    }

    public function exportCsv(Request $request)
    {
        $certs = Certification::with(['user.department', 'certificationType'])
            ->whereHas('user', fn($q) => $q->where('status', 'aktif'))
            ->orderBy('expiry_date', 'asc')
            ->get();

        $filename = 'sertifikasi_' . now()->format('Ymd_His') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($certs) {
            $file = fopen('php://output', 'w');
            fputs($file, "\xEF\xBB\xBF"); // UTF-8 BOM for Excel

            fputcsv($file, ['NIP', 'Nama', 'Departemen', 'Jabatan', 'Jenis Sertifikasi', 'No. Sertifikat', 'Tgl Terbit', 'Tgl Kadaluarsa', 'Sisa Hari', 'Status'], ';');

            foreach ($certs as $c) {
                fputcsv($file, [
                    $c->user->nip ?? '-',
                    $c->user->name,
                    $c->user->department->name ?? '-',
                    $c->user->position ?? '-',
                    $c->certificationType->name,
                    $c->cert_number ?? '-',
                    $c->issue_date,
                    $c->expiry_date,
                    $c->days_remaining,
                    ucfirst($c->status),
                ], ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function myCertifications()
    {
        $certs = Certification::with('certificationType')
            ->where('user_id', Auth::id())
            ->orderBy('expiry_date', 'asc')
            ->get();

        return view('certifications.my', compact('certs'));
    }
}
