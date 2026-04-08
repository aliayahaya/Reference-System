<x-app-layout> 
    <h1 class="text-3xl font-semibold text-gray-100 leading-tight mb-8 text-center"> 
        Cipta Invois 
    </h1>

    <div class="flex justify-center px-4">
        <div class="w-full max-w-2xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl shadow-lg p-6"> 
            
            {{-- Header --}}
            <div class="border-b border-gray-200 dark:border-gray-600 pb-3 mb-6 flex justify-between items-center"> 
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">Borang Invois</h2> 
                <a href="{{ route('invoice.index') }}" 
                   class="text-blue-600 hover:text-blue-800 font-medium transition duration-200"> 
                    ← Kembali 
                </a> 
            </div> 

            <livewire:invoice.create-invoice />

            {{-- Form --}}
            {{-- <form method="POST" action="{{ route('invoice.store') }}" class="space-y-5"> 
                @csrf  --}}

                {{-- No Invois --}}
                {{-- <div>
                    <label for="invoice_no" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">No Invois</label>
                    <input type="text" id="invoice_no" name="invoice_no" 
                        class="w-full p-2.5 border border-gray-300 rounded-lg bg-gray-100 text-black focus:outline-hidden" 
                        placeholder="Masukkan no invois" required/>
                </div> --}}

                {{-- Perkara --}}
                {{-- <div>
                    <label for="invoice_title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Perkara</label>
                    <input type="text" id="invoice_title" name="invoice_title" 
                        class="w-full p-2.5 border border-gray-300 rounded-lg text-black focus:ring-2 focus:ring-blue-400 focus:outline-hidden" 
                        placeholder="Masukkan tajuk invois" required />
                </div> --}}

                {{-- Jenis --}}
                {{-- <div>
                    <label for="invoice_type" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Jenis</label>
                    <select id="invoice_type" name="invoice_type" 
                        class="select-placeholder w-full p-2.5 border border-gray-300 rounded-lg bg-white text-gray-500 focus:ring-2 focus:ring-blue-400 focus:outline-hidden" required>
                        <option value="">-- Pilih Jenis --</option>
                        @foreach ($types as $type)
                            <option value="{{ $type->name }}">{{ $type->name }}</option>
                        @endforeach
                    </select>
                </div> --}}

                {{-- Agensi --}}
                {{-- <div>
                    <label for="invoice_agencies" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Agensi</label>
                    <select id="invoice_agencies" name="invoice_agencies" 
                        class="select-placeholder w-full p-2.5 border border-gray-300 rounded-lg bg-white text-gray-500 focus:ring-2 focus:ring-blue-400 focus:outline-hidden" required>
                        <option value="">-- Pilih Agensi --</option>
                        @foreach ($agencies as $agency)
                            <option value="{{ $agency->agency_name }}">{{ $agency->agency_name }}</option>
                        @endforeach
                    </select>
                </div> --}}

                {{-- Tarikh --}}
                {{-- <div>
                    <label for="invoice_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tarikh</label>
                    <input type="date" id="invoice_date" name="invoice_date" 
                        class="date-placeholder w-full p-2.5 border border-gray-300 rounded-lg bg-white text-gray-500 focus:ring-2 focus:ring-blue-400 focus:outline-hidden" required />
                </div> --}}

                {{-- Submit --}}
                {{-- <div class="flex justify-end pt-4"> 
                    <button type="submit" 
                        class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-2.5 rounded-lg shadow-sm transition duration-200">
                        Hantar
                    </button> 
                </div> 
            </form>  --}}
        </div>
    </div> 
    
    {{-- <script>
        document.querySelectorAll('.select-placeholder').forEach(select => {
            select.addEventListener('change', function () {
                this.classList.toggle('text-gray-500', this.value === '');
                this.classList.toggle('text-black', this.value !== '');
            });
        });

        const dateInput = document.getElementById('invoice_date');
        dateInput.addEventListener('input', function () {
            if (this.value) {
                this.classList.remove('text-gray-500');
                this.classList.add('text-black');
            } else {
                this.classList.remove('text-black');
                this.classList.add('text-gray-500');
            }
        });
    </script> --}}


</x-app-layout>
