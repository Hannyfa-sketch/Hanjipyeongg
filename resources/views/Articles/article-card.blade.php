<div class="card h-100 shadow-sm">
    @if($article->image)
    <img src="{{ asset('storage/' . $article->image) }}" class="card-img-top article-image" alt="{{ $article->title }}">
    @else
    <img src="https://via.placeholder.com/400x200?text=No+Image" class="card-img-top article-image" alt="No Image">
    @endif
    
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
                <i class="far fa-clock"></i> {{ $article->published_at->diffForHumans() }}
            </div>
        </div>
    </div>
</div>
