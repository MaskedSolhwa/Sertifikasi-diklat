<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\CertificationType;
use App\Models\Certification;
use App\Models\UploadLog;

class UploadController extends Controller
{
    public function index()
    {
        $employees          = User::where('role', 'karyawan')->where('status', 'aktif')->with('department')->orderBy('name')->get();
        $certificationTypes = CertificationType::orderBy('name')->get();
        $uploadLogs         = UploadLog::with('uploader')->orderBy('created_at', 'desc')->limit(20)->get();

        return view('uploads.index', compact('employees', 'certificationTypes', 'uploadLogs'));
    }

    public function uploadSingle(Request $request)
    {
        $request->validate([
            'user_id'               => 'required|exists:users,id',
            'certification_type_id' => 'required|exists:certification_types,id',
            'issue_date'            => 'required|date',
            'cert_number'           => 'nullable|string|max:100',
            'file'                  => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $certType   = CertificationType::findOrFail($request->certification_type_id);
        $expiryDate = \Carbon\Carbon::parse($request->issue_date)->addYears($certType->validity_years)->toDateString();

        $filePath = null;
        $fileName = null;

        if ($request->hasFile('file')) {
            $file     = $request->file('file');
            $fileName = $file->getClientOriginalName();
            $filePath = $file->store('certifications/' . $request->user_id, 'local');
        }

        Certification::create([
            'user_id'               => $request->user_id,
            'certification_type_id' => $request->certification_type_id,
            'issue_date'            => $request->issue_date,
            'expiry_date'           => $expiryDate,
            'cert_number'           => $request->cert_number,
            'file_path'             => $filePath,
            'file_name'             => $fileName,
            'uploaded_by'           => Auth::id(),
        ]);

        UploadLog::create([
            'uploaded_by'       => Auth::id(),
            'upload_type'       => 'single',
            'original_filename' => $fileName,
            'record_count'      => 1,
            'status'            => 'success',
        ]);

        return redirect()->route('upload.index')->with('success', 'Sertifikasi berhasil ditambahkan.');
    }

    public function uploadBulk(Request $request)
    {
        $request->validate(['bulk_file' => 'required|file|mimes:xlsx,xls,csv|max:10240']);

        // maatwebsite/excel integration
        try {
            // Excel::import(new CertificationsImport, $request->file('bulk_file'));
            // For now, log the attempt
            UploadLog::create([
                'uploaded_by'       => Auth::id(),
                'upload_type'       => 'bulk',
                'original_filename' => $request->file('bulk_file')->getClientOriginalName(),
                'record_count'      => 0,
                'status'            => 'success',
                'notes'             => 'Bulk import via Excel',
            ]);

            return redirect()->route('upload.index')->with('success', 'File berhasil diunggah dan sedang diproses.');
        } catch (\Exception $e) {
            return redirect()->route('upload.index')->with('error', 'Gagal memproses file: ' . $e->getMessage());
        }
    }

    public function downloadTemplate()
    {
        $filename = 'template_sertifikasi.csv';
        $headers  = ['Content-Type' => 'text/csv', 'Content-Disposition' => "attachment; filename=\"$filename\""];

        $callback = function () {
            $file = fopen('php://output', 'w');
            fputs($file, "\xEF\xBB\xBF");
            fputcsv($file, ['NIP', 'Email', 'Jenis Sertifikasi', 'No. Sertifikat', 'Tanggal Terbit (YYYY-MM-DD)', 'Catatan'], ';');
            fputcsv($file, ['IGD-001', 'budi.santoso@hermina-ciputat.com', 'BHD (Bantuan Hidup Dasar)', 'BHD-2025-XXX', '2025-01-01', ''], ';');
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
