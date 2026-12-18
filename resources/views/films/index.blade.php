<x-layout>
    <main class="min-h-[calc(100vh-4.5rem)] bg-slate-50">
        <div class="mx-auto max-w-7xl px-5 py-12 sm:px-8 sm:py-16 lg:px-12">
            <header class="mb-10 max-w-2xl">
                <h1 class="text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl">Daftar Film</h1>
                <p class="mt-3 text-base leading-7 text-slate-600">Jelajahi koleksi film pilihan kami</p>
                <div aria-hidden="true" class="mt-6 h-1 w-16 rounded-full bg-gradient-to-r from-red-500 to-red-300"></div>
            </header>

            <div class="flex justify-end mb-5">
                <a href="{{ route('films.create') }}" class="bg-red-500 px-3 py-2 rounded-2xl text-white font-bold">Tambah
                    film</a>
            </div>

            <section class="mb-8 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6" aria-label="Cari dan filter film">
                <form action="{{ route('films') }}" method="GET" class="space-y-5">
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                        <div class="space-y-2 md:col-span-3">
                            <label for="q" class="block text-sm font-medium text-slate-700">Cari film</label>
                            <input type="search" id="q" name="q" value="{{ old('q', $filters['q']) }}"
                                placeholder="Cari judul atau deskripsi film..."
                                class="min-h-11 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-red-500 focus:ring-4 focus:ring-red-500/10">
                            @error('q')
                                <p role="alert" class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-2">
                            <label for="studio_id" class="block text-sm font-medium text-slate-700">Studio</label>
                            <select id="studio_id" name="studio_id"
                                class="min-h-11 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:border-red-500 focus:ring-4 focus:ring-red-500/10">
                                <option value="">Semua studio</option>
                                @foreach ($studioList as $studio)
                                    <option value="{{ $studio->id }}" @selected((string) old('studio_id', $filters['studio_id']) === (string) $studio->id)>
                                        {{ $studio->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('studio_id')
                                <p role="alert" class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-2">
                            <label for="category_id" class="block text-sm font-medium text-slate-700">Kategori</label>
                            <select id="category_id" name="category_id"
                                class="min-h-11 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:border-red-500 focus:ring-4 focus:ring-red-500/10">
                                <option value="">Semua kategori</option>
                                @foreach ($categoryList as $category)
                                    <option value="{{ $category->id }}" @selected((string) old('category_id', $filters['category_id']) === (string) $category->id)>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p role="alert" class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-end gap-3">
                            <button type="submit"
                                class="inline-flex min-h-11 flex-1 items-center justify-center rounded-lg bg-red-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-red-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">
                                Cari film
                            </button>
                            @if ($hasFilters)
                                <a href="{{ route('films') }}"
                                    class="inline-flex min-h-11 items-center justify-center rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </div>
                </form>
            </section>

            <div class="mb-5 text-sm text-slate-600" role="status" aria-live="polite">
                @if ($filmList->total() > 0)
                    Menampilkan {{ $filmList->firstItem() }}–{{ $filmList->lastItem() }} dari {{ $filmList->total() }} film
                @else
                    Tidak ada film yang cocok dengan pencarian atau filter ini.
                @endif
            </div>

            @if ($filmList->count() > 0)
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach ($filmList as $film)
                        <x-card :film="$film" />
                    @endforeach
                </div>

                @if ($filmList->hasPages())
                    <nav class="mt-8" aria-label="Navigasi halaman film">
                        {{ $filmList->links() }}
                    </nav>
                @endif
            @else
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center">
                    <h2 class="text-lg font-semibold text-slate-900">Film tidak ditemukan</h2>
                    <p class="mt-2 text-sm text-slate-600">Coba ubah kata kunci atau pilihan filter, lalu cari kembali.</p>
                    @if ($hasFilters)
                        <a href="{{ route('films') }}"
                            class="mt-5 inline-flex min-h-10 items-center justify-center rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-red-700">
                            Hapus pencarian dan filter
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </main>
</x-layout>
