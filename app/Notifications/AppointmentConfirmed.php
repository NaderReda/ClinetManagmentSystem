<?php

namespace App\Notifications;
use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\VonageMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;

class AppointmentConfirmed extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public Appointment $appointment)
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    // قنوات الاشعار
    public function via(object $notifiable): array
    {
        return ['mail','database','vonage'];// vonage = sms by Twilio or vonage
    }

    /**
     * Get the mail representation of the notification.
     */

    //mail
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('تاكيد موعدك-'. $this->appointment->scheduled_at->format('Y-m-d H:i'))
            ->greeting('مرحبا'. $notifiable->name. '!')
            ->line('تم تاكيد موعدك بنجاح')
            ->line('التاريخ:'.$this->appointment->scheduled_at->format('l,d M Y'))// اسم اليوم ثم رقم اليوم ثم اسم الشهر ثم رقم السنة
            ->line('الوقت:'. $this->appointment->scheduled_at->format('h:i A'))// الساعة بنظام 12 ثم الدقائق ثم am or pm
            ->line('الطبيب:'.$this->appointment->doctor->name)
            ->action('عرض الموعد', url('/api/v1/appointments'. $this->appointment->id))
            ->line('شكرا لثقتك بنا!');
    }

    // sms (vonage/Twilio)
    public function tovonage(object $notifiable){
        return (new VonageMessage)
            ->content(
            'عيادتنا: تم تأكيد موعدك يوم ' .$this->appointment->scheduled_at->format('d/m Y') .' الساعة ' .
            $this->appointment->scheduled_at->format('h:i A'));    
    }

    //database
    public function toDatabase(object $notifiable): array{
        return [
            'type'     => 'appointment_confirmed',
            'appointment_id' => $this->appointment->id,
            'message'  => 'تم تاكيد موعدك في '. $this->appointment->scheduled_at->format('d/m Y h:i A'),//  رقم اليوم ثم رقم الشهر ثم رقم السنة ثم الساعة بنظام 12 ثم الدقايق ثم am or pm
            'doctor_name' => $this->appointment->doctor->name,
        ];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
