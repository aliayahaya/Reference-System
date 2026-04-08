@php
    use Illuminate\Support\Facades\Auth;
    use Filament\Notifications\Notification;
@endphp

<!DOCTYPE html>
 <html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Reference System') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Logo.png') }}">
    {{-- <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script> --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    @filamentStyles

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
    <script>
        const loadDarkMode = () => {
            window.theme = localStorage.getItem('theme') ?? 'system'

            if (
                window.theme === 'dark' ||
                (window.theme === 'system' &&
                    window.matchMedia('(prefers-color-scheme: dark)')
                    .matches)
            ) {
                document.documentElement.classList.add('dark')
            }

        }

        loadDarkMode()

        document.addEventListener('livewire:navigated', loadDarkMode)
    </script>

</head>

<body class="font-sans antialiased bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200" x-data="{
    miniSidebar: false,
    checkScreen() {
        if (window.innerWidth < 1024) {
            this.miniSidebar = true;
        } else {
            this.miniSidebar = false;
        }
    }
}"
    x-init="checkScreen()" x-on:resize.window="checkScreen()">

    {{-- ✅ Top Navigation --}}
    @include('layouts.navigation')

    <div>
        @livewire('notifications')
    </div>

    <div class="flex flex-1">
        @include('layouts.sidebar')

        {{-- ✅ Main Page Content --}}
        <main class="flex-1 p-6 mt-16 transition-all duration-300"
            :class="{
                'ml-64': !miniSidebar,
                'ml-20': miniSidebar
            }">
            {{ $slot }}
        </main>
    </div>

    <button class="fixed bottom-6 right-6 bg-primary-600 text-white p-3 rounded-full shadow-lg z-50"
        x-data="{ show: false }" x-show="show" @scroll.window="show = (window.scrollY > 300)"
        @click="window.scrollTo({ top: 0, behavior: 'smooth' })" x-transition>↑
    </button>


    @livewireScripts
    @filamentScripts
</body>
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.directive('tooltip', (el, {
            expression
        }) => {
            let tooltip;

            el.addEventListener('mouseenter', () => {
                tooltip = document.createElement('div');
                tooltip.textContent = expression;
                tooltip.className =
                    'absolute z-50 px-2 py-1 text-sm text-white bg-gray-900 rounded shadow-lg';

                const rect = el.getBoundingClientRect();
                tooltip.style.top = rect.top + 'px';
                tooltip.style.left = rect.right + 10 + 'px';

                document.body.appendChild(tooltip);
            });

            el.addEventListener('mouseleave', () => {
                if (tooltip) tooltip.remove();
            });
        });
    });
</script>


</html>
