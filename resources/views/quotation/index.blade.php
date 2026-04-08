<x-app-layout>
    <h1 class="text-2xl font-bold text-black dark:text-white leading-tight mb-6">
        Senarai Sebut Harga
    </h1>

    {{-- Link ke halaman cipta sebut harga --}}
    <div class="flex justify-end mb-4">
        <a href="{{ route('quotation.create') }}"
           class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg text-center shadow-sm transition duration-200">
            + Tambah Sebut Harga
        </a>
    </div>

    <livewire:quotation.quotation-table/>

    {{-- Table wrapper --}}
    {{-- <div class="overflow-x-auto bg-gray-100 rounded-lg shadow-sm">
        <table class="w-full text-sm text-left border border-gray-200">
            <thead class="bg-gray-50 text-gray-700 uppercase text-xs border-b border-gray-200">
                <tr>
                    <th class="px-4 py-3 text-center w-10">#</th>
                    <th class="px-4 py-3">No Sebut Harga</th>
                    <th class="px-4 py-3">Perkara</th>
                    <th class="px-4 py-3">Jenis</th>
                    <th class="px-4 py-3">Tarikh</th>
                    <th class="px-4 py-3">Agensi</th>
                    <th class="px-4 py-3">PIC</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Template</th>
                    <th class="px-4 py-3 text-center w-32">Tindakan</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse ($quotations as $quotation)
                    <tr class="hover:bg-gray-50 transition duration-150">
                        <td class="px-4 py-2 text-center text-gray-700">{{ $loop->iteration }}</td>
                        <td class="px-4 py-2 text-gray-800 font-medium">{{ $quotation->quote_no }}</td>
                        <td class="px-4 py-2 text-gray-700">{{ $quotation->quote_title }}</td>
                        <td class="px-4 py-2 text-gray-700">{{ $quotation->quote_type }}</td>
                        <td class="px-4 py-2 text-gray-700">{{\Carbon\Carbon::parse ($quotation->quote_date)->format('d/m/Y') }}</td>
                        <td class="px-4 py-2 text-gray-700">{{ $quotation->quote_agencies }}</td>
                        <td class="px-4 py-2 text-gray-700">{{ $quotation->quote_pic }}</td>

                        <td class="px-4 py-2">
                            <span class="inline-block px-2 py-1 text-xs font-semibold rounded-full
                                {{ $quotation->quote_status === 'Baharu' ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-600' }}">
                                {{ $quotation->quote_status }}
                            </span>
                        </td>

                        <td class="px-4 py-2">
                            @php
                                $type = $types->where('name', $quotation->quote_type)->first();
                            @endphp

                            @if($type && $type->template_file_path)
                                <a href="{{ route('quotation.downloadTemplate', $quotation->id) }}" 
                                    class="text-blue-600 hover:text-blue-800" title="Muat Turun">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="2" stroke="currentColor" class="w-5 h-5 mx-auto">
                                            <path stroke-linecap="round" stroke-linejoin="round" 
                                                d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3" />
                                        </svg>
                                </a>
                            @else
                                <span class="text-gray-400 italic">Tiada Fail</span>
                            @endif
                        </td>

                        <td class="px-4 py-2 text-center">
                            <div class="flex justify-center items-center space-x-3">
                                <a href="{{ route('quotation.edit', ['id' => $quotation->id]) }}"
                                class="text-blue-600 hover:text-blue-800 transition"
                                title="Edit">
                                    <svg xmlns="http://www.w3.org/2000/svg" 
                                        fill="none" viewBox="0 0 24 24" 
                                        stroke-width="2" stroke="currentColor" 
                                        class="w-5 h-5">
                                        <path stroke-linecap="round" 
                                              stroke-linejoin="round" 
                                              d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125" />
                                    </svg>
                                </a>

                                <form method="POST" action="{{ route('quotation.destroy', $quotation->id) }}" 
                                    onsubmit="return confirm('Padam sebut harga ini?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="text-red-600 hover:text-red-800 transition"
                                            title="Padam">
                                        <svg xmlns="http://www.w3.org/2000/svg" 
                                            fill="none" viewBox="0 0 24 24" 
                                            stroke-width="2" stroke="currentColor" 
                                            class="w-5 h-5">
                                            <path stroke-linecap="round" stroke-linejoin="round" 
                                                d="M6 7h12M9 7v10m6-10v10M4 7h16l-1 13H5L4 7zm3-3h10v2H7V4z" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="px-4 py-6 text-center text-gray-500">
                            Tiada sebut harga direkodkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div> --}}
    {{-- Pagination --}}
    {{-- <div class="mt-6">
        {{ $quotations->links('pagination::tailwind') }}
    </div> --}}
</x-app-layout>
