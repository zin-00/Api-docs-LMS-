<?php

namespace App\Http\Controllers\record;

use App\Http\Controllers\Controller;
use App\Models\BorrowRecord;
use Illuminate\Http\Request;

class RecordController extends Controller
{
    public function index(Request $request){
        $data = BorrowRecord::with(['user', 'book'])->get();
        return response()->json([
            'message' => 'Records fetched successfully',
            'records' => $data
        ]);
    }

    public function show(Request $request, $id)
    {
        $data = BorrowRecord::with(['book', 'user'])->findOrFail($id);

        return response()->json([
            'message' => 'Record fetched successfully',
            'record' => $data
        ]);
    }


    public function create(Request $request){
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'book_id' => 'required|exists:books,id',
            'borrow_date' => 'required|date',
            'return_date' => 'required|date|after_or_equal:borrow_date',
        ]);
        $record = BorrowRecord::create($data);
        return response()->json([
            'message' => 'Record created successfully',
            'record' => $record
        ]);
    }
    public function update(Request $request, $id){
        $record = BorrowRecord::with(['book', 'user'])->findOrFail($id);
        $data = $request->validate([
            'user_id' => 'sometimes|integer',
            'book_id' => 'sometimes|integer',
            'borrow_date' => 'sometimes|date',
            'return_date' => 'sometimes|date'
        ]);
        $record->update($data);
        return response()->json([
            'message' => 'Record updated successfully',
            'record' => $record
        ]);
    }
    public function destroy(Request $request, $id){
        $record = BorrowRecord::findOrFail($id);
        $record->delete();
        return response()->json([
            'message' => 'Record deleted successfully',
            'record' => $record
        ]);
    }
}
