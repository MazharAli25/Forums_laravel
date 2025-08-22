@extends('layouts.mainlayout')

{{-- page_title cat_title, cat_content, question/comment thread_content --}}

@section('content')
    <div class="container my-4">



        <div class="jumbotron">
            <h1 class="display-4">Welcome To @yield('cat_title')</h1>
            <p class="lead">@yield('cat_content')</p>
            <hr class="my-4">
            <p>This is peer to peer forum.No Spam / Advertising / Self-promote in the forums.Do not post
                copyright-infringing material.Do not post “offensive” posts, links or images.Do not cross post
                questions.Remain respectful of other members at all times.</p>
        </div>

    </div>


    <div class="container">
        <h2 class="text-center">@yield('question/comment')</h2>

        @yield('thread_content')

    </div>



    <!-- ask a question modal-->
    <div class="modal fade" id="questModal" tabindex="-1" role="dialog" aria-labelledby="questModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="questModalLabel">login for an iDiscuss Account</h5>
                </div>
                <form action="" method="post">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="questTitle" class="form-label">Problem</label>
                            <input type="text" class="form-control" name="questTitle" id="questTitle">
                        </div>
                        <div class="mb-3">
                            <label for="questContent" class="form-label">Problem Description</label>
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
@endsection
