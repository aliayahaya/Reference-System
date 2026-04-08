<x-app-layout>
    <h1 class="text-3xl font-semibold text-gray-100 leading-tight mb-8 text-center">
        Kemaskini Pengguna
    </h1>

    <div class="flex justify-center px-4">
        <div class="w-full max-w-2xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl shadow-lg p-6">
            
            {{-- Header --}}
            <div class="border-b border-gray-200 dark:border-gray-600 pb-3 mb-6 flex justify-between items-center">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">Borang Kemaskini Pengguna</h2>
                <a href="{{ route('user.index') }}" 
                   class="text-blue-600 hover:text-blue-800 font-medium transition duration-200">
                    ← Kembali
                </a>
            </div>

            <livewire:user.update-user :user="$user" />

            {{-- Form --}}
            {{-- <form method="POST" action="{{ route('user.update', $user->id) }}" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT') --}}

                {{-- Nama Jenis --}}
                {{-- <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Nama Pengguna
                    </label>
                    <input type="text" id="name" name="name"
                        value="{{ old('name', $user->name) }}"
                        class="w-full p-2.5 border border-gray-300 rounded-lg bg-white text-black focus:ring-2 focus:ring-blue-400 focus:outline-hidden"
                        placeholder="Contoh: Sistem" required>
                </div> --}}

                {{-- Email --}}
                {{-- <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Email Pengguna
                    </label>
                    <input type="email" id="email" name="email"
                        value="{{ old('email', $user->email) }}"
                        class="w-full p-2.5 border border-gray-300 rounded-lg bg-white text-black focus:ring-2 focus:ring-blue-400 focus:outline-hidden"
                        placeholder="Contoh: sistem@example.com" required>
                </div> --}}

                {{-- Role --}}
                {{-- <div>
                    <label for="role" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Peranan 
                    </label>
                    <input type="text" id="role" name="role"
                        value="{{ old('role', $user->role) }}"
                        class="w-full p-2.5 border border-gray-300 rounded-lg bg-white text-black focus:ring-2 focus:ring-blue-400 focus:outline-hidden"
                        placeholder="Contoh: Admin" required>
                </div> --}}

                {{-- Submit Button --}}
                {{-- <div class="flex justify-end pt-4">
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-2.5 rounded-lg shadow-sm transition duration-200">
                        Kemaskini
                    </button>
                </div>
            </form> --}}
        </div>
    </div>
</x-app-layout>
