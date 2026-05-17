<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredArticles = Article::with(['category', 'user'])
            ->published()->featured()->latest('published_at')->take(5)->get();

        $breakingNews = Article::published()->breaking()->latest('published_at')->take(5)->get();

        $latestArticles = Article::with(['category', 'user'])
            ->published()->latest('published_at')->take(12)->get();

        $popularArticles = Article::with(['category'])
            ->published()->orderBy('views', 'desc')->take(6)->get();

        $categories = Category::where('is_active', true)->orderBy('order')->get();

        $categoryArticles = [];
        foreach ($categories->take(4) as $category) {
            $categoryArticles[$category->id] = Article::with(['category'])
                ->where('category_id', $category->id)
                ->published()->latest('published_at')->take(4)->get();
        }

        return view('frontend.home', compact(
            'featuredArticles', 'breakingNews', 'latestArticles',
            'popularArticles', 'categories', 'categoryArticles'
        ));
    }

    public function show(string $slug)
    {
        $article = Article::with(['category', 'user', 'tags'])
            ->published()->where('slug', $slug)->firstOrFail();

        $article->incrementViews();

        $relatedArticles = Article::with(['category'])
            ->where('category_id', $article->category_id)
            ->where('id', '!=', $article->id)
            ->published()->latest('published_at')->take(4)->get();

        $categories = Category::where('is_active', true)->orderBy('order')->get();

        $popularArticles = Article::published()->orderBy('views', 'desc')->take(5)->get();

        return view('frontend.article', compact('article', 'relatedArticles', 'categories', 'popularArticles'));
    }

    public function category(string $slug)
    {
        $category = Category::where('slug', $slug)->where('is_active', true)->firstOrFail();

        $articles = Article::with(['category', 'user'])
            ->where('category_id', $category->id)
            ->published()->latest('published_at')->paginate(12);

        $categories = Category::where('is_active', true)->orderBy('order')->get();
        $popularArticles = Article::published()->orderBy('views', 'desc')->take(5)->get();

        return view('frontend.category', compact('category', 'articles', 'categories', 'popularArticles'));
    }

    public function tag(string $slug)
    {
        $tag = Tag::where('slug', $slug)->firstOrFail();

        $articles = Article::with(['category', 'user'])
            ->whereHas('tags', fn($q) => $q->where('slug', $slug))
            ->published()->latest('published_at')->paginate(12);

        $categories = Category::where('is_active', true)->orderBy('order')->get();

        return view('frontend.tag', compact('tag', 'articles', 'categories'));
    }

    public function search(Request $request)
    {
        $query = $request->get('q', '');

        $articles = Article::with(['category', 'user'])
            ->published()
            ->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('excerpt', 'like', "%{$query}%")
                  ->orWhere('content', 'like', "%{$query}%");
            })
            ->latest('published_at')->paginate(12);

        $categories = Category::where('is_active', true)->orderBy('order')->get();

        return view('frontend.search', compact('articles', 'query', 'categories'));
    }
}
