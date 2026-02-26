@extends('dashboard.layouts.main')

@section('container')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h3">Edit Answer</h1>
</div>

<div class="px-3 pt-4 py-4 shadow">
    <div class="col-lg-10">
        <form method="POST" action="/dashboard/answers/{{ $answer->id }}" class="mb-5" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="mb-3">
                <label for="pertanyaan" class="form-label">Pertanyaan dari nomor?</label>
                <select class="form-select" name="pertanyaan_id">
                  {{-- <option value="">-- PILIH PERTANYAAN --</option> --}}
                  @foreach ($questions as $question)
                      @if (old('pertanyaan_id', $answer->pertanyaan_id) == $question->id)
                         <option value="{{ $question->id }}" selected>{{ $question->id }}. {!! $question->teks !!}</option>
                         @else
                         <option value="{{ $question->id }}">{{ $question->id }}. {!! $question->teks !!}</option>
                      @endif
                  @endforeach
                </select>
            </div>
            <div class="mb-3">
              <label for="category" class="form-label">Category Gaya Belajar?</label>
              <select class="form-select" name="category_id">
                {{-- <option selected>Open this select menu</option> --}}
                @foreach ($categories as $category)
                    @if (old('category_id', $answer->category_id) == $category->id)
                       <option value="{{ $category->id }}" selected>{{ $category->name }}</option>
                       @else
                       <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endif
                @endforeach
              </select>
            </div>
            <div class="mb-3">
                <label for="teks" class="form-label">Deskripsi Jawaban</label>
                @error('teks')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
                <input id="teks" type="hidden" name="teks" value="{{ old('teks', $answer->teks) }}">
                <trix-editor input="teks"></trix-editor>
            </div>
            <div class="mb-3">
                <label for="nilai_cf" class="form-label">Nilai CF</label>
                <input type="text" class="form-control @error('nilai_cf') is-invalid @enderror" id="nilai_cf" name="nilai_cf" required value="{{ old('nilai_cf', $answer->nilai_cf) }}">
                @error('nilai_cf')
                    <div class="invalid-feedback">
                      {{ $message }}
                    </div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
</div>

<script>
    document.addEventListener('trix-file-accept', function(e) {
        e.precentDefault();
    })
</script>

@endsection
