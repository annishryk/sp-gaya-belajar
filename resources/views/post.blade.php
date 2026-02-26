@extends('layouts.main')

@section('container')

<div class="container">
    <div class="row justify-content-center mb-5">
        <div class="col-md-8">
            <h2 class="mb-3 text-center">{{ $post->title }}</h2>
            <hr class="featurette-divider">

            <p>By:
                <a href="/posts?author={{ $post->author->username }}" class="text-decoration-none fw-semibold">{{ $post->author->name }}</a> in
                <a href="/posts?category={{ $post->category->slug }}" class="text-decoration-none fw-semibold">{{ $post->category->name }}</a>
            </p>

            @if ($post->image)
            <div style="max-height: 400px; overflow:hidden;">
                <img src="{{ asset('storage/' . $post->image) }}" class="card-img-top" alt="{{ $post->category->name }}" class="img-fluid">
            </div>
            @else
                <img src="https://iili.io/Jcshqe2.webp/1200x400" class="card-img-top" alt="{{ $post->category->name }}" class="img-fluid">
            @endif


            <article class="my-3 fs-5">
                {!! $post->body !!}
            </article>


            <a href="/posts" class="d-block mt-4 fw-semibold">Back to Posts</a>
        </div>
    </div>
</div>



@endsection
