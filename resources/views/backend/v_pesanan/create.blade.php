@extends('backend.v_layouts.app')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">

        <h4 class="fw-bold mb-4">
            <i class="bx bx-cart"></i> Buat Pesanan
        </h4>

        <form action="{{ route('orders.store') }}" method="POST">
            @csrf

            <div class="row g-4">
                @foreach ($flowers as $flower)
                    <div class="col-md-4 col-lg-3">
                        <div class="card h-100 shadow-sm">

                            {{-- Foto --}}
                            <div class="position-relative">
                                <img src="{{ asset('storage/flowers/' . $flower->photo) }}" class="card-img-top"
                                    style="height:180px; object-fit:cover;">

                                <span class="badge bg-label-primary position-absolute top-0 end-0 m-2">
                                    Stok {{ $flower->stock }}
                                </span>
                            </div>

                            {{-- Body --}}
                            <div class="card-body d-flex flex-column">
                                <h5 class="mb-1">{{ $flower->name }}</h5>

                                <p class="text-primary fw-semibold mb-2">
                                    Rp {{ number_format($flower->price) }}
                                </p>

                                <div class="mt-auto">
                                    <label class="form-label">Jumlah</label>
                                    <input type="number" name="items[{{ $flower->id }}]" class="form-control"
                                        min="0" max="{{ $flower->stock }}" placeholder="0">
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Tombol --}}
            <div class="d-flex justify-content-end mt-4">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bx bx-check"></i> Buat Pesanan
                </button>
            </div>
        </form>

    </div>
@endsection
