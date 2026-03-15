<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Http\Requests\Api\V1\StoreAppointmentRequest;
use App\Http\Requests\Api\V1\UpdateAppointmentRequest;
use App\Http\Resources\Api\V1\AppointmentResource;
use App\Notifications\AppointmentConfirmed;
use App\Services\GoogleCalendarService;
use Illuminate\Http\JsonResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class AppointmentController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */

    public function __construct(
        private GoogleCalendarService $googleCalendar){}

    // Get /api/v1/appiontments
    public function index(Request $request):JsonResponse
    {
        $appointments = Appointment::with(['patient','doctor'])// يتم جلب بيانات المريض والطبيب المرتبطين بالموعد وهذ يقلل عدد الاستعلامات
        ->when(!$request->user()->hasRole('admin'),fn($q)=>$q->where('doctor_id',$request->user()->id)) // لو المستخدم ليس admin → يعرض له المواعيد الخاصة به فقط كطبيب.  admin → يعرض جميع المواعيد.
        ->when($request->status,fn($q)=>$q->where('status',$request->status)) // فلترة حسب الحالة
        ->when($request->date,fn($q)=>$q->whereDate('scheduled_at',$request->date)) //فلترة حسب التاريخ
        ->orderBy('scheduled_at')// ترتيب النتائج تصاعدي الافدم اولا
        ->paginate(10); // يعرض 10 مواعيد في الصفحة
        return AppointmentResource::collection($appointments)->response();
    }

    /**
     * Store a newly created resource in storage.
     */
    // POST /api/v1/appointments
    public function store(StoreAppointmentRequest $request): JsonResponse
    {
          $appointment = Appointment::create($request->validated());
          $appointment->load(['patient', 'doctor']);

          // مزامنة مع Google Calendar
          $googleEventId = $this->googleCalendar->createEvent($appointment);
          if ($googleEventId) {
              $appointment->update(['google_event_id' => $googleEventId]);
          }

          // إرسال إشعار للمريض
          $appointment->patient->notify(new AppointmentConfirmed($appointment));
          return (new AppointmentResource($appointment))->response()->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    // Patch /api/v1/appointments/{appointment}/status
    public function updateStatus(Request $request, Appointment $appointment): JsonResponse
    {
        $request->validate(['status'=> 'required|in:confirmed,completed,cancelled',]);
        $appointment->update(['status'=>$request->status]);
        // تحديث الحدث في Google Calendar لو الموعد اتلغي
        if($request->status === 'cancelled' && $appointment->google_event_id){
            $this->googleCalendar->deleteEvent($appointment->google_event_id);
        }
        return (new AppointmentResource($appointment))->response();
    }

    /**
     * Remove the specified resource from storage.
     */

    // DELETE /api/v1/appointments/{appointment}
    public function destroy(Appointment $appointment): JsonResponse
    {
        if($appointment->google_event_id){
            $this->googleCalendar->deleteEvent($appointment->google_event_id);
        }
        $appointment->delete();
        return response()->json(['status' => true,
        'message' => 'Appointment deleted']);
    }
}
