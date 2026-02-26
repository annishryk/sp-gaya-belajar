@extends('dashboard.layouts.main')

@section('container')

<div class="container p-3">
    <div class="p-2 mb-3 bg-body-tertiary rounded-3">
        <div class="container px-4 py-5" id="featured-3">
            <h2 class="pb-2 border-bottom text-center mb-3">Hasil Diagnosa Gaya Belajar VARK</h2>
            <h5 class="mb-2">Tipe Gaya Belajar Dominan Kamu: <b>{{ $hasil['gayaBelajarDominan']->name }}</b></h5>
            <h5 class="mt-2">Nilai Certainty Factor untuk setiap gaya belajar:</h5>

            <div class="col-6 mt-3">
                <ul class="list-group list-group-flush">
                    @foreach($hasil['cfResults'] as $style => $value)
                        <li class="list-group-item">
                            <strong>{{ $style }}</strong>: {{ number_format($value, 2) }}
                            <br>
                            <em>Keterangan: {{ $hasil['cfDescriptions'][$style] }}</em>
                        </li>
                    @endforeach
                </ul>
            </div>

            <h5 class="mt-3 mb-3">Deskripsi dari Tipe Gaya Belajar Dominan diatas, Kamu: <br> <b>{{ $hasil['gayaBelajarDominan']->deskripsi }}</b></h5>

            <h5 class="mt-4">Detail Perhitungan Certainty Factor:</h5>
            <div class="card p-3">
                @foreach($hasil['cfSteps'] as $style => $steps)
                    <h6>{{ $style }}</h6>
                    <ol>
                        @foreach($steps as $step)
                            <li>
                                Langkah {{ $step['step'] }}: <br>
                                <strong>Formula:</strong> {{ $step['formula'] }} <br>
                                <strong>Hasil:</strong> {{ number_format($step['result'], 2) }}
                            </li>
                        @endforeach
                    </ol>
                @endforeach
            </div>

            <div class="mt-3">
                <a href="{{ route('dashboard.diagnosa.riwayat') }}" class="btn btn-primary btn-lg me-2">
                    Lihat Riwayat Diagnosa
                    <i class="bi bi-clock-history"></i>
                </a>
                <a href="/dashboard" class="btn btn-secondary btn-lg">
                    Kembali ke Dashboard
                    <i class="bi bi-house"></i>
                </a>
            </div>

        </div>
    </div>
</div>

@endsection
