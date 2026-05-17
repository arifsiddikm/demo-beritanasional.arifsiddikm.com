<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_articles' => Article::count(),
            'published' => Article::where('status', 'published')->count(),
            'draft' => Article::where('status', 'draft')->count(),
            'total_views' => Article::sum('views'),
            'total_categories' => Category::count(),
            'total_tags' => Tag::count(),
            'total_users' => User::count(),
        ];

        $recentArticles = Article::with(['category', 'user'])
            ->latest()->take(7)->get();

        $popularArticles = Article::with(['category'])
            ->orderBy('views', 'desc')->take(5)->get();

        $topCategories = Category::withCount(['articles' => fn($q) => $q->where('status', 'published')])
            ->orderBy('articles_count', 'desc')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentArticles', 'popularArticles', 'topCategories'));
    }
}
