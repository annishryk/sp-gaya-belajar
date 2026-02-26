@extends('dashboard.layouts.main')

<script src="https://polyfill.io/v3/polyfill.min.js?features=es6"></script>
<script id="MathJax-script" async src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>

<link href="/css/jumbotrons.css" rel="stylesheet">
<link href="/css/list-groups.css" rel="stylesheet">

@section('container')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h3">Welcome Back, {{ auth()->user()->name }}</h1>
</div>
<div class="container p-3">
    <div class="card px-4 py-5 text-center">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-4">
                  <!-- small box -->
                  <div class="small-box text-white p-3" style="background: #ffc107">
                    <div class="inner">
                      <h3>{{ App\Models\Category::count() ?? '0' }}</h3>
                      <p>Tipe Gaya Belajar</p>
                    </div>
                    <i class="bi bi-grid text-white"></i>
                    @can('admin')
                      <a href="/dashboard/categories" class="small-box-footer text-white fw-semibold">More info <i class="bi bi-arrow-right-short text-white"></i></a>
                    @endcan
                  </div>
                </div>
                <!-- ./col -->
                <div class="col-lg-4 col-4">
                  <!-- small box -->
                  <div class="small-box text-white p-3" style="background: #20c997">
                    <div class="inner">
                      <h3>{{ App\Models\User::count() ?? '0' }}</h3>

                      <p>Pengguna</p>
                    </div>
                    <i class="bi bi-person-badge text-white"></i>
                    @can('admin')
                      <a href="/dashboard/users" class="small-box-footer text-white fw-semibold">More info <i class="bi bi-arrow-right-short text-white"></i></a>
                    @endcan
                  </div>
                </div>
                <div class="col-lg-4 col-4">
                  <!-- small box -->
                  <div class="small-box text-white p-3" style="background: #6f42c1">
                    <div class="inner">
                      <h3>{{ App\Models\Post::count() ?? '0' }}</h3>

                      <p>Info Mengenai Gaya Belajar VARK</p>
                    </div>
                    <i class="bi bi-file-earmark-post text-white"></i>
                    @can('admin')
                      <a href="/dashboard/posts" class="small-box-footer text-white fw-semibold">More info <i class="bi bi-arrow-right-short text-white"></i></a>
                    @endcan
                  </div>
                </div>
                <!-- ./col -->
            </div>
        </div>

        <div class="row g-4 pt-5 row-cols-1 row-cols-lg-4">
            <div class="feature col">
              <div class="feature-icon d-inline-flex align-items-center justify-content-center bg-info text-dark bg-gradient fs-2 mb-3">
                <h1 class="p-3">V</h1>
              </div>
              <h3 class="fs-2  ">Visual</h3>
              <p class="">Lebih suka belajar dengan melihat gambar, diagram, atau video</p>
            </div>
            <div class="feature col">
              <div class="feature-icon d-inline-flex align-items-center justify-content-center bg-primary text-dark bg-gradient fs-2 mb-3">
                <h1 class="p-3">A</h1>
              </div>
              <h3 class="fs-2 ">Auditory</h3>
              <p class="">Lebih suka belajar dengan mendengarkan penjelasan atau diskusi</p>
            </div>
            <div class="feature col">
              <div class="feature-icon d-inline-flex align-items-center justify-content-center bg-danger text-dark bg-gradient fs-2 mb-3">
                <h1 class="p-3">R</h1>
              </div>
              <h3 class="fs-2 ">Read/Write</h3>
              <p class="">Lebih suka belajar dengan membaca dan menulis</p>
            </div>
            <div class="feature col">
              <div class="feature-icon d-inline-flex align-items-center justify-content-center bg-warning text-dark bg-gradient fs-2 mb-3">
                <h1 class="p-3">K</h1>
              </div>
              <h3 class="fs-2 ">Kinesthetic</h3>
              <p class="">Lebih suka belajar dengan praktek atau pengalaman langsung</p>
            </div>
        </div>

        <div class="my-3">
            <div class="p-3 text-center bg-body-tertiary">
                <div class="row">
                    <div class="col">
                        <div class="container py-2">
                          <h3 class="text-body-emphasis">Bagaimana perhitungan pada metode <i>Certainty Factor</i>?</h3>
                          <p class="col-lg-12 mt-3 mx-auto lead">
                              Dalam metode Certainty Factor perhitungan nilai CF untuk setiap ciri-ciri dan jenis gaya belajar
                              dilakukan <b>jika data yang diketahui adalah banyak hipotesis mempunyai banyak evidence</b>, dan <b>bayak
                              CF evidence serta menggunakan rule konjungsi seperti if E1 AND E2 AND En, THEN H</b>, maka hasil yang
                              dicari adalah CF kombinasi terlebih dahulu. CF kombinasi pada awalnya mencari 2 CF terlebih dahulu,
                              lalu hasil CF tersebut dihitung lagi dengan CF selanjutnya sampai semua CF selesai dihitung.
                              Formula CF kombinasi tergantung nilai CF yaitu:
                          </p>
                        </div>
                    </div>

                    <div class="col py-3">
                        <div class="d-flex flex-column flex-md-row gap-4 align-items-center justify-content-center">
                          <div class="list-group list-group-checkable d-grid gap-2 border-0">
                            <input class="list-group-item-check pe-none" type="radio" name="listGroupCheckableRadios" id="listGroupCheckableRadios1" value="" checked>
                            <label class="list-group-item rounded-3 py-3" for="listGroupCheckableRadios1">
                              Jika kedua CF > 0 maka rumus yang digunakan:
                              <span class="d-block small opacity-75">$$ CF(H, E) = CF_{lama} + CF_{baru} \times (1 - CF_{lama}) $$</span>
                            </label>

                            <input class="list-group-item-check pe-none" type="radio" name="listGroupCheckableRadios" id="listGroupCheckableRadios2" value="">
                            <label class="list-group-item rounded-3 py-3" for="listGroupCheckableRadios2">
                              Jika kedua CF < 0 maka rumus yang digunakan:
                              <span class="d-block small opacity-75">$$ CF(H, E) = CF_{lama} + CF_{baru} \times (1 + CF_{lama}) $$</span>
                            </label>

                            <input class="list-group-item-check pe-none" type="radio" name="listGroupCheckableRadios" id="listGroupCheckableRadios3" value="">
                            <label class="list-group-item rounded-3 py-3" for="listGroupCheckableRadios3">
                              Jika kedua salah satu CF < 0 maka rumus yang digunakan:
                              <span class="d-block small opacity-75">$$ CF(H, E) = \frac{CF_{lama} + CF_{baru}}{1 - \min(CF_{lama}, CF_{baru})} $$</span>
                            </label>
                          </div>
                        </div>
                        <p class="text-body-secondary">
                            Dimana: CF[H, E]: CF dari hipotesis yang dipengaruhi evidence; CF[lama]: CF pertama atau CF hasil perhitungan sebelumnya; CF[baru]: CF kedua atau CF sebelumnya.
                        </p>
                    </div>
                </div>

            </div>
        </div>

        <div class="col-md-12">
          <div class="row g-0 border rounded overflow-hidden flex-md-row mb-4 shadow-sm h-md-250 position-relative">
            <div class="col p-4 d-flex flex-column position-static">
              <strong class="d-inline-block mb-2 text-info-emphasis">Istilah pada Certainty dan Interpretasinya</strong>
              {{-- <h3 class="mb-0">Apa itu sistem pakar?</h3> --}}
              <p class="card-text mb-auto">
                Dengan mendapatkan informasi dari hasil wawancara dengan pakar, nilai CF (Rule) didapat dari
                interpretasi term dari pakar, yang diubah menjadi nilai CF tertentu sesuai
                dengan tabel berikut yang menjelaskan konversi nilai dari keadaan atau kondisi yang
                diubah kedalam suatu bilangan crisp atau nilai angka yang dapat dihitung.
              </p>

              <table class="table table-hover">
                <thead>
                  <tr class="text-center">
                    <th>No</th>
                    <th>Term</th>
                    <th>Nilai CF</th>
                  </tr>
                </thead>
                <tbody class="text-center">
                  <tr>
                    <td>1</td>
                    <td>Tentu saja tidak (Definitely not)</td>
                    <td>-1,0</td>
                  </tr>
                  <tr>
                    <td>2</td>
                    <td>Hampir pasti tidak (Almost certainly not)</td>
                    <td>-0,8</td>
                  </tr>
                  <tr>
                    <td>3</td>
                    <td>Mungkin tidak (Probably not)</td>
                    <td>-0,6</td>
                  </tr>
                  <tr>
                    <td>4</td>
                    <td>Mungkin tidak (Maybe not)</td>
                    <td>-0,4</td>
                  </tr>
                  <tr>
                    <td>5</td>
                    <td>Tidak dikenal (Unknown)</td>
                    <td>-0,2 sampai 0,2</td>
                  </tr>
                  <tr>
                    <td>6</td>
                    <td>Mungkin (Maybe)</td>
                    <td>0,4</td>
                  </tr>
                  <tr>
                    <td>7</td>
                    <td>Kemungkinan besar (Probably)</td>
                    <td>0,6</td>
                  </tr>
                  <tr>
                    <td>8</td>
                    <td>Hampir pasti (Almost certainly)</td>
                    <td>0,8</td>
                  </tr>
                  <tr>
                    <td>9</td>
                    <td>Pasti (Definitely)</td>
                    <td>1</td>
                  </tr>
                </tbody>
              </table>

              <p class="blockquote-footer mt-3">Kamu bisa membaca lebih lanjut mengenai metode Certainty Factor ini dengan
                <a href="https://www.academia.dk/BiologiskAntropologi/Epidemiologi/DataMining/Artificial_Intelligence-A_Guide_to_Intelligent_Systems.pdf" class="fw-semibold" target="_blank">
                    klik disini!
                </a>
            </p>
            </div>
          </div>
        </div>




    </div>
</div>
@endsection
