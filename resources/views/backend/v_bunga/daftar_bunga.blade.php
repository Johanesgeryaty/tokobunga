@extends('backend.v_layouts.app')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold">Daftar Bunga</h4>
            <a href="{{ route('daftarbunga.create') }}" class="btn btn-info">
                Tambah Bunga
            </a>
        </div>

        <div class="row">
            @foreach ($flowers as $flower)
                <div class="col-md-4 col-lg-3 mb-4">
                    <div class="card h-100">

                        {{-- FOTO --}}
                        <img src="{{ $flower->photo ? asset('storage/flowers/' . $flower->photo) : asset('backend/images/no-image.png') }}"
                            class="card-img-top" alt="{{ $flower->name }}" style="height: 180px; object-fit: cover;">

                        <div class="card-body">
                            <h5 class="card-title mb-1">{{ $flower->name }}</h5>

                            <p class="text-muted mb-1">
                                Rp {{ number_format($flower->price, 0, ',', '.') }}
                            </p>

                            <p class="mb-2">
                                <small>Stok: {{ $flower->stock }}</small>
                            </p>

                            {{-- STATUS DARI STOCK --}}
                            @if ($flower->stock > 0)
                                <span class="badge bg-label-primary">Tersedia</span>
                            @else
                                <span class="badge bg-label-danger">Habis</span>
                            @endif
                        </div>

                        {{-- ACTION --}}
                        <div class="card-footer d-flex justify-content-end gap-2">
                            <a href="{{ route('daftarbunga.edit', $flower->id) }}" class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            <form action="{{ route('daftarbunga.destroy', $flower->id) }}" method="POST"
                                onsubmit="return confirm('Yakin hapus bunga ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">
                                    Hapus
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>

    </div>
@endsection
