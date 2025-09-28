<?php

namespace App\Http\Controllers\category;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request){
        $data = Category::all();
        return response()->json([
            'message' => 'Categories fetched successfully',
            'categories' => $data
        ]);
    }

    public function show(Request $request, $id)
    {
        $data = Category::findOrFail($id);
        return response()->json([
            'message' => 'Category fetched successfully',
            'category' => $data
        ]);
    }
    public function create(Request $request){
        $data = $request->validate([
            'name' => 'required|string',
            'description' => 'required|string'
        ]);
        $category = Category::create($data);
        return response()->json([
            'message' => 'Category created successfully',
            'category' => $category
        ]);
    }
    public function update(Request $request, $id){
        $category = Category::findOrFail($id);
        $data = $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string'
        ]);
        $category->update($data);
        return response()->json([
            'message' => 'Category updated successfully',
            'category' => $category
        ]);
    }
    public function destroy(Request $request, $id){
        $category = Category::findOrFail($id);
        $category->delete();
        return response()->json([
            'message' => 'Category deleted successfully',
            'category' => $category
        ]);
    }
}
