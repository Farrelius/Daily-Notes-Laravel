<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Kategori Catatan') }}
            <a href="{{ route('categories.create') }}" class="ml-4 bg-indigo-600 text-white px-4 py-1.5 text-sm rounded-md hover:bg-indigo-700">
                + Tambah Kategori
            </a>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif

                    @if($categories->isEmpty())
                        <p class="text-gray-500">Anda belum memiliki kategori.</p>
                    @else
                        <ul class="divide-y divide-gray-200">
                            @foreach ($categories as $category)
                                <li class="py-4 flex justify-between items-center">
                                    <span class="text-lg font-medium">{{ $category->name }}</span>
                                    {{-- Tombol Edit/Hapus bisa ditambahkan di sini --}}
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>