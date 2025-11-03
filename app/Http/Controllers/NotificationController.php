<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class NotificationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index(Request $request)
    {
        $user = $request->user();

        $query = $user->notifications();

        if ($request->has('read')) {
            $query->whereNotNull('read_at');
        }

        if ($request->has('unread')) {
            $query->whereNull('read_at');
        }

        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        $notifications = $query->with(['appointment.haircut'])
            ->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', 20));

        return response()->json($notifications);
    }

    public function show(Notification $notification)
    {
        $this->authorize('view', $notification);

        $notification->load(['appointment.haircut.images', 'user']);

        return response()->json($notification);
    }

    public function markAsRead(Notification $notification)
    {
        $this->authorize('update', $notification);

        $notification->markAsRead();

        return response()->json([
            'message' => 'Notificación marcada como leída',
            'notification' => $notification
        ]);
    }

    public function markAllAsRead(Request $request)
    {
        $user = $request->user();

        $user->notifications()->unread()->update(['read_at' => now()]);

        return response()->json([
            'message' => 'Todas las notificaciones marcadas como leídas'
        ]);
    }

    public function unreadCount(Request $request)
    {
        $user = $request->user();

        $count = $user->notifications()->unread()->count();

        return response()->json([
            'unread_count' => $count
        ]);
    }

    public function destroy(Notification $notification)
    {
        $this->authorize('delete', $notification);

        $notification->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }

    public function clearAll(Request $request)
    {
        $user = $request->user();

        $user->notifications()->delete();

        return response()->json([
            'message' => 'Todas las notificaciones eliminadas'
        ]);
    }
}