<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ClientController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request): View
    {
        $q = $request->input('q');

        $clients = Client::query()
            ->when($q, fn ($query) => $query->where(fn ($sub) => $sub
                ->where('full_name', 'like', "%{$q}%")
                ->orWhere('passport', 'like', "%{$q}%")
                ->orWhere('phone', 'like', "%{$q}%")))
            ->withCount('rentals')
            ->orderBy('full_name')
            ->paginate(10)
            ->withQueryString();

        return view('clients.index', compact('clients'));
    }

    public function show(Client $client): View
    {
        $client->load([
            'rentals' => fn ($query) => $query->orderByDesc('start_date'),
            'rentals.car',
        ]);

        return view('clients.show', compact('client'));
    }

    public function create(): View
    {
        $this->authorize('create', Client::class);

        return view('clients.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Client::class);

        $client = Client::create($request->validate($this->rules()));

        return redirect()->route('clients.show', $client)->with('success', 'Клиент добавлен.');
    }

    public function edit(Client $client): View
    {
        $this->authorize('update', $client);

        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client): RedirectResponse
    {
        $this->authorize('update', $client);

        $client->update($request->validate($this->rules($client)));

        return redirect()->route('clients.show', $client)->with('success', 'Клиент обновлён.');
    }

    public function destroy(Client $client): RedirectResponse
    {
        $this->authorize('delete', $client);

        try {
            $client->delete();
        } catch (QueryException) {
            return back()->with('error', 'Нельзя удалить клиента: по нему есть история аренд.');
        }

        return redirect()->route('clients.index')->with('success', 'Клиент удалён.');
    }

    private function rules(?Client $client = null): array
    {
        return [
            'full_name' => ['required', 'string', 'max:150'],
            'passport' => ['required', 'string', 'max:20', Rule::unique('clients', 'passport')->ignore($client?->id)],
            'phone' => ['required', 'string', 'max:20'],
            'license_number' => ['required', 'string', 'max:20', Rule::unique('clients', 'license_number')->ignore($client?->id)],
        ];
    }
}