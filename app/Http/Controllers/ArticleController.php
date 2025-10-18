<?php

namespace App\Http\Controllers;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = [];
        $popularArticles = [];
        $categories = [];

        return view('articles.index', compact(
            'articles',
            'popularArticles',
            'categories'
        ));
    }

    public function show($slug)
    {
        $article = null;
        $relatedArticles = [];
        $popularArticles = [];
        $categories = [];

        return view('articles.show', compact(
            'article',
            'relatedArticles',
            'popularArticles',
            'categories'
        ));
    }
}
