<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Konten - Nurul Jadid</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-100 text-slate-800">
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-8 flex flex-col gap-4 rounded-3xl bg-gradient-to-r from-emerald-900 via-emerald-800 to-green-700 p-8 text-white shadow-lg md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-emerald-100">Admin Panel</p>
                <h1 class="mt-2 text-3xl font-extrabold">Kelola Konten</h1>
            </div>
            <a href="{{ route('admin.content.create') }}" class="inline-flex items-center justify-center rounded-full bg-white px-5 py-2.5 text-sm font-semibold text-emerald-900 shadow-sm transition hover:bg-emerald-50">
                + Tambah Konten
            </a>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        <div class="mb-8 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            @foreach ($contentTypes as $slug => $title)
                @php
                    $total = $categories->firstWhere('slug', $slug)?->posts->count() ?? 0;
                @endphp
                <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-slate-400">{{ $title }}</p>
                    <h3 class="mt-3 text-3xl font-extrabold text-slate-900">{{ $total }}</h3>
                    <p class="mt-1 text-sm text-slate-500">item aktif</p>
                </div>
            @endforeach
        </div>

        <div class="space-y-8">
            @foreach ($contentTypes as $slug => $title)
                @php
                    $category = $categories->firstWhere('slug', $slug);
                    $items = $category ? $category->posts->sortByDesc('published_at') : collect();
                @endphp

                <section class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm md:p-6">
                    <div class="mb-5 flex items-center justify-between gap-3">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.2em] text-emerald-700">{{ $title }}</p>
                            <h2 class="mt-1 text-2xl font-bold text-slate-900">{{ $title }}</h2>
                        </div>
                        <a href="{{ route('admin.content.create', ['type' => $slug]) }}" class="rounded-full bg-emerald-800 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-900">
                            + Tambah
                        </a>
                    </div>

                    @if ($items->isEmpty())
                        <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50 px-4 py-6 text-sm text-slate-500">
                            Belum ada konten untuk {{ strtolower($title) }}.
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-left text-sm text-slate-600">
                                <thead class="bg-slate-50 text-xs uppercase tracking-[0.12em] text-slate-500">
                                    <tr>
                                        <th class="px-4 py-3">Judul</th>
                                        <th class="px-4 py-3">Status</th>
                                        <th class="px-4 py-3">Terbit</th>
                                        <th class="px-4 py-3">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($items as $item)
                                        <tr class="border-t border-slate-100">
                                            <td class="px-4 py-4">
                                                <div class="font-semibold text-slate-800">{{ $item->title }}</div>
                                                <div class="mt-1 text-xs text-slate-400">{{ $item->slug }}</div>
                                            </td>
                                            <td class="px-4 py-4">
                                                <span class="inline-flex rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $item->is_published ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                                    {{ $item->is_published ? 'Published' : 'Draft' }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-4 text-slate-500">
                                                {{ $item->published_at ? $item->published_at->format('d M Y') : '-' }}
                                            </td>
                                            <td class="px-4 py-4">
                                                <div class="flex items-center gap-2">
                                                    <a href="{{ route('admin.content.edit', $item) }}" class="rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-200">Edit</a>
                                                    <form action="{{ route('admin.content.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus konten ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="rounded-full bg-red-100 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-200">Hapus</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </section>
            @endforeach
        </div>
    </div>
</body>
</html>
