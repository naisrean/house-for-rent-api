<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationApiController extends Controller
{
    public function index(Request $request)
    {
        $query = Notification::with('housePost.house')
            ->where('user_id', $request->user()->id);

        if ($request->filled('is_read')) {
            $query->where('is_read', $request->boolean('is_read'));
        }

        $notifications = $query->latest()->paginate(10);

        return response()->json([
            'status' => true,
            'message' => 'Notifications retrieved successfully',
            'data' => $notifications,
        ], 200);
    }

    public function unreadCount(Request $request)
    {
        $count = Notification::where('user_id', $request->user()->id)
            ->where('is_read', false)
            ->count();

        return response()->json([
            'status' => true,
            'message' => 'Unread notifications count retrieved successfully',
            'data' => [
                'unread_count' => $count,
            ],
        ], 200);
    }

    public function show(Request $request, $id)
    {
        $notification = $this->findOwnedNotification($id, $request->user()->id);

        if (!$notification) {
            return $this->notFound();
        }

        return response()->json([
            'status' => true,
            'message' => 'Notification retrieved successfully',
            'data' => $notification,
        ], 200);
    }

    public function markAsRead(Request $request, $id)
    {
        $notification = $this->findOwnedNotification($id, $request->user()->id);

        if (!$notification) {
            return $this->notFound();
        }

        $notification->update(['is_read' => true]);

        return response()->json([
            'status' => true,
            'message' => 'Notification marked as read',
            'data' => $notification->fresh(),
        ], 200);
    }

    public function markAllAsRead(Request $request)
    {
        $updated = Notification::where('user_id', $request->user()->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json([
            'status' => true,
            'message' => 'All notifications marked as read',
            'data' => [
                'updated_count' => $updated,
            ],
        ], 200);
    }

    public function destroy(Request $request, $id)
    {
        $notification = $this->findOwnedNotification($id, $request->user()->id);

        if (!$notification) {
            return $this->notFound();
        }

        $notification->delete();

        return response()->json([
            'status' => true,
            'message' => 'Notification deleted successfully',
        ], 200);
    }

    private function findOwnedNotification($id, $userId): ?Notification
    {
        return Notification::with('housePost.house')
            ->where('user_id', $userId)
            ->find($id);
    }

    private function notFound()
    {
        return response()->json([
            'status' => false,
            'message' => 'Notification not found',
        ], 404);
    }
}
