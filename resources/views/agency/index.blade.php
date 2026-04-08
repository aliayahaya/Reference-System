<x-app-layout>
    <h1 class="text-2xl font-semibold text-black dark:text-white leading-tight mb-6"> 
        Senarai Agensi
    </h1>

    {{-- Link ke halaman cipta agensi --}}
    <div class="flex justify-end mb-4">
        <a href="{{ route('agency.create') }}"
            class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg text-center shadow-sm transition duration-200">
            + Tambah Agensi
        </a>
    </div>

    {{-- Table container for responsiveness --}}
    {{-- <div class="overflow-x-auto bg-gray-100 rounded-lg shadow-sm">
        <table class="table-auto w-full text-sm text-left border border-gray-200 rounded-lg">
            <thead class="bg-gray-50 text-gray-700 uppercase text-xs border-b border-gray-200">
                <tr>
                    <th class="p-3 text-center w-12">#</th>
                    <th class="p-3">Nama Agensi</th>
                    <th class="p-3 text-center">No Telefon</th>
                    <th class="p-3 text-center w-32">Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse ($agencies as $agency)
                    <tr class="hover:bg-gray-50 transition duration-150">
                        <td class="p-3 text-center text-gray-700">{{ $loop->iteration }}</td>
                        <td class="p-3 text-gray-800">{{ $agency->agency_name }}</td>
                        <td class="p-3 text-center text-gray-700">{{ $agency->agency_phone }}</td>
                        <td class="p-3 text-center">
                            <div class="flex justify-center items-center space-x-3">
                                <a href="{{ route('agency.edit', $agency->id) }}" 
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

                                <form method="POST" action="{{ route('agency.destroy', $agency->id) }}" 
                                      onsubmit="return confirm('Padam agensi ini?')" class="inline">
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
                        <td colspan="4" class="p-4 text-center text-gray-500">Tiada agensi direkodkan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div> --}}
    {{-- Pagination --}}
    {{-- <div class="mt-6">
        {{ $agencies->links('pagination::tailwind') }}
    </div> --}}

        <livewire:agency.agency-table />

</x-app-layout>
