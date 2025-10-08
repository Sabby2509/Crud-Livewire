<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{

   public function __construct()
   {
    $this->middleware('auth')->except('show');
   }

    public function create()
    {
        return view('articles.create');
    }

    public function edit(Article $article)
    {
        return view('articles.edit', compact('article'));
    }

    public function show(Article $article)
    {
        return view('articles.show', compact('article'));
    }

}

