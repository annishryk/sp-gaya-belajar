@extends('layouts.main')

@section('container')

<div class="container">
    <h1 class="mb-3">Post Categories</h1>
    <hr class="featurette-divider">
    <div class="row">
        @foreach ($categories as $category)
            <div class="col-md-6 mb-4">
                <a href="/posts?category={{ $category->slug }}">
                    <div class="card text-bg-dark">
                        {{-- <img src="https://iili.io/Jcshqe2.webp/400x300" class="card-img" alt="{{ $category->name }}"> --}}
                        <img src="../img/design-vark.png" class="card-img" alt="{{ $category->name }}">
                        <div class="card-img-overlay d-flex align-items-center p-0">
                        <h5 class="card-title text-center flex-fill p-4 fs-3 fw-bold" style="background-color: rgba(0,0,0,0.9)">{{ $category->name }}</h5>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
</div>

@endsection
