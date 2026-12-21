<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(): View
    {
        return view('admin.pages.index', ['pages' => Page::orderBy('position')->get()]);
    }

    public function create(): View
    {
        return view('admin.pages.form', ['page' => new Page(['position' => (int) Page::max('position') + 1])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $page = Page::create($this->validated($request));

        return redirect()->route('admin.pages.edit', $page)->with('ok', 'Page created.');
    }

    public function edit(Page $page): View
    {
        return view('admin.pages.form', compact('page'));
    }

    public function update(Request $request, Page $page): RedirectResponse
    {
        $page->update($this->validated($request, $page));

        return redirect()->route('admin.pages.edit', $page)->with('ok', 'Page saved.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        abort_if($page->isCore(), 403, 'This page is linked from the footer and cannot be deleted.');
        $page->delete();

        return redirect()->route('admin.pages.index')->with('ok', "“{$page->title}” deleted.");
    }

    protected function validated(Request $request, ?Page $page = null): array
    {
        $rules = [
            'title' => 'required|string|max:255',
            'nav_label' => 'required|string|max:40',
            'body' => 'required|string|max:100000',
            'position' => 'nullable|integer|min:0|max:65000',
        ];
        // The address of footer-linked pages stays fixed.
        if (! $page?->isCore()) {
            $rules['key'] = ['required', 'string', 'max:40', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('pages')->ignore($page?->id)];
        }
        $data = $request->validate($rules, ['key.regex' => 'Use lowercase letters, numbers and dashes only.']);
        $data['position'] = (int) ($data['position'] ?? 0);

        return $data;
    }
}
