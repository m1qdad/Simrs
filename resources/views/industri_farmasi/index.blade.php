@extends('layouts.main')

@section('content')
<div class="page-body">
    <div class="container-xl">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Data Industri Farmasi</h3>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <a href="{{ url('industrifarmasi/create') }}" class="btn btn-primary">Tambah Data</a>
                            <form action="{{ url('industrifarmasi') }}" method="GET" class="d-flex">
                                <input type="text" name="search" class="form-control" placeholder="Cari nama atau kode..." value="{{ $search ?? '' }}">
                                <button type="submit" class="btn btn-secondary ms-2">Cari</button>
                            </form>
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Kode Industri</th>
                                        <th>Nama Industri</th>
                                        <th>Alamat</th>
                                        <th>Kota</th>
                                        <th>No. Telp</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($industrifarmasi as $item)
                                    <tr>
                                        <td>{{ $item->kode_industri }}</td>
                                        <td>{{ $item->nama_industri }}</td>
                                        <td>{{ $item->alamat }}</td>
                                        <td>{{ $item->kota }}</td>
                                        <td>{{ $item->no_telp }}</td>
                                        <td class="text-center">
                                            <a href="{{ url('industrifarmasi/' . $item->kode_industri . '/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                                            <form action="{{ url('industrifarmasi/' . $item->kode_industri) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center">Data tidak ditemukan.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">
                            {{ $industrifarmasi->appends(request()->except('page'))->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        @if(session('type') && session('message'))
            Swal.fire({
                icon: '{{ session('type') }}',
                title: 'Notifikasi',
                text: '{{ session('message') }}',
                showConfirmButton: true,
                timer: 2000
            });
        @endif
    });
</script>
@endpush
