<nav x-data="{ open: false }"
    class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 
            fixed top-0 left-0 w-full z-40 shadow-sm">

    <div class="px-6 flex justify-between h-16 items-center">

        {{-- Logo & Title --}}
        <a href="{{ route('dashboard') }}" class="flex items-center space-x-2">
            <x-application-logo class="block h-8 w-auto fill-current text-blue-600 dark:text-blue-400" />
            <span class="text-2xl font-semibold text-gray-800 dark:text-gray-200">
                Reference System
            </span>
        </a>

        {{-- Right Section --}}
        <div class="flex items-center gap-3 sm:gap-4">

            <x-filament::dropdown>
                <x-slot name="trigger">
                    <x-filament::button>
                        <x-heroicon-o-light-bulb class="w-5 h-5" />
                    </x-filament::button>
                </x-slot>

                <x-filament::dropdown.list>
                    <x-filament-panels::theme-switcher />
                </x-filament::dropdown.list>
            </x-filament::dropdown>
 

            @livewire('database-notifications')

            <x-dropdown align="right" width="48">
                <x-slot name="trigger">
                    <button
                        class="inline-flex items-center px-3 py-2 text-sm font-medium rounded-md 
                                   text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white 
                                   focus:outline-hidden transition">
                        <span>{{ Auth::user()->name }}</span>
                        <svg class="ml-2 h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M5.23 7.21a.75.75 0 011.06.02L10 11.128l3.71-3.9a.75.75 0 111.08 1.04l-4.25 4.47a.75.75 0 01-1.08 0l-4.25-4.47a.75.75 0 01.02-1.06z"
                                clip-rule="evenodd" />
                        </svg>
                    </button>
                </x-slot>

                <x-slot name="content">
                    <x-dropdown-link :href="route('profile.edit')" class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="w-5 h-5 shrink-0">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>
                        Kemaskini Profil</x-dropdown-link>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-dropdown-link :href="route('logout')" class="flex items-center gap-2"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="w-5 h-5 shrink-0">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                            </svg>

                            Log Keluar
                        </x-dropdown-link>
                    </form>
                </x-slot>
            </x-dropdown>
        </div>


    </div>
</nav>

