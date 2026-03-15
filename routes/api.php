<?php

use App\Http\Controllers\Api\V1\AppointmentController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\PatientController;
use App\Http\Controllers\Api\V1\DashboardController;
use App\Http\Controllers\Api\V1\InvoiceController;
use App\Http\Controllers\Api\V1\GoogleCalendarController;
use App\Http\Controllers\Api\V1\MedicalFileController;
use App\Http\Controllers\Api\V1\NotificationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// ال prefix  الرئيسي and all routes in this group start with /api/v1
Route::prefix('v1')->name('v1.')->group(function(){
    // public: Auth and public don't need authentication يعني مش محميين
    Route::prefix('auth')->group(function(){
        Route::post('register',[AuthController::class,'register']); // URL:/api/v1/auth/register
        Route::post('login',[AuthController::class,'login']); // URL: /api/v1/auth/login
    });

    // protected routes with sanctum and all routes need to login first
    Route::middleware('auth:sanctum')->group(function(){
        //Auth
        Route::post('auth/logout',[AuthController::class,'logout']); // تسجيل الخروج
        Route::get('auth/me',[AuthController::class,'me']); // جلب بيانات المستخدم الحالي

        // Dashboard
        Route::get('dashboard',[DashboardController::class, 'index']); // جلب بيانات لوحة التحكم

        //patients
        Route::apiResource('patient', PatientController::class); // ينشا جميع الراوتس الاساسية تلقائي

        //Appointments
        Route::apiResource('appointments', AppointmentController::class); // ينشا crud للمواعيد
        Route::patch('appointments/{appointment}/status',[AppointmentController::class, 'updateStatus']);// تحديث حالة الموعد فقط

        // Invoices
        Route::apiResource('invoices',InvoiceController::class);
        Route::post('invoices/{invoice}/pay',[InvoiceController::class, 'pay']);

        // Medical Files 
        Route::get('medical-files',[MedicalFileController::class, 'store']);
        Route::post('medical-files',[MedicalFileController::class, 'store']);
        Route::delete('medical-files/{medicalFile}',[MedicalFileController::class, 'destroy']);

        //Notification (In-App)
        Route::get('notifications',[NotificationController::class, 'index']);
        Route::post('notifications/{id}/read',[NotificationController::class, 'MarkAsRead']);
        Route::post('notifications/read-all',[NotificationController::class, 'MarkAllAsRead']);

        // Google Calendar 
        Route::get('google/auth',     [GoogleCalendarController::class, 'redirectToGoogle']);
        Route::get('google/callback', [GoogleCalendarController::class, 'handleCallback']);

    });
});



