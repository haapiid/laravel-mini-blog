<x-app-layout>
    <div class="bg-gray-50 min-h-screen py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            {{-- Grid Container --}}
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                
                {{-- Kolom Utama (Artikel) - Lebih besar --}}
                <div class="lg:col-span-3 bg-white rounded-2xl shadow-sm p-6 md:p-8 transition-all duration-300 hover:shadow-md">
                    {{-- Tombol Kembali --}}
                    <a href="{{ route('home') }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 mb-6 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                        Kembali ke Artikel
                    </a>

                    {{-- Judul --}}
                    <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-gray-900 mb-4 leading-tight">
                        {{ $post->title }}
                    </h1>

                    {{-- Info Penulis & Tanggal --}}
                    <div class="flex flex-wrap justify-between items-center text-sm text-gray-500 mb-6 md:mb-8">
                        <div class="flex items-center gap-2 mb-2 sm:mb-0">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($post->user->name ?? 'User') }}&background=random"
                                 class="w-8 h-8 rounded-full border border-gray-200">
                            <span class="font-medium text-gray-700">{{ $post->user->name ?? 'Tidak Diketahui' }}</span>
                        </div>
                        <span>{{ $post->created_at->translatedFormat('d F Y') }}</span>
                    </div>

                    {{-- Thumbnail --}}
                    @if($post->thumbnail)
                        <div class="overflow-hidden rounded-xl mb-6 md:mb-8 shadow-md">
                            <img src="{{ asset('storage/'.$post->thumbnail) }}"
                                 alt="{{ $post->title }}"
                                 class="w-full h-64 sm:h-80 md:h-96 object-cover transition-transform duration-500 hover:scale-105">
                        </div>
                    @endif

                    {{-- Isi Artikel --}}
                    <article class="prose max-w-none text-gray-800 leading-relaxed prose-headings:text-gray-900 prose-a:text-blue-600 hover:prose-a:text-blue-800">
                        {!! nl2br(e($post->content)) !!}
                    </article>

                    {{-- Tombol Edit & Hapus --}}
                    @auth
                        @if(auth()->user()->id === $post->user_id || in_array(auth()->user()->role, ['admin', 'author']))
                            <div class="flex flex-wrap gap-4 mt-8 md:mt-10">
                                <a href="{{ route('posts.edit', $post) }}"
                                   class="inline-flex items-center bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-2 rounded-lg transition font-medium shadow-sm">
                                    <i class="fa-solid fa-pen mr-2"></i> Edit
                                </a>

                                <form action="{{ route('posts.destroy', $post) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded-lg transition font-medium shadow-sm">
                                        <i class="fa-solid fa-trash mr-2"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        @endif
                    @endauth

                    {{-- Komentar Dummy --}}
                    <div class="mt-12 md:mt-14 border-t border-gray-200 pt-6 md:pt-8">
                        <h2 class="text-xl md:text-2xl font-semibold text-gray-800 mb-5">Komentar</h2>

                        {{-- Form Komentar --}}
                        <div class="mb-8 md:mb-10">
                            <textarea
                                class="w-full border border-gray-300 rounded-xl p-4 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none"
                                rows="3" placeholder="Tulis komentar... (fitur belum aktif)" disabled></textarea>
                            <button
                                class="mt-3 bg-gray-400 text-white px-5 py-2 rounded-lg font-medium cursor-not-allowed shadow-sm">
                                Kirim
                            </button>
                        </div>

                        {{-- Komentar List --}}
                        <div class="space-y-6 md:space-y-8">
                            <div class="border-b pb-5">
                                <div class="flex items-center gap-3">
                                    <img src="https://ui-avatars.com/api/?name=User+1&background=random"
                                         alt="User"
                                         class="w-10 h-10 rounded-full border border-gray-200">
                                    <div>
                                        <h4 class="font-semibold text-gray-900">User 1</h4>
                                        <p class="text-gray-500 text-sm">2 jam lalu</p>
                                    </div>
                                </div>
                                <p class="mt-3 text-gray-700">Artikel yang sangat informatif! Terima kasih sudah berbagi.</p>
                            </div>

                            <div>
                                <div class="flex items-center gap-3">
                                    <img src="https://ui-avatars.com/api/?name=User+2&background=random"
                                         alt="User"
                                         class="w-10 h-10 rounded-full border border-gray-200">
                                    <div>
                                        <h4 class="font-semibold text-gray-900">User 2</h4>
                                        <p class="text-gray-500 text-sm">Kemarin</p>
                                    </div>
                                </div>
                                <p class="mt-3 text-gray-700">Desain tampilannya juga menarik, semoga makin banyak artikel seperti ini.</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Sidebar (Artikel Lainnya) - Lebih kecil --}}
                <aside class="lg:col-span-1">
                    <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 sticky top-6">
                        <h2 class="text-lg font-semibold text-gray-800 mb-5 border-b border-gray-200 pb-2">
                            Artikel Lainnya
                        </h2>

                        @forelse($relatedPosts as $related)
                            <a href="{{ route('posts.show', $related) }}" class="block mb-5 group last:mb-0">
                                <div class="flex items-start gap-3">
                                    @if($related->thumbnail)
                                        <img src="{{ asset('storage/'.$related->thumbnail) }}"
                                             alt="{{ $related->title }}"
                                             class="w-16 h-16 object-cover rounded-lg shadow-sm flex-shrink-0">
                                    @else
                                        <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center text-gray-400 flex-shrink-0">
                                            <i class="fa-solid fa-image"></i>
                                        </div>
                                    @endif

                                    <div class="min-w-0 flex-1">
                                        <h3 class="text-sm font-medium text-gray-900 group-hover:text-blue-600 transition line-clamp-2">
                                            {{ $related->title }}
                                        </h3>
                                        <p class="text-xs text-gray-500 mt-1">
                                            {{ $related->created_at->diffForHumans() }}
                                        </p>
                                    </div>
                                </div>
                            </a>
                        @empty
                            <p class="text-gray-500 text-sm">Belum ada artikel lain.</p>
                        @endforelse
                    </div>
                </aside>
            </div>
        </div>
    </div>
</x-app-layout>