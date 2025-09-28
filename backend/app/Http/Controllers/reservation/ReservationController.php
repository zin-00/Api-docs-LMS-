<?php

namespace App\Http\Controllers\reservation;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index(Request $request){
        $data = Reservation::all();
        return response()->json([
            'message' => 'Reservations fetched successfully',
            'reservations' => $data
        ]);
    }

    public function show(Request $request, $id){
        $data = Reservation::findOrFail($id);
        return response()->json([
            'message' => 'Reservation fetched successfully',
            'reservation' => $data
        ]);
    }

    public function create(Request $request){
        $data = $request->validate([
            'user_id' => 'required|integer',
            'book_id' => 'required|integer',
            'reservation_date' => 'required|date'

        ]);
        $reservation = Reservation::create($data);
        return response()->json([
            'message' => 'Reservation created successfully',
            'reservation' => $reservation
        ]);

    }
    public function update(Request $request, $id){
        $reservation = Reservation::with(['user', 'book'])->findOrFail($id);
        $data = $request->validate([
            'user_id' => 'sometimes|integer',
            'book_id' => 'sometimes|integer',
            'reservation_date' => 'sometimes|date'
        ]);
        $reservation->update($data);
        return response()->json([
            'message' => 'Reservation updated successfully',
            'reservation' => $reservation
        ]);
    }
    public function destroy(Request $request, $id){
        $reservation = Reservation::findOrFail($id);
        $reservation->delete();
        return response()->json([
            'message' => 'Reservation deleted successfully',
            'reservation' => $reservation
        ]);
    }

}
