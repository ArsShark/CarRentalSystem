<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CarController extends Controller implements HasMiddleware
{
    use AuthorizesRequests;

    public static function middleware(): array
    {
        return [
            new Middleware('auth', except: ['index', 'show']),
        ];
    }

    public function index(Request $request): View
    {
        $q = $request->input('q');
        $status = $request->input('status');

        $cars = Car::query()
            ->when($q, fn ($query) => $query->where(fn ($sub) => $sub
                ->where('brand', 'like', "%{$q}%")
                ->orWhere('model', 'like', "%{$q}%")))
            ->when($status, fn ($query) => $query->where('status', $status))
            ->orderBy('brand')
            ->paginate(9)
            ->withQueryString();

        return view('cars.index', compact('cars'));
    }

    public function show(Car $car): View
    {
        $car->load([
            'rentals' => fn ($query) => $query->orderByDesc('start_date'),
            'rentals.client',
        ]);

        return view('cars.show', compact('car'));
    }

    public function create(): View
    {
        $this->authorize('create', Car::class);

        return view('cars.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Car::class);

        $validated = $request->validate($this->rules());

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('cars', 'public');
        }

        $car = Car::create($validated);

        return redirect()->route('cars.show', $car)->with('success', 'Автомобиль добавлен.');
    }

    public function edit(Car $car): View
    {
        $this->authorize('update', $car);

        return view('cars.edit', compact('car'));
    }

    public function update(Request $request, Car $car): RedirectResponse
    {
        $this->authorize('update', $car);

        $validated = $request->validate($this->rules());

        if ($request->hasFile('image')) {
            if ($car->image) {
                Storage::disk('public')->delete($car->image);
            }
            $validated['image'] = $request->file('image')->store('cars', 'public');
        } else {
            unset($validated['image']);
        }

        $car->update($validated);

        return redirect()->route('cars.show', $car)->with('success', 'Автомобиль обновлён.');
    }

    public function destroy(Car $car): RedirectResponse
    {
        $this->authorize('delete', $car);

        try {
            $car->delete();
        } catch (QueryException) {
            return back()->with('error', 'Нельзя удалить автомобиль: по нему есть история аренд.');
        }

        if ($car->image) {
            Storage::disk('public')->delete($car->image);
        }

        return redirect()->route('cars.index')->with('success', 'Автомобиль удалён.');
    }

    private function rules(): array
    {
        return [
            'brand' => ['required', 'string', 'max:50'],
            'model' => ['required', 'string', 'max:50'],
            'year' => ['required', 'integer', 'min:1900', 'max:' . (now()->year + 1)],
            'color' => ['required', 'string', 'max:30'],
            'price_per_day' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(Car::STATUSES)],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}