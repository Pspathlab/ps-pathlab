<x-filament-panels::page>
    <div class="overflow-x-auto w-full">
        <div class="min-w-[1100px]">
            <div class="fi-ta-ctn">
                <style>
                    .fi-ta-table,
                    .fi-ta-table th,
                    .fi-ta-table td,
                    .fi-ta-table .fi-ta-cell {
                        white-space: nowrap !important;
                        overflow: hidden !important;
                        text-overflow: ellipsis !important;
                    }

                    .fi-ta-table {
                        width: max-content !important;
                        min-width: 100% !important;
                    }
                </style>

                {{ $this->table }}
            </div>
        </div>
    </div>
</x-filament-panels::page>