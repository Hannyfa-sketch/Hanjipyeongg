@extends('layouts.app')

@section('title', $article->title . ' - Portal Berita')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-lg-8">
            <!-- Artikel Utama -->
            <article class="card shadow-sm mb-4">
                <div class="card-body p-4">
                    <div class="mb-3">
                        <span class="category-badge">{{ $article->category->name }}</span>
                    </div>
                    
                    <h1 class="mb-3">{{ $article->title }}</h1>
                    
                    <div class="article-meta mb-4 pb-3 border-bottom">
                        <i class="far fa-user"></i> {{ $article->author->name }} | 
                        <i class="far fa-clock"></i> {{ $article->published_at->format('d M Y, H:i') }} WIB |
                        <i class="far fa-eye"></i> {{ $article->views ?? 0 }} views
                    </div>

                    @if($article->image)
                    <img src="{{ asset('storage/' . $article->image) }}" class="img-fluid rounded mb-4" alt="{{ $article->title }}">
                    @endif

                    <div class="article-content">
                        {!! nl2br(e($article->content)) !!}
                    </div>

                    <!-- Tags -->
                    @if($article->tags)
                    <div class="mt-4 pt-3 border-top">
                        <strong>Tags: </strong>
                        @foreach(explode(',', $article->tags) as $tag)
                        <span class="badge bg-secondary me-1">{{ trim($tag) }}</span>
                        @endforeach
                    </div>
                    @endif

                    <!-- Share Buttons -->
                    <div class="mt-4 pt-3 border-top">
                        <strong>Bagikan: </strong>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('articles.show', $article->slug)) }}" class="btn btn-sm btn-primary" target="_blank">
                            <i class="fab fa-facebook"></i> Facebook
                        </a>
                        <a href="https://twitter.com/intent/tweet?url={{ urlencode(route('articles.show', $article->slug)) }}&text={{ urlencode($article->title) }}" class="btn btn-sm btn-info text-white" target="_blank">
                            <i class="fab fa-twitter"></i> Twitter
                        </a>
                        <a href="https://wa.me/?text={{ urlencode($article->title . ' - ' . route('articles.show', $article->slug)) }}" class="btn btn-sm btn-success" target="_blank">
                            <i class="fab fa-whatsapp"></i> WhatsApp
                        </a>
                    </div>
                </div>
            </article>

            <!-- Artikel Terkait -->
            @if($relatedArticles->count() > 0)
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-newspaper"></i> Berita Terkait</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($relatedArticles as $related)
                        <div class="col-md-6 mb-3">
                            <div class="d-flex">
                                @if($related->image)
                                <img src="{{ asset('storage/' . $related->image) }}" class="rounded me-3" style="width: 100px; height: 70px; object-fit: cover;" alt="{{ $related->title }}">
                                @endif
                                <div>
                                    <a href="{{ route('articles.show', $related->slug) }}" class="text-decoration-none text-dark">
                                        <strong>{{ Str::limit($related->title, 50) }}</strong>
                                    </a>
                                    <div class="small text-muted">
                                        {{ $related->published_at->diffForHumans() }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            @include('components.sidebar')
        </div>
    </div>
</div>
@endsection