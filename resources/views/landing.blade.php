@extends('layouts.app')

@section('content')

<div class="px-3 py-4 border-bottom border-secondary-subtle">
    <h3 class="fw-bold mb-2">Halo! Selamat Datang 👋</h3>
    <p class="text-muted mb-0">{{ $nama_mahasiswa }} - {{ $nim }}</p>
</div>

{{-- MENU --}}
<section class="py-4">
    <div class="container">
        <div class="row text-center g-3">

            @foreach ([
                ['title' => 'Tambah Tugas', 'desc' => 'Input tugas baru'],
                ['title' => 'Daftar Tugas', 'desc' => 'Lihat semua tugas'],
                ['title' => 'Kelas', 'desc' => 'Data mata kuliah'],
                ['title' => 'Laporan', 'desc' => 'Rekap tugas'],
            ] as $menu)

            <div class="col-md-3">
                <div class="card card-custom p-3 h-100 menu-card">
                    <h5 class="fw-bold">{{ $menu['title'] }}</h5>
                    <p class="text-muted mb-0">{{ $menu['desc'] }}</p>
                </div>
            </div>

            @endforeach

        </div>
    </div>
</section>

{{-- TABEL --}}
<section class="py-5">
    <div class="container">
        <h2 class="section-title text-center mb-4">Daftar Tugas</h2>

        <div class="card card-custom">
            <div class="card-body">
                <div class="table-responsive">

                    <table class="table table-bordered align-middle table-custom">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Mata Kuliah</th>
                                <th>Tugas</th>
                                <th>Deadline</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($tugas as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $item['matkul'] }}</td>
                                    <td>{{ $item['tugas'] }}</td>
                                    <td>{{ $item['deadline'] }}</td>
                                    <td>
                                        @if ($item['status'] == 'Selesai')
                                            <span class="badge bg-success">Selesai</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Belum Selesai</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>

                </div>
            </div>
        </div>
    </div>
</section>

@endsection