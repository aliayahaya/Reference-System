<x-app-layout>
    <!-- Page Title -->
    <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100 leading-tight mb-6">
        Edit Agensi
    </h1>

    <!-- Card -->
    <div class="flex justify-center px-4">
        <div class="w-full max-w-2xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl shadow-lg p-6">
            <!-- Card Header -->
            <div class="border-b border-gray-200 dark:border-gray-600 pb-3 mb-6 flex justify-between items-center">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">
                    Borang Edit Agensi
                </h2>
                <a href="{{ route('agency.index') }}" 
                    class="text-sm font-medium text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300">
                    ← Kembali
                </a>
            </div>

            <livewire:agency.update-agency :agency="$agency" />

            <!-- Form -->
            {{-- <form method="POST" action="{{ route('agency.store') }}" enctype="multipart/form-data" 
                    class="space-y-5">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6"> --}}
                    <!-- Nama Agensi -->
                    {{-- <div>
                        <label for="agency_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Agensi</label>
                        <input type="text" id="agency_name" name="agency_name" value="{{ old('agency_name', $agency->agency_name) }}" 
                            class="text-black w-full p-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-hidden" 
                            placeholder="Masukkan nama agensi" required />
                    </div> --}}

                    <!-- No Telefon -->
                    {{-- <div>
                        <label for="agency_phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Telefon Agensi</label>
                        <input type="text" id="agency_phone" name="agency_phone" value="{{ old('agency_phone', $agency->agency_phone) }}"
                            class="text-black w-full p-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-hidden" 
                            placeholder="Masukkan nombor telefon agensi" required />
                    </div>
                </div> --}}

                <!-- Submit Button -->
                {{-- <div class="flex justify-end">
                    <button type="submit"
                            class="inline-flex items-center px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-md focus:ring-2 focus:ring-blue-500 focus:outline-hidden transition">
                        Hantar
                    </button> --}}
                {{-- </div>
            </form> --}}
        </div>
    </div>
</x-app-layout>
