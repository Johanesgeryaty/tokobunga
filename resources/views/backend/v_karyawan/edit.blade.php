@extends('backend.v_layouts.app')

@section('content')
    <div class="container">
        <div class="card mt-4">
            <div class="card-header">
                <h5>Edit Karyawan</h5>
            </div>

            <div class="card-body">
                <form action="{{ route('admin.daftarkaryawan.update', $karyawan->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label>Nama</label>
                        <input type="text" name="name" class="form-control" value="{{ $karyawan->name }}">
                    </div>

                    <div class="mb-3">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" value="{{ $karyawan->username }}">
                    </div>

                    <div class="mb-3">
                        <label>Password (kosongkan jika tidak diubah)</label>
                        <input type="password" name="password" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Role</label>
                        <select name="role" class="form-select">
                            <option value="0" {{ $karyawan->role == 0 ? 'selected' : '' }}>Karyawan</option>
                            <option value="1" {{ $karyawan->role == 1 ? 'selected' : '' }}>Admin</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Status</label>
                        <select name="status" class="form-select">
                            <option value="1" {{ $karyawan->status == 1 ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ $karyawan->status == 0 ? 'selected' : '' }}>Non Aktif</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Foto</label><br>
                        @if ($karyawan->photo)
                            <img src="{{ asset('storage/' . $karyawan->photo) }}" width="120" class="mb-2">
                        @endif
                        <input type="file" name="photo" class="form-control">
                    </div>

                    <button class="btn btn-primary">Update</button>
                </form>
            </div>
        </div>
    </div>
@endsection
