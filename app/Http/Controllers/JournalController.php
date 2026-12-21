<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Product;
use Illuminate\View\View;

class JournalController extends Controller
{
    public function index(): View
    {
        return view('journal.index', ['journal' => Article::published()->get()]);
    }

    public function show(Article $article): View
    {
        abort_unless($article->is_published || auth()->user()?->is_admin, 404);

        return view('journal.show', [
            'j' => $article,
            'products' => Product::ordered()->where('collection', $article->collectionKey())->take(2)->get(),
        ]);
    }
}
