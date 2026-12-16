<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HousePost;
use Illuminate\Http\Request;

class HousePostApiController extends Controller
{
    public function index(Request $request)
    {
        $query = HousePost::with(['user', 'house.category', 'house.location', 'house.images'])
            ->where('status', 'published');

        if ($request->filled('category_id')) {
            $query->whereHas('house', function ($q) use ($request) {
                $q->where('category_id', $request->category_id);
            });
        }

        if ($request->filled('province')) {
            $query->whereHas('house.location', function ($q) use ($request) {
                $q->where('province', 'like', '%' . $request->province . '%');
            });
        }

        if ($request->filled('rental_period')) {
            $query->where('rental_period', $request->rental_period);
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('house', function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        $posts = $query->latest('published_at')->paginate($request->get('per_page', 10));

        return response()->json([
            'status' => true,
            'message' => 'House posts retrieved successfully',
            'data' => $posts,
        ], 200);
    }

    public function show($id)
    {
        $post = HousePost::with(['user', 'house.category', 'house.location', 'house.images'])
            ->where('status', 'published')
            ->find($id);

        if (!$post) {
            return response()->json([
                'status' => false,
                'message' => 'House post not found',
            ], 404);
        }

        $post->increment('views_count');

        return response()->json([
            'status' => true,
            'message' => 'House post retrieved successfully',
            'data' => $post->fresh(['user', 'house.category', 'house.location', 'house.images']),
        ], 200);
    }
}