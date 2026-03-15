<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    // Get /api/v1/notifications
    public function index(Request $request): JsonResponse
    {
        $notifications = $request->user()->notifications()
        ->latest()
        ->paginate(15);
        
        return response()->json([
            'status' => true,
            'unread_count' => $request->user()->unreadNotifications()->count(),
            'data' => $notifications,
        ]);
    }

    // POST /api/v1/notifications/{id}/read
    public function MarkAsRead(Request $request, String $id): JsonResponse
    {
        $notification = $request->user()->notifications()->findOrFail($id);
        $notification->markAsRead();
        
        return response()->json([
            'status' => true,
            'message' => 'Notification marked as read',
        ]);
    }

    // POST /api/v1/notifications/read-all
    public function MarkAllAsRead(Request $request): JsonResponse
    {
        $request->user()->unreadNotifications->markAsRead();
        
        return response()->json([
            'status' => true,
            'message' => 'All notifications marked as read',
        ]);
    }
}
