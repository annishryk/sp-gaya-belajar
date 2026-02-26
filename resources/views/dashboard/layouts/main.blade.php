<!doctype html>
<html lang="en" data-bs-theme="auto">
  <head><script src="../assets/js/color-modes.js"></script>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <title>Project Laravel Skripsi</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@docsearch/css@3">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Custom styles for this template -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Custom styles for this template -->
    <link href="/css/dashboard.css" rel="stylesheet">
    <link href="/css/custom.css" rel="stylesheet">

    {{-- Trix Editor --}}
    <link rel="stylesheet" type="text/css" href="https://unpkg.com/trix@2.0.8/dist/trix.css">
        <script type="text/javascript" src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>
    {{-- <link rel="stylesheet" type="text/css" href="/css/trix.scss">
  <script type="text/javascript" src="/js/trix.js"></script> --}}

  {{-- <link rel="stylesheet" href="{{ asset('css') }}/custom.css"> --}}

  <style>
    trix-toolbar [data-trix-button-group="file-tools"] {
        display: none;
    }
  </style>

  </head>
  <body>


@include('dashboard.layouts.header')

<div class="container-fluid">
    <div class="row">

        @include('dashboard.layouts.sidebar')

    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <div class="content border-bottom ">
            @yield('container')
        </div>
        <div class="b-example-divider"></div>

        <footer class=" d-flex flex-wrap justify-content-between align-items-center mb-3 bg-transparent">
            <div class="col-md-4 d-flex align-items-center">
                <span class="mb-3 mb-md-0 text-body-secondary">Created by <b>annis.hryk</b></span>
            </div>
            <a class="mb-1 me-2 mb-md-0 mt-3 text-body-secondary text-decoration-none">
                <img src="img/design-vark.png" width="35" class="img-thumbnail rounded">
            </a>
        </footer>
    </main>
  </div>
</div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <script src="/js/dashboard.js"></script>
</body>
</html>
