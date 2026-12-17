<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\House;
use App\Models\HousePost;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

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

    public function showUser(User $user)
    {
        $user->loadCount(['housePosts', 'saves'])->load([
            'housePosts.house.category',
            'housePosts.house.location',
            'housePosts.house.images',
            'saves.housePost.house.category',
            'saves.housePost.house.location',
            'saves.housePost.house.images',
        ]);

        return response()->json([
            'status' => true,
            'message' => 'User retrieved successfully',
            'data' => $user,
        ], 200);
    }

    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'phone' => 'nullable|string|max:20|unique:users,phone',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'nullable|in:user,admin',
            'status' => 'nullable|in:active,inactive,blocked',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'phone' => $validated['phone'] ?? null,
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'] ?? 'user',
            'status' => $validated['status'] ?? 'active',
        ]);

        return response()->json([
            'status' => true,
            'message' => 'User created successfully',
            'data' => $user,
        ], 201);
    }

    public function updateUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:150',
            'phone' => 'sometimes|nullable|string|max:20|unique:users,phone,' . $user->id,
            'email' => 'sometimes|required|email|max:255|unique:users,email,' . $user->id,
            'password' => 'sometimes|required|string|min:8|confirmed',
            'role' => 'sometimes|required|in:user,admin',
            'status' => 'sometimes|required|in:active,inactive,blocked',
        ]);

        if ($user->id === $request->user()->id) {
            if (isset($validated['role']) && $validated['role'] !== $user->role) {
                return response()->json([
                    'status' => false,
                    'message' => 'You cannot change your own role',
                ], 422);
            }
            if (isset($validated['status']) && $validated['status'] !== 'active') {
                return response()->json([
                    'status' => false,
                    'message' => 'You cannot deactivate your own account',
                ], 422);
            }
        }

        if (isset($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        }

        $user->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'User updated successfully',
            'data' => $user->fresh(),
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
