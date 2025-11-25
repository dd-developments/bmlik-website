<?php

namespace App\Http\Controllers;

use App\Models\Forum\Comment;
use App\Models\Forum\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class PostController extends Controller
{
    public function show(Post $post, Request $request): View
    {
        abort_unless(
            $post->published
            && $post->published_at
            && $post->published_at->isPast(),
            404
        );

        $key = 'post_view_'.$post->id.'_'.sha1($request->ip().$request->userAgent());

        if (! Cache::has($key)) {
            $post->increment('views');
            Cache::put($key, true, now()->addMinutes(30));
        }

        $comments = $post->comments()
            ->where('approved', true)
            ->latest()
            ->get();

        return view('pages.posts.show', compact('post','comments'));
    }

    public function storeComment(Post $post, Request $request)
    {
        $data = $request->validate([
            'content'      => ['required','string','min:3'],
            'author_name'  => ['nullable','string','max:120'],
            'author_email' => ['nullable','email','max:190'],
            'parent_id'    => ['nullable','exists:comments,id'],
        ]);

        if ($request->user()) {
            $data['user_id'] = $request->user()->id;
        }

        $data['post_id']  = $post->id;
        $data['approved'] = true;

        Comment::create($data);

        return back()->with('status','Bedankt voor je reactie!');
    }



}
