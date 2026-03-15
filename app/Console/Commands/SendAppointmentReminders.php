<?php

namespace App\Console\Commands;
use App\Models\Appointment;
use App\Notifications\AppointmentReminder;
use Illuminate\Console\Command;

class SendAppointmentReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'appointments:send-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'send reminders for tomorrow appointments ';

    /**
     * Execute the console command.
     */
    // ارسال تذكير بالميعادللمريض قبلها بيوم
    public function handle(): void
    {
        $appointments = Appointment::with(['patient','doctor'])// جلب المواعيد مع العلاقات
        ->whereDate('scheduled_at',now()->addDay()) // جلب المواعيد بتاعة غدا
        ->where('status','confirmed')// المواعيد الموكدة فقط
        ->get();

        foreach($appointments as $appointment){
            $appointment->patient->notify(new AppointmentReminder($appointment));// ارسال اشعار للمريض
        }
        $this->info('sent' . $appointments->count() . 'reminders.');//  طباعة رسالة في الكونسل مثل هيظهر في الترمينال sent 5 reminders.
    }
}
