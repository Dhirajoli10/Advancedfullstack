@csrf

<div class="mb-5">
    <label for="name" class="mb-2 block text-sm font-medium text-gray-700">Course name</label>
    <input type="text" id="name" name="name"
           class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30 focus:outline-none"
           value="{{ old('name', $course->name ?? '') }}">
    @error('name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div class="mb-5">
    <label for="description" class="mb-2 block text-sm font-medium text-gray-700">Description</label>
    <textarea id="description" name="description" rows="3"
              class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30 focus:outline-none">{{ old('description', $course->description ?? '') }}</textarea>
    @error('description') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div class="grid grid-cols-1 gap-5 md:grid-cols-3">
    <div>
        <label for="duration" class="mb-2 block text-sm font-medium text-gray-700">Duration (weeks)</label>
        <input type="number" id="duration" name="duration" min="1"
               class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30 focus:outline-none"
               value="{{ old('duration', $course->duration ?? '') }}">
        @error('duration') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="fee" class="mb-2 block text-sm font-medium text-gray-700">Fee</label>
        <input type="number" step="0.01" min="0" id="fee" name="fee"
               class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30 focus:outline-none"
               value="{{ old('fee', $course->fee ?? '') }}">
        @error('fee') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="difficulty" class="mb-2 block text-sm font-medium text-gray-700">Difficulty</label>
        <select id="difficulty" name="difficulty"
                class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30 focus:outline-none">
            <option value="">-- Select --</option>
            @foreach (['Easy', 'Medium', 'Hard'] as $level)
                <option value="{{ $level }}"
                    @selected(old('difficulty', $course->difficulty ?? '') === $level)>
                    {{ $level }}
                </option>
            @endforeach
        </select>
        @error('difficulty') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
</div>

<div class="my-5 flex items-center gap-2">
    <input class="size-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500" type="checkbox" id="is_active" name="is_active" value="1"
           @checked(old('is_active', $course->is_active ?? true))>
    <label class="text-sm text-gray-700" for="is_active">Currently offered (active)</label>
</div>

<div class="flex flex-col gap-3 sm:flex-row">
    <button type="submit"
            class="cursor-pointer rounded-md bg-blue-600 px-4 py-2.5 text-center font-medium text-white hover:bg-blue-700">
        Save
    </button>
    <a href="{{ route('courses.index') }}"
       class="rounded-md border border-gray-300 bg-white px-4 py-2.5 text-center font-medium text-gray-700 hover:bg-gray-50">
        Cancel
    </a>
</div>
