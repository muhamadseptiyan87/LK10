@extends('layout')

@section('content')

<div class="card-custom">

    <h2 class="title mb-4">
        ➕ Tambah Produk
    </h2>

    <form action="{{ route('produk.store') }}" method="POST">

        @csrf

        <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text"
                   name="nama_produk"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number"
                   name="stok"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="number"
                   name="harga"
                   class="form-control">
        </div>

        <button class="btn btn-success">
            Simpan
        </button>

        <a href="{{ route('produk.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

@endsection