@extends('layouts.mainlayout')
@section('page-title', 'Home')
@section('content')

    <x-carousel></x-carousel>

    <div class="container">

        <h2 class="text-center my-3">ThinkExchange - Browse Categories</h2>

        <div class="row">

            @foreach ($categories as $category)
                <div class='col-md-4 my-3'>
                    <div class='card' style='width: 18rem;'>
                        <img src='https://dummyimage.com/400x300/000/fff&text={{ $category->cats_title }}' alt='Dummy image'>
                        <div class='card-body'>
                            <h5 class='card-title'><a href="{{ route('threadlist', ['id' => $category->cats_id]) }}">{{ $category->cats_title }}</a></h5>
                            <p class='card-text'>{{ $category->cats_content }}</p>
                            <a href='{{ route('threadlist', ['id' => $category->cats_id]) }}' class='btn btn-primary'>view thread</a>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>
    </div>
    <x-signup></x-signup>
    <x-login></x-login>

@endsection



