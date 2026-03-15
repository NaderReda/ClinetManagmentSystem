<?php
namespace App\Services;
use App\Models\Appointment;
use Google\Client;
use Google\Service\Calendar;
use Google\Service\Calendar\Event;
use Google\Service\Calendar\EventDateTime;

class GoogleCalendarService{
    private Client $client;
    // تهيئة الاتصال بـ Google Calendar API باستخدام مكتبة Google API Client for PHP.
    public function __construct(){
        $this->client = new Client();// هنا يتم إنشاء Google API Client الذي سيستخدم للاتصال بخدمات Google.
        $this->client->setClientId(config('services.google.client_id'));// يتم جلب Client ID من ملف:config/services.php
        $this->client->setClientSecret(config('services.google.client_secret'));// تحديد ال client secret وهذا هو المفتاح السري الخاص بتطبيق جوجل وعادة يتم حفظه داخل ال .env
        $this->client->setRedirectUri(config('services.google.redirect'));// الرابط اللي هيرجع عليه جوجل بعد Authentication
        $this->client->addScope(Calendar::CALENDAR);// تحديد الصلاحيات نطلب من جوجل السماح للتطبيق الوصول الي جوجل كاليندر يعني يمكن للتطبيق انشاء او حذف او تعديل event
    }

    // انشاء حدث داخل google calendar
    public function createEvent(Appointment $appointment): ?string{// الدالة تستقبل Appointment ثم تنشا event in google calendar and return event id or null if error
        try{
            $doctor = $appointment->doctor;// الحصول علي الطبيب لان google token محفوظ للطبيب وليس للمريض
            if(!$doctor->google_calendar_token) return null;// // التاكد من وجود token اذا لم يكن الطبيب ربط حسابة بجوجل لا يتم انشاء الحدث
            $this->client->setAccessToken(json_decode($doctor->google_calendar_token,true));// ضبط ال access token هنا يتم استخدام oAuth token المخزن في قاعدة البيانات
            $service = new Calendar($this->client);// create google calendar service
            // create event
            $event = new Event([
                'summary' => 'Appointment:' . $appointment->patient->name,
                'description' => $appointment->notes ??'',
                'start'  => new EventDateTime([
                    'dateTime' => $appointment->scheduled_at->toRfc3339String(),
                    'timeZone' =>'Africa/Cairo'
                ]),
                'end' => new EventDateTime([
                    'dateTime' => $appointment->scheduled_at
                    ->copy()// حتى لا يتغير الوقت الأصلي.
                    ->addMinutes($appointment->duration_minutes)
                    ->toRfc3339String(),// تنسيق يستخدمه google Apis
                    'timeZone' => 'Africa/Cairo',
                ]),
                'attendees' => [
                    ['email' => $appointment->patient->email],
                ],
            ]);

            $createEvent = $service->events->insert('primary',$event);
            return $createEvent->getId();
        }catch (\Exception $e){
            \Log::error('Google Calendar Error: ' . $e->getMessage());
            return null;
        }
    }

    // delete event from google calendar
    public function deleteEvent(string $eventId): void
    {
        try{
            $service = new Calendar($this->client);// create calendar service it allows to create,edit,delet event
            $service->events->delete('primary', $eventId);// احذف الحدث من التقويم الأساسي
        } catch (\Exception $e) {
            \Log::error('Google Calendar Delete Error: ' . $e->getMessage());// يتم تسجيل الخطا في logs ويظهر في --> storage/logs/laravel.log
        }


    }
}

