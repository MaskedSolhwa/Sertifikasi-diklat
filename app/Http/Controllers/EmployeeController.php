<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Department;
use App\Models\Certification;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('department')
            ->where('role', 'karyawan')
            ->orderBy('name');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn($q) => $q->where('name', 'like', "%$s%")->orWhere('email', 'like', "%$s%")->orWhere('nip', 'like', "%$s%"));
        }

        if ($request->filled('department')) {
            $query->where('department_id', $request->department);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $employees   = $query->paginate(15)->withQueryString();
        $departments = Department::orderBy('name')->get();

        return view('employees.index', compact('employees', 'departments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:191',
            'email'         => 'required|email|unique:users,email',
            'phone'         => 'nullable|string|max:20',
            'nip'           => 'nullable|string|max:30|unique:users,nip',
            'department_id' => 'required|exists:departments,id',
            'position'      => 'required|string|max:100',
            'join_date'     => 'nullable|date',
            'status'        => 'required|in:aktif,resign,cuti',
        ]);

        User::create([
            'name'          => $request->name,
            'email'         => $request->email,
            'phone'         => $request->phone,
            'nip'           => $request->nip,
            'department_id' => $request->department_id,
            'position'      => $request->position,
            'join_date'     => $request->join_date,
            'status'        => $request->status,
            'role'          => 'karyawan',
            'password'      => Hash::make('hermina2024'), // default password
        ]);

        return response()->json(['success' => true, 'message' => 'Karyawan berhasil ditambahkan.']);
    }

    public function show($id)
    {
        $employee = User::with(['department', 'certifications.certificationType', 'trainingHistory'])
            ->findOrFail($id);

        $today = now()->toDateString();
        $certStats = [
            'total'      => $employee->certifications->count(),
            'aman'       => $employee->certifications->where('expiry_date', '>', now()->addMonths(6)->toDateString())->count(),
            'mendesak'   => $employee->certifications->whereBetween('expiry_date', [now()->addDay()->toDateString(), now()->addMonths(3)->toDateString()])->count(),
            'kadaluarsa' => $employee->certifications->where('expiry_date', '<', $today)->count(),
        ];

        return response()->json(['employee' => $employee, 'certStats' => $certStats]);
    }

    public function update(Request $request, $id)
    {
        $employee = User::findOrFail($id);

        $request->validate([
            'name'          => 'required|string|max:191',
            'email'         => "required|email|unique:users,email,$id",
            'phone'         => 'nullable|string|max:20',
            'nip'           => "nullable|string|max:30|unique:users,nip,$id",
            'department_id' => 'required|exists:departments,id',
            'position'      => 'required|string|max:100',
            'join_date'     => 'nullable|date',
            'status'        => 'required|in:aktif,resign,cuti',
        ]);

        $employee->update($request->only(['name', 'email', 'phone', 'nip', 'department_id', 'position', 'join_date', 'status']));

        return response()->json(['success' => true, 'message' => 'Data karyawan berhasil diperbarui.']);
    }

    public function destroy($id)
    {
        $employee = User::findOrFail($id);
        $employee->delete();

        return response()->json(['success' => true, 'message' => 'Karyawan berhasil dihapus.']);
    }

    public function toggleStatus($id)
    {
        $employee = User::findOrFail($id);
        $employee->status = ($employee->status === 'aktif') ? 'resign' : 'aktif';
        $employee->save();

        return response()->json(['success' => true, 'status' => $employee->status]);
    }
}
