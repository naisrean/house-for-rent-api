<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\House;
use App\Models\HousePost;
use App\Models\Image;
use App\Models\Location;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class UserApiController extends Controller
{
    // ============ Manage Profile ============

    public function profile(Request $request)
    {
        return response()->json([
            'status' => true,
            'message' => 'Profile retrieved successfully',
            'data' => $request->user(),
        ], 200);
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:150',
            'phone' => [
                'sometimes',
                'nullable',
                'string',
                'max:20',
                Rule::unique('users', 'phone')->ignore($user->id),
            ],
        ]);

        $user->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Profile updated successfully',
            'data' => $user->fresh(),
        ], 200);
    }

    public function changePassword(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if (!Hash::check($validated['current_password'], $user->password)) {
            return response()->json([
                'status' => false,
                'message' => 'Current password is incorrect',
            ], 422);
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Password changed successfully',
        ], 200);
    }

    public function uploadProfileImage(Request $request)
    {
        $request->validate([
            'profile_image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        $user = $request->user();

        if ($user->profile_image && Storage::disk('public')->exists($user->profile_image)) {
            Storage::disk('public')->delete($user->profile_image);
        }

        $path = $request->file('profile_image')->store('profiles', 'public');

        $user->update(['profile_image' => $path]);

        return response()->json([
            'status' => true,
            'message' => 'Profile image updated successfully',
            'data' => $user->fresh(),
        ], 200);
    }

    // ============ Post a House ============

    public function storeHousePost(Request $request)
    {
        $validated = $request->validate([
            // House information
            'category_id' => 'required|integer|exists:categories,id',
            'title' => 'required|string|max:200',
            'description' => 'nullable|string',
            'length' => 'nullable|numeric|min:0',
            'width' => 'nullable|numeric|min:0',

            // Location information
            'location' => 'required|array',
            'location.province' => 'required|string|max:100',
            'location.district' => 'nullable|string|max:100',
            'location.commune' => 'nullable|string|max:100',
            'location.village' => 'nullable|string|max:100',
            'location.address' => 'nullable|string|max:255',
            'location.latitude' => 'nullable|numeric|between:-90,90',
            'location.longitude' => 'nullable|numeric|between:-180,180',

            // Post information
            'price' => 'required|numeric|min:0',
            'rental_period' => 'required|in:daily,weekly,monthly,yearly',

            // Images
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        $user = $request->user();

        $post = DB::transaction(function () use ($validated, $user, $request) {
            $location = Location::create($validated['location']);

            $house = House::create([
                'category_id' => $validated['category_id'],
                'location_id' => $location->id,
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'length' => $validated['length'] ?? null,
                'width' => $validated['width'] ?? null,
            ]);

            $post = HousePost::create([
                'user_id' => $user->id,
                'house_id' => $house->id,
                'price' => $validated['price'],
                'rental_period' => $validated['rental_period'],
                'status' => 'pending',
            ]);

            $this->saveImages($request, $house, $user);

            return $post;
        });

        return response()->json([
            'status' => true,
            'message' => 'House post created successfully',
            'data' => $this->postWithRelations($post),
        ], 201);
    }

    // ============ Manage Their House Posts ============

    public function myHousePosts(Request $request)
    {
        $posts = HousePost::with(['house.category', 'house.location', 'house.images'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return response()->json([
            'status' => true,
            'message' => 'House posts retrieved successfully',
            'data' => $posts,
        ], 200);
    }

    public function showHousePost(Request $request, $id)
    {
        $post = $this->findOwnedPost($id, $request->user()->id);

        if (!$post) {
            return $this->notFound();
        }

        return response()->json([
            'status' => true,
            'message' => 'House post retrieved successfully',
            'data' => $this->postWithRelations($post),
        ], 200);
    }

    public function updateHousePost(Request $request, $id)
    {
        $post = $this->findOwnedPost($id, $request->user()->id);

        if (!$post) {
            return $this->notFound();
        }

        $validated = $request->validate([
            // House information
            'category_id' => 'sometimes|required|integer|exists:categories,id',
            'title' => 'sometimes|required|string|max:200',
            'description' => 'sometimes|nullable|string',
            'length' => 'sometimes|nullable|numeric|min:0',
            'width' => 'sometimes|nullable|numeric|min:0',

            // Location information
            'location' => 'sometimes|required|array',
            'location.province' => 'required_with:location|string|max:100',
            'location.district' => 'sometimes|nullable|string|max:100',
            'location.commune' => 'sometimes|nullable|string|max:100',
            'location.village' => 'sometimes|nullable|string|max:100',
            'location.address' => 'sometimes|nullable|string|max:255',
            'location.latitude' => 'sometimes|nullable|numeric|between:-90,90',
            'location.longitude' => 'sometimes|nullable|numeric|between:-180,180',

            // Post information
            'price' => 'sometimes|required|numeric|min:0',
            'rental_period' => 'sometimes|required|in:daily,weekly,monthly,yearly',

            // Images
            'images' => 'sometimes|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        DB::transaction(function () use ($post, $validated, $request) {
            $houseData = collect($validated)
                ->only(['category_id', 'title', 'description', 'length', 'width'])
                ->all();

            if (!empty($houseData)) {
                $post->house->update($houseData);
            }

            if (isset($validated['location'])) {
                $post->house->location->update($validated['location']);
            }

            $postData = collect($validated)
                ->only(['price', 'rental_period'])
                ->all();

            if (!empty($postData)) {
                $post->update($postData);
            }

            $this->saveImages($request, $post->house, $post->user);
        });

        return response()->json([
            'status' => true,
            'message' => 'House post updated successfully',
            'data' => $this->postWithRelations($post->fresh()),
        ], 200);
    }

    public function destroyHousePost(Request $request, $id)
    {
        $post = $this->findOwnedPost($id, $request->user()->id);

        if (!$post) {
            return $this->notFound();
        }

        DB::transaction(function () use ($post) {
            $house = $post->house;

            $post->delete();

            // Remove the house and its related data only when no other post uses it.
            if ($house && !HousePost::where('house_id', $house->id)->exists()) {
                foreach ($house->images as $image) {
                    Storage::disk('public')->delete($image->getRawOriginal('image_url'));
                    $image->delete();
                }

                $location = $house->location;

                $house->delete();

                if ($location) {
                    $location->delete();
                }
            }
        });

        return response()->json([
            'status' => true,
            'message' => 'House post deleted successfully',
        ], 200);
    }

    // ============ House Post Images ============

    public function storeHousePostImages(Request $request, $id)
    {
        $post = $this->findOwnedPost($id, $request->user()->id);

        if (!$post) {
            return $this->notFound();
        }

        $request->validate([
            'images' => 'required|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        $this->saveImages($request, $post->house, $post->user);

        return response()->json([
            'status' => true,
            'message' => 'House post images uploaded successfully',
            'data' => $this->postWithRelations($post->fresh()),
        ], 201);
    }

    public function destroyHousePostImage(Request $request, $imageId)
    {
        $image = Image::where('user_id', $request->user()->id)->find($imageId);

        if (!$image) {
            return response()->json([
                'status' => false,
                'message' => 'Image not found',
            ], 404);
        }

        Storage::disk('public')->delete($image->getRawOriginal('image_url'));
        $image->delete();

        return response()->json([
            'status' => true,
            'message' => 'Image deleted successfully',
        ], 200);
    }

    // ============ Delete user (admin) ============

    public function destroy($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found',
            ], 404);
        }

        $user->delete();

        return response()->json([
            'status' => true,
            'message' => 'User deleted successfully',
        ], 200);
    }

    // ============ Helpers ============

    private function findOwnedPost($id, $userId): ?HousePost
    {
        return HousePost::with(['house.category', 'house.location', 'house.images'])
            ->where('user_id', $userId)
            ->find($id);
    }

    private function postWithRelations(HousePost $post)
    {
        return $post->load(['house.category', 'house.location', 'house.images']);
    }

    private function saveImages(Request $request, House $house, User $user): void
    {
        if (!$request->hasFile('images')) {
            return;
        }

        foreach ($request->file('images') as $file) {
            $path = $file->store('houses', 'public');

            Image::create([
                'user_id' => $user->id,
                'house_id' => $house->id,
                'image_url' => $path,
            ]);
        }
    }

    private function notFound()
    {
        return response()->json([
            'status' => false,
            'message' => 'House post not found',
        ], 404);
    }
}
