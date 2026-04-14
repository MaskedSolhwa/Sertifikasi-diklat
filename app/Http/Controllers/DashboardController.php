<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Certification;
use App\Models\Department;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'karyawan') {
            return $this->karyawanDashboard();
        }

        // --- HRD Admin Dashboard ---
        $today = now()->toDateString();

        $stats = [
            'total_certifications' => Certification::whereHas('user', fn($q) => $q->where('status', 'aktif'))->count(),
            'total_staff'          => User::where('role', 'karyawan')->where('status', 'aktif')->count(),
            'aman'                 => Certification::whereHas('user', fn($q) => $q->where('status', 'aktif'))
                                        ->where('expiry_date', '>', now()->addMonths(6))->count(),
            'peringatan'           => Certification::whereHas('user', fn($q) => $q->where('status', 'aktif'))
                                        ->whereBetween('expiry_date', [now()->addMonths(3)->addDay(), now()->addMonths(6)])->count(),
            'mendesak'             => Certification::whereHas('user', fn($q) => $q->where('status', 'aktif'))
                                        ->whereBetween('expiry_date', [now()->addDay(), now()->addMonths(3)])->count(),
            'kadaluarsa'           => Certification::whereHas('user', fn($q) => $q->where('status', 'aktif'))
                                        ->where('expiry_date', '<', $today)->count(),
        ];

        // Prioritas: kadaluarsa & mendesak
        $prioritas = Certification::with(['user.department', 'certificationType'])
            ->whereHas('user', fn($q) => $q->where('status', 'aktif'))
            ->where('expiry_date', '<=', now()->addMonths(3))
            ->orderBy('expiry_date', 'asc')
            ->limit(10)
            ->get();

        // Per departemen
        $perDepartemen = Department::withCount([
            'users as staff_count' => fn($q) => $q->where('status', 'aktif')->where('role', 'karyawan'),
        ])->with(['users' => function ($q) {
            $q->where('status', 'aktif')->with('certifications');
        }])->whereHas('users', fn($q) => $q->where('status', 'aktif'))
        ->get()->map(function ($dept) {
            $certIds = $dept->users->flatMap(fn($u) => $u->certifications)->pluck('id');
            $certs   = Certification::whereIn('id', $certIds)->get();
            $today   = now()->toDateString();

            $dept->cert_aman      = $certs->where('expiry_date', '>', now()->addMonths(6)->toDateString())->count();
            $dept->cert_peringatan = $certs->whereBetween('expiry_date', [now()->addMonths(3)->addDay()->toDateString(), now()->addMonths(6)->toDateString()])->count();
            $dept->cert_mendesak  = $certs->whereBetween('expiry_date', [now()->addDay()->toDateString(), now()->addMonths(3)->toDateString()])->count();
            $dept->cert_kadaluarsa = $certs->where('expiry_date', '<', $today)->count();

            return $dept;
        });

        return view('dashboard.index', compact('stats', 'prioritas', 'perDepartemen'));
    }

    public function karyawanDashboard()
    {
        $user  = Auth::user();
        $certs = Certification::with('certificationType')
            ->where('user_id', $user->id)
            ->orderBy('expiry_date', 'asc')
            ->get();

        $today   = now()->toDateString();
        $mendesak = $certs->filter(fn($c) => $c->expiry_date <= now()->addMonths(3)->toDateString() && $c->expiry_date >= $today);
        $kadaluarsa = $certs->filter(fn($c) => $c->expiry_date < $today);

        return view('dashboard.karyawan', compact('user', 'certs', 'mendesak', 'kadaluarsa'));
    }

    public function stats()
    {
        // API endpoint untuk AJAX refresh
        $stats = DB::table('v_dashboard_stats')->first();
        return response()->json($stats);
    }
}
