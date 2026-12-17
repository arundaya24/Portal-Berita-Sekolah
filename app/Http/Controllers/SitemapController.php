<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $categories = Category::orderBy('name')->get();
        $editors = User::orderBy('name')->get(['username', 'updated_at']);
        $articles = Article::published()
            ->latest('updated_at')
            ->get(['slug', 'updated_at', 'published_at']);

        $content = view('sitemap', compact('categories', 'editors', 'articles'))->render();

        return response($content, 200)
            ->header('Content-Type', 'application/xml; charset=utf-8');
    }

    public function feed(): Response
    {
        $articles = Article::with(['category', 'author'])
            ->published()
            ->latest('published_at')
            ->take(20)
            ->get();

        $content = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . view('feed', compact('articles'))->render();

        return response($content, 200)
            ->header('Content-Type', 'application/rss+xml; charset=utf-8');
    }
}
