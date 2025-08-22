@extends('layouts.mainlayout')

@section('page-title', 'Profile')

@if (auth())
    @section('content')
        <div class="container d-flex gap-5 p-3 shadow rounded-5 mt-3 mb-3">
            <img src="{{ asset('images/media-1.png') }}" style="border-radius:50% border:2px solid red" alt="">
            <h1>{{ ucfirst(auth()->user()->username) }}</h1>
        </div>
        <div class="container">
            <div class="card">
                <div class="card-header">
                    <h4>My Threads</h4>
                </div>
                @foreach ($mythreads as $thread)
                    <div class="card-body">
                        <div class="card mb-3">
                            <div class="card-body">
                                <h5 class="card-title">{{ $thread->title }}</h5>
                                <p class="card-text">{{ $thread->content }}</p>
                                <a href="{{ route('editpost', $thread->id) }}" class="btn btn-primary">Update</a>
                                <form action="{{ route('delete', $thread->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- <h1>this is Profile page</h1>   --}}
    @endsection

@else

    @section('content')
        <div class="container d-flex gap-5 p-3 shadow rounded-5 mt-3 mb-3">
            <img src="{{ asset('images/media-1.png') }}" style="border-radius:50% border:2px solid red" alt="">
            <h1>Sign In</h1>
            <h5>You are not logged in please <a href="{{ route('login') }}">login</a> here</h5>
        </div>
    @endsection
@endif
