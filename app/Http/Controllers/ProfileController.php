<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\HrdNotificationContact;

class ProfileController extends Controller
{
    public function index()
    {
        $user    = Auth::user();
        $contact = null;
        if ($user->role === 'hrd_admin') {
            $contact = HrdNotificationContact::firstOrNew(['user_id' => $user->id]);
        }
        return view('profile.index', compact('user', 'contact'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'name'  => 'required|string|max:191',
            'phone' => 'nullable|string|max:20',
        ]);
        $user->update($request->only(['name', 'phone']));
        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini tidak sesuai.']);
        }

        $user->update(['password' => Hash::make($request->password)]);
        return back()->with('success', 'Password berhasil diperbarui.');
    }

    public function notificationSettings()
    {
        $user    = Auth::user();
        $contact = HrdNotificationContact::firstOrNew(['user_id' => $user->id]);
        return view('profile.notifications', compact('user', 'contact'));
    }

    public function updateNotificationSettings(Request $request)
    {
        $user = Auth::user();
        HrdNotificationContact::updateOrCreate(
            ['user_id' => $user->id],
            [
                'phone'                  => $request->phone,
                'whatsapp'               => $request->whatsapp,
                'email_notifications'    => $request->boolean('email_notifications'),
                'sms_notifications'      => $request->boolean('sms_notifications'),
                'whatsapp_notifications' => $request->boolean('whatsapp_notifications'),
                'notify_h180'            => $request->boolean('notify_h180'),
                'notify_h90'             => $request->boolean('notify_h90'),
                'notify_h30'             => $request->boolean('notify_h30'),
                'notify_expired'         => $request->boolean('notify_expired'),
                'notify_new_upload'      => $request->boolean('notify_new_upload'),
            ]
        );
        return back()->with('success', 'Pengaturan notifikasi berhasil disimpan.');
    }
}
