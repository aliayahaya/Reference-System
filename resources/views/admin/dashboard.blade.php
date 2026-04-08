<x-app-layout>
    <h1 class="text-3xl font-semibold text-gray-800 dark:text-gray-100 mb-8">
        Dashboard
    </h1>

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
        <h2 class="text-xl font-bold text-gray-800 dark:text-gray-200 mb-4">Rekod Terkini</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            {{-- 📋 Latest Quotations --}}
            <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow-sm">
                <h2 class="font-semibold text-gray-800 dark:text-gray-100 mb-3 border-b border-gray-200 dark:border-gray-700 pb-2">
                    Sebut Harga Terkini
                </h2>
                <ul class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse ($recentQuotations as $quotation)
                        <li class="py-2 flex justify-between items-center">
                            <span class="text-gray-700 dark:text-gray-300">{{ $quotation->quote_title }}</span>
                            <span class="text-sm text-gray-500 dark:text-gray-400">{{ $quotation->quote_date }}</span>
                        </li>
                    @empty
                        <li class="py-2 text-gray-500 dark:text-gray-400 italic">Tiada rekod sebut harga.</li>
                    @endforelse
                </ul>
            </div>

            {{-- 💰 Latest Invoices --}}
            <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow-sm">
                <h2 class="font-semibold text-gray-800 dark:text-gray-100 mb-3 border-b border-gray-200 dark:border-gray-700 pb-2">
                    Invois Terkini
                </h2>
                <ul class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse ($recentInvoices as $invoice)
                        <li class="py-2 flex justify-between items-center">
                            <span class="text-gray-700 dark:text-gray-300">{{ $invoice->invoice_title }}</span>
                            <span class="text-sm text-gray-500 dark:text-gray-400">{{ $invoice->invoice_date }}</span>
                        </li>
                    @empty
                        <li class="py-2 text-gray-500 dark:text-gray-400 italic">Tiada rekod invois.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    {{-- 🔒 Admin-Only Section --}}
    @if(Auth::user()->role === 'admin')
        <div class="mt-12">
            <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200 mb-4">Admin Panel</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-gray-100 dark:bg-gray-800 p-5 rounded-xl shadow-sm text-center">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Jumlah Pengguna</p>
                    <h2 class="text-3xl font-bold text-gray-900 dark:text-gray-100 mt-2">{{ $userCount }}</h2>
                </div>

                <div class="bg-gray-100 dark:bg-gray-800 p-5 rounded-xl shadow-sm text-center">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Jumlah Jenis Sebut Harga</p>
                    <h2 class="text-3xl font-bold text-gray-900 dark:text-gray-100 mt-2">{{ $typeCount }}</h2>
                </div>

                <div class="bg-gray-100 dark:bg-gray-800 p-5 rounded-xl shadow-sm text-center">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Aktiviti Terkini</p>
                    <p class="text-sm text-gray-400 mt-2 italic">Kemaskini terakhir: {{ now()->format('d M Y, h:i A') }}</p>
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
