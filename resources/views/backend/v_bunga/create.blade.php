@extends('backend.v_layouts.app')

@section('content')
<div class="container-xxl container-p-y">
    <h4 class="fw-bold mb-3">Tambah Bunga</h4>

    <form action="{{ route('daftarbunga.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>Nama Bunga</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="price" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stock" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Foto</label>
            <input type="file" name="photo" class="form-control">
        </div>

        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('daftarbunga.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
