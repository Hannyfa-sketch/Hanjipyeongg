<!-- Berita Populer -->
<div class="card shadow-sm mb-4">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0"><i class="fas fa-fire"></i> Berita Populer</h5>
    </div>
    <div class="card-body">
        @foreach($popularArticles ?? [] as $index => $popular)
        <div class="mb-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}">
            <div class="d-flex">
                <span class="badge bg-danger me-2" style="height: 25px;">{{ $index + 1 }}</span>
                <div>
                    <a href="{{ route('articles.show', $popular->slug) }}" class="text-decoration-none text-dark">
                        <strong>{{ Str::limit($popular->title, 60) }}</strong>
                    </a>
                    <div class="small text-muted">
                        {{ $popular->published_at->diffForHumans() }}
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Kategori -->
<div class="card shadow-sm">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0"><i class="fas fa-folder"></i> Kategori</h5>
    </div>
    <div class="card-body">
        <div class="list-group list-group-flush">
            @foreach($categories ?? [] as $category)
            <a href="{{ route('categories.show', $category->slug) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                {{ $category->name }}
                <span class="badge bg-primary rounded-pill">{{ $category->articles_count }}</span>
            </a>
            @endforeach
        </div>
    </div>
</div>
