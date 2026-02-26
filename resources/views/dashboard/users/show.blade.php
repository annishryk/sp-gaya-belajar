@extends('dashboard.layouts.main')

@section('container')

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h3">User Data : {{ $user->name }} </h1>
</div>

<div class="row my-3">
    <div class="col-lg-8">
        <a href="/dashboard/users" class="btn btn-success">
            <i class="bi bi-arrow-left-circle"></i>
            Back to index Users
        </a>

        <a href="/dashboard/users/{{ $user->id }}/edit" class="btn btn-warning text-white">
            <i class="bi bi-pencil-square text-white"></i>
            Edit
        </a>

        <form action="/dashboard/users/{{ $user->id }}" method="POST" class="d-inline">
            @method('delete')
            @csrf
            <button class="btn btn-danger" onclick="return confirm('Are you sure to delete this post?') ">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-clipboard-x" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M6.146 7.146a.5.5 0 0 1 .708 0L8 8.293l1.146-1.147a.5.5 0 1 1 .708.708L8.707 9l1.147 1.146a.5.5 0 0 1-.708.708L8 9.707l-1.146 1.147a.5.5 0 0 1-.708-.708L7.293 9 6.146 7.854a.5.5 0 0 1 0-.708"/>
                    <path d="M4 1.5H3a2 2 0 0 0-2 2V14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V3.5a2 2 0 0 0-2-2h-1v1h1a1 1 0 0 1 1 1V14a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V3.5a1 1 0 0 1 1-1h1z"/>
                    <path d="M9.5 1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1-.5-.5v-1a.5.5 0 0 1 .5-.5zm-3-1A1.5 1.5 0 0 0 5 1.5v1A1.5 1.5 0 0 0 6.5 4h3A1.5 1.5 0 0 0 11 2.5v-1A1.5 1.5 0 0 0 9.5 0z"/>
                </svg>
                Delete
            </button>
        </form>
    </div>

    <div class="container">
        <div class="card mt-4">
            <div class="card-body">
                <div class="card-header bg-secondary text-light">
                    <h4>Detail Users - {{ $user->name }}</h4>
                </div>
                <table id="" class="table table-light" style="width:100%">
                    <tbody>
                        <tr>
                            <td class="table-active"><b>Nama</b></td>
                            <td class=""><b>: {{ $user->name }}</b></td>
                        </tr>
                        <tr>
                            <td class="table-active"><b>Username</b></td>
                            <td class=""><b>: {{ $user->username }}</b></td>
                        </tr>
                        <tr>
                            <td class="table-active "><b>Email</b></td>

                            <td class=""><b>: {{ $user->email }}</b></td>
                        </tr>
                        <tr>
                            <td class="table-active"><b>Tanggal Verifikasi Email</b></td>
                            <td class=""><b>: {{ date('d M Y', strtotime($user->email_verified_at)) }}</b></td>
                        </tr>
                        <tr>
                            <td class="table-active"><b>Status Pengguna</b></td>
                            <td class=""><b>: {{ $user->is_admin == '1' ? 'Admin':'User' }}</b></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection
