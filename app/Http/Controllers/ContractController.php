<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ContractController extends Controller implements HasMiddleware
{
    use AuthorizesRequests;

    public static function middleware(): array
    {
        return [new Middleware('auth')];
    }

    public function show(Contract $contract): View
    {
        $this->authorize('view', $contract);

        $contract->load(['rental.car', 'rental.client']);

        return view('contracts.show', compact('contract'));
    }

    public function edit(Contract $contract): View
    {
        $this->authorize('update', $contract);

        return view('contracts.edit', compact('contract'));
    }

    public function update(Request $request, Contract $contract): RedirectResponse
    {
        $this->authorize('update', $contract);

        $validated = $request->validate([
            'terms' => ['required', 'string', 'max:5000'],
            'signature' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
        ]);

        if ($request->hasFile('signature')) {
            if ($contract->signature_path) {
                Storage::disk('s3-fake')->delete($contract->signature_path);
            }
            $validated['signature_path'] = $request->file('signature')->store('signatures', 's3-fake');
            $validated['signed_at'] = now();
        }
        unset($validated['signature']);

        $contract->update($validated);

        return redirect()->route('contracts.show', $contract)->with('success', 'Договор обновлён.');
    }
}