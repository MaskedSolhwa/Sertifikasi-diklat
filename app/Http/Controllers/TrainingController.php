<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\TrainingHistory;
use App\Models\User;

class TrainingController extends Controller
{
    public function index(Request $request)
    {
        $employees = User::where('role', 'karyawan')->where('status', 'aktif')->with('department')->orderBy('name')->get();
        $selectedUser = null;
        $trainings = collect();

        if ($request->filled('user_id')) {
            $selectedUser = User::with('department')->find($request->user_id);
            $query = TrainingHistory::where('user_id', $request->user_id);
            if ($request->filled('level')) $query->where('level', $request->level);
            if ($request->filled('type'))  $query->where('type', $request->type);
            $trainings = $query->orderBy('start_date', 'desc')->get();
        }

        return view('training.index', compact('employees', 'selectedUser', 'trainings'));
    }

    public function show($userId)
    {
        $user      = User::with(['department', 'trainingHistory'])->findOrFail($userId);
        $trainings = TrainingHistory::where('user_id', $userId)->orderBy('start_date', 'desc')->get();
        return response()->json(['user' => $user, 'trainings' => $trainings]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id'       => 'required|exists:users,id',
            'training_name' => 'required|string|max:191',
            'level'         => 'required|in:dasar,menengah,lanjutan,spesialis',
            'type'          => 'required|in:wajib,opsional',
            'start_date'    => 'required|date',
            'end_date'      => 'nullable|date|after_or_equal:start_date',
            'organizer'     => 'nullable|string|max:191',
            'duration_hours'=> 'nullable|integer|min:1',
            'location'      => 'nullable|string|max:191',
        ]);

        TrainingHistory::create($request->only([
            'user_id','training_name','organizer','level','type',
            'start_date','end_date','duration_hours','location','certificate_number','notes'
        ]));

        return response()->json(['success' => true, 'message' => 'Riwayat diklat berhasil ditambahkan.']);
    }

    public function destroy($id)
    {
        TrainingHistory::findOrFail($id)->delete();
        return response()->json(['success' => true]);
    }

    public function myTraining()
    {
        $trainings = TrainingHistory::where('user_id', Auth::id())->orderBy('start_date', 'desc')->get();
        return view('training.my', compact('trainings'));
    }
}
