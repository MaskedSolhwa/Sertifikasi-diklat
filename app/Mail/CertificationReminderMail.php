<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Certification;

class CertificationReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public Certification $certification;
    public string $reminderType;
    public int $daysRemaining;

    public function __construct(Certification $certification, string $reminderType, int $daysRemaining)
    {
        $this->certification = $certification;
        $this->reminderType  = $reminderType;
        $this->daysRemaining = $daysRemaining;
    }

    public function build()
    {
        $subject = match($this->reminderType) {
            'h180'       => "[RS Hermina] Sertifikasi akan kadaluarsa dalam 6 bulan",
            'h90'        => "[RS Hermina] Sertifikasi akan kadaluarsa dalam 3 bulan",
            'h30'        => "[RS Hermina] ⚠ Sertifikasi akan kadaluarsa dalam 1 bulan!",
            'kadaluarsa' => "[RS Hermina] 🚨 Sertifikasi HARI INI kadaluarsa!",
            default      => "[RS Hermina] Notifikasi Sertifikasi",
        };

        return $this->subject($subject)
                    ->view('emails.certification-reminder');
    }
}
