<div class="mt-4 rounded-lg bg-white p-4 shadow">
    <h3 class="font-semibold">Подпись</h3>

    @if ($contract->signature_path)
        <p class="mt-1 text-sm text-gray-500">
            Подписан: {{ $contract->signed_at?->format('d.m.Y H:i') }}
        </p>
        @if (Str::endsWith($contract->signature_path, '.pdf'))
            <a href="{{ Storage::disk('s3-fake')->url($contract->signature_path) }}"
               class="mt-2 inline-block text-indigo-600 underline">Скачать скан (PDF)</a>
        @else
            <img src="{{ Storage::disk('s3-fake')->url($contract->signature_path) }}"
                 alt="Подпись" class="mt-2 h-24 rounded border object-contain">
        @endif
    @else
        <p class="mt-1 text-sm text-gray-500">Не подписан.</p>
    @endif

    @can('update', $contract)
        <a href="{{ route('contracts.edit', $contract) }}"
           class="mt-3 inline-block rounded border border-indigo-600 px-3 py-1.5 text-sm text-indigo-600">
            {{ $contract->signature_path ? 'Заменить подпись / условия' : 'Загрузить подпись' }}
        </a>
    @endcan
</div>