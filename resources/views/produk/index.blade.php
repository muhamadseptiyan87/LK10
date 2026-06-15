@extends('layout')

@section('content')

<div class="card-custom">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="title">Data Produk</h2>

        <a href="{{ route('produk.create') }}"
           class="btn btn-primary">
           + Tambah Produk
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-hover table-bordered">

        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Produk</th>
                <th>Stok</th>
                <th>Harga</th>
                <th width="180">Aksi</th>
            </tr>
        </thead>

        <tbody>

        @forelse($produks as $produk)

        <tr>
            <td>{{ $produk->id }}</td>
            <td>{{ $produk->nama_produk }}</td>
            <td>{{ $produk->stok }}</td>
            <td>Rp {{ number_format($produk->harga,0,',','.') }}</td>

            <td>

                <a href="{{ route('produk.edit',$produk->id) }}"
                   class="btn btn-warning btn-sm">
                   Edit
                </a>

                <form action="{{ route('produk.destroy',$produk->id) }}"
                      method="POST"
                      class="d-inline">

                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm"
                            onclick="return confirm('Yakin ingin menghapus data?')">
                        Hapus
                    </button>

                </form>

            </td>
        </tr>

        @empty

        <tr>
            <td colspan="5" class="text-center">
                Belum ada data produk
            </td>
        </tr>

        @endforelse

        </tbody>

    </table>

</div>

@endsection