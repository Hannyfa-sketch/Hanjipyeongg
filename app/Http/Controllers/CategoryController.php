<?php

namespace App\Http\Controllers;

class CategoryController extends Controller
{
    public function show($slug)
    {
        $category = (object)['name' => ucfirst($slug), 'description' => 'Deskripsi kategori'];
        $articles = [];
        $popularArticles = [];
        $categories = [];

        return view('categories.show', compact(
            'category',
            'articles',
            'popularArticles',
            'categories'
        ));
    }
}
