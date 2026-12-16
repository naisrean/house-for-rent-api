<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\House;
use App\Models\Location;
use Illuminate\Support\Facades\DB;

class HouseApiController extends Controller
{
      public function index()
    {
        $houses = House::with(['category', 'location'])
            ->whereHas('posts', fn ($query) => $query->where('status', 'published'))
            ->latest()
            ->paginate(10);

        return response()->json([
            'status' => true,
            'message' => 'Houses retrieved successfully',
            'data' => $houses
        ], 200);
    }

    public function show($id)
    {
        $house = House::with(['category', 'location'])
            ->whereHas('posts', fn ($query) => $query->where('status', 'published'))
            ->find($id);

        if (!$house) {
            return response()->json([
                'status' => false,
                'message' => 'House not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'House retrieved successfully',
            'data' => $house
        ], 200);
    }


     public function store(Request $request)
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

        ]);

        $house = DB::transaction(function () use ($validated) {

            // Create location
            $location = Location::create($validated['location']);

            // Create house
            $house = House::create([
                'category_id' => $validated['category_id'],
                'location_id' => $location->id,
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'length' => $validated['length'] ?? null,
                'width' => $validated['width'] ?? null,
            ]);

            return $house;
        });

        return response()->json([
            'status' => true,
            'message' => 'House created successfully',
            'data' => $house->load(['category', 'location'])
        ], 201);
    }

     
    // ========= Update ==========
    public function update(Request $request, $id)
    {
        $house = House::find($id);

        if (!$house) {
            return response()->json([
                'status' => false,
                'message' => 'House not found'
            ], 404);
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

        ]);

        DB::transaction(function () use ($house, $validated) {

            // Update house information
            $houseData = collect($validated)
                ->except('location')
                ->all();

            $house->update($houseData);

            // Update location if provided
            if (isset($validated['location'])) {
                $house->location->update($validated['location']);
            }
        });

        return response()->json([
            'status' => true,
            'message' => 'House updated successfully',
            'data' => $house->fresh()->load(['category', 'location'])
        ], 200);
    }


    public function destroy($id)
    {
        $house = House::find($id);

        if (!$house) {
            return response()->json([
                'status' => false,
                'message' => 'House not found'
            ], 404);
        }

        $house->delete();

        return response()->json([
            'status' => true,
            'message' => 'House deleted successfully'
        ], 200);
    }
}


