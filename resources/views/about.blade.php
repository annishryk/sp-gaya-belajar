@extends('layouts.main')

@section('container')

<div class="container">
    <h1 class="mb-3">Page About</h1>
    <hr class="featurette-divider">

    <div class="bg-secondary px-4 py-2 text-center">
        <div class="py-4">
          <p class="display-5 fs-3 fw-semibold text-white">Gaya Belajar</p>
          <div class="col-lg-12 mx-auto">
            <p class="fs-6 mb-3 text-white">
                “Menurut <i>(Wiedarti, 2018)</i>  gaya belajar dapat diartikan sebagai berbagai metode yang berbeda tergantung pada perspektif seseorang, gaya belajar didefinisikan sebagai kombinasi karakteristik kognitif, afektif, dan faktor fisiologis yang berfungsi sebagai indikator relatif stabil tentang bagaimana pelajar merasakan, berinteraksi dengan, dan merespons lingkungan belajar mereka, hal ini menunjukkan bahwa hasil belajar seseorang sangat dipengaruhi oleh cara mereka menyerap informasi, baik di dalam kelas maupun di luar kelas.”
            </p>
          </div>
        </div>
        {{-- <p class="fs-3 py-2 fw-bold text-white">~ ~ ~ ~ ~</p> --}}
        <p class="display-5 fs-3 fw-semibold text-white">Model VARK</p>
        <div class="row g-4 py-3 row-cols-1 row-cols-lg-4">
            <div class="feature col">
              <div class="feature-icon d-inline-flex align-items-center justify-content-center bg-info text-white bg-gradient fs-2 mb-3">
                <h1 class="p-3">V</h1>
              </div>
              <h3 class="fs-2  text-white">Visual</h3>
              <p class="text-white">Lebih suka belajar dengan melihat gambar, diagram, atau video</p>
            </div>
            <div class="feature col">
              <div class="feature-icon d-inline-flex align-items-center justify-content-center text-bg-primary bg-gradient fs-2 mb-3">
                <h1 class="p-3">A</h1>
              </div>
              <h3 class="fs-2 text-white">Auditory</h3>
              <p class="text-white">Lebih suka belajar dengan mendengarkan penjelasan atau diskusi</p>
            </div>
            <div class="feature col">
              <div class="feature-icon d-inline-flex align-items-center justify-content-center text-bg-danger bg-gradient fs-2 mb-3">
                <h1 class="p-3">R</h1>
              </div>
              <h3 class="fs-2 text-white">Read/Write</h3>
              <p class="text-white">Lebih suka belajar dengan membaca dan menulis</p>
            </div>
            <div class="feature col">
              <div class="feature-icon d-inline-flex align-items-center justify-content-center bg-warning text-white bg-gradient fs-2 mb-3">
                <h1 class="p-3">K</h1>
              </div>
              <h3 class="fs-2 text-white">Kinesthetic</h3>
              <p class="text-white">Lebih suka belajar dengan praktek atau pengalaman langsung</p>
            </div>
        </div>
    </div>

    <div class="text-center">
        <div class="row my-3 mb-2">
            <div class="col-md-6">
              <div class="row g-0 border rounded overflow-hidden flex-md-row mb-4 shadow-sm h-md-250 position-relative">
                <div class="col p-4 d-flex flex-column position-static">
                  <strong class="d-inline-block mb-2 text-primary-emphasis">Menurut (Raissa Amanda Putri, 2021) halaman 13</strong>
                  <h3 class="mb-1">Apa itu sistem pakar?</h3>
                  <p class="card-text mb-auto">
                    Sistem pakar atau expert system adalah salah satu cabang dari <b>kecerdasan buatan (AI)</b> yang menggunakan
                    pengetahuan dari seorang pakar yang disimpan dalam komputer untuk menyelesaikan atau memecahkan masalah yang
                    biasanya memerlukan keahlian khusus.
                    tujuan utama dari sistem pakar adalah mentransfer keahlian seorang pakar manusia ke dalam komputer sehingga
                    pengetahuan tersebut dapat diakses oleh orang yang bukan pakar. <br>
                    Dalam sistem pakar ini, pengetahuan direpresentasikan dalam aturan berbentuk <i>IF-THEN</i>, dengan <i>Certainty Factor</i> sebagai pengukur
                    keyakinan terhadap hipotesis berdasarkan bukti.
                  </p>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="row g-0 border rounded overflow-hidden flex-md-row mb-4 shadow-sm h-md-250 position-relative">
                <div class="col p-4 d-flex flex-column position-static">
                  <strong class="d-inline-block mb-2 text-success-emphasis">Menurut (Irawan, 2007) halaman 77</strong>
                  <h4 class="mb-1">Metode Certainty Factor</h4>
                  <p class="mb-auto text-break">
                    Pengetahuan dalam sistem pakar yang direpresentasikan menggunakan Certainty Factor diekspresikan dalam bentuk aturan dengan format:
                    <br> IF		EVIDENCE; <br>
                     THEN	HYPOTHESIS	CF(RULE); <br>
                    dimana evidence adalah satu atau beberapa fakta yang mendukung hypothesis, dan CF(RULE) adalah Certainty Factor untuk hypothesis jika evidence diketahui.
                    <br>
                    Pada tahap ini dilakukan perhitungan menggunakan metode Certainty Factor dengan menghitung dari tiap ciri-ciri dan jenis gaya belajar berdasarkan nilai keyakinan yang diberikan oleh user.
                  </p>
              </div>
            </div>
          </div>
        </div>
    </div>
</div>



{{-- <img src="img/{{ $image }}" alt="{{ $name }}" width="200" class="img-thumbnail rounded-circle"> --}}

@endsection



