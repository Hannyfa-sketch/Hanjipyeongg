@extends('layouts.app')

@section('title', 'Beranda - Portal Berita')

@section('content')
<div class="container">
    <!-- Berita Utama -->
    @if($featuredArticle)
    <div class="row mb-5">
        <div class="col-12">
            <div class="card shadow-lg border-0">
                <div class="row g-0">
                    <div class="col-md-6">
                        @if($featuredArticle->image)
                        <img src="{{ $featuredArticle->image }}" class="img-fluid rounded-start" style="height: 400px; object-fit: cover; width: 100%;" alt="{{ $featuredArticle->title }}">
                        @endif
                    </div>
                    <div class="col-md-6">
                        <div class="card-body p-4">
                            <span class="badge bg-danger mb-2">BERITA UTAMA</span>
                            <h2 class="card-title mb-3">{{ $featuredArticle->title }}</h2>
                            <p class="card-text">{{ Str::limit(strip_tags($featuredArticle->content), 250) }}</p>
                            <div class="article-meta mb-3">
                                <i class="far fa-user"></i> {{ $featuredArticle->author->name }} | 
                                <i class="far fa-clock"></i> {{ $featuredArticle->published_at->diffForHumans }}
                            </div>
                            <a href="{{ route('articles.show', $featuredArticle->slug) }}" class="btn btn-primary">
                                Baca Selengkapnya <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Berita Terbaru -->
    <div class="row mb-4">
        <div class="col-12">
            <h3 class="border-bottom pb-2 mb-4">
                <i class="fas fa-fire text-danger"></i> Berita Terbaru
            </h3>
        </div>
    </div>

    <div class="row">
    @foreach($latestArticles as $article)
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
            <img src="{{ $article->image }}" class="card-img-top article-image" alt="{{ $article->title }}">
            <div class="card-body d-flex flex-column">
                <div class="mb-2">
                    <span class="category-badge">{{ $article->category->name }}</span>
                </div>
                <h5 class="card-title">
                    <a href="{{ route('articles.show', $article->slug) }}" class="text-decoration-none text-dark">
                        {{ Str::limit($article->title, 60) }}
                    </a>
                </h5>
                <p class="card-text text-muted">
                    {{ Str::limit(strip_tags($article->content), 100) }}
                </p>
                <div class="mt-auto">
                    <div class="article-meta">
                        <i class="far fa-user"></i> {{ $article->author->name }} | 
                        <i class="far fa-clock"></i> {{ $article->published_at->diffForHumans }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

    <!-- Berita Berdasarkan Kategori -->
    <div class="row mt-5">
        <div class="col-12">
            <h3 class="border-bottom pb-2 mb-4">
                <i class="fas fa-list"></i> Kategori Populer
            </h3>
        </div>
    </div>

    <div class="row">
        @foreach($categories as $category)
        <div class="col-md-3 mb-4">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <i class="fas fa-folder fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">{{ $category->name }}</h5>
                    <p class="text-muted">{{ $category->articles_count }} Artikel</p>
                    <a href="{{ route('categories.show', $category->slug) }}" class="btn btn-outline-primary btn-sm">
                        Lihat Semua
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection