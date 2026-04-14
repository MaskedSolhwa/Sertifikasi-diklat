<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Certification;
use App\Models\Department;

class ReportController extends Controller
{
    public function index()
    {
        $departments = Department::withCount(['users as aktif_count' => fn($q) => $q->where('status','aktif')])->get();
        return view('report.index', compact('departments'));
    }

    public function export(Request $request)
    {
        $query = Certification::with(['user.department', 'certificationType'])
            ->whereHas('user', fn($q) => $q->where('status','aktif'));

        if ($request->filled('department')) $query->whereHas('user', fn($q) => $q->where('department_id', $request->department));
        if ($request->filled('status')) {
            match($request->status) {
                'kadaluarsa' => $query->where('expiry_date','<',now()),
                'mendesak'   => $query->whereBetween('expiry_date',[now()->addDay(),now()->addMonths(3)]),
                'peringatan' => $query->whereBetween('expiry_date',[now()->addMonths(3)->addDay(),now()->addMonths(6)]),
                default => null
            };
        }

        $certs    = $query->orderBy('expiry_date','asc')->get();
        $filename = 'laporan_sertifikasi_'.now()->format('Ymd_His').'.csv';
        $headers  = ['Content-Type'=>'text/csv','Content-Disposition'=>"attachment; filename=\"$filename\""];

        return response()->stream(function() use ($certs) {
            $f = fopen('php://output','w');
            fputs($f,"\xEF\xBB\xBF");
            fputcsv($f,['NIP','Nama','Unit','Jabatan','Jenis Sertifikasi','No. Sertifikat','Tgl Terbit','Tgl Kadaluarsa','Sisa Hari','Status'],';');
            foreach($certs as $c) {
                fputcsv($f,[$c->user->nip??'-',$c->user->name,$c->user->department->name??'-',$c->user->position??'-',$c->certificationType->name,$c->cert_number??'-',$c->issue_date,$c->expiry_date,$c->days_remaining,ucfirst($c->status)],';');
            }
            fclose($f);
        },200,$headers);
    }
}
