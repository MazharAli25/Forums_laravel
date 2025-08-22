<?php

namespace App\Http\Controllers;

use App\Models\thread;
use Illuminate\Http\Request;
use App\Models\Comment;

class ThreadController extends Controller
{
    // public function index(thread $thread)
    // {
    //     $thread = $thread->get();
    //     return view('threadlist', compact('threads'));

    // }

    // public function index(thread $thread)
    // {
    //   $mythreads= Thread::where('user_id', auth()->user->id)->get();
    //   return view('myprofile', compact('mythreads'));
    // }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validation = $request->validate([
            'questTitle' => 'required|max:255',
            'questContent' => 'required',
            'cat_id' => 'required',
            'user_id' => 'required',
        ]);

        thread::create([
            'title' => $validation['questTitle'],
            'user_id' => $validation['user_id'],
            'content' => $validation['questContent'],
            'thread_category_id' => $request->input('cat_id'),
        ]);

        return redirect()->route('threadlist', ['id' => $request->input('cat_id')])
            ->with('success', 'Thread created successfully.');
    }

    public function show(thread $thread)
    {
        $thread = thread::with(['user', 'category'])->findOrFail($thread->id);
        $thread->load(['comments.user', 'user', 'category']);

        return view('thread', [
            'thread' => $thread,
            'comments' => $thread->comments
        ]);
    }

    public function myposts(Thread $thread)
    {
        $mythreads = Thread::with('user')->where('user_id', auth()->user()->id)->get();
        // dd($mythreads);
        return view('myprofile', compact('mythreads'));
    }


    public function edit(Thread $id) // Consistent parameter name
    {
        // dd($id);
        return view('update', ['data' => $id]); 
    }


    public function update(Request $request, Thread $thread)
    {


        $thread->update([
            'title' => $request->input('title'),
            'content' => $request->input('content')
        ]);

        // dd($request);
        return redirect()->route('myprofile')
            ->with('success', 'Post updated Successfully');
    }


    public function destroy(thread $thread)
    {
        Thread::destroy($thread->id);
        return redirect()->route('myprofile')
            ->with('success', 'Post deleted successfully');
    }
}
