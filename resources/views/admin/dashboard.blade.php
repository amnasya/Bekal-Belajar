<x-admin-layout title="Panel Admin">
    <div class="grid gap-4 sm:grid-cols-3">
        @foreach ($counts as $label => $count)
            <div class="rounded-lg border border-gray-200 bg-white p-4">
                <div class="text-sm text-gray-500">{{ $label }}</div>
                <div class="mt-1 text-2xl font-semibold">{{ $count }}</div>
            </div>
        @endforeach
    </div>
</x-admin-layout>
