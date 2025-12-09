<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Catatan Harian') }}
            <a href="{{ route('notes.create') }}" class="ml-4 bg-indigo-600 text-white px-4 py-1.5 text-sm rounded-md hover:bg-indigo-700">
                + Tambah Baru
            </a>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    
                    @if($notes->isEmpty())
                        <p class="text-gray-500">Belum ada catatan yang tersimpan.</p>
                    @else
                        @foreach ($notes as $note)
                            <div class="border p-4 mb-4 rounded-lg">
                                <span class="text-xs text-gray-500">{{ $note->note_date->format('d M Y') }}</span>
                                <span class="text-xs font-semibold text-indigo-600 ml-2">[{{ $note->category->name ?? 'Tanpa Kategori' }}]</span>
                                <h3 class="text-lg font-bold mt-1">{{ $note->title }}</h3>
                                <p class="text-gray-700 mt-2">{{ Str::limit($note->content, 150) }}</p>
                                
                                <div class="mt-3">
                                    <a href="{{ route('notes.show', $note) }}" class="text-indigo-600 hover:text-indigo-900 text-sm">Lihat Detail</a>
                                    <a href="{{ route('notes.edit', $note) }}" class="text-yellow-600 hover:text-yellow-900 text-sm ml-4">Edit</a>
                                  </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>