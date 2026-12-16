<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Agenda;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        // Data Panel 1: Sekilas
        if ($user->isAdmin()) {
            $glance = [
                'published_articles' => Article::where('status', 'published')->count(),
                'draft_articles' => Article::where('status', 'draft')->count(),
                'categories_count' => Category::count(),
                'upcoming_agendas' => Agenda::where('status', 'upcoming')->count(),
                'editors_count' => User::where('role', 'editor')->count(),
            ];

            $activities = ActivityLog::with('user')
                ->latest()
                ->take(8)
                ->get();

            $recentDrafts = Article::with('category')
                ->where('status', 'draft')
                ->latest('updated_at')
                ->take(4)
                ->get();
        } else {
            $glance = [
                'published_articles' => Article::where('user_id', $user->id)->where('status', 'published')->count(),
                'draft_articles' => Article::where('user_id', $user->id)->where('status', 'draft')->count(),
                'categories_count' => Category::count(),
                'upcoming_agendas' => Agenda::where('status', 'upcoming')->count(),
                'editors_count' => null,
            ];

            $activities = ActivityLog::with('user')
                ->where('user_id', $user->id)
                ->latest()
                ->take(8)
                ->get();

            $recentDrafts = Article::with('category')
                ->where('user_id', $user->id)
                ->where('status', 'draft')
                ->latest('updated_at')
                ->take(4)
                ->get();
        }

        $categories = Category::orderBy('name')->get();

        return view('admin.dashboard', compact('glance', 'activities', 'recentDrafts', 'categories'));
    }

    public function quickDraft(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'category_id' => ['required', 'exists:categories,id'],
            'content' => ['required', 'string', 'max:5000'],
        ], [
            'title.required' => 'Judul draf cepat wajib diisi.',
            'category_id.required' => 'Pilih kategori untuk draf cepat.',
            'content.required' => 'Catatan isi draf tidak boleh kosong.',
        ]);

        $baseSlug = Str::slug($validated['title']);
        $slug = $baseSlug;
        $counter = 2;
        while (Article::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        $article = Article::create([
            'user_id' => Auth::id(),
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => $slug,
            'excerpt' => Str::limit(strip_tags($validated['content']), 160),
            'content' => $validated['content'],
            'status' => 'draft',
            'is_featured' => false,
        ]);

        ActivityLog::record('quick_draft', 'Menyimpan draf cepat: ' . $article->title, $article);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Draf cepat "' . $article->title . '" berhasil disimpan.');
    }
}
