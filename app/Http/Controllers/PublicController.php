<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        $featuredArticles = Article::with(['category', 'author'])
            ->published()
            ->featured()
            ->latest('published_at')
            ->take(3)
            ->get();

        $featuredIds = $featuredArticles->pluck('id');

        $latestArticles = Article::with(['category', 'author'])
            ->published()
            ->when($featuredIds->isNotEmpty(), fn ($q) => $q->whereNotIn('id', $featuredIds))
            ->latest('published_at')
            ->take(6)
            ->get();

        // Fallback jika semua berita berstatus featured
        if ($latestArticles->isEmpty()) {
            $latestArticles = Article::with(['category', 'author'])
                ->published()
                ->latest('published_at')
                ->take(6)
                ->get();
        }

        $upcomingAgendas = Agenda::where('status', 'upcoming')
            ->orderBy('event_date', 'asc')
            ->take(4)
            ->get();

        $featuredEditors = User::where('is_featured', true)
            ->with('category')
            ->withCount(['articles' => fn ($q) => $q->published()])
            ->orderBy('name')
            ->take(4)
            ->get();

        $categories = Category::withCount(['articles' => fn ($q) => $q->published()])
            ->orderBy('name')
            ->get();

        return view('public.home', compact(
            'featuredArticles',
            'latestArticles',
            'upcomingAgendas',
            'featuredEditors',
            'categories'
        ));
    }

    public function articles(Request $request): View
    {
        $search = $request->query('q');

        $articles = Article::with(['category', 'author'])
            ->published()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('excerpt', 'like', "%{$search}%");
                });
            })
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        return view('public.articles.index', compact('articles', 'search'));
    }

    public function category(Category $category): View
    {
        $articles = Article::with(['category', 'author'])
            ->published()
            ->where('category_id', $category->id)
            ->latest('published_at')
            ->paginate(9);

        return view('public.articles.category', compact('category', 'articles'));
    }

    public function editor(User $user): View
    {
        $user->load('category');

        $articlesQuery = Article::with(['category', 'author'])
            ->published()
            ->when(
                $user->category_id,
                fn ($q) => $q->where('category_id', $user->category_id),
                fn ($q) => $q->where('user_id', $user->id)
            );

        $publishedCount = (clone $articlesQuery)->count();

        $articles = $articlesQuery
            ->latest('published_at')
            ->paginate(9);

        return view('public.editors.show', compact('user', 'publishedCount', 'articles'));
    }

    public function show(Article $article): View
    {
        if ($article->status !== 'published') {
            abort(404);
        }

        $article->increment('views');
        $article->load(['category', 'author']);

        $relatedArticles = Article::with(['category', 'author'])
            ->published()
            ->where('category_id', $article->category_id)
            ->where('id', '!=', $article->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('public.articles.show', compact('article', 'relatedArticles'));
    }

    public function agendas(): View
    {
        $upcomingAgendas = Agenda::where('status', 'upcoming')
            ->orderBy('event_date', 'asc')
            ->get();

        $completedAgendas = Agenda::where('status', 'completed')
            ->orderBy('event_date', 'desc')
            ->take(6)
            ->get();

        return view('public.agendas.index', compact('upcomingAgendas', 'completedAgendas'));
    }
}
