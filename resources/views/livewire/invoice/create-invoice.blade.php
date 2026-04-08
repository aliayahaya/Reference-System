<div>
    <div>
    <form wire:submit="save" class="space-y-4">

        <div>
            <label class="block text-m font-medium text-black dark:text-white mb-1">No Invois</label>
            <input type="text" wire:model="form.invoice_no" placeholder="EX: INV-0001"
                class="dark:bg-white bg-gray-100 placeholder:text-gray-500 text-black w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-hidden placeholder:text-gray-500">
            @error('form.invoice_no')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label class="block text-m font-medium text-black dark:text-white mb-1">Tajuk Invois</label>
            <input type="text" wire:model="form.invoice_title" placeholder="Masukkan tajuk invois"
                class="dark:bg-white bg-gray-100 placeholder:text-gray-500 text-black w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-hidden placeholder:text-gray-500">
            @error('form.invoice_title')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label class="block text-m font-medium text-black dark:text-white mb-1">Jumlah Invois (RM)</label>
            <input type="number" wire:model="form.invoice_amount" placeholder="EX: 100.00"
                class="dark:bg-white bg-gray-100 placeholder:text-gray-500 text-black w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-hidden placeholder:text-gray-500">
            @error('form.invoice_amount')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label class="block text-m font-medium text-black dark:text-white mb-1">Jenis Invois</label>
            <select wire:model="form.invoice_type"
                class="dark:bg-white bg-gray-100 placeholder:text-gray-500 text-black w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-hidden dark:bg-white bg-gray-100">
                <option value="">-- Pilih Jenis --</option>
                @foreach ($types as $type)
                    <option value="{{ $type->name }}">{{ $type->name }}</option>
                @endforeach
            </select>
            @error('form.invoice_type')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label class="block text-m font-medium text-black dark:text-white mb-1">Agensi</label>
            <select wire:model="form.invoice_agencies"
                class="dark:bg-white bg-gray-100 placeholder:text-gray-500 text-black w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-hidden bg-white placeholder:text-gray-500">
                <option value="">-- Pilih Agensi --</option>
                @foreach ($agencies as $agency)
                    <option value="{{ $agency->agency_name }}">{{ $agency->agency_name }}</option>
                @endforeach
            </select>
            @error('form.invoice_agencies')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label class="block text-m font-medium text-black dark:text-white mb-1">Status </label>
            <select wire:model="form.invoice_status"
                class="dark:bg-white bg-gray-100 placeholder:text-gray-500 text-black w-full p-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-hidden" required>
                <option value="">-- Pilih Status --</option>
                <option value="Baharu">Baharu</option>
                <option value="Telah dihantar">Telah dihantar</option>
            </select>
            @error('form.quote_status')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label class="block text-m font-medium text-black dark:text-white mb-1">Tarikh</label>
            <input type="date" wire:model="form.invoice_date"
                class="dark:bg-white bg-gray-100 placeholder:text-gray-500 text-black w-full border border-gray-300 
                rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-hidden placeholder:text-gray-500">
            @error('form.invoice_date')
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

</div>
