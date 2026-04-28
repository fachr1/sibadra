@extends('layouts.master')
@section('title')
    Data User
@endsection
@section('css')
    <!-- DataTables -->
@endsection
@section('body')

    <body data-sidebar="dark">
    @endsection
    @section('content')

        <div class="page-title-box">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h6 class="page-title">Data User</h6>
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="#">SIBADRA</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Data User</li>
                    </ol>
                </div>
                <div class="col-md-4">
                    @if (strcasecmp((string) auth()->user()->role, 'Superuser') === 0)
                        <div class="float-end d-none d-md-block">
                            <div class="d-grid">
                                <button type="button" class="btn font-size-16 btn-primary" id="btn-new-event"
                                    data-bs-toggle="modal" data-bs-target="#myModal"><i
                                        class="mdi mdi-plus-circle-outline"></i> Tambah User</button>
                            </div>
                        </div>

                        <div id="myModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
                            tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header py-3 px-4">
                                        <h5 class="modal-title">Tambah User</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <form method="POST" action="{{ route('data-user.store') }}"
                                            class="needs-validation" id="form-create-user" novalidate>
                                            @csrf
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label class="form-label">Nama</label>
                                                        <input
                                                            class="form-control @error('name', 'createUser') is-invalid @enderror"
                                                            type="text" name="name" id="name" required
                                                            value="{{ old('name') }}" autocomplete="name" />
                                                        <div class="invalid-feedback">Please provide a valid event name
                                                        </div>

                                                        @error('name', 'createUser')
                                                            <span class="invalid-feedback d-block" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label class="form-label">NIP</label>
                                                        <input
                                                            class="form-control @error('nip', 'createUser') is-invalid @enderror"
                                                            type="text" name="nip" id="nip"
                                                            value="{{ old('nip') }}" required autocomplete="nip" />
                                                        <div class="invalid-feedback">Please provide a valid event name
                                                        </div>

                                                        @error('nip', 'createUser')
                                                            <span class="invalid-feedback d-block" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label class="form-label">Jabatan</label>
                                                        <select
                                                            class="form-select @error('role', 'createUser') is-invalid @enderror"
                                                            name="role" id="role" required>
                                                            <option selected value=""> --Pilih-- </option>
                                                            <option value="Kepala Puskesmas">Kepala Puskesmas</option>
                                                            <option value="Klaster 1">PJ Klaster 1</option>
                                                            <option value="Klaster 2">PJ Klaster 2</option>
                                                            <option value="Klaster 3">PJ Klaster 3</option>
                                                            <option value="Klaster 4">PJ Klaster 4</option>
                                                            <option value="Klaster 5">PJ Klaster 5</option>
                                                        </select>
                                                        <div class="invalid-feedback">Please provide a valid event name
                                                        </div>

                                                        @error('role', 'createUser')
                                                            <span class="invalid-feedback d-block" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label class="form-label">BLUD</label>
                                                        <select
                                                            class="form-select @error('upt', 'createUser') is-invalid @enderror"
                                                            name="upt" id="upt" required>
                                                            <option value=""> --Pilih-- </option>
                                                            @foreach ($unitBludOptions as $uptNama)
                                                                <option value="{{ $uptNama }}"
                                                                    {{ old('upt') == $uptNama ? 'selected' : '' }}>
                                                                    {{ $uptNama }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <div class="invalid-feedback">Please provide a valid event name
                                                        </div>

                                                        @error('upt', 'createUser')
                                                            <span class="invalid-feedback d-block" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label class="form-label">Email</label>
                                                        <input
                                                            class="form-control @error('email', 'createUser') is-invalid @enderror"
                                                            type="email" name="email" id="email" required
                                                            value="{{ old('email') }}" />
                                                        <div class="invalid-feedback">Please provide a valid event name
                                                        </div>

                                                        @error('email', 'createUser')
                                                            <span class="invalid-feedback d-block" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label class="form-label">Password</label>
                                                        <input
                                                            class="form-control @error('password', 'createUser') is-invalid @enderror"
                                                            type="password" name="password" id="password" required />
                                                        <div class="invalid-feedback">Please provide a valid event name
                                                        </div>

                                                        @error('password', 'createUser')
                                                            <span class="invalid-feedback d-block" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label class="form-label">Konfirmasi Password</label>
                                                        <input
                                                            class="form-control @error('password_confirmation', 'createUser') is-invalid @enderror"
                                                            type="password" name="password_confirmation"
                                                            id="password-confirm" required />
                                                        <div class="invalid-feedback">Please provide a valid event name
                                                        </div>

                                                        @error('password_confirmation', 'createUser')
                                                            <span class="invalid-feedback d-block" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </div>

                                            </div>
                                    </div>
                                    <div class="row m-3">
                                        <div class="col-6">

                                        </div>
                                        <div class="col-6 text-end">
                                            <button type="button" class="btn btn-light me-1"
                                                data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-success"
                                                id="btn-save-event">Simpan</button>
                                        </div>
                                    </div>
                                    </form>
                                </div>
                            </div> <!-- end modal-content-->
                        </div> <!-- end modal dialog-->
                    @endif
                </div>

            </div>

        </div>
        </div>
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @php
                            $isSuperuser = strcasecmp((string) auth()->user()->role, 'Superuser') === 0;
                        @endphp
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>NIP</th>
                                        <th>Nama Pegawai</th>
                                        <th>Jabatan</th>
                                        <th>BLUD</th>
                                        @if ($isSuperuser)
                                            <th>Email</th>
                                            <th>Aksi</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data_user as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $item->nip }}</td>
                                            <td>{{ $item->name }}</td>
                                            <td>{{ $item->role }}</td>
                                            <td>{{ $item->upt }}</td>
                                            @if ($isSuperuser)
                                                <td>{{ $item->email }}</td>
                                                <td>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <button type="button" class="btn btn-info"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#myModal2-{{ $item->id }}">
                                                            <i class="mdi mdi-circle-edit-outline"></i>
                                                        </button>

                                                        <form action="{{ route('data-user.destroy', $item->id) }}"
                                                            method="POST" class="m-0"
                                                            onsubmit="return confirm('Yakin ingin menghapus user ini?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger">
                                                                <i class="mdi mdi-delete-off-outline"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            @endif
                                        </tr>
                                        @if ($isSuperuser)
                                            <div id="myModal2-{{ $item->id }}" class="modal fade" tabindex="-1"
                                                aria-labelledby="editUserLabel-{{ $item->id }}" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-header py-3 px-4">
                                                            <h5 class="modal-title"
                                                                id="editUserLabel-{{ $item->id }}">Edit User</h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>

                                                        <div class="modal-body p-4">
                                                            <form method="POST"
                                                                action="{{ route('data-user.update', $item->id) }}"
                                                                class="needs-validation" novalidate>
                                                                @csrf
                                                                @method('PUT')
                                                                <input type="hidden" name="edit_id"
                                                                    value="{{ $item->id }}">

                                                                <div class="row">
                                                                    <div class="col-md-6 mb-3">
                                                                        <label class="form-label">Nama</label>
                                                                        <input
                                                                            class="form-control @error('name', 'updateUser') is-invalid @enderror"
                                                                            type="text" name="name"
                                                                            value="{{ old('edit_id') == $item->id ? old('name') : $item->name }}"
                                                                            required>
                                                                    </div>

                                                                    <div class="col-md-6 mb-3">
                                                                        <label class="form-label">NIP</label>
                                                                        <input
                                                                            class="form-control @error('nip', 'updateUser') is-invalid @enderror"
                                                                            type="text" name="nip"
                                                                            value="{{ old('edit_id') == $item->id ? old('nip') : $item->nip }}"
                                                                            required>
                                                                    </div>

                                                                    <div class="col-md-6 mb-3">
                                                                        <label class="form-label">Jabatan</label>
                                                                        @php
                                                                            $selectedRole =
                                                                                old('edit_id') == $item->id
                                                                                    ? old('role')
                                                                                    : $item->role;
                                                                        @endphp
                                                                        <select
                                                                            class="form-select @error('role', 'updateUser') is-invalid @enderror"
                                                                            name="role" required>
                                                                            <option value=""> --Pilih-- </option>
                                                                            <option value="Kepala Puskesmas"
                                                                                {{ $selectedRole == 'Kepala Puskesmas' ? 'selected' : '' }}>
                                                                                Kepala Puskesmas</option>
                                                                            <option value="Klaster 1"
                                                                                {{ $selectedRole == 'Klaster 1' ? 'selected' : '' }}>
                                                                                PJ Klaster 1</option>
                                                                            <option value="Klaster 2"
                                                                                {{ $selectedRole == 'Klaster 2' ? 'selected' : '' }}>
                                                                                PJ Klaster 2</option>
                                                                            <option value="Klaster 3"
                                                                                {{ $selectedRole == 'Klaster 3' ? 'selected' : '' }}>
                                                                                PJ Klaster 3</option>
                                                                            <option value="Klaster 4"
                                                                                {{ $selectedRole == 'Klaster 4' ? 'selected' : '' }}>
                                                                                PJ Klaster 4</option>
                                                                            <option value="Klaster 5"
                                                                                {{ $selectedRole == 'Klaster 5' ? 'selected' : '' }}>
                                                                                PJ Klaster 5</option>
                                                                        </select>
                                                                    </div>

                                                                    <div class="col-md-6 mb-3">
                                                                        <label class="form-label">BLUD</label>
                                                                        @php
                                                                            $selectedUpt =
                                                                                old('edit_id') == $item->id
                                                                                    ? old('upt')
                                                                                    : $item->upt;
                                                                        @endphp
                                                                        <select
                                                                            class="form-select @error('upt', 'updateUser') is-invalid @enderror"
                                                                            name="upt" required>
                                                                            <option value=""> --Pilih-- </option>
                                                                            @foreach ($unitBludOptions as $uptNama)
                                                                                <option value="{{ $uptNama }}"
                                                                                    {{ $selectedUpt == $uptNama ? 'selected' : '' }}>
                                                                                    {{ $uptNama }}
                                                                                </option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>

                                                                    <div class="col-md-12 mb-3">
                                                                        <label class="form-label">Email</label>
                                                                        <input
                                                                            class="form-control @error('email', 'updateUser') is-invalid @enderror"
                                                                            type="email" name="email"
                                                                            value="{{ old('edit_id') == $item->id ? old('email') : $item->email }}"
                                                                            required>
                                                                    </div>

                                                                    <div class="col-md-6 mb-3">
                                                                        <label class="form-label">Password Baru
                                                                            (opsional)</label>
                                                                        <input
                                                                            class="form-control @error('password', 'updateUser') is-invalid @enderror"
                                                                            type="password" name="password">
                                                                    </div>

                                                                    <div class="col-md-6 mb-3">
                                                                        <label class="form-label">Konfirmasi
                                                                            Password</label>
                                                                        <input class="form-control" type="password"
                                                                            name="password_confirmation">
                                                                    </div>
                                                                </div>

                                                                <div class="text-end">
                                                                    <button type="button" class="btn btn-light me-1"
                                                                        data-bs-dismiss="modal">Batal</button>
                                                                    <button type="submit"
                                                                        class="btn btn-primary">Update</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>


            </div> <!-- end col -->
        </div> <!-- end row -->

    @endsection
    @section('scripts')
        <!-- Required datatable js -->
        <script src="{{ URL::asset('assets/libs/moment/moment.min.js') }}"></script>

        <script src="{{ URL::asset('assets/js/app.js') }}"></script>
        @if ($errors->createUser->any())
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const modalEl = document.getElementById('myModal');
                    if (modalEl) {
                        const modal = new bootstrap.Modal(modalEl);
                        modal.show();
                    }
                });
            </script>
        @endif

        @if ($errors->updateUser->any() && old('edit_id'))
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const modalEl = document.getElementById('myModal2-{{ old('edit_id') }}');
                    if (modalEl) {
                        const modal = new bootstrap.Modal(modalEl);
                        modal.show();
                    }
                });
            </script>
        @endif
    @endsection
