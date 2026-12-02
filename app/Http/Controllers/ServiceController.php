<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServiceController extends Controller implements HasMiddleware
{
    use AuthorizesRequests;

    public static function middleware(): array
    {
        return [
            new Middleware('auth'),
            new Middleware('admin', except: ['index']),
        ];
    }

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Service::class);

        $q = $request->input('q');

        $services = Service::query()
            ->when($q, fn ($query) => $query->where('name', 'like', "%{$q}%"))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('services.index', compact('services'));
    }

    public function create(): View
    {
        $this->authorize('create', Service::class);

        return view('services.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Service::class);

        Service::create($request->validate($this->rules()));

        return redirect()->route('services.index')->with('success', 'Услуга добавлена.');
    }

    public function edit(Service $service): View
    {
        $this->authorize('update', $service);

        return view('services.edit', compact('service'));
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $this->authorize('update', $service);

        $service->update($request->validate($this->rules($service)));

        return redirect()->route('services.index')
            ->with('success', 'Услуга обновлена. Цены в старых арендах не изменились (снапшот).');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $this->authorize('delete', $service);

        try {
            $service->delete();
        } catch (QueryException) {
            return back()->with('error', 'Нельзя удалить услугу: она входит в историю аренд.');
        }

        return redirect()->route('services.index')->with('success', 'Услуга удалена.');
    }

    private function rules(?Service $service = null): array
    {
        return [
            'name' => ['required', 'string', 'max:100', Rule::unique('services', 'name')->ignore($service)],
            'price' => ['required', 'numeric', 'min:0'],
        ];
    }
}