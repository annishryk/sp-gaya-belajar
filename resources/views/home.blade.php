@extends('layouts.main')

@section('container')

<div class="container">
    <h1 class="mb-3">Page Home</h1>
    <hr class="featurette-divider">

    <div class="row align-items-center">
        <div class="col-md-7">
            <h3 class="featurette-heading lh-1 fw-semibold">Temukan Gaya Belajar Untukmu!</h3>
            <b class="lead">Sistem Pakar ini digunakan untuk membantu menemukan Gaya Belajar Anda </b>
            <br>
            <a href="/login" class="btn btn-secondary btn-lg fw-semibold mt-3">Get Started</a>
            {{-- <button class="btn btn-secondary btn-lg fw-semibold mt-3">Get Started</button> --}}
        </div>
        <div class="col-md-5">
          <img src="../img/design-vark.png" class="bd-placeholder-img bd-placeholder-img-lg featurette-image img-fluid mx-auto" alt="..." width="500" height="500">
        </div>
    </div>
</div>

@endsection



