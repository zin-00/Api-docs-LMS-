<?php

namespace App\Http\Controllers\book;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use PhpParser\Node\Stmt\Return_;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $book = Book::with(['category'])->get();
        return response()->json($book);
    }

    public function show(Request $request, $id)
    {
        $book = Book::with(['category'])->findOrFail($id);
        return response()->json([
            'message' => 'Book fetched successfully',
            'book' => $book
        ]);
    }

    public function create(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'author' => 'required|string',
            'description' => 'required|string',
            'isbn' => 'required|string',
            'status' => 'required|string',
            'category_id' => 'required|integer'
        ]);
        $book = Book::create($data);
        return response()->json([
            'message' => 'Book created successfully',
            'book' => $book
        ]);
    }

    public function update(Request $request, $id)
    {
        $book = Book::with(['category'])->findOrFail($id);

        $data = $request->validate([
            'title'       => 'sometimes|string|max:255',
            'author'      => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'isbn'        => 'sometimes|string|unique:books,isbn,' . $book->id,
            'status'      => 'sometimes|string',
            'category_id' => 'nullable|integer|exists:categories,id'
        ]);
        $book->update($data);

        return response()->json([
            'message' => 'Book updated successfully',
            'book' => $book
        ]);
    }

    public function destroy(Request $request, $id)
    {
        $book = Book::with(['category'])->findOrFail($id);
        $book->delete();
        return response()->json([
            'message' => 'Book deleted successfully',
            'book' => $book
        ]);
    }
}
