<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Berita')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .navbar-brand { font-weight: bold; font-size: 1.5rem; }
        .article-image { width: 100%; height: 200px; object-fit: cover; }
        .article-meta { color: #6c757d; font-size: 0.9rem; }
        .category-badge { background: #007bff; color: white; padding: 4px 12px; border-radius: 12px; font-size: 0.8rem; }
        footer { background: #343a40; color: white; padding: 30px 0; margin-top: 50px; }
    </style>
    @stack('styles')
</head>
<body>
    @include('components.navbar')
    
    <main class="py-4">
        @yield('content')
    </main>
    
    @include('components.footer')
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>