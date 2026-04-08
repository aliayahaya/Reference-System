
{{-- ✅ Sidebar --}}
<aside 
    {{-- x-data="{ miniSidebar: true }"
    x-cloak --}}
    id="sidebar"
    :class="{
        'w-64': !miniSidebar,
        'w-20': miniSidebar
    }"
    class="fixed top-16 left-0 h-[calc(100%-4rem)] bg-white dark:bg-gray-800 border-r border-gray-300 dark:border-gray-700 shadow-lg 
        flex flex-col transition-all duration-300 ease-in-out z-40 overflow-y-auto">

    {{-- 🧭 Sidebar Header --}}
    <div class="p-4 border-b border-gray-300 dark:border-gray-700 flex justify-between items-center">
        <h2 x-show="!miniSidebar" class="text-white font-bold text-lg">Menu</h2>

        {{-- Collapse/Expand button --}}
        <button @click="miniSidebar = !miniSidebar" 
            class="text-gray-400 hover:text-gray-700 focus:outline-hidden">
            <svg x-show="!miniSidebar" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" class="w-5 h-5">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            <svg x-show="miniSidebar" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" class="w-5 h-5">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </button>
    </div>

    {{-- 🧾 Sidebar Menu --}}
    <div class="flex-1 overflow-y-auto">
        <nav class="mt-4 space-y-1">
            {{-- Dashboard --}}
            <a href="{{ route('dashboard') }}"
                class="flex items-center px-4 py-2 text-black dark:text-white font-semibold hover:bg-gray-300 dark:hover:bg-gray-900 rounded-md transition
            {{ request()->routeIs('dashboard') ? 'bg-gray-300 dark:bg-gray-700' : '' }}">
                <div class="flex items-center gap-2 p-2" x-tooltip="Dashboard">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 12l2-2m0 0l7-7 7 7m-9 2v8m0-8h8m4 0l2 2m-2-2v8a2 2 0 01-2 2H5a2 2 0 01-2-2v-8z" />
                    </svg>

                    <span x-show="!miniSidebar" x-transition>Dashboard</span>
                </div>
            </a>

            {{-- Quotation --}}
            <a href="{{ route('quotation.index') }}"
                class="flex items-center px-4 py-2 text-black dark:text-white font-semibold hover:bg-gray-300 dark:hover:bg-gray-900 rounded-md transition
            {{ request()->routeIs('quotation.*') ? 'bg-gray-300 dark:bg-gray-700' : '' }}">
                <div class="flex items-center gap-2 p-2" x-tooltip="Quotation">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h10a2 2 0 012 2v14a2 2 0 01-2 2z" />
                    </svg>

                    <span x-show="!miniSidebar" x-transition>Quotation</span>
                </div>
            </a>

            {{-- Invoice --}}
            <a href="{{ route('invoice.index') }}"
                class="flex items-center px-4 py-2 text-black dark:text-white font-semibold hover:bg-gray-300 dark:hover:bg-gray-900 rounded-md transition
            {{ request()->routeIs('invoice.*') ? 'bg-gray-300 dark:bg-gray-700' : '' }}">
                <div class="flex items-center gap-2 p-2" x-tooltip="Invoice">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M7 8h10M7 12h4m1 8H6a2 2 0 01-2-2V6a2 2 0 012-2h12a2 2 0 012 2v12a2 2 0 01-2 2z" />
                    </svg>

                    <span x-show="!miniSidebar" x-transition>Invoice</span>
                </div>
            </a>

            {{-- Export --}}
            <a href="{{ route('export.index') }}"
                class="flex items-center px-4 py-2 text-black dark:text-white font-semibold hover:bg-gray-300 dark:hover:bg-gray-900 rounded-md transition
            {{ request()->routeIs('export.*') ? 'bg-gray-300 dark:bg-gray-700' : '' }}">
                <div class="flex items-center gap-2 p-2" x-tooltip="Export">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor" class="w-5 h-5 shrink-0">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m9 13.5 3 3m0 0 3-3m-3 3v-6m1.06-4.19-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.379a1.5 1.5 0 0 1-1.06-.44Z" />
                    </svg>

                    <span x-show="!miniSidebar" x-transition>Export</span>
                </div>
            </a>
            <a href="{{ route('report.index') }}"
                class="flex items-center px-4 py-2 text-black dark:text-white font-semibold hover:bg-gray-300 dark:hover:bg-gray-900 rounded-md transition
                {{ request()->routeIs('report.*') ? 'bg-gray-300 dark:bg-gray-700' : '' }}">
                <div class="flex items-center gap-2 p-2" x-tooltip="Generate Report">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5 shrink-0">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z" />
                    </svg>

                    <span x-show="!miniSidebar" x-transition>Generate Report</span>
                </div>
            </a>

        </nav>
    </div>

    {{-- 🛠 Admin Section (stick to bottom) --}}
    @if (Auth::user()->role === 'admin')
        <div class="border-t border-gray-300 dark:border-gray-700 p-4 mt-auto">
            <h3 x-show="!miniSidebar" class="text-white font-bold text-sm uppercase tracking-wide mb-2">
                Admin Panel
            </h3>

            <nav class="space-y-1">
                <a href="{{ route('type.index') }}"
                    class="flex items-center px-4 py-2 text-black dark:text-white font-semibold hover:bg-gray-300 dark:hover:bg-gray-900 rounded-md transition
                {{ request()->routeIs('type.*') ? 'bg-gray-300 dark:bg-gray-700' : '' }}">
                    <div class="flex items-right gap-2" x-tooltip="Jenis">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor"
                            stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                        </svg>

                        <span x-show="!miniSidebar" x-transition>Jenis</span>
                    </div>
                </a>

                <a href="{{ route('agency.index') }}"
                    class="flex items-center px-4 py-2 text-black dark:text-white font-semibold hover:bg-gray-300 dark:hover:bg-gray-900 rounded-md transition
                {{ request()->routeIs('agency.*') ? 'bg-gray-300 dark:bg-gray-700' : '' }}">
                    <div class="flex items-right gap-2" x-tooltip="Agensi">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" class="w-5 h-5 shrink-0">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Z" />
                        </svg>

                        <span x-show="!miniSidebar" x-transition>Agensi</span>
                    </div>
                </a>

                <a href="{{ route('user.index') }}"
                    class="flex items-center px-4 py-2 text-black dark:text-white font-semibold hover:bg-gray-300 dark:hover:bg-gray-900 rounded-md transition
                {{ request()->routeIs('user.*') ? 'bg-gray-300 dark:bg-gray-700' : '' }}">
                    <div class="flex items-right gap-2" x-tooltip="Pengguna">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" class="w-5 h-5 shrink-0">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                        </svg>

                        <span x-show="!miniSidebar" x-transition>Pengguna</span>
                    </div>
                </a>
            </nav>
        </div>
    @endif

</aside>