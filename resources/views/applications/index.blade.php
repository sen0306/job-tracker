<x-layout title="My Applications">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">My Job Applications</h1>
        <a href="{{ route('applications.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">+ New Application</a>
    </div>

    {{-- Filter tabs --}}
    <div class="flex gap-2 mb-4">
        <a href="{{ route('applications.index') }}"
           class="px-3 py-1 rounded-full text-sm {{ ! $status ? 'bg-gray-800 text-white dark:bg-gray-100 dark:text-gray-900' : 'bg-white dark:bg-gray-800' }}">
            All
        </a>
        @foreach (\App\Models\JobApplication::STATUSES as $s)
            <a href="{{ route('applications.index', ['status' => $s]) }}"
               class="px-3 py-1 rounded-full text-sm {{ $status === $s ? 'bg-gray-800 text-white dark:bg-gray-100 dark:text-gray-900' : 'bg-white dark:bg-gray-800' }}">
                {{ $s }}
            </a>
        @endforeach
    </div>

    <p class="text-gray-500 dark:text-gray-400 mb-4">Total: {{ $applications->total() }}</p>

    <div class="space-y-3">
        @forelse ($applications as $app)
            <a href="{{ route('applications.show', $app) }}"
               class="block bg-white dark:bg-gray-800 rounded-lg shadow p-4 hover:shadow-md transition">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="font-semibold">{{ $app->company }}</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            {{ $app->role }}
                            @if ($app->applied_at) · {{ $app->applied_at->format('d M Y') }} @endif
                        </p>
                    </div>
                    <x-status-badge :status="$app->status" />
                </div>
            </a>
        @empty
            <p class="text-gray-500 dark:text-gray-400">No applications here yet.</p>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $applications->links() }}
    </div>
</x-layout>