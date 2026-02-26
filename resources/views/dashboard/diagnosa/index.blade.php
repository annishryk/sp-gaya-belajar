@extends('dashboard.layouts.main')

<style>
    .pilihan-wrapper {
        display: flex;
        align-items: center;
    }

    .pilihan-wrapper input {
        margin-right: 10px; /* memberi jarak antara radio button dan teks */
    }
</style>

@section('container')

<div class="container p-3">
    <div class="progress mb-4 mt-3" role="progressbar" aria-label="Progress" aria-valuenow="{{ ($pertanyaan->currentPage() / $totalPertanyaan) * 100 }}" aria-valuemin="0" aria-valuemax="100">
        <div class="progress-bar progress-bar-striped progress-bar-animated" style="width: {{ ($pertanyaan->currentPage() / $totalPertanyaan) * 100 }}%"></div>
        <span style="position: absolute; left: 50%; color: black; font-weight: bold;">{{ $pertanyaan->currentPage() }}/{{ $totalPertanyaan }}</span>
    </div>

    <h1 class="mb-4">Diagnosa Gaya Belajar VARK</h1>

    <form action="{{ route('dashboard.diagnosa.next') }}" method="POST">
        @csrf
        <input type="hidden" name="page" value="{{ $pertanyaan->currentPage() }}">
        @foreach($pertanyaan as $question)
        <div class="p-3 mb-3 bg-body-tertiary rounded-3">
            <div class="container-fluid py-5">
              <h3 class="mb-2">{{ $pertanyaan->currentPage() }}. {!! $question->teks !!}</h3>
              <div class="mb-3 mt-3">
                @foreach($question->jawaban as $pilihan)
                    <div class="pilihan-wrapper">
                        <input type="radio" name="jawaban[{{ $question->id }}]" value="{{ $pilihan->id }}" required>
                        <span>{!! $pilihan->teks !!}</span>
                    </div>
                @endforeach
              </div>
            </div>
        </div>
        @endforeach

        <div class="row align-items-md-stretch">
            <div class="col-md-6">
                @if($pertanyaan->currentPage() < $totalPertanyaan)
                    <button type="submit" class="btn btn-primary btn-lg">
                        Selanjutnya
                        <i class="bi bi-arrow-right-short"></i>
                    </button>
                @else
                    <button type="submit" formaction="{{ route('dashboard.diagnosa.hasil') }}" class="btn btn-success btn-lg">
                        Lihat Hasil
                        <i class="bi bi-check2-square"></i>
                    </button>
                @endif
            </div>
            <div class="col-md-6">
                @if($pertanyaan->currentPage() > 1)
                    <a href="{{ route('dashboard.diagnosa.index', ['page' => $pertanyaan->currentPage() - 1]) }}" class="btn btn-secondary btn-lg mt-2">
                        <i class="bi bi-arrow-left-short"></i>
                        Sebelumnya
                    </a>
                @endif
            </div>
        </div>
    </form>
</div>


@endsection
