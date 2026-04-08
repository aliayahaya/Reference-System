{{-- <x-app-layout> --}}

    {{-- <livewire:reports.generate-export-pdf :invoices="$invoices" /> --}}


{{-- </x-app-layout> --}}

<x-app-layout>
    <div x-data="{ tab: 'invoice' }" class="space-y-6">

        <div class="flex border-b border-gray-200 dark:border-gray-700">
            <button class="px-5 py-2.5 -mb-px font-medium transition border-b-2 focus:outline-none"
                :class="tab === 'invoice' ? 'border-primary-600 text-primary-600' :
                    'border-transparent text-gray-500 dark:text-gray-300 hover:text-primary-600'"
                @click="tab = 'invoice'">
                Invoice PDF
            </button>

            <button class="px-5 py-2.5 -mb-px font-medium transition border-b-2 focus:outline-none"
                :class="tab === 'quotation' ? 'border-primary-600 text-primary-600' :
                    'border-transparent text-gray-500 dark:text-gray-300 hover:text-primary-600'"
                @click="tab = 'quotation'">
                Quotation PDF
            </button>
        </div>

        <template x-if="tab === 'invoice'">
            <div x-transition.opacity
                class="bg-white dark:bg-gray-900 shadow-sm rounded-xl p-6 border border-gray-200 dark:border-gray-700">
                <h2 class="text-xl font-semibold mb-4 text-gray-800 dark:text-gray-100">
                    Invoice PDF Generator
                </h2>
                @livewire('reports.generate-export-pdf')
            </div>
        </template>

        <template x-if="tab === 'quotation'">
            <div x-transition.opacity
                class="bg-white dark:bg-gray-900 shadow-sm rounded-xl p-6 border border-gray-200 dark:border-gray-700">
                <h2 class="text-xl font-semibold mb-4 text-gray-800 dark:text-gray-100">
                    Quotation PDF Generator
                </h2>
                @livewire('reports.generate-quotation-pdf')
            </div>
        </template>

    </div>
</x-app-layout>
