<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReservationController extends Controller
{
    // GET /api/reservations
    public function index(Request $request)
    {
        $reservations = $request->user()->reservations()->orderBy('checkin_date', 'asc')->get();

        return response()->json($reservations);
    }

    // POST /api/reservations
    public function store(Request $request)
    {
        $validated = $request->validate([
            'pet_name'     => 'required|string|max:255',
            'tutor_name'    => 'required|string|max:255',
            'checkin_date'  => 'required|date',
            'checkout_date' => 'required|date|after:checkin_date',
        ]);

        $reservation = $request->user()->reservations()->create($validated);

        return response()->json($reservation, 201);
    }

    // PATCH /api/reservations/{id}
    public function update(Request $request, $id)
    {
        $reservation = $request->user()->reservations()->findOrFail($id);

        $validated = $request->validate([
            'pet_name'     => 'sometimes|required|string|max:255',
            'tutor_name'    => 'sometimes|required|string|max:255',
            'checkin_date'  => 'sometimes|required|date',
            'checkout_date' => 'sometimes|required|date|after:checkin_date',
        ]);

        $reservation->update($validated);
        return response()->json($reservation);
    }

    // DELETE /api/reservations/{id}
    public function destroy(Request $request, $id)
    {
        $reservation = $request->user()->reservations()->findOrFail($id);
        $reservation->delete();
        return response()->json([
            'message' => 'Reserva deletada com sucesso.'
        ]);
    }
}

