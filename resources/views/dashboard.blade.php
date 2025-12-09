<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      {{ __('Dashboard') }}
    </h2>
  </x-slot>

  <div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900">
          {{ __("You're logged in!") }}
          <x-app-layout>
            <div class="py-12">
              <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                  <div class="p-6 text-gray-900">
                    {{ __("Anda berhasil masuk!") }}

                    <div class="mt-8">
                      <h3 class="text-lg font-semibold mb-3 border-b pb-2">Aksi Cepat</h3>
                      <div class="flex flex-wrap gap-4">

                        {{-- Tombol 1: Buat Catatan Baru --}}
                        <a href="{{ route('notes.create') }}"
                          class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg shadow transition duration-150 ease-in-out">
                          📝 Buat Catatan Baru
                        </a>

                        {{-- Tombol 2: Kelola Kategori --}}
                        <a href="{{ route('categories.index') }}"
                          class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg shadow transition duration-150 ease-in-out">
                          🗂️ Kelola Kategori
                        </a>

                        {{-- Tombol 3: Kelola Tag (Opsional, tapi bagus ditambahkan) --}}
                        <a href="{{ route('tags.index') }}"
                          class="bg-yellow-600 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded-lg shadow transition duration-150 ease-in-out">
                          # Kelola Tag
                        </a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </x-app-layout>
        </div>
      </div>
    </div>
  </div>
</x-app-layout>