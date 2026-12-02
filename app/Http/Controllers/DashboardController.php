<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Rental;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\View\View;

class DashboardController extends Controller
{
    use AuthorizesRequests;

    public function __invoke(): View
    {
        $this->authorize('viewAny', Rental::class);

        $rentals = Rental::with(['car', 'client'])->get();

        $byStatus = $rentals->groupBy('status')->map(fn ($group) => [
            'count' => $group->count(),
            'sum' => $group->sum('total_cost'),
        ]);

        $totalRevenue = $rentals->where('status', 'completed')->sum('total_cost');

        $topClients = $rentals
            ->where('status', 'completed')
            ->groupBy('client_id')
            ->map(fn ($group) => [
                'client' => $group->first()->client->full_name,
                'rentals' => $group->count(),
                'spent' => $group->sum('total_cost'),
            ])
            ->sortByDesc('spent')
            ->take(5);

        $byMonth = $rentals
            ->filter(fn ($rental) => $rental->status === 'completed')
            ->groupBy(fn ($rental) => $rental->start_date->format('Y-m'))
            ->map(fn ($group) => $group->sum('total_cost'))
            ->sortKeys();

        $fleet = Car::all()->groupBy('status')->map->count();

        return view('dashboard', compact('byStatus', 'totalRevenue', 'topClients', 'byMonth', 'fleet'));
    }
}