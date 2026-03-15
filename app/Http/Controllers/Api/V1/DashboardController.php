<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\Appointment;
use App\Models\Invoice;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    // Get /api/v1/dashboard
    public function index(): JsonResponse
    {
        return response()->json([
            'status' => true,
            'data' => [
                'patients' => [
                    'total'=>Patient::count(),
                    'active' => Patient::active()->count(),
                    'new_this_month' => Patient::whereMonth('created_at',now()->month)->count(),
                ],
                'appiontments' => [
                    'total' => Appointment::count(),
                    'today' => Appointment::whereDate('scheduled_at',today())->count(),
                    'pending' => Appointment::where('status','pending')->count(),
                    'confirmed' => Appointment::where('status','confirmed')->count(),
                ],
                'invoices' => [
                    'total_revnue' => Invoice::where('status','paid')->sum('total'), // اجمالي الايرادات
                    'unpaid_count' => Invoice::where('status','unpaid')->count(),
                    'paid_count'   => Invoice::where('status','paid')->count(),
                    'overdue_count'=> Invoice::where('status','unpaid')->where('due_date','<',now())->count(),// الفواتير اللي تاريخ الاستحقاق بتاعها عدي ولسة مش ادفعت
                ],
                'monthly_appointments' => Appointment::selectRaw('MONTH(scheduled_at) as month, COUNT(*) as count')// جلب عدد المواعيد لكل شهر خلال السنة الحالية
                ->whereYear('scheduled_at', now()->year) //جلب المواعيد الخاصة بالسنة الحالية فقط.
                ->groupBy('month')// جمع النتائج لكل شهر
                ->orderBy('month')// ترتيب الشهور 1و2و3و4و..
                ->get(),
            ],
        ]);
    }

}
