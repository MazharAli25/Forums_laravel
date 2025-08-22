@extends('layouts.mainlayout')

@section('page-title', 'Thread Details')
@section('content')

    <div class="container my-4">

        <div class="jumbotron">
            <h1 class="display-4">{{ $thread->title }}</h1>
            <p class="lead">{{ $thread->content }}</p>
            <hr class="my-4">
            <p>This is peer to peer forum.No Spam / Advertising / Self-promote in the forums.Do not post
                copyright-infringing material.Do not post “offensive” posts, links or images.Do not cross post
                commentions.Remain respectful of other members at all times.</p>
            <p>Posted by: <b>{{ $thread->user->username }}</b></p>
        </div>

    </div>


    <!-- add a comment modal-->
    <div class="modal fade" id="commentModal" tabindex="-1" role="dialog" aria-labelledby="commentModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="commentModalLabel">Add a comment on this thread</h5>
                </div>
                <form action="{{ route('comment.store') }}" method="post">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" name="thread_id" value="{{ $thread->id }}">
                        <input type="hidden" name="user" value="{{ $thread->user->id }}">
                        <div class="mb-3">
                            <label for="content" class="form-label">Problem Description</label>
                            <textarea class="form-control" name="content" id="content" rows="3"></textarea>
                        </div>

                        <button type="submit" class="btn btn-success" name="commentSubmit"> Submit your comment</button>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal"
                            data-bs-target="#commentModal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="container">
        @auth
            <h2 class="text-center mb-5">DISCUSSION</h2>
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#commentModal">
                Add a comment
            </button>
        @else
            <p class="lead"><b>Log In to post a comment</b></p>
        @endauth

        @forelse($comments as $comment)
            <div class="media my-4 comment-box text-break">
                <img src="{{ asset('images/media-1.png') }}" class="mr-3" alt="..." width="100px">
                <div class="media-body">
                    <div class="d-flex justify-content-between">
                        <p class="mb-1"><b>{{ $comment->user->username }}</b></p>
                        <p class="mb-1 text-muted" style="font-size: 0.9rem;">
                            {{ $comment->created_at->diffForHumans() }}
                        </p>
                    </div>
                    <p>{{ $comment->content }}</p>
                </div>
            </div>
        @empty
            <div class="jumbotron mt-3">
                <p class="display-6">NO COMMENTS FOUND</p>
                <p>Be the first to comment on this thread.</p>
                <hr class="my-4">
            </div>
        @endforelse
    </div>
@endsection
