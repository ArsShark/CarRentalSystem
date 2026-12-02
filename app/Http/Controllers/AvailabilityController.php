<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Services\RentalService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Collection;

class AvailabilityController extends Controller
{
    public function __invoke(Request $request, RentalService $service): JsonResponse
    {
        $validated = $request->validate([
            'car_id' => ['required', 'integer', 'exists:cars,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
        ]);

        $conflicts = $service->conflictsFor(
            (int) $validated['car_id'],
            $validated['start_date'],
            $validated['end_date'],
        );

        return response()->json([
            'available' => $conflicts->isEmpty(),
            'conflicts' => $conflicts->map(fn (Rental $rental) => [
                'id' => $rental->id,
                'dates' => $rental->start_date->format('d.m.Y') . ' — ' . $rental->end_date->format('d.m.Y'),
                'status' => Rental::statusLabel($rental->status),
            ])->values(),
        ]);
    }
}