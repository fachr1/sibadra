@extends('layouts.master')
@section('title')
    Rencana Kebutuhan
@endsection

@section('css')
    <link href="{{ asset('assets/libs/bootstrap-editable/bootstrap-editable.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/libs/select2/select2.min.css') }}" rel="stylesheet">
@endsection

@section('content')
    <div class="page-title-box">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h6 class="page-title">Rincian Rencana Kebutuhan</h6>
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item">
                        <a href="#">SIBADRA</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Rincian Rencana Kebutuhan</li>
                </ol>
            </div>
            <div class="col-md-4">
                <div class="float-end d-none d-md-block">
                    <div class="d-grid">

                        <button type="button" class="btn font-size-16 btn-primary" id="btn-new-event"
                            data-bs-toggle="modal" data-bs-target="#myModal"><i class="mdi mdi-plus-circle-outline"></i>
                            Buat Rencana Kebutuhan</button>
                    </div>
                </div>
                <div id="myModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header py-3 px-4">
                                <h5 class="modal-title">Buat Rencana Kebutuhan</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-4">
                                <form method="POST" action="{{ route('rencana-kebutuhan.store') }}" id="form-create-renbut"
                                    class="needs-validation" novalidate>
                                    @csrf

                                    <div class="row">

                                        {{-- NAMA BLUD --}}
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Nama BLUD</label>
                                                <input class="form-control" type="text" value="{{ Auth::user()->upt }}"
                                                    disabled>
                                                <input type="hidden" name="nama_blud" value="{{ Auth::user()->upt }}">
                                            </div>
                                        </div>

                                        {{-- TAHUN --}}
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Tahun Anggaran</label>
                                                <input class="form-control" type="text" value="2027" disabled>
                                                <input type="hidden" name="tahun_anggaran" value="2027">
                                            </div>
                                        </div>

                                        {{-- NAMA UNIT --}}
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Nama Unit</label>
                                                <select
                                                    class="form-control @error('nama_unit', 'createRenbut') is-invalid @enderror"
                                                    name="nama_unit" required>
                                                    <option value="">-- Pilih Unit --</option>
                                                    <option value="Klaster 1">Klaster 1 - Manajemen</option>
                                                    <option value="Klaster 2">Klaster 2 - Ibu dan Anak</option>
                                                    <option value="Klaster 3">Klaster 3 - Usia Dewasa & Lanjut Usia
                                                    </option>
                                                    <option value="Klaster 4">Klaster 4 - Penanggulangan Penyakit
                                                        Menular
                                                    </option>
                                                    <option value="Lintas Klaster">Lintas Klaster</option>
                                                </select>
                                                @error('nama_unit', 'createRenbut')
                                                    <span class="invalid-feedback d-block"
                                                        role="alert"><strong>{{ $message }}</strong></span>
                                                @enderror
                                            </div>
                                        </div>

                                        {{-- PROGRAM --}}
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Program</label>
                                                <input class="form-control" type="text"
                                                    value="1.02.01 - PROGRAM PENUNJANG URUSAN PEMERINTAHAN DAERAH KABUPATEN/KOTA"
                                                    disabled>
                                                <input type="hidden" name="program"
                                                    value="1.02.01 - PROGRAM PENUNJANG URUSAN PEMERINTAHAN DAERAH KABUPATEN/KOTA">

                                                <div class="invalid-feedback">Please provide a valid program</div>
                                                @error('program')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        {{-- KEGIATAN --}}
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Kegiatan</label>

                                                <input class="form-control" type="text"
                                                    value="1.02.01.2.10 - Peningkatan Pelayanan BLUD" disabled>
                                                <input type="hidden" name="kegiatan"
                                                    value="1.02.01.2.10 - Peningkatan Pelayanan BLUD">
                                            </div>
                                        </div>

                                        {{-- SUB KEGIATAN --}}
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Sub Kegiatan</label>

                                                <input class="form-control" type="text"
                                                    value="1.02.01.2.10.0001 - Pelayanan dan Penunjang Pelayanan BLUD"
                                                    disabled>
                                                <input type="hidden" name="subkegiatan"
                                                    value="1.02.01.2.10.0001 - Pelayanan dan Penunjang Pelayanan BLUD">
                                            </div>
                                        </div>

                                        {{-- SPESIFIKASI --}}
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Uraian</label>
                                                <input type="text" name="uraian"
                                                    class="form-control @error('uraian', 'createRenbut') is-invalid @enderror"
                                                    required>
                                                @error('uraian', 'createRenbut')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Spesifikasi</label>
                                                <input type="text" name="spesifikasi"
                                                    class="form-control @error('spesifikasi', 'createRenbut') is-invalid @enderror"
                                                    required>
                                                @error('spesifikasi', 'createRenbut')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Ruang</label>
                                                <input type="text" name="ruang"
                                                    class="form-control @error('ruang', 'createRenbut') is-invalid @enderror"
                                                    required>
                                                @error('ruang', 'createRenbut')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Satuan</label>
                                                <input type="text" name="satuan"
                                                    class="form-control @error('satuan', 'createRenbut') is-invalid @enderror"
                                                    required>
                                                @error('satuan', 'createRenbut')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Keterangan</label>
                                                <input type="text" name="keterangan"
                                                    class="form-control @error('keterangan', 'createRenbut') is-invalid @enderror"
                                                    required>
                                                @error('keterangan', 'createRenbut')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        {{-- JUMLAH --}}
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Jumlah</label>
                                                <input type="number" name="jumlah" id="jumlah"
                                                    class="form-control @error('jumlah', 'createRenbut') is-invalid @enderror"
                                                    required>
                                                @error('jumlah', 'createRenbut')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        {{-- HARGA --}}
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Harga Satuan</label>
                                                <input type="number" name="harga_satuan" id="harga_satuan"
                                                    class="form-control @error('harga_satuan', 'createRenbut') is-invalid @enderror"
                                                    required>
                                                @error('harga_satuan', 'createRenbut')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        {{-- TOTAL --}}
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Jumlah Harga</label>
                                                <input type="number" id="jumlah_harga_view" class="form-control"
                                                    disabled>
                                                <input type="hidden" name="jumlah_harga" id="jumlah_harga">
                                            </div>
                                        </div>

                                    </div>

                                    <div class="text-end">
                                        <a href="{{ route('rencana-kebutuhan.index') }}" class="btn btn-light">
                                            Batal
                                        </a>

                                        <button type="submit" class="btn btn-success">
                                            Simpan
                                        </button>
                                    </div>

                                </form>
                            </div>
                        </div>
                        <!-- end modal-content-->
                    </div>
                    <!-- end modal dialog-->
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">

    </div>
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    @php
                        $role = strtolower(trim((string) auth()->user()->role));
                        $canManageDanaAkun = in_array($role, ['kepala puskesmas', 'klaster 1', 'superuser'], true);
                    @endphp

                    <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap"
                        style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Uraian</th>
                                @if ($canManageDanaAkun)
                                    <th>Sumber Dana</th>
                                    <th>Nama Barang/Jasa</th>
                                @endif
                                <th>Nama Unit</th>
                                <th>Spesifikasi</th>
                                <th>Jumlah</th>
                                <th>Harga Satuan (Rp)</th>
                                <th>Jumlah Harga (Rp)</th>
                                <th>Satuan</th>
                                <th>Ruang</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($renbut as $item)
                                <tr>
                                    <td class="{{ $item->trashed() ? 'text-decoration-line-through' : '' }}">
                                        {{ $loop->iteration }}</td>
                                    <td class="{{ $item->trashed() ? 'text-decoration-line-through' : '' }}">
                                        {{ $item->uraian ?? 'N/A' }}</td>

                                    @if ($canManageDanaAkun)
                                        <td class="{{ $item->trashed() ? 'text-decoration-line-through' : '' }}">
                                            @if ($item->trashed())
                                                {{ $item->sumber_dana ?? '-' }}
                                            @else
                                                <span class="text-sumber-dana" data-id="{{ $item->id }}">
                                                    {{ $item->sumber_dana ?? 'Pilih Sumber Dana' }}
                                                </span>
                                                <br><br>
                                                <select class="form-control select-sumber-dana d-none"
                                                    data-id="{{ $item->id }}">
                                                    <option value="">Pilih Sumber Dana</option>
                                                    <option value="APBD">APBD</option>
                                                    <option value="APBN">APBN</option>
                                                    <option value="BLUD">BLUD</option>
                                                    <option value="HIBAH">HIBAH</option>
                                                    <option value="LAINNYA">LAINNYA</option>
                                                </select>
                                            @endif
                                        </td>

                                        <td class="{{ $item->trashed() ? 'text-decoration-line-through' : '' }}">
                                            @if ($item->trashed())
                                                {{ $item->akuns?->kode_rek && $item->akuns?->uraian ? $item->akuns->kode_rek . ' - ' . $item->akuns->uraian : '-' }}
                                            @else
                                                <span class="text-akun" data-id="{{ $item->id }}"
                                                    data-value="{{ $item->akun_id }}">
                                                    {{ $item->akuns?->kode_rek && $item->akuns?->uraian ? $item->akuns->kode_rek . ' - ' . $item->akuns->uraian : 'Pilih Barang/Jasa' }}
                                                </span>
                                                <br><br>
                                                <select class="form-control select-akun d-none"
                                                    data-id="{{ $item->id }}"></select>
                                            @endif
                                        </td>
                                    @endif


                                    <td class="{{ $item->trashed() ? 'text-decoration-line-through' : '' }}">
                                        {{ $item->nama_unit }}</td>
                                    <td class="{{ $item->trashed() ? 'text-decoration-line-through' : '' }}">
                                        {{ $item->spesifikasi }}</td>
                                    <td class="{{ $item->trashed() ? 'text-decoration-line-through' : '' }}">
                                        {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                                    <td class="{{ $item->trashed() ? 'text-decoration-line-through' : '' }}">
                                        {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                                    <td class="{{ $item->trashed() ? 'text-decoration-line-through' : '' }}">
                                        {{ number_format($item->jumlah_harga, 0, ',', '.') }}</td>
                                    <td class="{{ $item->trashed() ? 'text-decoration-line-through' : '' }}">
                                        {{ $item->satuan }}</td>
                                    <td class="{{ $item->trashed() ? 'text-decoration-line-through' : '' }}">
                                        {{ $item->ruang }}</td>
                                    <td class="{{ $item->trashed() ? 'text-decoration-line-through' : '' }}">
                                        {{ $item->keterangan }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
        <!-- end col -->
    </div>
    <!-- end row -->
@endsection

@section('scripts')
    <script>
        const tableData = @json($renbut);
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const jumlah = document.getElementById('jumlah');
            const harga = document.getElementById('harga_satuan');
            const total = document.getElementById('jumlah_harga');
            const tota_view = document.getElementById('jumlah_harga_view');

            function hitungTotal() {
                let valJumlah = parseFloat(jumlah.value) || 0;
                let valHarga = parseFloat(harga.value) || 0;
                total.value = valJumlah * valHarga;
                tota_view.value = valJumlah * valHarga;
            }
            jumlah.addEventListener('input', hitungTotal);
            harga.addEventListener('input', hitungTotal);
        });

        document.querySelectorAll('.modal').forEach(function(modal) {
            modal.addEventListener('shown.bs.modal', function() {

                let jumlah = modal.querySelector('.edit-jumlah');
                let harga = modal.querySelector('.edit-harga');
                let total = modal.querySelector('.edit-total');
                let totalView = modal.querySelector('.edit-total-view');

                if (jumlah && harga) {
                    let valJumlah = parseFloat(jumlah.value) || 0;
                    let valHarga = parseFloat(harga.value) || 0;

                    let hasil = valJumlah * valHarga;

                    if (total) total.value = hasil;
                    if (totalView) totalView.value = hasil;
                }
            });
        });
    </script>

    <script src="{{ asset('assets/js/pages/datatables.init.js') }}"></script>
    <script src="{{ asset('assets/libs/datatables/dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/libs/jquery-ui-dist/jquery-ui.min.js') }}"></script>
    <script src="{{ asset('assets/libs/bootstrap-maxlength/bootstrap-maxlength.min.js') }}"></script>
    {{-- <script src="{{ asset('assets/libs/bootstrap-editable/bootstrap-editable.min.js') }}"></script> --}}
    <script src="{{ asset('assets/libs/select2/select2.min.js') }}"></script>
    <script src="{{ asset('assets/js/pages/form-advanced.init.js') }}"></script>
    <script src="{{ asset('assets/js/app.js') }}"></script>

    @if ($canManageDanaAkun)
        <script>
            $(document).ready(function() {

                // aktifkan select2
                $('.select-sumber-dana').not('[disabled]').select2({
                    width: '200px'
                });

                // klik text → tampilkan select
                $(document).on('click', '.text-sumber-dana', function() {
                    let id = $(this).data('id');

                    let textEl = $(this);
                    let selectEl = $(`.select-sumber-dana[data-id="${id}"]`);

                    textEl.addClass('d-none');
                    selectEl.removeClass('d-none');

                    // set value awal
                    let current = textEl.text().trim();
                    selectEl.val(current).trigger('change');

                    selectEl.select2('open');
                });

                // saat pilih value → simpan
                $(document).on('change', '.select-sumber-dana', function() {
                    let id = $(this).data('id');
                    let value = $(this).val();

                    let selectEl = $(this);
                    let textEl = $(`.text-sumber-dana[data-id="${id}"]`);

                    textEl.text('Loading...');

                    $.ajax({
                        url: '/rencana-kebutuhan/update-sumber-dana',
                        type: 'POST',
                        data: {
                            id: id,
                            sumber_dana: value,
                            _token: $('meta[name="csrf-token"]').attr('content')
                        },

                        success: function(res) {
                            if (res.success) {
                                textEl.text(value || 'Pilih Sumber Dana');
                            } else {
                                alert(res.message);
                            }
                        },

                        error: function(xhr) {
                            console.log(xhr.responseText);
                            alert('Terjadi error');
                        },

                        complete: function() {
                            selectEl.addClass('d-none');
                            textEl.removeClass('d-none');
                        }
                    });
                });

                // klik luar → cancel edit
                $(document).on('click', function(e) {
                    if (!$(e.target).closest('.select2-container, .select-sumber-dana').length) {
                        $('.select-sumber-dana').addClass('d-none');
                        $('.text-sumber-dana').removeClass('d-none');
                    }
                });

            });

            $(document).ready(function() {

                $('.select-akun').not('[disabled]').select2({
                    width: '300px',
                    placeholder: 'Pilih akun',
                    allowClear: true,

                    ajax: {
                        url: '/api/akun',
                        dataType: 'json',
                        delay: 250,

                        data: function(params) {
                            return {
                                q: params.term
                            };
                        },

                        processResults: function(data) {
                            return {
                                results: data
                            };
                        }
                    }
                });

                // 🔹 INIT SELECT2 (AJAX)
                // function initSelectAkun(el) {
                //     el.select2({

                //     });
                // }

                // 🔹 KLIK TEXT → JADI SELECT
                $(document).on('click', '.text-akun', function() {
                    let id = $(this).data('id');

                    let textEl = $(this);
                    let selectEl = $(`.select-akun[data-id="${id}"]`);

                    textEl.addClass('d-none');
                    selectEl.removeClass('d-none');

                    // set value awal
                    let currentId = textEl.data('value');
                    selectEl.val(currentId).trigger('change');

                    // textEl.data('value', akun_id);

                    selectEl.select2('open');
                });

                // 🔹 SAAT PILIH → SIMPAN
                $(document).on('select2:select', '.select-akun', function(e) {

                    let id = $(this).data('id');
                    let data = e.params.data;

                    let akun_id = data.id;
                    let akun_text = data.text;

                    let selectEl = $(this);
                    let textEl = $(`.text-akun[data-id="${id}"]`);

                    textEl.text('Loading...');

                    $.ajax({
                        url: '/rencana-kebutuhan/update-akun',
                        type: 'POST',
                        data: {
                            id: id,
                            akun_id: akun_id,
                            _token: $('meta[name="csrf-token"]').attr('content')
                        },

                        success: function(res) {
                            if (res.success) {
                                textEl.text(akun_text);
                            } else {
                                alert(res.message);
                            }
                        },

                        error: function(xhr) {
                            console.log(xhr.responseText);
                            alert('Gagal update akun');
                        },

                        complete: function() {
                            selectEl.addClass('d-none');
                            textEl.removeClass('d-none');
                        }
                    });

                });

                // 🔹 KLIK LUAR → CANCEL
                $(document).on('click', function(e) {
                    if (!$(e.target).closest('.select2-container, .select-akun').length) {
                        $('.select-akun').addClass('d-none');
                        $('.text-akun').removeClass('d-none');
                    }
                });

            });
        </script>
    @endif

    @if ($errors->createRenbut->any())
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
@endsection
