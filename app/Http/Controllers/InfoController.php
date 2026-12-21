<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\View\View;

class InfoController extends Controller
{
    public function __invoke(Page $page): View
    {
        return view('info.show', ['page' => $page, 'pages' => Page::orderBy('position')->get(['key', 'nav_label'])]);
    }
}
