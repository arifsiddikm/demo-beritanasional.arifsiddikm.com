@extends('layouts.frontend')
@section('title', $category->name . ' - BeritaNasional')
@section('meta_description', 'Berita ' . $category->name . ' terkini dan terpercaya di BeritaNasional.')
@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex items-center gap-3 mb-6">
        <div class="w-1.5 h-8 rounded-full" style="background-color: {{ $category->color }}"></div>
        <div>
            <h1 class="text-2xl font-bold font-heading text-gray-800">{{ $category->name }}</h1>
            @if($category->description)<p class="text-sm text-gray-500">{{ $category->description }}</p>@endif
        </div>
    </div>
    <div class="flex gap-7">
        <div class="flex-1 min-w-0">
            @if($articles->isEmpty())
            <div class="text-center py-16 text-gray-400">
                <p class="text-lg">Belum ada berita di kategori ini.</p>
            </div>
            @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
                @foreach($articles as $article)
                <a href="{{ route('article.show', $article->slug) }}" class="article-card group flex gap-4 bg-white rounded-xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-md transition p-3">
                    <div class="w-28 h-20 flex-shrink-0 rounded-lg overflow-hidden">
                        <img src="{{ $article->thumbnail_url }}" alt="{{ $article->title }}" class="article-thumb w-full h-full object-cover">
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="font-bold text-gray-800 text-sm leading-snug line-clamp-2 group-hover:text-primary transition">{{ $article->title }}</h3>
                        <div class="flex items-center gap-2 mt-2 text-xs text-gray-400">
                            <span>{{ $article->user->name }}</span>
                            <span>·</span>
                            <span>{{ $article->published_at?->diffForHumans() }}</span>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
            {{ $articles->links() }}
            @endif
        </div>
        <aside class="hidden lg:block w-72 flex-shrink-0 space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <h3 class="font-bold text-gray-800 text-sm mb-4 pb-2 border-b border-gray-100">Semua Kategori</h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($categories as $cat)
                    <a href="{{ route('category.show', $cat->slug) }}" class="text-xs font-semibold px-3 py-1.5 rounded-full text-white hover:opacity-80 transition" style="background-color: {{ $cat->color }}">{{ $cat->name }}</a>
                    @endforeach
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <h3 class="font-bold text-gray-800 text-sm mb-4 pb-2 border-b border-gray-100">Terpopuler</h3>
                <div class="space-y-3">
                    @foreach($popularArticles as $i => $pop)
                    <a href="{{ route('article.show', $pop->slug) }}" class="group flex gap-3 items-start">
                        <span class="text-2xl font-bold text-gray-100 leading-none w-6 flex-shrink-0 font-heading">{{ $i+1 }}</span>
                        <h4 class="text-xs font-semibold text-gray-700 line-clamp-2 group-hover:text-primary transition">{{ $pop->title }}</h4>
                    </a>
                    @endforeach
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection
