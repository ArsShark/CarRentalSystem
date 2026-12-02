<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Client;
use App\Models\Rental;
use App\Models\Service;
use App\Services\RentalService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RentalController extends Controller implements HasMiddleware
{
    use AuthorizesRequests;

    public function __construct(private RentalService $rentals)
    {
    }

    public static function middleware(): array
    {
        return [new Middleware('auth')];
    }

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Rental::class);

        $status = $request->input('status');

        $rentals = Rental::query()
            ->with(['car', 'client'])
            ->when($status, fn ($query) => $query->where('status', $status))
            ->orderByDesc('start_date')
            ->paginate(10)
            ->withQueryString();

        return view('rentals.index', compact('rentals'));
    }

    public function create(): View
    {
        $this->authorize('create', Rental::class);

        return view('rentals.create', [
            'cars' => Car::orderBy('brand')->get(),
            'clients' => Client::orderBy('full_name')->get(),
            'services' => Service::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Rental::class);

        $data = $request->validate($this->rules());

        $rental = $this->rentals->create($data, $request->user());

        return redirect()->route('rentals.show', $rental)->with('success', 'Аренда оформлена.');
    }

    public function show(Rental $rental): View
    {
        $this->authorize('view', $rental);

        $rental->load(['car', 'client', 'user', 'services', 'contract']);

        return view('rentals.show', compact('rental'));
    }

    public function edit(Rental $rental): View|RedirectResponse
    {
        $this->authorize('update', $rental);

        if ($rental->status !== 'reserved') {
            return redirect()->route('rentals.show', $rental)
                ->with('error', 'Редактировать можно только бронь.');
        }

        return view('rentals.edit', [
            'rental' => $rental,
            'cars' => Car::orderBy('brand')->get(),
            'clients' => Client::orderBy('full_name')->get(),
            'services' => Service::orderBy('name')->get(),
        ]);
    }

        public function update(Request $request, Rental $rental): RedirectResponse
    {
        $this->authorize('update', $rental);

        $data = $request->validate($this->rules());

        $this->rentals->updateDetails($rental, $data);

        return redirect()->route('rentals.show', $rental)->with('success', 'Аренда обновлена.');
    }
    public function updateStatus(Request $request, Rental $rental): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::in(Rental::STATUSES)]]);

        if ($data['status'] === 'cancelled') {
            $this->authorize('cancel', $rental);
        } else {
            $this->authorize('update', $rental);
        }

        $this->rentals->changeStatus($rental, $data['status']);

        return redirect()->route('rentals.show', $rental)->with('success', 'Статус аренды обновлён.');
    }

    public function destroy(Rental $rental): RedirectResponse
    {
        $this->authorize('delete', $rental);

        if ($rental->contract?->signature_path) {
            Storage::disk('s3-fake')->delete($rental->contract->signature_path);
        }

        $rental->delete();

        return redirect()->route('rentals.index')->with('success', 'Аренда удалена.');
    }

    private function rules(): array
    {
        return [
            'car_id' => ['required', 'exists:cars,id'],
            'client_id' => ['required', 'exists:clients,id'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'services' => ['array'],
            'services.*' => ['integer', 'exists:services,id'],
        ];
    }
}