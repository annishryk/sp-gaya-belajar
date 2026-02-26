@extends('dashboard.layouts.main')

@section('container')
<div class="container p-3">
    <div class="p-2 mb-3 bg-body-tertiary rounded-3">
        <div class="container px-4 py-5">
            <h2 class="pb-2 border-bottom text-center mb-3">Riwayat Hasil Diagnosa Gaya Belajar</h2>

            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr class="text-center">
                            <th>No</th>
                            <th>Nama</th>
                            <th>Gaya Belajar Dominan</th>
                            <th>Visual</th>
                            <th>Auditory</th>
                            <th>Read/Write</th>
                            <th>Kinesthetic</th>
                            <th>Tanggal Diagnosa</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($riwayatDiagnosa as $index => $hasil)
                        <tr class="text-center">
                            <td>{{ $riwayatDiagnosa->firstItem() + $index }}</td>
                            <td>{{ $hasil->user->name }}</td>
                            <td>{{ $hasil->gaya_belajar_dominan }}</td>
                            <td>{{ number_format($hasil->nilai_cf_visual, 2) }}</td>
                            <td>{{ number_format($hasil->nilai_cf_auditory, 2) }}</td>
                            <td>{{ number_format($hasil->nilai_cf_read_write, 2) }}</td>
                            <td>{{ number_format($hasil->nilai_cf_kinesthetic, 2) }}</td>
                            <td>{{ $hasil->created_at->format('d-m-Y') }}</td>
                        </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">*Tidak ada riwayat diagnosa</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="container p-2">
                {{ $riwayatDiagnosa->links() }}
            </div>

            <a href="/dashboard" class="btn btn-secondary mt-3">
                <i class="bi bi-house"></i> Kembali ke Dashboard
            </a>
        </div>
    </div>
</div>
@endsection
