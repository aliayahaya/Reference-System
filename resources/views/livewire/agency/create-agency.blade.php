<div>
    <form wire:submit="save" class="space-y-4">

        <div>
            <label class="block text-m font-medium text-black dark:text-white mb-1">Nama Agensi</label>
            <input type="text" wire:model="form.agency_name" placeholder="Masukkan nama agensi"
                class="dark:bg-white bg-gray-100 placeholder:text-gray-500 text-black w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-hidden">
            @error('form.agency_name')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label class="block text-m font-medium text-black dark:text-white mb-1">No Telefon Agensi</label>
            <input type="number" wire:model="form.agency_phone" placeholder="Ex. 012-3456789"
                class="dark:bg-white bg-gray-100 placeholder:text-gray-500 text-black w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-hidden">
            @error('form.agency_phone')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>


        <div class="pt-4">
            <button type="submit"
                class="w-full bg-blue-600 text-white font-semibold py-2 rounded-lg hover:bg-blue-700 transition-colors duration-200">
                Save
            </button>
        </div>
    </form>

</div>
