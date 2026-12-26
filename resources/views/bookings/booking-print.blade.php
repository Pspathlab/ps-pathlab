<div x-data="{ open: @entangle('showPrintModal') }">
    <template x-if="open">
        <div class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
            <div class="bg-white p-6 rounded shadow-lg w-96">
                <h2 class="text-lg font-bold">Booking #{{ $bookingForModal->id }} Created</h2>
                <p class="mt-2">Booking saved successfully.</p>
                <div class="mt-4 flex justify-end gap-2">
                    <a href="{{ route('bookings.print', $bookingForModal->id) }}" target="_blank" class="btn btn-primary">🖨 Print Bill</a>
                    <button @click="open = false" class="btn btn-secondary">Close</button>
                </div>
            </div>
        </div>
    </template>
</div>
