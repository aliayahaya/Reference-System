<x-app-layout> 
    <h1 class="text-3xl font-semibold text-gray-100 leading-tight mb-8 text-center"> 
        Cipta Sebut Harga 
    </h1>

    <div class="flex justify-center px-4">
        <div class="w-full max-w-2xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl shadow-lg p-6"> 
            
            {{-- Header --}}
            <div class="border-b border-gray-200 dark:border-gray-600 pb-3 mb-6 flex justify-between items-center"> 
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">Borang Sebut Harga</h2> 
                <a href="{{ route('quotation.index') }}" 
                   class="text-blue-600 hover:text-blue-800 font-medium transition duration-200"> 
                    ← Kembali 
                </a> 
            </div> 

            <livewire:quotation.create-quotation/>


            {{-- Form --}}
            {{-- <form method="POST" action="{{ route('quotation.store') }}" class="space-y-5"> 
                @csrf  --}}

                {{-- No Sebut Harga --}}
                {{-- <div>
                    <label for="quote_no" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">No Sebut Harga</label>
                    <input type="text" id="quote_no" name="quote_no" value="{{ $nextQuoteNo }}" readonly
                        class="w-full p-2.5 border border-gray-300 rounded-lg bg-gray-100 text-gray-500 cursor-not-allowed focus:outline-hidden" />
                </div> --}}

                {{-- Perkara --}}
                {{-- <div>
                    <label for="quote_title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Perkara</label>
                    <input type="text" id="quote_title" name="quote_title" 
                        class="text-black w-full p-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-hidden" 
                        placeholder="Masukkan tajuk sebut harga" required />
                </div> --}}

                {{-- Jenis --}}
                {{-- <div>
                    <label for="quote_type" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Jenis</label>
                    <select id="quote_type" name="quote_type" 
                        class="select-placeholder w-full p-2.5 border border-gray-300 rounded-lg bg-white text-gray-500 focus:ring-2 focus:ring-blue-400 focus:outline-hidden" required>
                        <option value="">-- Pilih Jenis --</option>
                        @foreach ($types as $type)
                            <option value="{{ $type->name }}">{{ $type->name }}</option>
                        @endforeach
                    </select>
                </div> --}}

                {{-- Agensi --}}
                {{-- <div>
                    <label for="quote_agencies" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Agensi</label>
                    <select id="quote_agencies" name="quote_agencies" 
                        class="select-placeholder w-full p-2.5 border border-gray-300 rounded-lg bg-white text-gray-500 focus:ring-2 focus:ring-blue-400 focus:outline-hidden" required>
                        <option value="">-- Pilih Agensi --</option>
                        @foreach ($agencies as $agency)
                            <option value="{{ $agency->agency_name }}">{{ $agency->agency_name }}</option>
                        @endforeach
                    </select>
                </div> --}}

                {{-- PIC --}}
                {{-- <div>
                    <label for="quote_pic" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">PIC</label>
                    <input type="text" id="quote_pic" name="quote_pic" 
                        class="text-black w-full p-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-hidden" 
                        placeholder="Nama pegawai bertanggungjawab" required />
                </div> --}}

                {{-- Tarikh --}}
                {{-- <div>
                    <label for="quote_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tarikh</label>
                    <input type="date" id="quote_date" name="quote_date" 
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
