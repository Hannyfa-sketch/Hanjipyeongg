@extends('layouts.app')

@section('title', 'Semua Berita - Portal Berita')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="border-bottom pb-2">
                <i class="fas fa-newspaper"></i> 
                @if(request('search'))
                    Hasil Pencarian: "{{ request('search') }}"
                @else
                    Semua Berita
                @endif
            </h2>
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
        <i class="fas fa-info-circle"></i> Tidak ada berita yang ditemukan.
    </div>
    @endif
</div>
@endsection
