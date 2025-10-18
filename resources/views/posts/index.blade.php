<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-8">
                <h1 class="text-3xl font-extrabold text-gray-800">Artikel Terbaru</h1>

                @auth
                    @if(auth()->user()->role != 'viewer')
                        <a href="{{ route('posts.create') }}"
                            class="inline-flex items-center bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor" class="w-5 h-5 mr-1">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                            </svg>
                            Tambah Artikel
                        </a>
                    @endif
                @endauth
            </div>

            @if(session('success'))
                <div class="bg-green-100 border border-green-300 text-green-700 p-4 rounded mb-6">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Grid Artikel --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($posts as $post)
                    <div class="relative bg-white rounded-lg overflow-hidden shadow hover:shadow-lg transition group">
                        {{-- Tombol Titik Tiga --}}
                        @auth
                            @if(auth()->user()->id === $post->user_id || in_array(auth()->user()->role, ['admin', 'author']))
                                <div class="absolute top-3 right-3 z-10">
                                    <button onclick="toggleMenu({{ $post->id }})"
                                        class="text-gray-600 hover:text-gray-900 focus:outline-none p-1 rounded-full hover:bg-gray-100">
                                        <!-- Icon Titik Tiga -->
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                            stroke="currentColor" class="w-6 h-6">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6.75a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm0 5.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm0 5.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                                        </svg>
                                    </button>

                                    {{-- Dropdown Menu --}}
                                    <div id="menu-{{ $post->id }}"
                                        class="hidden absolute right-0 mt-2 w-36 bg-white border rounded-md shadow-lg">
                                        <a href="{{ route('posts.edit', $post) }}"
                                            class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-yellow-100 transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor" class="w-4 h-4 text-yellow-600">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M16.862 3.487a2.25 2.25 0 113.182 3.182L7.5 19.313l-4.5 1.5 1.5-4.5L16.862 3.487z" />
                                            </svg>
                                            Edit
                                        </a>

                                        <form action="{{ route('posts.destroy', $post) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="flex items-center gap-2 w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-100 transition">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                    stroke-width="2" stroke="currentColor" class="w-4 h-4 text-red-600">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endif
                        @endauth

                        {{-- Gambar Thumbnail --}}
                        @if($post->thumbnail)
                            <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="{{ $post->title }}"
                                class="h-48 w-full object-cover">
                        @else
                            <div class="h-48 w-full bg-gray-200 flex items-center justify-center text-gray-400 text-sm">
                                Tidak ada gambar
                            </div>
                        @endif

                        {{-- Konten Artikel --}}
                        <div class="p-5 flex flex-col justify-between min-h-[180px]">
                            <div>
                                <h2 class="text-xl font-semibold text-gray-800 hover:text-blue-600 transition line-clamp-2">
                                    <a href="{{ route('posts.show', $post->id) }}">
                                        {{ $post->title }}
                                    </a>
                                </h2>
                                <p class="mt-2 text-gray-600 text-sm leading-relaxed line-clamp-3">
                                    {{ Str::limit(strip_tags($post->content), 150) }}
                                </p>
                            </div>

                            <div class="mt-4 text-gray-500 text-sm flex justify-between items-center">
                                <span class="flex items-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                        stroke="currentColor" class="w-4 h-4 text-gray-500">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M12 5l7 7-7 7" />
                                    </svg>
                                    {{ $post->user->name ?? 'Penulis Tidak Diketahui' }}
                                </span>
                                <span class="text-xs text-gray-400">
                                    {{ $post->created_at->diffForHumans() }}
                                </span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center text-gray-600 py-12">
                        Belum ada artikel yang dipublikasikan.
                    </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            <div class="mt-10">
                {{ $posts->links() }}
            </div>
        </div>
    </div>

    {{-- Script Dropdown --}}
    <script>
        function toggleMenu(id) {
            document.querySelectorAll('[id^="menu-"]').forEach(menu => {
                if (menu.id !== 'menu-' + id) menu.classList.add('hidden');
            });
            document.getElementById('menu-' + id).classList.toggle('hidden');
        }

        window.addEventListener('click', function (e) {
            document.querySelectorAll('[id^="menu-"]').forEach(menu => {
                if (!menu.contains(e.target) && !e.target.closest('button')) {
                    menu.classList.add('hidden');
                }
            });
        });
    </script>
</x-app-layout>