<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Catatan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    
                    <h1 class="text-3xl font-bold mb-2">{{ $note->title }}</h1>
                    <div class="flex items-center space-x-4 mb-4 text-sm text-gray-600">
                        <p>Tanggal: {{ $note->created_at->format('d M Y') }}</p>
                        <p>Kategori: <span class="font-semibold text-indigo-600">{{ $note->category->name ?? 'None' }}</span></p>
                    </div>

                    <div class="prose max-w-none border-t pt-4">
                        <p>{{ $note->content }}</p>
                    </div>

                    <div class="mt-4 border-t pt-4">
                        <span class="font-medium text-gray-700">Tags:</span>
                        @forelse ($note->tags as $tag)
                            <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-gray-700 mr-2 mb-2">#{{ $tag->name }}</span>
                        @empty
                            <span class="text-sm text-gray-500">Tidak ada tag.</span>
                        @endforelse
                    </div>

                    <div class="mt-6 flex space-x-3">
                        <a href="{{ route('notes.edit', $note) }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Edit</a>
                        
                        <form method="POST" action="{{ route('notes.destroy', $note) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus catatan ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">Hapus</button>
                        </form>

                        <a href="{{ route('notes.index') }}" class="bg-gray-300 text-gray-700 px-4 py-2 rounded hover:bg-gray-400">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>