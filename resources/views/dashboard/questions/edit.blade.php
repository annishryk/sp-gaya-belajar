@extends('dashboard.layouts.main')

@section('container')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h3">Edit Question</h1>
</div>

<div class="px-3 pt-4 py-4 shadow">
    <div class="col-lg-8">
        <form method="POST" action="/dashboard/questions/{{ $question->id }}" class="mb-5" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="mb-3">
                <label for="teks" class="form-label">Pertanyaan</label>
                @error('teks')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
                <input id="teks" type="hidden" name="teks" value="{{ old('teks', $question->teks) }}">
                <trix-editor input="teks"></trix-editor>
            </div>

            <button type="submit" class="btn btn-primary">Update Question</button>
        </form>
    </div>
</div>

<script>
    document.addEventListener('trix-file-accept', function(e) {
        e.precentDefault();
    });
</script>
@endsection
