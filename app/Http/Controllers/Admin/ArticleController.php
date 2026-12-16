<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ArticleController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request): View
    {
        $user = Auth::user();
        $status = $request->query('status');
        $search = $request->query('q');

        $query = Article::with(['category', 'author'])
            ->latest('updated_at');

        // Editor hanya melihat berita miliknya sendiri
        if ($user->isEditor()) {
            $query->where('user_id', $user->id);
        }

        if (in_array($status, ['published', 'draft'], true)) {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where('title', 'like', '%' . $search . '%');
        }

        $articles = $query->paginate(10)->withQueryString();

        return view('admin.articles.index', compact('articles', 'status', 'search'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.articles.form', [
            'article' => new Article(),
            'categories' => $categories,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateArticle($request);

        $slug = $this->generateUniqueSlug($validated['title']);
        $thumbnailPath = null;

        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('articles', 'public');
        }

        $isFeatured = Auth::user()->isAdmin() ? $request->boolean('is_featured') : false;

        $article = Article::create([
            'user_id' => Auth::id(),
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => $slug,
            'excerpt' => $validated['excerpt'],
            'content' => $validated['content'],
            'thumbnail' => $thumbnailPath,
            'status' => $validated['status'],
            'is_featured' => $isFeatured,
            'published_at' => $validated['status'] === 'published' ? now() : null,
        ]);

        $actionLabel = $article->status === 'published' ? 'Menerbitkan berita: ' : 'Menyimpan draf berita: ';
        ActivityLog::record('create_article', $actionLabel . $article->title, $article);

        return redirect()->route('admin.articles.index')
            ->with('success', $article->status === 'published' ? 'Berita berhasil diterbitkan.' : 'Draf berita berhasil disimpan.');
    }

    public function preview(Article $article): View
    {
        $this->authorize('view', $article);

        $article->load(['category', 'author']);

        $relatedArticles = Article::with(['category', 'author'])
            ->published()
            ->where('category_id', $article->category_id)
            ->where('id', '!=', $article->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        $isPreview = true;

        return view('public.articles.show', compact('article', 'relatedArticles', 'isPreview'));
    }

    public function edit(Article $article): View
    {
        $this->authorize('update', $article);

        $categories = Category::orderBy('name')->get();
        return view('admin.articles.form', compact('article', 'categories'));
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        $this->authorize('update', $article);

        $validated = $this->validateArticle($request, $article->id);

        $slug = $article->title !== $validated['title']
            ? $this->generateUniqueSlug($validated['title'], $article->id)
            : $article->slug;

        $thumbnailPath = $article->thumbnail;
        if ($request->hasFile('thumbnail')) {
            if ($article->thumbnail && Storage::disk('public')->exists($article->thumbnail)) {
                Storage::disk('public')->delete($article->thumbnail);
            }
            $thumbnailPath = $request->file('thumbnail')->store('articles', 'public');
        }

        $publishedAt = $article->published_at;
        if ($validated['status'] === 'published' && !$publishedAt) {
            $publishedAt = now();
        } elseif ($validated['status'] === 'draft') {
            $publishedAt = null;
        }

        $isFeatured = Auth::user()->isAdmin()
            ? $request->boolean('is_featured')
            : $article->is_featured;

        $article->update([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => $slug,
            'excerpt' => $validated['excerpt'],
            'content' => $validated['content'],
            'thumbnail' => $thumbnailPath,
            'status' => $validated['status'],
            'is_featured' => $isFeatured,
            'published_at' => $publishedAt,
        ]);

        ActivityLog::record('update_article', 'Memperbarui berita: ' . $article->title, $article);

        return redirect()->route('admin.articles.index')
            ->with('success', 'Perubahan berita berhasil disimpan.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $this->authorize('delete', $article);

        $title = $article->title;

        if ($article->thumbnail && Storage::disk('public')->exists($article->thumbnail)) {
            Storage::disk('public')->delete($article->thumbnail);
        }

        $article->delete();

        ActivityLog::record('delete_article', 'Menghapus berita: ' . $title);

        return redirect()->route('admin.articles.index')
            ->with('success', 'Berita "' . $title . '" berhasil dihapus.');
    }

    private function validateArticle(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'category_id' => ['required', 'exists:categories,id'],
            'excerpt' => ['required', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', Rule::in(['draft', 'published'])],
        ], [
            'title.required' => 'Judul berita wajib diisi.',
            'category_id.required' => 'Silakan pilih kategori berita.',
            'excerpt.required' => 'Ringkasan berita wajib diisi untuk cuplikan halaman depan dan SEO.',
            'content.required' => 'Isi berita tidak boleh kosong.',
            'thumbnail.image' => 'File sampul harus berupa gambar.',
            'thumbnail.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug;
        $counter = 2;

        while (
            Article::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter++;
        }

        return $slug;
    }
}
