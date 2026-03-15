<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\GoogleCalendarService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GoogleCalendarController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function __construct(private GoogleCalendarService $google){

    }

    // Get /api/v1/google/auth --> رابط تصربح google
    public function redirectToGoogle(): JsonResponse
    {
        $client = new \Google\Client();
        $client->setClientId(config('services.google.client_id'));
        $client->setClientSecret(config('services.google.client_secret'));
        $client->setRedirectUri(config('services.google.redirect'));
        $client->addScope(\Google\Service\Calendar::CALENDAR);
        // لو السطر ده مش اتكتب سيعطيك جوجل access token  فقط ينتهي بعد حوالي ساعة وبعده لن تستطيع الوصول الي جوجل كاليندر
        $client->setAccessType('offline');// يعني أن التطبيق يمكنه الوصول إلى حساب Google حتى لو المستخدم غير متصل الآن.
        return response()->json([
            'auth_url' => $client->createAuthUrl(),
        ]);

    }

    // Get /api/v1/google/callback  receve the token
    // this fun work when the doctor click connect google calendar
    public function handleCallback(Request $request): JsonResponse{
        $client = new \Google\Client();
        $client->setClientId(config('services.google.client_id'));
        $client->setClientSecret(config('services.google.client_secret'));
        $client->setRedirectUri(config('services.google.redirect'));
        $client->setAccessType('offline');
        $client->addScope(\Google\Service\Calendar::CALENDAR);

        $token = $client->fetchAccessTokenWithAuthCode($request->code);// تحويل  Authorization code to token

        // save the token to the doctor in table user and coulmn google calendar token
        auth()->user()->update([
            'google_calendar_token' => json_encode($token),
        ]);
        return response()->json([
            'status' => true,
            'message' => 'Google Calendar connected successfully',
        ]);

    }

}
