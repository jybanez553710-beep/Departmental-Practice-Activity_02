<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pickleball Equipment Inventory') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                @if(session('success'))
                    <div class="bg-green-100 text-green-700 p-4 mb-4 rounded">{{ session('success') }}</div>
                @endif

                <div class="mb-4">
                    <a href="{{ route('equipment.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Add New Equipment</a>
                </div>

                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b">
                            <th class="py-2">Equipment Name</th>
                            <th class="py-2">Category</th>
                            <th class="py-2">Price</th>
                            <th class="py-2">Availability</th>
                            <th class="py-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($equipment as $item)
                        <tr class="border-b">
                            <td class="py-2">{{ $item->equipment_name }}</td>
                            <td class="py-2 capitalize">{{ $item->category }}</td>
                            <td class="py-2">₱{{ number_format($item->unit_price, 2) }}</td>
                            <td class="py-2">
                                <span class="{{ $item->availability_status == 'available' ? 'text-green-600' : 'text-red-600' }}">
                                    {{ ucfirst($item->availability_status) }}
                                </span>
                            </td>
                            <td class="py-2 flex gap-3">
                                <a href="{{ route('equipment.show', $item) }}" class="text-blue-500">View</a>
                                <a href="{{ route('equipment.edit', $item) }}" class="text-yellow-600">Edit</a>
                                <form action="{{ route('equipment.destroy', $item) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this equipment?');">
                                    @csrf 
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-4 text-center text-gray-500">No equipment found. Add one to get started!</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-4">
                    {{ $equipment->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>