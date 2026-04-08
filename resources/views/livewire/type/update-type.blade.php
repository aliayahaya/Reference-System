<div>
    <form wire:submit="save" class="space-y-4">

        <div>
            <label class="block text-m font-medium text-black dark:text-white mb-1">Type Name</label>
            <input type="text" wire:model="form.name" placeholder="Masukkan nama jenis sebut harga"
                class="dark:bg-white bg-gray-100 placeholder:text-gray-500 text-black w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-hidden">
            @error('form.name')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label class="block text-m font-medium text-black dark:text-white mb-1">Upload Template (Excel)</label>
            <input type="file" wire:model="form.template_file_path" 
                class="dark:bg-white bg-gray-100 placeholder:text-gray-500 text-gray-500 w-full p-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-hidden">
            <p class="text-xs text-gray-500 dark:text-gray-200 mt-1">
                *Saiz fail maksimum 10MB (biarkan kosong jika tidak mahu tukar template)
            </p>
            @error('form.template_file_path')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        @if ($form->type && $form->type->template_file_path)
            <div class="mt-3">
                <p class="dark:text-gray-200 text-sm">
                    Template semasa:
                    <a href="{{ route('type.download', $form->type->id) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                        {{ $form->type->template_original_name ?? basename($form->type->template_file_path) }}
                    </a>
                </p>

                <label class="inline-flex items-center mt-2">
                    <input type="checkbox" wire:model="form.remove_file"
                        class="w-4 h-4 text-red-500 rounded-sm border-gray-300 focus:ring-red-400">
                    <span class="ml-2 text-sm text-gray-700 dark:text-gray-200">Padam fail sedia ada</span>
                </label>
            </div>
        @endif

        <div wire:loading wire:target="form.template_file_path" class="text-sm text-blue-500 mt-2">
            Uploading template...
        </div>


        <div class="pt-4">
            <button type="submit"
                class="w-full bg-blue-600 text-white font-semibold py-2 rounded-lg hover:bg-blue-700 transition-colors duration-200">
                Save
            </button>
        </div>
    </form>

</div>
