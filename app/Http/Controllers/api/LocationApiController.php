<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Routing\Events\ResponsePrepared;

class LocationApiController extends Controller
{
    // ======== Function show all Data ========
    public function index(){
      $location = Location::latest()->paginate(10);
       return response()->json([
        'status' => true,
        'message' => 'Get locations Successfully ',
        'data' => $location
       ],200);
    }

    //======== Function show data by ID ========
    public function show ($id){
        $location = Location::find($id);
        if(!$location){
            return response()->json([
                'status' => false,
                'message' => 'Locatoin not found'
            ],404);
        }

        return response()->json([
            'status' => true,
            'data' => $location
        ],200);
    }


    // ======== Function Insert data ========
    public function store (Request $request){
        $validated = $request->validate([
            'province' => ['required', 'string', 'max:100'],
            'district' => ['nullable', 'string', 'max:100'],
            'commune' => ['nullable', 'string', 'max:100'],
            'village' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        $Location = Location::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Insert successfully',
            'data' => $Location
        ],201);
    }

    // ======== Functoin for updating data ========
    public function update(Request $request,  $id){
        $location = Location::find($id);

         if (!$location) {
            return response()->json([
                'status' => false,
                'message' => 'Location not found'
            ], 404);
        }

        $validated = $request->validate([
            'province' => ['sometimes', 'required', 'string', 'max:100'],
            'district' => ['sometimes', 'nullable', 'string', 'max:100'],
            'commune' => ['sometimes', 'nullable', 'string', 'max:100'],
            'village' => ['sometimes', 'nullable', 'string', 'max:100'],
            'address' => ['sometimes', 'nullable', 'string', 'max:255'],
            'latitude' => ['sometimes', 'nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['sometimes', 'nullable', 'numeric', 'between:-180,180']
        ]);

        $location->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Location updated successfully',
            'data' => $location->fresh()
        ],200);
    }

    // ======== function delete ========
    public function destroy($id){
        $location = Location::find($id);
        if(!$location){
            return response()->json([
                'status' => false,
                'message' => 'Location not founded!!'
             ],404);
        }

        if($location->house()->exists()){
            return response()->json([
                'status' => false,
                'message' => 'Cannot delete a location that is being used by houses'
            ],409);
        }
        $location->delete();
        return response()->json([
            'status' => true,
            'message' => 'Deleted successfully',
        ],200);
    }

    // ======== function province ========

    public function province(Request $request){
        $province = $request->query('province');
        $province = Location::query()
            ->whereNotNull('province')
            ->where('province' , '!=' , '')
            ->distinct()
            ->orderBy('province')
            ->pluck('province');
            return response()->json([
                'status' => true,
                'data' => $province
            ]);
    }


    // Get District by Province
    public function district(Request $request){
        $province = $request->query('province');
        // $getAlldistrict = Location::get('district');
        $district = Location::where('province' , $province)
            ->whereNotNull('district')
            ->where('district' , '!=' , '')
            ->distinct()
            ->orderBy('district')
            ->pluck('district');

            return response()->json([
                'status' => true,
                'message' => 'Get district in ' . $province . ' Successfully',
                'data' => $district
            ]);
    }

    // Get Commune by District
    public function communes(Request $request){
        $district = $request->query('district');
        $communes = Location::where('district', $district)
            ->whereNotNull('commune')
            ->where('commune' , '!=', '')
            ->distinct()
            ->pluck('commune');

            return response()->json([
                'status' => true,
                'message' => 'Get commune in '. $district . ' successfully',
                'data' => $communes
            ]);
    }

    // Get Village by Commune
    public function village(Request $request){
        $communes = $request->query('commune');
        $village = Location::where('commune' , $communes)
            ->whereNotNull('village')
            ->where('village' , '!=' , '')
            ->distinct()
            ->pluck('village');

            return response()->json([
                'status' => true,
                'message' => 'Get Village in '. $communes . ' successfully',
                'data' => $village
            ]);
    }

}
