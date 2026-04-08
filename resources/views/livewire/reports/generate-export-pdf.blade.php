<div class="space-y-6 bg-white dark:bg-gray-900 p-6 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
    <form wire:submit="generatePdf" class="space-y-4">
        
        <div class="grid grid-cols-2 gap-4">
            <div class="space-y-1">
                <label class="block text-sm font-medium text-black dark:text-white">
                    From Date
                </label>
                <input type="date" wire:model="from_date"
                    class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 bg-gray-100 dark:bg-gray-800 text-black dark:text-white focus:ring-2 focus:ring-primary-500 focus:outline-none">
                @error('from_date')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-y-1">
                <label class="block text-sm font-medium text-black dark:text-white">
                    To Date
                </label>
                <input type="date" wire:model="to_date"
                    class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 bg-gray-100 dark:bg-gray-800 text-black dark:text-white focus:ring-2 focus:ring-primary-500 focus:outline-none">
                @error('to_date')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <button type="submit" wire:loading.attr="disabled" wire:target="generatePdf"
            class="px-6 py-2 bg-primary-600 text-white rounded-md font-medium disabled:opacity-50 hover:bg-primary-700 transition">
            <span wire:loading.remove wire:target="generatePdf">
                Generate PDF
            </span>

            <span wire:loading wire:target="generatePdf" class="flex items-center gap-2">
                <svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10" stroke-width="4" class="opacity-25" />
                    <path stroke-width="4" d="M4 12a8 8 0 018-8" class="opacity-75" />
                </svg>
                Generating...Please Wait.
            </span>
        </button>
    </form>
</div>
