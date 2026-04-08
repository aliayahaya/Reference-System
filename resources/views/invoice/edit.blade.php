<x-app-layout> 
    <h1 class="text-3xl font-semibold text-gray-100 leading-tight mb-8 text-center"> 
        Edit Invois 
    </h1>

    <div class="flex justify-center px-4">
        <div class="w-full max-w-2xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl shadow-lg p-6"> 
            
            {{-- Header --}}
            <div class="border-b border-gray-200 dark:border-gray-600 pb-3 mb-6 flex justify-between items-center"> 
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">Borang Edit Invois</h2> 
                <a href="{{ route('invoice.index') }}" 
                   class="text-blue-600 hover:text-blue-800 font-medium transition duration-200"> 
                    ← Kembali 
                </a> 
            </div> 

            <livewire:invoice.update-invoice :invoice="$invoice" />

            {{-- Form --}}
            {{-- <form method="POST" action="{{ route('invoice.update', $invoice->id) }}" class="space-y-5"> 
                @csrf
                @method('PUT')  --}}

                {{-- No Invois --}}
                {{-- <div>
                    <label for="invoice_no" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">No Invois</label>
                    <input type="text" id="invoice_no" name="invoice_no" 
                           value="{{ $invoice->invoice_no }}" 
                           class="w-full p-2.5 border border-gray-300 rounded-lg bg-gray-100 text-black focus:outline-hidden" />
                </div> --}}

                {{-- Perkara --}}
                {{-- <div>
                    <label for="invoice_title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Perkara</label>
                    <input type="text" id="invoice_title" name="invoice_title" 
                           value="{{ old('invoice_title', $invoice->invoice_title) }}"
                           class="w-full p-2.5 border border-gray-300 rounded-lg bg-white text-black focus:ring-2 focus:ring-blue-400 focus:outline-hidden" required /> 
                </div> --}}

                {{-- Jenis --}}
                {{-- <div>
                    <label for="invoice_type" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Jenis</label>
                    <select id="invoice_type" name="invoice_type" 
                            class="w-full p-2.5 border border-gray-300 rounded-lg bg-white text-black focus:ring-2 focus:ring-blue-400 focus:outline-hidden" required>
                        <option value="">-- Pilih Jenis --</option>
                        @foreach ($types as $type)
                            <option value="{{ $type->name }}" 
                                {{ $type->name == $invoice->invoice_type ? 'selected' : '' }}>
                                {{ $type->name }}
                            </option>
                        @endforeach
                    </select>
                </div> --}}

                {{-- Agensi --}}
                {{-- <div>
                    <label for="invoice_agencies" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Agensi</label>
                    <select id="invoice_agencies" name="invoice_agencies" 
                            class="w-full p-2.5 border border-gray-300 rounded-lg bg-white text-black focus:ring-2 focus:ring-blue-400 focus:outline-hidden" required>
                        <option value="">-- Pilih Agensi --</option>
                        @foreach ($agencies as $agency)
                            <option value="{{ $agency->agency_name }}" 
                                {{ $agency->agency_name == $invoice->invoice_agencies ? 'selected' : '' }}>
                                {{ $agency->agency_name }}
                            </option>
                        @endforeach
                    </select>
                </div> --}}

                {{-- Tarikh --}}
                {{-- <div>
                    <label for="invoice_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tarikh</label>
                    <input type="date" id="invoice_date" name="invoice_date" 
                           value="{{ old('invoice_date', $invoice->invoice_date) }}"
                           class="w-full p-2.5 border border-gray-300 rounded-lg bg-white text-black focus:ring-2 focus:ring-blue-400 focus:outline-hidden" required />
                </div> --}}

                {{-- Status --}}
                {{-- <div>
                    <label for="invoice_status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                    <select id="invoice_status" name="invoice_status" 
                            class="w-full p-2.5 border border-gray-300 rounded-lg bg-white text-black focus:ring-2 focus:ring-blue-400 focus:outline-hidden" required>
                        <option value="Baharu" {{ $invoice->invoice_status == 'Baharu' ? 'selected' : '' }}>Baharu</option>
                        <option value="Telah dihantar" {{ $invoice->invoice_status == 'Telah dihantar' ? 'selected' : '' }}>Telah dihantar</option>
                    </select>
                </div> --}}

                {{-- Submit --}}
                {{-- <div class="flex justify-end pt-4"> 
                    <button type="submit" 
                            class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-2.5 rounded-lg shadow-sm transition duration-200">
                        Kemaskini
                    </button> 
                </div> 
            </form>  --}}
        </div>
    </div>  
</x-app-layout>
