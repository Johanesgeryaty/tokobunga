@extends('backend.v_layouts.app')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">

        <h4 class="fw-bold py-3 mb-4">
            <span class="text-muted fw-light">Pesanan /</span> Detail Pesanan
        </h4>

        {{-- INFO PESANAN --}}
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="mb-0">Informasi Pesanan</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless mb-0">
                            <tr>
                                <th width="40%">Tanggal</th>
                                <td>
                                    {{ \Carbon\Carbon::parse($order->order_date)->format('d M Y H:i') }}
                                </td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    @php
                                        $badge = match ($order->status) {
                                            'baru' => 'bg-label-primary',
                                            'lunas' => 'bg-label-success',
                                            'diproses' => 'bg-label-warning',
                                            'selesai' => 'bg-label-info',
                                            default => 'bg-label-secondary',
                                        };
                                    @endphp

                                    <span class="badge {{ $badge }}">
                                        {{ strtoupper($order->status) }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Total</th>
                                <td class="fw-bold">
                                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            {{-- INFO PEMESAN --}}
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="mb-0">Informasi Pemesan</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless mb-0">
                            <tr>
                                <th width="40%">Kasir</th>
                                <td>{{ $order->user->name ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Username</th>
                                <td>{{ $order->user->username ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Role</th>
                                <td>
                                    @if ($order->user && $order->user->role == 1)
                                        <span class="badge bg-label-dark">Admin</span>
                                    @else
                                        <span class="badge bg-label-secondary">Karyawan</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- DETAIL ITEM PESANAN --}}
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Detail Bunga Dipesan</h5>
            </div>

            <div class="table-responsive text-nowrap">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Bunga</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody class="table-border-bottom-0">
                        @php $grandTotal = 0; @endphp

                        @foreach ($order->items as $item)
                            @php
                                $subtotal = $item->price * $item->quantity;
                                $grandTotal += $subtotal;
                            @endphp

                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if ($item->flower->photo)
                                            <img src="{{ asset('storage/flowers/' . $item->flower->photo) }}"
                                                class="rounded me-2" width="45" height="45" style="object-fit:cover">
                                        @endif
                                        <span>{{ $item->flower->name }}</span>
                                    </div>
                                </td>
                                <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td class="fw-semibold">
                                    Rp {{ number_format($subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                    <tfoot>
                        <tr>
                            <th colspan="4" class="text-end">Total</th>
                            <th class="fw-bold">
                                Rp {{ number_format($grandTotal, 0, ',', '.') }}
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        {{-- AKSI --}}
        <div class="mt-4 d-flex justify-content-end">
            <a href="{{ route('orders.index') }}" class="btn btn-secondary">
                <i class="bx bx-arrow-back me-1"></i> Kembali
            </a>
        </div>

    </div>
@endsection
