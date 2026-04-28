@extends('backend.v_layouts.app')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">

        <h4 class="fw-bold py-3 mb-4">
            <span class="text-muted fw-light">Laporan /</span> Penjualan Bunga
        </h4>

        {{-- FILTER --}}
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Dari Tanggal</label>
                        <input type="date" name="start_date" value="{{ $start }}" class="form-control">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Sampai Tanggal</label>
                        <input type="date" name="end_date" value="{{ $end }}" class="form-control">
                    </div>

                    <div class="col-md-4 d-flex align-items-end">
                        <button class="btn btn-primary">
                            <i class="bx bx-filter"></i> Tampilkan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- RINGKASAN --}}
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card bg-label-success">
                    <div class="card-body">
                        <h6>Total Omzet</h6>
                        <h4 class="fw-bold">
                            Rp {{ number_format($totalOmzet, 0, ',', '.') }}
                        </h4>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card bg-label-info">
                    <div class="card-body">
                        <h6>Total Bunga Terjual</h6>
                        <h4 class="fw-bold">
                            {{ $totalItem }} Item
                        </h4>
                    </div>
                </div>
            </div>
        </div>

        {{-- TABEL LAPORAN --}}
        <div class="card">
            <h5 class="card-header">Detail Penjualan</h5>

            <div class="table-responsive text-nowrap">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Bunga</th>
                            <th>Jumlah Terjual</th>
                            <th>Total Penjualan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($laporan as $row)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $row->flower_name }}</td>
                                <td>{{ $row->total_qty }}</td>
                                <td>
                                    Rp {{ number_format($row->total_omzet, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    Tidak ada data penjualan
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection
