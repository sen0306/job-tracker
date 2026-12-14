<x-layout title="New Application">
    <a href="{{ route('applications.index') }}" class="inline-block mb-4 text-sm text-blue-600 dark:text-blue-400 hover:underline">← All applications</a>

    <h1 class="text-2xl font-bold mb-6">New Application</h1>

    <form method="POST" action="{{ route('applications.store') }}" class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 space-y-4">
    @csrf
    @include('applications._form')
    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Save</button>
    </form>

</x-layout>