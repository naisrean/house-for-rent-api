<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Save;
use Illuminate\Http\Request;

class SaveApiController extends Controller
{
    public function index(Request $request)
    {
        $saves = Save::with($this->postRelations())
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return response()->json([
            'status' => true,
            'message' => 'Saved house posts retrieved successfully',
            'data' => $saves,
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'house_post_id' => 'required|integer|exists:house_posts,id',
        ]);

        $user = $request->user();

        $alreadySaved = Save::where('user_id', $user->id)
            ->where('house_post_id', $validated['house_post_id'])
            ->exists();

        if ($alreadySaved) {
            return response()->json([
                'status' => false,
                'message' => 'House post already saved',
            ], 422);
        }

        $save = Save::create([
            'user_id' => $user->id,
            'house_post_id' => $validated['house_post_id'],
        ]);

        return response()->json([
            'status' => true,
            'message' => 'House post saved successfully',
            'data' => $save->load($this->postRelations()),
        ], 201);
    }

    public function show(Request $request, $id)
    {
        $save = $this->findOwnedSave($id, $request->user()->id);

        if (!$save) {
            return $this->notFound();
        }

        return response()->json([
            'status' => true,
            'message' => 'Saved house post retrieved successfully',
            'data' => $save,
        ], 200);
    }

    public function destroy(Request $request, $id)
    {
        $save = $this->findOwnedSave($id, $request->user()->id);

        if (!$save) {
            return $this->notFound();
        }

        $save->delete();

        return response()->json([
            'status' => true,
            'message' => 'House post unsaved successfully',
        ], 200);
    }

    private function findOwnedSave($id, $userId): ?Save
    {
        return Save::with($this->postRelations())
            ->where('user_id', $userId)
            ->find($id);
    }

    private function postRelations(): array
    {
        return [
            'housePost.house.category',
            'housePost.house.location',
            'housePost.house.images',
        ];
    }

    private function notFound()
    {
        return response()->json([
            'status' => false,
            'message' => 'Saved house post not found',
        ], 404);
    }
}
