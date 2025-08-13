<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use Carbon\Carbon;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $query = Article::where('status', 'published')
            ->whereNotNull('published_at');

        // Filter by category if provided
        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->category);
        }

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('title', 'like', "%{$searchTerm}%")
                  ->orWhere('content', 'like', "%{$searchTerm}%");
            });
        }

        $articles = $query->orderBy('published_at', 'desc')
            ->paginate(9);

        // Get categories for filter
        $categories = Article::where('status', 'published')
            ->select('category')
            ->distinct()
            ->pluck('category');

        return view('articles.index', compact('articles', 'categories'));
    }

    public function show($id)
    {
        $article = Article::where('status', 'published')
            ->whereNotNull('published_at')
            ->findOrFail($id);

        // Get related articles (same category, exclude current)
        $relatedArticles = Article::where('status', 'published')
            ->whereNotNull('published_at')
            ->where('category', $article->category)
            ->where('id', '!=', $article->id)
            ->orderBy('published_at', 'desc')
            ->take(4)
            ->get();

        // Get recent articles for sidebar
        $recentArticles = Article::where('status', 'published')
            ->whereNotNull('published_at')
            ->where('id', '!=', $article->id)
            ->orderBy('published_at', 'desc')
            ->take(5)
            ->get();

        return view('articles.show', compact('article', 'relatedArticles', 'recentArticles'));
    }
}
