@extends('backend.v_layouts.app')

@section('content')
<div class="container-xxl container-p-y">
    <h4 class="fw-bold mb-3">Edit Bunga</h4>

    <form action="{{ route('daftarbunga.update', $flower->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Bunga</label>
            <input type="text" name="name" class="form-control" value="{{ $flower->name }}" required>
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="price" class="form-control" value="{{ $flower->price }}" required>
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stock" class="form-control" value="{{ $flower->stock }}" required>
        </div>

        <div class="mb-3">
            <label>Foto</label>
            <input type="file" name="photo" class="form-control">
            @if($flower->photo)
                <img src="{{ asset('storage/flowers/'.$flower->photo) }}" width="120" class="mt-2">
            @endif
        </div>

        <button class="btn btn-warning">Update</button>
        <a href="{{ route('daftarbunga.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
