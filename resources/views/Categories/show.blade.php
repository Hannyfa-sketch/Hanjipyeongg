@extends('layouts.app')

@section('title', 'Kategori: ' . $category->name . ' - Portal Berita')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="border-bottom pb-2">
                <i class="fas fa-folder"></i> Kategori: {{ $category->name }}
            </h2>
            <p class="text-muted">{{ $category->description ?? 'Berita terkait ' . $category->name }}</p>
        </div>
    </div>

    @if($articles->count() > 0)
    <div class="row">
        @foreach($articles as $article)
        <div class="col-md-4 mb-4">
            @include('components.article-card', ['article' => $article])
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="row">
        <div class="col-12 d-flex justify-content-center">
            {{ $articles->links() }}
        </div>
    </div>
    @else
    <div class="alert alert-info">
        <i class="fas fa-info-circle"></i> Belum ada berita dalam kategori ini.
    </div>
    @endif
</div>
@endsection