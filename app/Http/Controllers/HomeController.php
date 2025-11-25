<?php

namespace App\Http\Controllers;

use App\Models\Post; // ✅ juiste model

class HomeController
{
    public function index()
    {
        $posts = Post::query()
            ->with(['category', 'author'])   // laat staan als die relaties bestaan
            ->published()                   // scope in je Post model
            ->latest('published_at')
            ->paginate(12);

        // ✅ kies de juiste view:
        // als je view heet resources/views/pages/home.blade.php
        return view('pages.home', compact('posts'));

        // als je view heet resources/views/home.blade.php, gebruik dan:
        // return view('home', compact('posts'));
    }
}
