<x-layout :title="'Edit ' . $app->company">
    <h1 class="text-2xl font-bold mb-6">Edit {{ $app->company }}</h1>

    <form method="POST" action="{{ route('applications.update', $app) }}" class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 space-y-4">
        @csrf
        @method('PUT')
        @include('applications._form')
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Update</button>
    </form>
</x-layout>