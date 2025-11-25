<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LikeCommentController extends Controller
{
    //
    public function store(Comment $comment, Request $request)
    {
        $cookieName = 'liked_comments';

        // Bestaande likes uit de cookie halen (array van ids)
        $likedIds = collect(json_decode($request->cookie($cookieName, '[]'), true));

        // Als deze reactie al geliked is in deze browser: niks doen, gewoon terug
        if ($likedIds->contains($comment->id)) {
            return back()->with('status', 'Je hebt deze reactie al geliked.');
        }

        // Als je ooit een echte user-pivot wilt bijhouden, kan dat hier:
        if ($request->user()) {
            // bv:
             DB::table('comment_likes')->updateOrInsert([
                 'user_id'    => $request->user()->id,
                 'comment_id' => $comment->id,
             ]);
        }

        // Snelle teller op de comment zelf
        $comment->increment('likes_count');

        // Id toevoegen aan de cookie-set
        $likedIds->push($comment->id);

        return back()
            ->with('status', 'Bedankt voor je like!')
            ->cookie(
                $cookieName,
                $likedIds->unique()->values()->toJson(),
                60 * 24 * 365 // 1 jaar
            );
    }
}
