@extends('backend.v_layouts.app')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">

        {{-- JUDUL --}}
        <h4 class="fw-bold py-3 mb-4">
            <span class="text-muted fw-light">Pesanan /</span> Daftar Pesanan
        </h4>

        {{-- FLASH MESSAGE --}}
        {{-- @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif --}}

        {{-- CARD --}}
        <div class="card">
            <h5 class="card-header d-flex justify-content-between align-items-center">
                <span>Data Pesanan</span>
            </h5>

            <div class="table-responsive text-nowrap">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">No</th>
                            <th>Tanggal</th>
                            <th>Kasir</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th width="10%" class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="table-border-bottom-0">
                        @forelse ($orders as $order)
                            <tr>
                                <td><strong>{{ $loop->iteration }}</strong></td>

                                <td>
                                    {{ \Carbon\Carbon::parse($order->order_date)->format('d M Y H:i') }}
                                </td>

                                <td>
                                    {{ $order->user->name ?? '-' }}
                                </td>

                                <td>
                                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                </td>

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

                                <td class="text-center">
                                    <div class="dropdown">
                                        <button class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>

                                        <div class="dropdown-menu dropdown-menu-end">

                                            {{-- DETAIL --}}
                                            <a class="dropdown-item" href="{{ route('orders.show', $order->id) }}">
                                                <i class="bx bx-detail me-1"></i> Detail
                                            </a>

                                            {{-- EDIT --}}
                                            <a class="dropdown-item" href="{{ route('orders.edit', $order->id) }}">
                                                <i class="bx bx-edit-alt me-1"></i> Edit
                                            </a>

                                            {{-- HAPUS --}}
                                            @if ($order->status !== 'selesai')
                                                <form action="{{ route('orders.destroy', $order->id) }}" method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus pesanan ini?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="dropdown-item text-danger">
                                                        <i class="bx bx-trash me-1"></i> Hapus
                                                    </button>
                                                </form>
                                            @else
                                                <span class="dropdown-item text-muted">
                                                    <i class="bx bx-lock me-1"></i> Pesanan selesai
                                                </span>
                                            @endif

                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    <i class="bx bx-info-circle"></i> Belum ada pesanan
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection
