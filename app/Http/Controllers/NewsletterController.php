<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function __invoke(Request $request)
    {
        $data = $request->validate(['email' => 'required|email|max:255'], [
            'email.*' => 'Please enter a valid email.',
        ]);
        NewsletterSubscriber::firstOrCreate(['email' => strtolower($data['email'])]);

        return $this->respond($request, "You're on the list. Welcome to the early group.");
    }
}
