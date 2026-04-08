<x-app-layout>
    <h1 class="text-3xl font-semibold text-gray-100 leading-tight mb-8 text-center">
        Tambah Jenis Sebut Harga
    </h1>

    <div class="flex justify-center px-4">
        <div class="w-full max-w-2xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl shadow-lg p-6">

            {{-- Header --}}
            <div class="border-b border-gray-200 dark:border-gray-600 pb-3 mb-6 flex justify-between items-center">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">Borang Tambah Jenis Sebut Harga</h2>
                <a href="{{ route('type.index') }}"
                   class="text-blue-600 hover:text-blue-800 font-medium transition duration-200">
                    ← Kembali
                </a>
            </div>

            <livewire:type.create-type />

            {{-- Form --}}
            {{-- <form method="POST" action="{{ route('type.store') }}" enctype="multipart/form-data" class="space-y-5">
                @csrf --}}

                {{-- Nama Jenis --}}
                {{-- <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Nama Jenis
                    </label>
                    <input type="text" id="name" name="name"
                        class="text-black w-full p-2.5 border border-gray-300 rounded-lg bg-gray-50 focus:ring-2 focus:ring-blue-400 focus:outline-hidden"
                        placeholder="Contoh: Sistem" required>
                </div> --}}

                {{-- Upload Template --}}
                {{-- <div>
                    <label for="template_file_path" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Muat Naik Template (Excel)
                    </label>
                    <input type="file" id="template_file_path" name="template_file_path"
                        class="text-gray-500 w-full p-2.5 border border-gray-300 rounded-lg bg-gray-50 focus:ring-2 focus:ring-blue-400 focus:outline-hidden">
                    <p class="text-xs text-gray-500 mt-1">*Saiz fail maksimum 10MB</p>
                </div> --}}

                {{-- Submit --}}
                {{-- <div class="flex justify-end pt-4">
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-2.5 rounded-lg shadow-sm transition duration-200">
                        Hantar
                    </button>
                </div>
            </form> --}}
        </div>
    </div>
</x-app-layout>
