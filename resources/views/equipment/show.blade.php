<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('View Equipment') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold">{{ $equipment->equipment_name }}</h3>
                <p><strong>Category:</strong> {{ ucfirst($equipment->category) }}</p>
                <p><strong>Price:</strong> ₱{{ number_format($equipment->unit_price, 2) }}</p>
                <p><strong>Status:</strong> {{ ucfirst($equipment->availability_status) }}</p>
                <p><strong>Description:</strong> {{ $equipment->description }}</p>
                
                <div class="mt-6">
                    <a href="{{ route('equipment.index') }}" class="bg-gray-500 text-white py-2 px-4 rounded">Back to List</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>