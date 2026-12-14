<x-layout :title="$app->company">
    <a href="{{ route('applications.index') }}" class="inline-block mb-4 text-sm text-blue-600 dark:text-blue-400 hover:underline">← All applications</a>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold">{{ $app->company }}</h1>
                <p class="text-gray-500 dark:text-gray-400">{{ $app->role }}</p>
            </div>
            <x-status-badge :status="$app->status" class="shrink-0" />
        </div>

        <dl class="mt-6 grid gap-4 sm:grid-cols-2">
            <div>
                <dt class="text-sm text-gray-500 dark:text-gray-400">Location</dt>
                <dd>{{ $app->location ?? '—' }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500 dark:text-gray-400">Applied</dt>
                <dd>{{ $app->applied_at?->format('d M Y') ?? '—' }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-sm text-gray-500 dark:text-gray-400">Job posting</dt>
                <dd>
                    @if ($app->job_url)
                        <a href="{{ $app->job_url }}" target="_blank" rel="noopener noreferrer" class="text-blue-600 dark:text-blue-400 hover:underline">{{ parse_url($app->job_url, PHP_URL_HOST) ?? $app->job_url }} ↗</a>
                    @else
                        —
                    @endif
                </dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-sm text-gray-500 dark:text-gray-400">Notes</dt>
                <dd class="whitespace-pre-line">{{ $app->notes ?? '—' }}</dd>
            </div>
        </dl>

        <div class="mt-6 pt-4 border-t border-gray-100 dark:border-gray-700 flex items-center gap-3">
            <a href="{{ route('applications.edit', $app) }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Edit</a>
            <form method="POST" action="{{ route('applications.destroy', $app) }}" class="ml-auto"
                  onsubmit="return confirm('Delete this application?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-red-600 dark:text-red-400 px-4 py-2 rounded hover:bg-red-50 dark:hover:bg-red-900/30 cursor-pointer">Delete</button>
            </form>
        </div>
    </div>
</x-layout>
