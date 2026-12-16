<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\House;
use App\Models\HousePost;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;

class AdminApiController extends Controller
{
    public function users()
    {
        $users = User::latest()->paginate(10);

        return response()->json([
            'status' => true,
            'message' => 'Users retrieved successfully',
            'data' => $users,
        ], 200);
    }

    public function houses()
    {
        $houses = House::with(['category', 'location', 'images'])->latest()->paginate(10);

        return response()->json([
            'status' => true,
            'message' => 'Houses retrieved successfully',
            'data' => $houses,
        ], 200);
    }

    public function housePosts(Request $request)
    {
        $query = HousePost::with(['user', 'house.category', 'house.location', 'house.images'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $posts = $query->paginate(10);

        return response()->json([
            'status' => true,
            'message' => 'House posts retrieved successfully',
            'data' => $posts,
        ], 200);
    }

    public function pendingHousePosts()
    {
        $posts = HousePost::with(['user', 'house.category', 'house.location', 'house.images'])
            ->where('status', 'pending')
            ->latest()
            ->paginate(10);

        return response()->json([
            'status' => true,
            'message' => 'Pending house posts retrieved successfully',
            'data' => $posts,
        ], 200);
    }

    public function publishHousePost(HousePost $post)
    {
        $post->update([
            'status' => 'published',
            'published_at' => $post->published_at ?? now(),
        ]);

        Notification::notifyPostPublished($post);

        return response()->json([
            'status' => true,
            'message' => 'House post published successfully',
            'data' => $post->load(['user', 'house.category', 'house.location', 'house.images']),
        ], 200);
    }

    public function rejectHousePost(HousePost $post)
    {
        $post->update([
            'status' => 'rejected',
            'published_at' => null,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'House post rejected successfully',
            'data' => $post->load(['user', 'house.category', 'house.location', 'house.images']),
        ], 200);
    }

    public function destroyUser(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return response()->json([
                'status' => false,
                'message' => 'You cannot delete your own account',
            ], 422);
        }

        $user->delete();

        return response()->json([
            'status' => true,
            'message' => 'User deleted successfully',
        ], 200);
    }
}
