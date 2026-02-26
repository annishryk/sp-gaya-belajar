@extends('dashboard.layouts.main')

@section('container')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h3">Edit User</h1>
</div>

<div class="px-3 pt-4 py-4 shadow">
    <div class="col-lg-10">
        <div class="col p-4">
            <form method="POST" action="/dashboard/users/{{ $user->id }}" class="mb-5" enctype="multipart/form-data">
                @method('PUT')
                @csrf
                <div class="row">
                    <div class="col">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama User</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required autofocus>
                            @error('name')
                                <div class="invalid-feedback">
                                  {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                    <div class="col">
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" name="username" value="{{ old('username', $user->username) }}" required>
                            @error('username')
                                <div class="invalid-feedback">
                                  {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">
                                  {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                    <div class="col">
                        <div class="mb-3">
                            <label for="email_verified_at" class="form-label">Tanggal Verifikasi Email</label>
                            <input type="date" class="form-control @error('email_verified_at') is-invalid @enderror" id="email_verified_at" name="email_verified_at" value="{{ old('email_verified_at', $user->email_verified_at) }}" required>
                            @error('email_verified_at')
                                <div class="invalid-feedback">
                                  {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    {{-- <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" value="{{ old('password', $user->password) }}" required> --}}
                    <div class="input-group" id="show_hide_password">
                        <input type="password" name='password' id="password" class="form-control @error('password') is-invalid @enderror" value="{{ old('password', $user->password) }}" required autocomplete="current-password">
                        <div class="input-group-append">
                            <a href="" class="btn btn-outline-secondary"><i class="bi bi-eye-slash" aria-hidden="true"></i></a>
                        </div>
                      </div>
                      <p class="mt-1 text-secondary"><small>*password minimal 8 karakter</small></p>
                    @error('password')
                        <div class="invalid-feedback">
                          {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col">
                        <div class="mb-3">
                            <label for="is_admin" class="form-label">Status Pengguna:</label>
                            <div class="form-check">
                              <input class="form-check-input @error('is_admin') is-invalid @enderror" type="radio" name="is_admin" value="1" {{ old('is_admin', $user->is_admin) == '1' ? 'checked' : '' }}  id="is_admin1">
                              <label class="form-check-label" for="is_admin1">
                                Admin
                              </label>
                            </div>
                            <div class="form-check">
                              <input class="form-check-input @error('is_admin') is-invalid @enderror" type="radio" name="is_admin" value="0" {{ old('is_admin', $user->is_admin) == '0' ? 'checked' : '' }} id="is_admin2">
                              <label class="form-check-label" for="is_admin2">
                                User
                              </label>
                            </div>
                            @error('is_admin')
                                <div class="invalid-feedback">
                                  {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="py-4">
                    <button type="submit" class="btn btn-primary fw-semibold">
                      Update Data
                      <i class="fa-solid fa-pen-to-square"></i>
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
<script>
    $(document).ready(function() {
    $("#show_hide_password a").on('click', function(event) {
        event.preventDefault();
        if($('#show_hide_password input').attr("type") == "text"){
            $('#show_hide_password input').attr('type', 'password');
            $('#show_hide_password i').addClass( "bi bi-eye-slash" );
            $('#show_hide_password i').removeClass( "bi bi-eye" );
        }else if($('#show_hide_password input').attr("type") == "password"){
            $('#show_hide_password input').attr('type', 'text');
            $('#show_hide_password i').removeClass( "bi bi-eye-slash" );
            $('#show_hide_password i').addClass( "bi bi-eye" );
        }
    });
    });
  </script>

@endsection
