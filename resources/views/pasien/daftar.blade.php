@extends('layouts.app')

@section('title', 'Daftar Pasien')

@section('content')
    <main class="container py-5">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-4">
            <div>
                <h1 class="h3 fw-bold mb-1">Daftar Pasien</h1>
                <p class="text-muted mb-0">Rekapitulasi data pasien yang tersimpan di sistem.</p>
            </div>
            <a href="{{ route('home') }}#form-pasien" class="btn btn-primary-custom">+ Tambah Pasien</a>
        </div>

        <div class="table-responsive bg-white p-3 border rounded-1">
            <table class="table table-bordered table-striped align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col" class="text-center" style="width: 5%;">No</th>
                        <th scope="col" style="width: 18%;">No. Rekam Medis</th>
                        <th scope="col" style="width: 25%;">Nama Pasien</th>
                        <th scope="col" style="width: 22%;">Domisili</th>
                        <th scope="col" style="width: 15%;">Kontak Darurat</th>
                        @auth
                            <th scope="col" class="text-center" style="width: 15%;">Aksi</th>
                        @endauth
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pasien as $item)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $item->Nomor_Rekam_Medis }}</td>
                            <td>{{ $item->Profil_Pasien }}</td>
                            <td>{{ $item->Domisili_Pasien }}</td>
                            <td>{{ $item->Kontak_Darurat_Pasien }}</td>
                            @auth
                                <td class="text-center">
                                    @can('update', $item)
                                        <a href="{{ route('pasien.edit', $item) }}"
                                            class="btn btn-sm btn-warning me-1">Edit</a>
                                    @endcan

                                    @can('delete', $item)
                                        <form action="{{ route('pasien.destroy', $item) }}" method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pasien ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    @endcan
                                </td>
                            @endauth
                        </tr>
                    @endforeach

                    @if ($pasien->isEmpty())
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada data pasien.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        @guest
            <p class="text-muted small mt-3 mb-0">
                Ingin mengubah atau menghapus data? <a href="{{ route('login') }}">Login</a> terlebih dahulu.
            </p>
        @endguest
    </main>
@endsection