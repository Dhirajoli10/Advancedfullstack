@csrf

<div class="mb-5">
    <label for="name" class="mb-2 block text-sm font-medium text-gray-700">Full name</label>
    <input type="text" id="name" name="name"
           class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30 focus:outline-none"
           value="{{ old('name', $student->name ?? '') }}">
    @error('name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div class="mb-5">
    <label for="email" class="mb-2 block text-sm font-medium text-gray-700">Email</label>
    <input type="email" id="email" name="email"
           class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30 focus:outline-none"
           value="{{ old('email', $student->email ?? '') }}">
    @error('email') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div class="mb-5">
    <label for="phone" class="mb-2 block text-sm font-medium text-gray-700">Phone</label>
    <input type="text" id="phone" name="phone"
           class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30 focus:outline-none"
           value="{{ old('phone', $student->phone ?? '') }}">
    @error('phone') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div class="mb-5">
    <label for="address" class="mb-2 block text-sm font-medium text-gray-700">Address</label>
    <textarea id="address" name="address" rows="2"
              class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30 focus:outline-none">{{ old('address', $student->address ?? '') }}</textarea>
    @error('address') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div class="mb-5">
    <label for="date_of_birth" class="mb-2 block text-sm font-medium text-gray-700">Date of birth</label>
    <input type="date" id="date_of_birth" name="date_of_birth"
           class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30 focus:outline-none"
           value="{{ old('date_of_birth', isset($student) ? $student->date_of_birth->format('Y-m-d') : '') }}">
    @error('date_of_birth') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div class="flex flex-col gap-3 sm:flex-row">
    <button type="submit"
            class="cursor-pointer rounded-md bg-blue-600 px-4 py-2.5 text-center font-medium text-white hover:bg-blue-700">
        Save
    </button>
    <a href="{{ route('students.index') }}"
       class="rounded-md border border-gray-300 bg-white px-4 py-2.5 text-center font-medium text-gray-700 hover:bg-gray-50">
        Cancel
    </a>
</div>
