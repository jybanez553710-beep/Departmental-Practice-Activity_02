<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Equipment Reports') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form method="GET" action="{{ route('reports.index') }}" class="mb-6 flex flex-wrap gap-4 items-end">
                    <div>
                        <label class="block text-sm text-gray-700">Category</label>
                        <select name="category" class="border-gray-300 rounded mt-1">
                            <option value="">All Categories</option>
                            <option value="paddles" {{ request('category') == 'paddles' ? 'selected' : '' }}>Paddles</option>
                            <option value="balls" {{ request('category') == 'balls' ? 'selected' : '' }}>Balls</option>
                            <option value="nets" {{ request('category') == 'nets' ? 'selected' : '' }}>Nets</option>
                            <option value="accessories" {{ request('category') == 'accessories' ? 'selected' : '' }}>Accessories</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm text-gray-700">Availability Status</label>
                        <select name="availability_status" class="border-gray-300 rounded mt-1">
                            <option value="">All Statuses</option>
                            <option value="available" {{ request('availability_status') == 'available' ? 'selected' : '' }}>Available</option>
                            <option value="unavailable" {{ request('availability_status') == 'unavailable' ? 'selected' : '' }}>Unavailable</option>
                        </select>
                    </div>
                    
                    <button type="submit" style="background-color: #3b82f6; color: white; padding: 8px 16px; border-radius: 5px; font-weight: bold; border: none; cursor: pointer;">
                        Filter
                    </button>
                    
                    <a href="{{ route('reports.pdf', request()->query()) }}" style="background-color: #ef4444; color: white; padding: 8px 16px; border-radius: 5px; font-weight: bold; text-decoration: none;">
                        Export PDF
                    </a>
                    <a href="{{ route('reports.excel', request()->query()) }}" style="background-color: #22c55e; color: white; padding: 8px 16px; border-radius: 5px; font-weight: bold; text-decoration: none;">
                        Export Excel
                    </a>
                </form>

                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b">
                            <th class="py-2">Equipment Name</th>
                            <th class="py-2">Category</th>
                            <th class="py-2">Price</th>
                            <th class="py-2">Availability</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($equipment as $item)
                        <tr class="border-b">
                            <td class="py-2">{{ $item->equipment_name }}</td>
                            <td class="py-2 capitalize">{{ $item->category }}</td>
                            <td class="py-2">₱{{ number_format($item->unit_price, 2) }}</td>
                            <td class="py-2">{{ ucfirst($item->availability_status) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-4 text-center text-gray-500">No records found matching your filters.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>