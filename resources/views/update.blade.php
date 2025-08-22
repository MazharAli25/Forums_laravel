@extends('layouts.mainlayout')
@section('page-title', 'Update Post')

@section('content')
    <div class="container col-md-8 p-3" style="margin-bottom: 242px">
        <h2 class="text-center">Update your post</h2>
        <form action="{{ route('thread.update', ['thread'=>$data->id]) }}" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="thread_id" value="{{ $data->id }}">
            <div class="mb-3">
                <label for="title" class="form-label"></label>
                <input type="title" class="form-control" value="{{ $data->title }}" id="title" name="title"
                placeholder="Title">
            </div>
            <div class="mb-3">
                <label for="content" class="form-label"></label>
                <textarea class="form-control" id="content" name="content" rows="3" placeholder="Description">{{ $data->content }}</textarea>
            </div>
            <button class="btn btn-primary" type="submit">Update</button>
        </form>
    </div>
@endsection
