<div>
    <form wire:submit="save" class="space-y-4" yes>

        <div>
            <label class="block text-m font-medium text-black dark:text-white mb-1">Nama Jenis</label>
            <input type="text" wire:model="form.name" placeholder="Masukkan nama jenis sebut harga"
                class="dark:bg-white bg-gray-100 placeholder:text-gray-500 text-black w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-hidden">
            @error('form.name')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label class="block text-m font-medium text-black dark:text-white mb-1">Muat Naik Template (Excel)</label>
            <input type="file" wire:model="form.template_file_path" 
                 class="file:mr-4 file:rounded-full file:border-0 file:bg-violet-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-violet-900 hover:file:bg-violet-100 dark:file:bg-violet-600 dark:file:text-violet-100 dark:hover:file:bg-violet-500
                dark:bg-white bg-gray-100 placeholder:text-gray-500 text-gray-500 w-full p-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-hidden"> 
            <p class="text-xs text-gray-500 dark:text-gray-200 mt-1">*Saiz fail maksimum 10MB</p>
            @error('form.template_file_path')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>
        <div wire:loading wire:target="form.template_file_path" class="text-m font-bold dark:text-blue-200 text-blue-600 mt-2">
            Uploading template...Please wait.
        </div>


        <div class="pt-4">
            <button type="submit"
                class="w-full bg-blue-600 text-white font-semibold py-2 rounded-lg hover:bg-blue-700 transition-colors duration-200">
                Save
            </button>
        </div>
    </form>

</div>
