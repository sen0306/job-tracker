<div>
    <label for="company" class="block font-medium mb-1">Company *</label>
    <input type="text" id="company" name="company" value="{{ old('company', $app->company) }}" class="w-full border dark:border-gray-600 rounded px-3 py-2">
    @error('company') <p class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
</div>

<div>
    <label for="role" class="block font-medium mb-1">Role *</label>
    <input type="text" id="role" name="role" value="{{ old('role', $app->role) }}" class="w-full border dark:border-gray-600 rounded px-3 py-2">
    @error('role') <p class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
</div>

<div>
    <label for="status" class="block font-medium mb-1">Status *</label>
    <select id="status" name="status" class="w-full border dark:border-gray-600 rounded px-3 py-2">
        @foreach (\App\Models\JobApplication::STATUSES as $status)
            <option value="{{ $status }}" @selected(old('status', $app->status ?? 'Applied') === $status)>{{ $status }}</option>
        @endforeach
    </select>
    @error('status') <p class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
</div>

<div>
    <label for="location" class="block font-medium mb-1">Location</label>
    <input type="text" id="location" name="location" value="{{ old('location', $app->location) }}" class="w-full border dark:border-gray-600 rounded px-3 py-2">
    @error('location') <p class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
</div>

<div>
    <label for="job_url" class="block font-medium mb-1">Job URL</label>
    <input type="url" id="job_url" name="job_url" value="{{ old('job_url', $app->job_url) }}" class="w-full border dark:border-gray-600 rounded px-3 py-2">
    @error('job_url') <p class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
</div>

<div>
    <label for="applied_at" class="block font-medium mb-1">Applied on</label>
    <input type="date" id="applied_at" name="applied_at" value="{{ old('applied_at', $app->applied_at?->format('Y-m-d')) }}" class="w-full border dark:border-gray-600 rounded px-3 py-2">
    @error('applied_at') <p class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
</div>

<div>
    <label for="notes" class="block font-medium mb-1">Notes</label>
    <textarea id="notes" name="notes" rows="3" class="w-full border dark:border-gray-600 rounded px-3 py-2">{{ old('notes', $app->notes) }}</textarea>
    @error('notes') <p class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
</div>
