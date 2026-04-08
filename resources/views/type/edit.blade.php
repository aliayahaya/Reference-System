<x-app-layout>
    <h1 class="text-3xl font-semibold text-gray-100 leading-tight mb-8 text-center">
        Kemaskini Jenis Sebut Harga
    </h1>

    <div class="flex justify-center px-4">
        <div class="w-full max-w-2xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl shadow-lg p-6">
            
            {{-- Header --}}
            <div class="border-b border-gray-200 dark:border-gray-600 pb-3 mb-6 flex justify-between items-center">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">Borang Kemaskini Jenis Sebut Harga</h2>
                <a href="{{ route('type.index') }}" 
                   class="text-blue-600 hover:text-blue-800 font-medium transition duration-200">
                    ← Kembali
                </a>
            </div>

            <livewire:type.update-type :type="$type" />

            {{-- Form --}}
            {{-- <form method="POST" action="{{ route('type.update', $type->id) }}" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT') --}}

                {{-- Nama Jenis --}}
                {{-- <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Nama Jenis
                    </label>
                    <input type="text" id="name" name="name"
                        value="{{ old('name', $type->name) }}"
                        class="w-full p-2.5 border border-gray-300 rounded-lg bg-white text-black focus:ring-2 focus:ring-blue-400 focus:outline-hidden"
                        placeholder="Contoh: Sistem" required>
                </div> --}}

                {{-- Template --}}
                {{-- <div>
                    <label for="template_file_path" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Template
                    </label>

                    @if($type->template_file_path)
                        <div class="mb-3">
                            <p class="text-sm text-gray-600 mb-2">
                                Template semasa: 
                                <a href="{{ route('type.download', $type->id) }}" 
                                   class="text-blue-600 hover:text-blue-800 font-medium">
                                    {{ $type->template_original_name ?? basename($type->template_file_path) }}
                                </a>
                            </p>

                            <div class="flex items-center gap-2">
                                <input type="checkbox" id="remove_file" name="remove_file" value="1" 
                                       class="w-4 h-4 text-red-500 rounded-sm border-gray-300 focus:ring-red-400">
                                <label for="remove_file" class="text-sm text-gray-700 dark:text-gray-300">
                                    Padam fail sedia ada
                                </label>
                            </div>
                        </div>
                    @endif

                    <input type="file" id="template_file_path" name="template_file_path"
                        class="w-full p-2.5 border border-gray-300 rounded-lg bg-white text-gray-500 focus:ring-2 focus:ring-blue-400 focus:outline-hidden">
                    <p class="text-xs text-gray-500 mt-1">*Saiz fail maksimum 10MB</p>
                </div> --}}

                {{-- Submit Button --}}
                {{-- <div class="flex justify-end pt-4">
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-2.5 rounded-lg shadow-sm transition duration-200">
                        Kemaskini
                    </button>
                </div>
            </form> --}}
        </div>
    </div>
</x-app-layout>
