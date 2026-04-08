<x-app-layout>
    {{-- <h1 class="text-3xl font-semibold text-gray-800 dark:text-gray-100 mb-8">
        Dashboard
    </h1> --}}

    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-semibold text-gray-800 dark:text-gray-100">
            Dashboard
        </h1>
        <x-dropdown align="left" width="48">
            <x-slot name="trigger">
                <button
                    class="inline-flex items-center px-3 py-2 text-m font-semibold rounded-md 
                   text-gray-800 dark:text-white hover:text-gray-500 dark:hover:text-gray-300 
                   focus:outline-hidden transition">
                    <span>Quick Actions</span>

                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-5 h-5 ml-1">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </button>
            </x-slot>

            <x-slot name="content">
                <x-dropdown-link :href="route('quotation.create')" class="flex items-center gap-2 py-2">
                    {{-- <x-heroicon-o-document-add class="w-5 h-5" /> --}}
                    Sebut Harga Baharu
                </x-dropdown-link>

                <x-dropdown-link :href="route('invoice.create')" class="flex items-center gap-2 py-2">
                    {{-- <x-heroicon-o-receipt-refund class="w-5 h-5" /> --}}
                    Invois Baharu
                </x-dropdown-link>
            </x-slot>
        </x-dropdown>
    </div>
    <br>

    {{-- ✅ Overview Section --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-blue-100 dark:bg-blue-900 p-5 rounded-xl shadow-sm text-center">
            <p class="text-sm text-blue-700 dark:text-blue-300 font-medium">Jumlah Sebut Harga</p>
            <h2 class="text-3xl font-bold text-blue-800 dark:text-blue-100 mt-2">{{ $quotationCount }}</h2>
        </div>

        <div class="bg-green-100 dark:bg-green-900 p-5 rounded-xl shadow-sm text-center">
            <p class="text-sm text-green-700 dark:text-green-300 font-medium">Jumlah Invois</p>
            <h2 class="text-3xl font-bold text-green-800 dark:text-green-100 mt-2">{{ $invoiceCount }}</h2>
        </div>

        <div class="bg-yellow-100 dark:bg-yellow-900 p-5 rounded-xl shadow-sm text-center">
            <p class="text-sm text-yellow-700 dark:text-yellow-300 font-medium">Jumlah Agensi</p>
            <h2 class="text-3xl font-bold text-yellow-800 dark:text-yellow-100 mt-2">{{ $agencyCount }}</h2>
        </div>
    </div>

    {{-- ✅ Recent Records Section --}}
    <div class="mt-10">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200 mb-4">Rekod Terkini</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- 📋 Latest Quotations --}}
            <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow-sm">
                <h3
                    class="font-semibold text-gray-800 dark:text-gray-100 mb-3 border-b border-gray-200 dark:border-gray-700 pb-2">
                    Sebut Harga Terkini
                </h3>
                <ul class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse ($recentQuotations as $quotation)
                        <li class="py-2 flex justify-between items-center">
                            <span class="text-gray-700 dark:text-gray-300">{{ $quotation->quote_title }}</span>
                            <span class="text-sm text-gray-500 dark:text-gray-400">{{ $quotation->quote_date_formatted }}</span>
                        </li>
                    @empty
                        <li class="py-2 text-gray-500 dark:text-gray-400 italic">Tiada rekod sebut harga.</li>
                    @endforelse
                </ul>
            </div>

            {{-- 💰 Latest Invoices --}}
            <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow-sm">
                <h3
                    class="font-semibold text-gray-800 dark:text-gray-100 mb-3 border-b border-gray-200 dark:border-gray-700 pb-2">
                    Invois Terkini
                </h3>
                <ul class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse ($recentInvoices as $invoice)
                        <li class="py-2 flex justify-between items-center">
                            <span class="text-gray-700 dark:text-gray-300">{{ $invoice->invoice_title }}</span>
                            <span class="text-sm text-gray-500 dark:text-gray-400">{{ $invoice->invoice_date_formatted }}</span>
                        </li>
                    @empty
                        <li class="py-2 text-gray-500 dark:text-gray-400 italic">Tiada rekod invois.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    {{-- 🔒 Admin-Only Section --}}
    @if (Auth::user()->role === 'admin')
        <div class="mt-12">
            <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200 mb-4">Admin Panel</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-white dark:bg-gray-800 p-5 rounded-xl shadow-sm text-center">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Jumlah Pengguna</p>
                    <h2 class="text-3xl font-bold text-gray-900 dark:text-gray-100 mt-2">{{ $userCount }}</h2>
                </div>

                <div class="bg-white dark:bg-gray-800 p-5 rounded-xl shadow-sm text-center">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Jumlah Jenis Sebut Harga</p>
                    <h2 class="text-3xl font-bold text-gray-900 dark:text-gray-100 mt-2">{{ $typeCount }}</h2>
                </div>

                <div class="bg-white dark:bg-gray-800 p-5 rounded-xl shadow-sm text-center">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Aktiviti Terkini</p>
                    <p class="text-sm text-gray-400 mt-2 italic">Kemaskini terakhir: {{ now()->format('d M Y, h:i A') }}
                    </p>
                </div>
            </div>
        </div>
    @endif

    {{-- ⚡ (Optional Livewire Section) --}}
    {{-- 
    <div class="mt-12">
        @livewire('dashboard-realtime-stats')
    </div> 
    --}}
</x-app-layout>
