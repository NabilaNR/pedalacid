<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(): View
    {
        return view('admin.articles.index', ['articles' => Article::orderByDesc('published_on')->orderByDesc('id')->paginate(20)]);
    }

    public function create(): View
    {
        return view('admin.articles.form', ['article' => new Article(['published_on' => now(), 'scene' => 'alps', 'is_published' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $article = Article::create($this->validated($request));

        return redirect()->route('admin.articles.edit', $article)->with('ok', 'Story created.');
    }

    public function edit(Article $article): View
    {
        return view('admin.articles.form', compact('article'));
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        $article->update($this->validated($request, $article));

        return redirect()->route('admin.articles.edit', $article)->with('ok', 'Story saved.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $article->delete();

        return redirect()->route('admin.articles.index')->with('ok', "“{$article->title}” deleted.");
    }

    protected function validated(Request $request, ?Article $article = null): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => ['required', 'string', 'max:80', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('articles')->ignore($article?->id)],
            'kicker' => 'required|string|max:60',
            'published_on' => 'required|date',
            'scene' => ['required', Rule::in(array_keys(Article::SCENES))],
            'excerpt' => 'required|string|max:500',
            'body' => 'required|string|max:50000',
        ], ['slug.regex' => 'Use lowercase letters, numbers and dashes only.']);
        $data['is_published'] = $request->boolean('is_published');

        return $data;
    }
}
