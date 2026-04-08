<x-app-layout>
    <h1 class="text-2xl font-semibold text-black dark:text-white leading-tight mb-6">
        Senarai Jenis Sebut Harga
    </h1>

    {{-- Button to create new type --}}
    <div class="flex justify-end mb-4">
        <a href="{{ route('type.create') }}"
           class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg text-center shadow-sm transition duration-200">
            + Tambah Jenis
        </a>
    </div>

    <livewire:type.type-table />

    {{-- Table container --}}
    {{-- <div class="overflow-x-auto bg-gray-100 rounded-lg shadow-sm">
        <table class="w-full text-sm text-left border border-gray-200">
            <thead class="bg-gray-50 text-gray-700 uppercase text-xs border-b border-gray-200">
                <tr>
                    <th class="px-4 py-3 text-center w-10">#</th>
                    <th class="px-4 py-3">Jenis Sebut Harga</th>
                    <th class="px-4 py-3 text-center">Template</th>
                    <th class="px-4 py-3 text-center w-32">Tindakan</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse ($types as $type)
                    <tr class="hover:bg-gray-50 transition duration-150"> --}}
                        {{-- Index --}}
                        {{-- <td class="px-4 py-2 text-center text-gray-700">{{ $loop->iteration }}</td> --}}

                        {{-- Type Name --}}
                        {{-- <td class="px-4 py-2 text-gray-800 font-medium">
                            {{ $type->name }}
                        </td> --}}

                        {{-- Template --}}
                        {{-- <td class="px-4 py-2 text-center">
                            @if($type->template_file_path)
                                <a href="{{ route('type.download', $type->id) }}" class="text-blue-600 hover:text-blue-800" title="Muat Turun Template">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="2" stroke="currentColor" class="w-5 h-5 mx-auto">
                                        <path stroke-linecap="round" stroke-linejoin="round" 
                                            d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3" />
                                    </svg>
                                </a>
                            @else
                                <span class="text-gray-400 italic">Tiada Fail</span>
                            @endif
                        </td> --}}

                        {{-- Actions --}}
                        {{-- <td class="px-4 py-2 text-center">
                            <div class="flex justify-center items-center space-x-3">
                                <a href="{{ route('type.edit', ['id' => $type->id]) }}"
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

                                <form method="POST" 
                                      action="{{ route('type.destroy', $type->id) }}" 
                                      onsubmit="return confirm('Padam jenis ini?')" 
                                      class="inline">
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
                                </form> --}}
                            {{-- </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-gray-500">
                            Tiada jenis sebut harga direkodkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table> --}}
    {{-- </div> --}}
    {{-- Pagination --}}
    {{-- <div class="mt-6">
        {{ $types->links('pagination::tailwind') }}
    </div> --}}
</x-app-layout>
