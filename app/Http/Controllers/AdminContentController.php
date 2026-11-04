<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminContentController extends Controller
{
    protected array $contentTypes = [
        'berita' => 'Berita',
        'rubrik' => 'Rubrik',
        'kegiatan-santri' => 'Kegiatan Santri',
        'keislaman' => 'Keislaman',
    ];

    public function index()
    {
        $this->seedCategories();

        $categories = Category::with('posts')->orderBy('name')->get();
        $posts = Post::with('category')->latest('published_at')->latest()->get();

        return view('admin.content.index', [
            'categories' => $categories,
            'posts' => $posts,
            'contentTypes' => $this->contentTypes,
        ]);
    }

    public function create()
    {
        $this->seedCategories();

        return view('admin.content.form', [
            'post' => null,
            'categories' => Category::orderBy('name')->get(),
            'contentTypes' => $this->contentTypes,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validatePost($request);

        Post::create([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => $this->slugify($validated['title'], $validated['category_id']),
            'excerpt' => $validated['excerpt'] ?? null,
            'body' => $validated['body'] ?? null,
            'image' => $validated['image'] ?? null,
            'is_published' => $validated['is_published'] ?? false,
            'published_at' => $validated['published_at'] ?? now(),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return redirect()->route('admin.content.index')->with('success', 'Konten berhasil ditambahkan.');
    }

    public function edit(Post $post)
    {
        $this->seedCategories();

        return view('admin.content.form', [
            'post' => $post,
            'categories' => Category::orderBy('name')->get(),
            'contentTypes' => $this->contentTypes,
        ]);
    }

    public function update(Request $request, Post $post)
    {
        $validated = $this->validatePost($request, $post);

        $post->update([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => $this->slugify($validated['title'], $validated['category_id'], $post->id),
            'excerpt' => $validated['excerpt'] ?? null,
            'body' => $validated['body'] ?? null,
            'image' => $validated['image'] ?? null,
            'is_published' => $validated['is_published'] ?? false,
            'published_at' => $validated['published_at'] ?? $post->published_at ?? now(),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return redirect()->route('admin.content.index')->with('success', 'Konten berhasil diperbarui.');
    }

    public function destroy(Post $post)
    {
        $post->delete();

        return redirect()->route('admin.content.index')->with('success', 'Konten berhasil dihapus.');
    }

    protected function seedCategories(): void
    {
        foreach ($this->contentTypes as $slug => $name) {
            Category::firstOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'type' => $slug]
            );
        }
    }

    protected function validatePost(Request $request, ?Post $post = null): array
    {
        return $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string'],
            'body' => ['nullable', 'string'],
            'image' => ['nullable', 'string', 'max:255'],
            'published_at' => ['nullable', 'date'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_published' => ['nullable', 'boolean'],
        ]);
    }

    protected function slugify(string $title, int $categoryId, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base ?: 'konten';

        $exists = Post::where('category_id', $categoryId)
            ->where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists();

        if (! $exists) {
            return $slug;
        }

        return $slug.'-'.time();
    }
}
