<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function store(Post $post, Request $request)
    {
        $cookieName = 'liked_posts';

        // bestaande cookie uitlezen (array van post-ids)
        $liked = collect(json_decode($request->cookie($cookieName, '[]'), true));

        // als al geliked: gewoon terug naar de pagina, niets doen
        if ($liked->contains($post->id)) {
            return back();
        }

        // teller +1
        $post->increment('likes_count');

        // id toevoegen aan cookie-lijst
        $liked->push($post->id);

        // redirect back mét cookie (1 jaar geldig)
        return back()->withCookie(
            cookie(
                $cookieName,
                $liked->unique()->values()->toJson(),
                60 * 24 * 365 // minuten
            )
        );
    }
}
