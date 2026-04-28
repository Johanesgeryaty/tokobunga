@extends('backend.v_layouts.app')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">

        {{-- JUDUL --}}
        <h4 class="fw-bold py-3 mb-4">
            <span class="text-muted fw-light">Dashboard /</span> Karyawan
        </h4>

        {{-- ================= INFO CARD ================= --}}
        <div class="row">

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card">
                    <div class="card-body d-flex align-items-center">
                        <span class="avatar-initial rounded bg-label-primary me-3">
                            <i class="bi bi-receipt"></i>
                        </span>
                        <div>
                            <span>Pesanan Hari Ini</span>
                            <h4 class="mb-0">{{ $pesananHariIni }}</h4>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card">
                    <div class="card-body d-flex align-items-center">
                        <span class="avatar-initial rounded bg-label-warning me-3">
                            <i class="bi bi-hourglass-split"></i>
                        </span>
                        <div>
                            <span>Pesanan Diproses</span>
                            <h4 class="mb-0">{{ $pesananDiproses }}</h4>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card">
                    <div class="card-body d-flex align-items-center">
                        <span class="avatar-initial rounded bg-label-success me-3">
                            <i class="bi bi-cash"></i>
                        </span>
                        <div>
                            <span>Transaksi Hari Ini</span>
                            <h5 class="mb-0">
                                Rp {{ number_format($transaksiHariIni, 0, ',', '.') }}
                            </h5>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card">
                    <div class="card-body d-flex align-items-center">
                        <span class="avatar-initial rounded bg-label-info me-3">
                            <i class="bi bi-box-seam"></i>
                        </span>
                        <div>
                            <span>Produk Terjual</span>
                            <h4 class="mb-0">{{ $produkTerjual }}</h4>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- ================= GRAFIK + SIDEBAR ================= --}}
        <div class="row">

            {{-- GRAFIK --}}
            <div class="col-lg-8 mb-4">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="mb-0">Grafik Transaksi 7 Hari Terakhir</h5>
                    </div>
                    <div class="card-body">
                        <div id="chart-karyawan"></div>
                    </div>
                </div>
            </div>

            {{-- SIDEBAR --}}
            <div class="col-lg-4 mb-4">
                <div class="d-flex flex-column gap-3 h-100">

                    {{-- PESANAN PERLU DIPROSES --}}
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <h5 class="mb-0">Pesanan Perlu Diproses</h5>
                            <a href="{{ route('orders.index') }}" class="btn btn-sm btn-primary">
                                Lihat Pesanan
                            </a>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-hover mb-0">
                                <tbody>
                                    @forelse ($pesananPerluDiproses as $order)
                                        <tr>
                                            <td class="ps-3">
                                                <strong>#{{ $order->id }}</strong><br>
                                                <small class="text-muted">
                                                    {{ \Carbon\Carbon::parse($order->order_date)->format('H:i') }}
                                                </small>
                                            </td>
                                            <td class="text-end pe-3">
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
                                    @empty
                                        <tr>
                                            <td class="text-center py-3 text-muted">
                                                Tidak ada pesanan
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- PRODUK TERLARIS --}}
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Produk Terlaris</h5>
                        </div>
                        <div class="card-body">
                            @foreach ($produkTerlaris as $produk)
                                <div class="d-flex justify-content-between mb-2">
                                    <span>{{ $produk->flower->name }}</span>
                                    <strong>{{ $produk->total }}</strong>
                                </div>
                            @endforeach
                        </div>
                    </div>

                </div>
            </div>

        </div>

    </div>
@endsection

{{-- ================= CHART ================= --}}
@push('scripts')
    <script>
        new ApexCharts(document.querySelector("#chart-karyawan"), {
            chart: {
                type: 'line',
                height: 350,
                toolbar: {
                    show: false
                }
            },

            series: [{
                name: 'Omset',
                data: @json($chartTotal)
            }],

            xaxis: {
                categories: @json($chartTanggal),
                axisBorder: {
                    show: false
                },
                axisTicks: {
                    show: false
                },
                labels: {
                    style: {
                        colors: '#6b7280',
                        fontSize: '13px'
                    }
                }
            },

            yaxis: {
                labels: {
                    formatter: val => val.toLocaleString('id-ID')
                }
            },

            stroke: {
                curve: 'smooth',
                width: 4
            },

            markers: {
                size: 7,
                colors: ['#696cff'],
                strokeColors: '#fff',
                strokeWidth: 3,
                hover: {
                    size: 9
                }
            },

            grid: {
                borderColor: '#e5e7eb',
                strokeDashArray: 6,
                xaxis: {
                    lines: {
                        show: false
                    }
                },
                yaxis: {
                    lines: {
                        show: true
                    }
                }
            },

            tooltip: {
                y: {
                    formatter: val => 'Rp ' + val.toLocaleString('id-ID')
                }
            },

            colors: ['#696cff']
        }).render();
    </script>
@endpush
