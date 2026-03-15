<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\PatientResource;
use App\Http\Requests\Api\V1\StorePatientRequest;
use App\Http\Requests\Api\V1\UpdatePatientRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\Patient;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class PatientController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of the resource.
     */

    // Get /api/v1/patients
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny',Patient::class);// التحقق من صلاحية المستخدم
        $patients = Patient::withcount('appointments') // جلب عدد المواعيد لكل مريض
        ->when($request->search,fn($q) => $q->where('name','like','%'.$request->search.'%'))// البحث عن المريض بالاسم
        ->orwhere('phone','like','%'.$request->search.'%') // البحث عن المريض بالهاتف
        ->when($request->is_active !==null,fn($q) => $q->where('is_active',$request->boolean('is_active')))// البحث عن المريض بالحالة
        ->latest() // ترتيب النتائج من الأحدث إلى الأقدم
        ->paginate($request->per_page ?? 15); //  وعرضها في الصفحة اتر حاجة 15 مريض في الصفحة
        return PatientResource::collection($patients)->response();
    }

    /**
     * Store a newly created resource in storage.
     */

    // Post /api/v1/patients
    // إنشاء مريض جديد واستخدم فورم ريكويست بدل الريكويست العادي لان الفورم ريكويست بيعمل validation and authorization
    public function store(StorePatientRequest $request): JsonResponse
    {
        $patient = Patient::create($request->validated());
        return (new PatientResource($patient)) // هنا يتم تنسيق الـ response باستخدام: PatientResourse
        ->response()->setStatusCode(201); // http status code 201 يعني تم إنشاء المورد بنجاح
    }

    /**
     * Display the specified resource.
     */

    // Get /api/v1/patients/{patient}
    public function show(Patient $patient): JsonResponse
    {
        $this->authorize('view',$patient);  // التحقق من صلاحية المستخدم لعرض هذا المريض
        $patient->load(['appiontments.doctor','invoices','medicalFiles']);// جلب مواعيد المريض مع الطبيب المعالج والفواتير والملفات الطبية
        return (new PatientResource($patient))->response();
    }

    /**
     * Update the specified resource in storage.
     */

    // Put /api/v1/patients/{patient}
    public function update(UpdatePatientRequest $request,Patient $patient): JsonResponse
    {
        $patient->update($request->validated());
        return (new PatientResource($patient))->response();
    }

    /**
     * Remove the specified resource from storage.
     */

    // Delete /api/v1/patients/{patient}
    public function destroy(Patient $patient): JsonResponse
    {
        $this->authorize('delete',$patient);// التحقق من صلاحية المستخدم لحذف هذا المريض
        $patient->delete();
        return response()->json(['status' => true,
        'message' => 'patient deleted'], 200);
    }
}
