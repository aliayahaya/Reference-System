<x-app-layout> 
    <h1 class="text-3xl font-semibold text-gray-100 text-black leading-tight mb-8 text-center"> 
        Edit Sebut Harga 
    </h1>

    <div class="flex justify-center">
        <div class="w-full max-w-2xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl shadow-lg p-6"> 
            
            {{-- Header --}}
            <div class="border-b border-gray-200 dark:border-gray-600 pb-3 mb-6 flex justify-between items-center"> 
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">Borang Edit Sebut Harga</h2> 
                <a href="{{ route('quotation.index') }}" 
                   class="text-blue-600 hover:text-blue-800 font-medium transition duration-200"> 
                    ← Kembali 
                </a> 
            </div> 

            <livewire:quotation.update-quotation :quotation="$quotation" />

            {{-- Form --}}
            {{-- <form method="POST" action="{{ route('quotation.update', $quotation->id) }}" class="space-y-5 "> 
                @csrf
                @method('PUT')  --}}

                {{-- No Sebut Harga --}}
                {{-- <div>
                    <label for="quote_no" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">No Sebut Harga</label>
                    <input type="text" id="quote_no" name="quote_no" 
                           value="{{ $quotation->quote_no }}" readonly
                           class="w-full p-2.5 border border-gray-300 rounded-lg bg-gray-100 text-gray-500 cursor-not-allowed focus:outline-hidden" />
                </div> --}}

                {{-- Perkara --}}
                {{-- <div>
                    <label for="quote_title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Perkara</label>
                    <input type="text" id="quote_title" name="quote_title" 
                           value="{{ old('quote_title', $quotation->quote_title) }}"
                           class="w-full p-2.5 border border-gray-300 rounded-lg bg-white text-black focus:ring-2 focus:ring-blue-400 focus:outline-hidden" required /> 
                </div> --}}

                {{-- Jenis --}}
                {{-- <div>
                    <label for="quote_type" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Jenis</label>
                    <select id="quote_type" name="quote_type" 
                            class="w-full p-2.5 border border-gray-300 rounded-lg bg-white text-black focus:ring-2 focus:ring-blue-400 focus:outline-hidden" required>
                        <option value="">-- Pilih Jenis --</option>
                        @foreach ($types as $type)
                            <option value="{{ $type->name }}" 
                                {{ $type->name == $quotation->quote_type ? 'selected' : '' }}>
                                {{ $type->name }}
                            </option>
                        @endforeach
                    </select>
                </div> --}}

                {{-- Agensi --}}
                {{-- <div>
                    <label for="quote_agencies" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Agensi</label>
                    <select id="quote_agencies" name="quote_agencies" 
                            class="w-full p-2.5 border border-gray-300 rounded-lg bg-white text-black focus:ring-2 focus:ring-blue-400 focus:outline-hidden" required>
                        <option value="">-- Pilih Agensi --</option>
                        @foreach ($agencies as $agency)
                            <option value="{{ $agency->agency_name }}" 
                                {{ $agency->agency_name == $quotation->quote_agencies ? 'selected' : '' }}>
                                {{ $agency->agency_name }}
                            </option>
                        @endforeach
                    </select>
                </div> --}}

                {{-- PIC --}}
                {{-- <div>
                    <label for="quote_pic" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">PIC</label>
                    <input type="text" id="quote_pic" name="quote_pic" 
                           value="{{ old('quote_pic', $quotation->quote_pic) }}"
                           class="w-full p-2.5 border border-gray-300 rounded-lg bg-white text-black focus:ring-2 focus:ring-blue-400 focus:outline-hidden" required />
                </div> --}}

                {{-- Tarikh --}}
                {{-- <div>
                    <label for="quote_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tarikh</label>
                    <input type="date" id="quote_date" name="quote_date" 
                           value="{{ old('quote_date', $quotation->quote_date) }}"
                           class="w-full p-2.5 border border-gray-300 rounded-lg bg-white text-black focus:ring-2 focus:ring-blue-400 focus:outline-hidden" required />
                </div> --}}

                {{-- Status --}}
                {{-- <div>
                    <label for="quote_status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                    <select id="quote_status" name="quote_status" 
                            class="w-full p-2.5 border border-gray-300 rounded-lg bg-white text-black focus:ring-2 focus:ring-blue-400 focus:outline-hidden" required>
                        <option value="Baharu" {{ $quotation->quote_status == 'Baharu' ? 'selected' : '' }}>Baharu</option>
                        <option value="Telah dihantar" {{ $quotation->quote_status == 'Telah dihantar' ? 'selected' : '' }}>Telah dihantar</option>
                    </select>
                </div> --}}

                {{-- Submit button --}}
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
