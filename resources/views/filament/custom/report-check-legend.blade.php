<div class="w-full flex justify-start sm:justify-end py-2 px-1 sm:px-4">
    <div class="flex flex-wrap items-center justify-start sm:justify-end gap-2 sm:gap-3 text-xs sm:text-sm font-semibold bg-white/90 dark:bg-gray-800/90 backdrop-blur-md rounded-xl p-2 sm:px-4 sm:py-2.5 shadow-sm border border-gray-200 dark:border-gray-700">
        <div class="flex items-center gap-1.5">
            <span class="w-3.5 h-3.5 sm:w-4 sm:h-4 rounded border border-gray-300 inline-block shrink-0" style="background-color: #00cc66;"></span>
            <span>Approved</span>
        </div>

        <div class="flex items-center gap-1.5">
            <span class="w-3.5 h-3.5 sm:w-4 sm:h-4 rounded border border-gray-300 inline-block shrink-0" style="background-color: #A569BD;"></span>
            <span>Printed</span>
        </div>

        <div class="flex items-center gap-1.5">
            <span class="w-3.5 h-3.5 sm:w-4 sm:h-4 rounded border border-gray-300 inline-block shrink-0" style="background-color: #ffff00;"></span>
            <span>Hold</span>
        </div>
    </div>
</div>
<script>
    document.addEventListener('open-new-tab', event => {
        const url = event.detail.url;
        if (url) {
            window.open(url, '_blank');
        }
    });
</script>


