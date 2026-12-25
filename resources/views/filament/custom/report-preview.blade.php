@php
    use Illuminate\Support\Facades\Storage;

    $filePath = $reportFile ?? $record->report_file ?? null;

    // Normalize file path
    if ($filePath && !str_starts_with($filePath, 'reports/')) {
        $filePath = 'reports/' . basename($filePath);
    }

    $exists = $filePath && Storage::disk('public')->exists($filePath);
    $url = $exists ? asset('storage/' . $filePath) : null;
@endphp

@if ($exists && $url)
    <div 
        x-data="{ scrolledToEnd: false }"
        class="space-y-3"
    >
        {{-- Scrollable PDF container --}}
        <div 
            id="pdfScrollContainer"
            class="border border-gray-200 dark:border-gray-700 rounded-lg h-[65vh] sm:h-[75vh] md:h-[82vh] overflow-y-auto"
            @scroll.passive="
                const el = $event.target;
                if (el.scrollTop + el.clientHeight >= el.scrollHeight - 10) {
                    scrolledToEnd = true;
                    // Reveal or enable the approval radio buttons
                    const field = document.querySelector('[data-field-name=approval_status]');
                    if (field) {
                        field.style.display = 'block';
                        field.querySelectorAll('input').forEach(i => i.disabled = false);
                    }
                }
            "
        >
            <iframe 
                src='{{ $url }}#toolbar=0&navpanes=0&scrollbar=1'
                class="w-full h-[65vh] sm:h-[75vh] md:h-[82vh] border-none select-none rounded-lg"
            ></iframe>
        </div>

        {{-- Instruction message --}}
        <div 
            x-show="!scrolledToEnd"
            class="text-center text-gray-600 dark:text-gray-300 text-xs sm:text-sm font-medium mt-2"
        >
            🔒 Please scroll to the bottom of the report to unlock approval options.
        </div>
    </div>
@else
    <div class="text-center text-red-600 dark:text-red-400 font-semibold p-4">
        No report PDF found for preview.
    </div>
@endif

