<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Add New Equipment') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                @if ($errors->any())
                    <div class="bg-red-100 text-red-700 p-4 mb-4 rounded">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('equipment.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Equipment Name</label>
                        <input type="text" name="equipment_name" value="{{ old('equipment_name') }}" class="w-full border-gray-300 rounded shadow-sm" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Category</label>
                        <select name="category" class="w-full border-gray-300 rounded shadow-sm" required>
                            <option value="" disabled selected>Select a category</option>
                            <option value="paddles" {{ old('category') == 'paddles' ? 'selected' : '' }}>Paddles</option>
                            <option value="balls" {{ old('category') == 'balls' ? 'selected' : '' }}>Balls</option>
                            <option value="nets" {{ old('category') == 'nets' ? 'selected' : '' }}>Nets</option>
                            <option value="accessories" {{ old('category') == 'accessories' ? 'selected' : '' }}>Accessories</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Unit Price (₱)</label>
                        <input type="number" step="0.01" name="unit_price" value="{{ old('unit_price') }}" class="w-full border-gray-300 rounded shadow-sm" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Availability Status</label>
                        <select name="availability_status" class="w-full border-gray-300 rounded shadow-sm" required>
                            <option value="available" {{ old('availability_status') == 'available' ? 'selected' : '' }}>Available</option>
                            <option value="unavailable" {{ old('availability_status') == 'unavailable' ? 'selected' : '' }}>Unavailable</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Description</label>
                        <textarea name="description" rows="4" class="w-full border-gray-300 rounded shadow-sm" required>{{ old('description') }}</textarea>
                    </div>

                    <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">Save Equipment</button>
                    <a href="{{ route('equipment.index') }}" class="ml-2 text-gray-600 hover:underline">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>