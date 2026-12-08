<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryApiController extends Controller
{
    public function index(){
        try{
            $category = Category::orderBy('id', 'desc')->get();
            return response()->json([
                'status' => true,
                'message' => 'get data successfully',
                'data' => $category
            ],200);

        }catch(Exception $e){
            return response()->json([
                'status' => false,
                'message' => 'error' . $e->getMessage()
            ]);
        }
        
    }

    public function show ($id){
        $category = Category::find($id);
        if (!$category){
            return response()->json([
                'status' => false,
                'message' => 'Category not found'
            ],404);
        }

        return response()->json([
            'status' => true,
            'message' => 'get successfully',
            'data' => $category
        ],200);
    }


    public function store(Request $request){
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'description' => 'nullable|string',
            'status' => 'sometimes|boolean'
        ]);

        $category = Category::create($validated);
        
        return response()->json([
            'status' => true,
            'message' => 'Category created successfully',
            'data' => $category
        ],201);
    }

    public function update(Request $request , $id){
        $category = Category::find($id);

        if(!$category){
            return response()->json([
                'status' => false,
                'message' => 'Category not found'
            ],404);
        }

        $validated = $request->validate([
            'name' => [
                'sometimes',
                'required',
                'string',
                'max:100',
                Rule::unique('categories' , 'name')->ignore($category->id)
            ],
            'description' => 'sometimes|nullable|string',
            'status' => 'sometimes|boolean'
        ]);

        $category->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Category updated successfully!',
            'data' => $category
        ],200);

    }

    public function destroy($id){
        $category = Category::find($id);
        if(!$category){
            return response()->json([
                'status' => false,
                'message' => 'Category not found'
            ],404);
        }

        $category->delete();
        return response()->json([
            'status' => true,
            'message' => "deleted successfully",
        ],200);
    }
}
