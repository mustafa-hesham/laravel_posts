<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class PostController extends Controller
{
    use AuthorizesRequests;

    public function create(Request $request)
    {
        $fields = $request->validate([
            'title' => 'required|string',
            'body' => 'required|string'
        ]);

        $fields = array_map('strip_tags', $fields);

        $fields['user_id'] = auth()->guard()->id();

        Post::create($fields);

        return redirect('/');
    }

    public function delete(Post $post)
    {
        $this->authorize('delete', $post);

        $post->delete();
        return redirect('/');
    }
}
