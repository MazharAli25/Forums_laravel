@props(['pageTitle'])

<!doctype html>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('page-title') | Forums</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet"
            integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css"
            integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">
    </head>

    <body>
        
        <x-signup></x-signup>
        <x-login></x-login>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <nav class="navbar navbar-expand-lg bg-body-tertiary" data-bs-theme="dark">
            <div class="container-fluid">
                <a class="navbar-brand" href="index.php">ThinkExchange</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="{{ route('index') }}">Home</a>
                        </li>
                        
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                Categories
                            </a>
                            <ul class="dropdown-menu">
                                <li>
                                    @foreach ($categories as $cat)
                                        <a class="dropdown-item" href="{{ route('threadlist', $cat->cats_id) }}">{{ $cat->cats_title }}</a>
                                    @endforeach
                                </li>

                            </ul>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="about.php">About</a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link">Contact</a>
                        </li>
                    </ul>
                    <form class="d-flex" role="search" action="search.php">
                        <input class="form-control me-2" type="search" name="search_query" placeholder="Search"
                            action="search.php" aria-label="Search" />
                        <button class="btn btn-success" type="submit">Search</button>
                    </form>
                    @auth
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button class="btn btn-outline-success ml-2">Logout</button>
                        </form>
                    @else
                        <button class="btn btn-outline-success mx-2" type="button" data-bs-toggle="modal"
                            data-bs-target="#signupModal">Signup</button>
                        <form action="{{ route('login') }}">
                            @csrf
                            <button class="btn btn-outline-success" type="button" data-bs-toggle="modal"
                                data-bs-target="#loginModal">Login</button>;
                        </form>
                    @endauth
                    <a href="{{ route('myprofile') }}"><img src="{{ asset('images/media-1.png') }}" style="margin-left:10px; border-radius: 50%; height:40px; width:40px" alt=""></a>

                </div>
            </div>
        </nav>
        <x-success></x-success>
        <x-err></x-err>
        @yield('content')

        <div class="container-fluid bg-dark text-light">
            <p class="text-center" style="margin-bottom: 0;">Copyright ThinkExchange Coding Forum 2025| All rights resevered
            </p>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous">
        </script>
        <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"
            integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous">
        </script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-ho+j7jyWK8fNQe+A12Hb8AhRq26LrZ/JpcUGGOn+Y7RsweNrtN/tE3MoK7ZeZDyx" crossorigin="anonymous">
        </script>
    </body>

</html>


<!--php

// if (isset($_GET['signupsuccess']) && $_GET['signupsuccess'] == 'true') {
//     echo "
//     <div class='alert alert-success alert-dismissible fade show my-0  ' role='alert'>
//       <strong>Success!</strong> You can now login.
//       <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
//     </div>
//   ";
// }

// if (isset($_GET['loggedin']) && $_GET['loggedin'] == 'false') {
//     echo "
//     <div class='alert alert-danger alert-dismissible fade show my-0  ' role='alert'>
//       <strong>Error!</strong> invalid credentials, could not log in.
//       <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
//     </div>
//   ";
// }
?>
-->