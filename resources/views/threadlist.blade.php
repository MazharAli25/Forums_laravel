@extends('layouts.threadlayout')



@section('page-title', 'Threadlist')


@section('cat_title', $cat_data->cats_title)
@section('cat_content', $cat_data->cats_content)
@section('question/comment', 'Browse Questions')



@section('thread_content')

    <button type="button" class="btn btn-success my-2" data-bs-toggle="modal" data-bs-target="#questModal">ask a question</button>

    @if ($cat_data->count() > 0)
        @foreach ($threads as $thread)
            <div class="media my-4">
                <img src="{{ asset('images/media-1.png') }}" class="mr-3" alt="..." width="100px">

                <div class="media-body">
                    <div class="d-flex justify-content-between">
                        <p class="mb-1"><b>{{ $thread->user->username}}</b></p>
                        <p class="mb-1 text-muted" style="font-size: 0.9rem;">{{ $thread->created_at }}</p>
                    </div>
                    <h5 class="mt-0"><a href="{{ route('thread.show', $thread->id) }}">{{ $thread->title }}</a></h5>
                    {{ $thread->content }}
                </div>
            </div>
        @endforeach
    @else
        <div class="jumbotron">
            <p class="display-6">NO QUESTIONS FOUND</p>
            <p>Be the first to ask a question</p>
            <hr class="my-4">
        </div>
    @endif;
@endsection

<!-- ask a question modal-->
<div class="modal fade" id="questModal" tabindex="-1" role="dialog" aria-labelledby="questModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="questModalLabel">Ask a Question</h5>
            </div>
            <form action="{{ route('thread.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
                        <input type="hidden" name="cat_id" value="{{ $cat_data->cats_id }}">
                        <label for="questTitle" class="form-label">Question</label>
                        <input type="text" class="form-control" name="questTitle" id="questTitle">
                    </div>
                    <div class="mb-3">
                        <label for="questContent" class="form-label">Question Description</label>
                        <textarea class="form-control" name="questContent" id="questContent" rows="3"></textarea>
                    </div>

                    <button type="submit" class="btn btn-success" name="questSubmit"> Submit your question</button>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal"
                        data-bs-target="#questModal">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>
