@extends('backend.v_layouts.app')
@section('content')
    <div class="content-wrapper">
        <!-- Content -->

        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"></span> Daftar Karyawan</h4>

            <!-- Basic Bootstrap Table -->
            <a href="{{ route('admin.daftarkaryawan.create') }}" class="btn btn-info mb-3">Tambah Karyawan</a>
            <div class="card">
                <h5 class="card-header">Table Karyawan</h5>
                <div class="table-responsive text-nowrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Status</th>
                                <th>Role</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @foreach ($index as $row)
                                <tr>
                                    <td class=""><strong>{{ $loop->iteration }}</strong></td>
                                    <td><i class="fab fa-angular fa-lg text-danger me-0"></i>{{ $row->name }}</td>
                                    {{-- <td><span class="badge bg-label-primary me-1">Active</span></td> --}}
                                    <td>
                                        @if ($row->status == 1)
                                            <span class="badge bg-label-primary me-1"></i>Aktif</span>
                                        @elseif($row->status == 0)
                                            <span class="badge bg-label-danger me-1"></i>Non Aktif</span>
                                        @endif
                                    </td>
                                    {{-- {{ Auth::user()->role }} ({{ gettype(Auth::user()->role) }}) --}}
                                    <td>
                                        @if ($row->role == 1)
                                            <span class="badge bg-label-dark me-1"></i>Admin</span>
                                        @elseif($row->role == 0)
                                            <span class="badge bg-label-secondary me-1"></i>Karyawan</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="dropdown">
                                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                                data-bs-toggle="dropdown">
                                                <i class="bx bx-dots-vertical-rounded"></i>
                                            </button>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item"
                                                    href="{{ route('admin.daftarkaryawan.edit', $row->id) }}">
                                                    <i class="bx bx-edit-alt me-1"></i> Edit
                                                </a>

                                                <form action="{{ route('admin.daftarkaryawan.destroy', $row->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus karyawan ini?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="dropdown-item text-danger">
                                                        <i class="bx bx-trash me-1"></i> Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <!-- / Content -->

            <!-- Footer -->
            <!-- / Footer -->

            <div class="content-backdrop fade"></div>
        </div>
    @endsection
