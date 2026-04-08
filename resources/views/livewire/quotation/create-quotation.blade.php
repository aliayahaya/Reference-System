<div>
    <form wire:submit="save" class="space-y-4">

        {{-- <div>
            <label class="block text-m font-medium text-black mb-1">Quote No</label>
            <input type="text" wire:model="form.quote_no"
                class="text-black w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-hidden">
            @error('form.quote_no')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div> --}}

        <div>
            <label class="block text-m font-medium text-black dark:text-white mb-1">Tajuk</label>
            <input type="text" wire:model="form.quote_title" placeholder="Masukkan tajuk sebut harga"
                class="dark:bg-white bg-gray-100 text-black w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-hidden placeholder:text-gray-500">
            @error('form.quote_title')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label class="block text-m font-medium text-dark dark:text-white mb-1">Jenis Sebut Harga</label>
            <select wire:model="form.quote_type" 
                class="dark:bg-white bg-gray-100 text-black w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-hidden bg-white placeholder:text-gray-500">
                <option value="">-- Pilih Jenis --</option>
                @foreach ($types as $types)
                    <option value="{{ $types->name }}">{{ $types->name }}</option>
                @endforeach
            </select>
            @error('form.quote_type')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label class="block text-m font-medium text-dark dark:text-white mb-1">Agensi</label>
            <select wire:model="form.quote_agencies"
                class="dark:bg-white bg-gray-100 text-black w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-hidden bg-white">
                <option value="">-- Pilih Agensi --</option>
                @foreach ($agencies as $agency)
                    <option value="{{ $agency->agency_name }}">{{ $agency->agency_name }}</option>
                @endforeach
            </select>
            @error('form.quote_agencies')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label class="block text-m font-medium text-dark dark:text-white mb-1">PIC</label>
            <input type="text" wire:model="form.quote_pic" placeholder="Nama pegawai bertanggungjawab"
                class="dark:bg-white bg-gray-100 text-black w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-hidden placeholder:text-gray-500">
            @error('form.quote_pic')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label class="block text-m font-medium text-dark dark:text-white mb-1">Status</label>
            <select wire:model="form.quote_status"
                class="dark:bg-white bg-gray-100 text-black w-full p-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-hidden placeholder:text-gray-500" required>
                <option value="">-- Pilih Status --</option>
                <option value="Baharu">Baharu</option>
                <option value="Telah dihantar">Telah dihantar</option>
            </select>
            @error('form.quote_status')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div> 
            <label class="block text-m font-medium text-gray-700 dark:text-white mb-1">Tarikh</label>
            <input type="date" wire:model="form.quote_date"
                class="dark:bg-white bg-gray-100 text-black w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-hidden ">
            @error('form.quote_date')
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
