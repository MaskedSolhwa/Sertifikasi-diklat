<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Models\Certification;
use App\Models\NotificationLog;
use App\Mail\CertificationReminderMail;
use Carbon\Carbon;

class CheckCertifications extends Command
{
    protected $signature   = 'certifications:check';
    protected $description = 'Mengecek sertifikasi yang mendekati kadaluarsa dan mengirim notifikasi';

    public function handle()
    {
        $this->info('[' . now() . '] Memulai pengecekan sertifikasi...');

        $checkpoints = [
            'h180' => 180,
            'h90'  => 90,
            'h30'  => 30,
        ];

        $sent  = 0;
        $today = Carbon::today();

        foreach ($checkpoints as $type => $days) {
            $targetDate = $today->copy()->addDays($days)->toDateString();

            $certifications = Certification::with(['user', 'certificationType'])
                ->whereHas('user', fn($q) => $q->where('status', 'aktif'))
                ->whereDate('expiry_date', $targetDate)
                ->whereDoesntHave('notificationLogs', fn($q) => $q->where('type', $type)->whereDate('sent_at', $today))
                ->get();

            foreach ($certifications as $cert) {
                try {
                    Mail::to($cert->user->email)->send(new CertificationReminderMail($cert, $type, $days));

                    NotificationLog::create([
                        'user_id'          => $cert->user_id,
                        'certification_id' => $cert->id,
                        'type'             => $type,
                        'channel'          => 'email',
                        'recipient'        => $cert->user->email,
                        'status'           => 'sent',
                    ]);

                    $sent++;
                    $this->line("  ✓ Notifikasi {$type} dikirim ke {$cert->user->email} untuk {$cert->certificationType->name}");
                } catch (\Exception $e) {
                    NotificationLog::create([
                        'user_id'          => $cert->user_id,
                        'certification_id' => $cert->id,
                        'type'             => $type,
                        'channel'          => 'email',
                        'recipient'        => $cert->user->email,
                        'status'           => 'failed',
                        'error_message'    => $e->getMessage(),
                    ]);

                    $this->error("  ✗ Gagal kirim ke {$cert->user->email}: " . $e->getMessage());
                }
            }
        }

        // Cek yang sudah kadaluarsa hari ini
        $expired = Certification::with(['user', 'certificationType'])
            ->whereHas('user', fn($q) => $q->where('status', 'aktif'))
            ->whereDate('expiry_date', $today)
            ->whereDoesntHave('notificationLogs', fn($q) => $q->where('type', 'kadaluarsa')->whereDate('sent_at', $today))
            ->get();

        foreach ($expired as $cert) {
            try {
                Mail::to($cert->user->email)->send(new CertificationReminderMail($cert, 'kadaluarsa', 0));
                NotificationLog::create([
                    'user_id'          => $cert->user_id,
                    'certification_id' => $cert->id,
                    'type'             => 'kadaluarsa',
                    'channel'          => 'email',
                    'recipient'        => $cert->user->email,
                    'status'           => 'sent',
                ]);
                $sent++;
            } catch (\Exception $e) {
                // log error
            }
        }

        $this->info("[" . now() . "] Selesai. Total notifikasi terkirim: {$sent}");
        return 0;
    }
}
