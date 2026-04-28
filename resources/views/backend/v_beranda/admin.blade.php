@extends('backend.v_layouts.app')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">

        {{-- JUDUL --}}
        <h4 class="fw-bold py-3 mb-4">
            <span class="text-muted fw-light">Dashboard /</span> Admin
        </h4>

        {{-- ===================== INFO CARDS ===================== --}}
        <div class="row">
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card">
                    <div class="card-body d-flex align-items-center">
                        <span class="avatar-initial rounded bg-label-primary me-3">
                            <i class="bi bi-people"></i>
                        </span>
                        <div>
                            <span>Total Karyawan</span>
                            <h4 class="mb-0">{{ $totalKaryawan }}</h4>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card">
                    <div class="card-body d-flex align-items-center">
                        <span class="avatar-initial rounded bg-label-success me-3">
                            <i class="bi bi-flower2"></i>
                        </span>
                        <div>
                            <span>Total Bunga</span>
                            <h4 class="mb-0">{{ $totalBunga }}</h4>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card">
                    <div class="card-body d-flex align-items-center">
                        <span class="avatar-initial rounded bg-label-warning me-3">
                            <i class="bi bi-bag-check"></i>
                        </span>
                        <div>
                            <span>Total Pesanan</span>
                            <h4 class="mb-0">{{ $totalPesanan }}</h4>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card">
                    <div class="card-body d-flex align-items-center">
                        <span class="avatar-initial rounded bg-label-info me-3">
                            <i class="bi bi-cash-coin"></i>
                        </span>
                        <div>
                            <span>Total Omset</span>
                            <h4 class="mb-0">
                                Rp {{ number_format($totalOmset, 0, ',', '.') }}
                            </h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ===================== GRAFIK + SIDEBAR ===================== --}}
        <div class="row">

            {{-- GRAFIK --}}
            <div class="col-lg-8 mb-4">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="mb-0">Grafik Omset Bulanan</h5>
                    </div>
                    <div class="card-body">
                        <div id="chart-omset"></div>
                    </div>
                </div>
            </div>

            {{-- SIDEBAR KANAN --}}
            <div class="col-lg-4 mb-4">
                <div class="d-flex flex-column gap-3 h-100">

                    {{-- STATUS PESANAN --}}
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Status Pesanan</h5>
                        </div>
                        <div class="card-body">
                            @foreach ($statusPesanan as $status => $jumlah)
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-capitalize">{{ $status }}</span>
                                    <span class="fw-semibold">{{ $jumlah }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- BUNGA TERLARIS --}}
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Bunga Terlaris</h5>
                        </div>
                        <div class="card-body">
                            @foreach ($bungaTerlaris as $bunga)
                                <div class="d-flex justify-content-between mb-2">
                                    <span>{{ $bunga->name }}</span>
                                    <span class="fw-semibold">{{ $bunga->total_terjual }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                </div>
            </div>

        </div>

        {{-- ===================== PESANAN TERBARU ===================== --}}
        <div class="row">
            <div class="col-lg-12 mb-4">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <h5 class="mb-0">Pesanan Terbaru</h5>
                        <a href="{{ route('orders.index') }}" class="btn btn-sm btn-primary">
                            Lihat Semua
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Kasir</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pesananTerbaru as $order)
                                    <tr>
                                        <td>{{ $order->order_date }}</td>
                                        <td>{{ $order->user->name }}</td>
                                        <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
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
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>

    </div>
@endsection

{{-- ===================== CHART JS ===================== --}}
@push('scripts')
    <script>
        var options = {
            chart: {
                type: 'line',
                height: 320,
                toolbar: {
                    show: false
                },
                zoom: {
                    enabled: false
                }
            },

            series: [{
                name: 'Omset',
                data: @json($chartOmset)
            }],

            xaxis: {
                categories: @json($chartBulan),
                labels: {
                    style: {
                        fontSize: '12px'
                    }
                }
            },

            stroke: {
                curve: 'smooth', // 🔥 GARIS HALUS
                width: 3
            },

            markers: {
                size: 5,
                strokeWidth: 2,
                hover: {
                    size: 7
                }
            },

            grid: {
                borderColor: '#f1f1f1',
                strokeDashArray: 4
            },

            dataLabels: {
                enabled: false
            },

            tooltip: {
                y: {
                    formatter: function(val) {
                        return 'Rp ' + val.toLocaleString('id-ID');
                    }
                }
            },

            colors: ['#696cff'] // warna khas template kamu
        };

        var chart = new ApexCharts(
            document.querySelector("#chart-omset"),
            options
        );

        chart.render();
    </script>
@endpush
