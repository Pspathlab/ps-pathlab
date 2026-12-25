<x-filament::page>
    <div class="space-y-6">
        {{-- Title --}}
        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold">
                Appointment Status
            </h2>
            <x-filament::badge color="{{ $appointment->appointment_status === 'confirmed' ? 'success' : ($appointment->appointment_status === 'pending' ? 'warning' : 'danger') }}">
                {{ ucfirst($appointment->appointment_status) }}
            </x-filament::badge>
        </div>

        {{-- Patient Info --}}
        <x-filament::card>
            <h3 class="text-lg font-semibold mb-3">Patient Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                <div><strong>UHID:</strong> {{ $appointment->patient->uhid ?? '-' }}</div>
                <div><strong>Title:</strong> {{ $appointment->patient?->title }}</div>
                <div><strong>Full Name:</strong> {{ $appointment->patient?->first_name }} {{ $appointment->patient?->middle_name }} {{ $appointment->patient?->last_name }} </div>
                <div><strong>Gender:</strong> {{ ucfirst($appointment->patient?->gender ?? '-') }}</div>
                <div><strong>DOB:</strong> {{ $appointment->patient?->dob ?? '-' }}</div>
                <div><strong>Age:</strong> {{ $appointment->patient?->age }}</div>
                <div><strong>Country:</strong> {{ $appointment->patient?->country }}</div>
                <div><strong>State:</strong> {{ $appointment->patient?->state }}</div>
                <div><strong>City:</strong> {{ $appointment->patient?->city }}</div>
                <div><strong>Pin Code:</strong> {{ $appointment->patient?->pin_code }}</div>
                   
                
                <div><strong>Mobile:</strong> {{ $appointment->patient?->mobile }}</div>

                 <div><strong>Alternate Mobile:</strong> {{ $appointment->patient?->alternate_mobile }}</div>
                <div><strong>Email:</strong> {{ $appointment->patient?->email ?? '-' }}</div>
                <div class="md:col-span-2">
                    <strong>Address:</strong> {{ $appointment->patient?->full_address ?? '-' }}
                </div>
            </div>
        </x-filament::card>

        {{-- Appointment Info --}}
        <x-filament::card>
            <h3 class="text-lg font-semibold mb-3">Appointment Details</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                <div><strong>Type:</strong> {{ ucfirst($appointment->appointment_type) }}</div>
                <div><strong>Lab:</strong> {{ $appointment->lab?->name ?? '-' }}</div>
               <!--  <div><strong>Location:</strong> {{ $appointment->lab?->location }}</div>              --> 
                <div><strong>Payment Method:</strong> {{ ucfirst($appointment->payment_method ?? '-') }}</div>
                <div>
                    <strong>Payment Status:</strong>
                    <x-filament::badge color="{{ $appointment->payment_status === 'paid' ? 'success' : ($appointment->payment_status === 'pending' ? 'warning' : 'danger') }}">
                        {{ ucfirst($appointment->payment_status) }}
                    </x-filament::badge>
                </div>
                <div><strong>Total Price:</strong> ₹{{ number_format($appointment->total_price) }}</div>
               <!--  <div class="md:col-span-2">
                    <strong>Special Instructions:</strong> {{ $appointment->special_instructions ?? '-' }}
                </div> -->
            </div>
        </x-filament::card>

        {{-- Services --}}
        <x-filament::card>
            <h3 class="text-lg font-semibold mb-3">Services</h3>
            <table class="w-full text-sm border border-gray-200 rounded-lg">
                <thead class="bg-gray-50 text-left">
                    <tr>
                        <th class="p-2">Type</th>
                        <th class="p-2">Name</th>
                        <th class="p-2">Preferred Date</th>
                        <th class="p-2">Preferred Time</th>
                        <th class="p-2">Visit Type</th>
                        <th class="p-2">Price</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($appointment->items as $item)
                        <tr class="border-t">
                            <td class="p-2">{{ ucfirst($item->item_type) }}</td>
                            <td class="p-2">{{ $item->test?->test_name ?? $item->package?->package_name }}</td>
                          <td class="p-2">
    {{ $item->preferred_date ? \Carbon\Carbon::parse($item->preferred_date)->format('d M Y') : '-' }}
</td>
<td class="p-2">
    {{ $item->preferred_time ? \Carbon\Carbon::parse($item->preferred_time)->format('h:i A') : '-' }}
</td>


                            <td class="p-2">{{ $item->visit_type ?? '-' }}</td>
                            <td class="p-2">₹{{ number_format($item->price) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </x-filament::card>
    </div>
</x-filament::page>
