<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\thread;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request)
    {
        $credentials = $request->validate([
            'content' => 'required',
            'thread_id' => 'required',
            'user' => 'required'
        ]);
        try {
            Comment::create([
                'content' => $request->content,
                'thread_id' => $request->thread_id,
                'comment_user_id' => $request->user
            ]);
            return redirect()->route('thread.show', ['thread' => $request->thread_id])
                ->with('success', 'comment added successfully');
        } catch (\Exception $e) {
            dd($e->getMessage());
        }
    }
}
