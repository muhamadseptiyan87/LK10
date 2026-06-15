@extends('layout')

@section('content')

<div class="card-custom">

    <h2 class="title mb-4">
        ✏ Edit Produk
    </h2>

    <form action="{{ route('produk.update',$produk->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text"
                   name="nama_produk"
                   value="{{ $produk->nama_produk }}"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number"
                   name="stok"
                   value="{{ $produk->stok }}"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="number"
                   name="harga"
                   value="{{ $produk->harga }}"
                   class="form-control">
        </div>

        <button class="btn btn-primary">
            Update
        </button>

        <a href="{{ route('produk.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

@endsection