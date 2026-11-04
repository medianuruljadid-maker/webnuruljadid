<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post ? 'Edit' : 'Tambah' }} Konten - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-100 text-slate-800">
    <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-8 flex items-center justify-between gap-4 rounded-3xl bg-gradient-to-r from-emerald-900 via-emerald-800 to-green-700 p-8 text-white shadow-lg">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-emerald-100">Admin Panel</p>
                <h1 class="mt-2 text-3xl font-extrabold">{{ $post ? 'Edit Konten' : 'Tambah Konten' }}</h1>
            </div>
            <a href="{{ route('admin.content.index') }}" class="rounded-full bg-white px-4 py-2 text-sm font-semibold text-emerald-900 hover:bg-emerald-50">
                Kembali
            </a>
        </div>

        <form action="{{ $post ? route('admin.content.update', $post) : route('admin.content.store') }}" method="POST" class="space-y-6 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            @if ($post)
                @method('PUT')
            @endif

            <div class="grid gap-6 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label for="category_id" class="mb-2 block text-sm font-semibold text-slate-700">Kategori</label>
                    <select name="category_id" id="category_id" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 focus:border-emerald-500 focus:outline-none">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $post?->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="title" class="mb-2 block text-sm font-semibold text-slate-700">Judul</label>
                    <input type="text" name="title" id="title" value="{{ old('title', $post?->title) }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 focus:border-emerald-500 focus:outline-none" placeholder="Masukkan judul konten">
                    @error('title')
                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="excerpt" class="mb-2 block text-sm font-semibold text-slate-700">Ringkasan</label>
                    <textarea name="excerpt" id="excerpt" rows="3" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 focus:border-emerald-500 focus:outline-none" placeholder="Masukkan ringkasan singkat...">{{ old('excerpt', $post?->excerpt) }}</textarea>
                </div>

                <div class="md:col-span-2">
                    <label for="body" class="mb-2 block text-sm font-semibold text-slate-700">Isi Konten</label>
                    <textarea name="body" id="body" rows="8" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 focus:border-emerald-500 focus:outline-none" placeholder="Tulis isi konten...">{{ old('body', $post?->body) }}</textarea>
                </div>

                <div>
                    <label for="image" class="mb-2 block text-sm font-semibold text-slate-700">URL Gambar</label>
                    <input type="text" name="image" id="image" value="{{ old('image', $post?->image) }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 focus:border-emerald-500 focus:outline-none" placeholder="https://.../gambar.jpg">
                </div>

                <div>
                    <label for="published_at" class="mb-2 block text-sm font-semibold text-slate-700">Tanggal Terbit</label>
                    <input type="date" name="published_at" id="published_at" value="{{ old('published_at', optional($post?->published_at)->format('Y-m-d')) }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 focus:border-emerald-500 focus:outline-none">
                </div>

                <div>
                    <label for="sort_order" class="mb-2 block text-sm font-semibold text-slate-700">Urutan</label>
                    <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $post?->sort_order ?? 0) }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 focus:border-emerald-500 focus:outline-none">
                </div>

                <div class="flex items-center gap-3 pt-4">
                    <input type="checkbox" name="is_published" id="is_published" value="1" {{ old('is_published', $post?->is_published ?? false) ? 'checked' : '' }} class="h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                    <label for="is_published" class="text-sm font-medium text-slate-700">Tampilkan di halaman publik</label>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4">
                <a href="{{ route('admin.content.index') }}" class="rounded-full border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">Batal</a>
                <button type="submit" class="rounded-full bg-emerald-800 px-6 py-2.5 text-sm font-semibold text-white hover:bg-emerald-900">
                    {{ $post ? 'Simpan Perubahan' : 'Simpan Konten' }}
                </button>
            </div>
        </form>
    </div>
</body>
</html>
