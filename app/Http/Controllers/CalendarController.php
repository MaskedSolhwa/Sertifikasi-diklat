<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Certification;

class CalendarController extends Controller
{
    public function index()
    {
        return view('calendar.index');
    }

    public function myCalendar()
    {
        return view('calendar.index');
    }

    public function getEvents(Request $request)
    {
        $year  = $request->input('year', now()->year);
        $month = $request->input('month', now()->month);

        $query = Certification::with(['user.department', 'certificationType'])
            ->whereHas('user', fn($q) => $q->where('status', 'aktif'))
            ->whereYear('expiry_date', $year)
            ->whereMonth('expiry_date', $month);

        // Karyawan hanya lihat milik sendiri
        if (Auth::user()->role === 'karyawan') {
            $query->where('user_id', Auth::id());
        }

        $certs  = $query->get();
        $events = [];

        foreach ($certs as $cert) {
            $dateKey = $cert->expiry_date->format('Y-m-d');
            if (!isset($events[$dateKey])) $events[$dateKey] = [];

            $events[$dateKey][] = [
                'id'         => $cert->id,
                'name'       => $cert->certificationType->name,
                'user_name'  => $cert->user->name,
                'department' => $cert->user->department->name ?? '-',
                'expiry_date'=> $dateKey,
                'status'     => $cert->status,
            ];
        }

        return response()->json($events);
    }

    public function getByDate(Request $request, $date)
    {
        $query = Certification::with(['user.department', 'certificationType'])
            ->whereHas('user', fn($q) => $q->where('status', 'aktif'))
            ->whereDate('expiry_date', $date);

        if (Auth::user()->role === 'karyawan') {
            $query->where('user_id', Auth::id());
        }

        $certs = $query->get()->map(fn($c) => [
            'id'          => $c->id,
            'name'        => $c->certificationType->name,
            'user_name'   => $c->user->name,
            'department'  => $c->user->department->name ?? '-',
            'expiry_date' => $c->expiry_date->format('d M Y'),
            'status'      => $c->status,
        ]);

        return response()->json($certs);
    }
}
