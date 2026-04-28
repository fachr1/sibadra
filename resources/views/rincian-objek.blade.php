    @extends('layouts.master')
    @section('title')
        RBA
    @endsection
    @section('css')
        <!-- DataTables -->

        <style>
            .select2-container {
                width: 100% !important;
            }

            .select2-dropdown {
                z-index: 9999 !important;
            }
        </style>
    @endsection
    @section('body')

        <body data-sidebar="dark">
            @endsection @section('content')
            <div class="page-title-box">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h6 class="page-title">Rencana Bisnis dan Anggaran</h6>
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item">
                                <a href="#">SIBADRA</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Rencana Bisnis dan Anggaran</li>
                        </ol>
                    </div>


                </div>
            </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="text-center">
                                <h5 class="mb-1 fw-bold text-uppercase">Rencana Bisnis dan Anggaran</h5>
                                <div class="fw-semibold">BLUD {{ Auth::user()->upt }}</div>
                                <div class="fw-semibold">Pemerintah Kota Sukabumi</div>
                                <div class="mt-1">Tahun Anggaran 2027</div>
                            </div>
                        </div>
                        <div class="card-body">
                            <table class="table table-borderless table-sm mb-0">
                                <tr>
                                    <td style="width: 150px;"><strong>Program</strong></td>
                                    <td style="width: 10px;">:</td>
                                    <td>1.02.01 - PROGRAM PENUNJANG URUSAN PEMERINTAHAN DAERAH KABUPATEN/KOTA</td>
                                </tr>
                                <tr>
                                    <td><strong>Kegiatan</strong></td>
                                    <td>:</td>
                                    <td>1.02.01.2.10 - Peningkatan Pelayanan BLUD</td>
                                </tr>
                                <tr>
                                    <td><strong>Sub Kegiatan</strong></td>
                                    <td>:</td>
                                    <td>1.02.01.2.10.0001 - Pelayanan dan Penunjang Pelayanan BLUD</td>
                                </tr>
                            </table>
                        </div>
                        <div class="card-body pt-0">
                            <div class="text-end">

                                <a href="{{ route('rba.pdf') }}" class="btn btn-success">
                                    <i class="fas fa-file-pdf"></i> Unduh PDF
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            @php
                                $role = strtolower(trim((string) auth()->user()->role));
                                $canDeleteRenbut = in_array($role, ['kepala puskesmas', 'klaster 1'], true);
                            @endphp
                            <table class="table table-striped table-bordered">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Kode Rekening</th>
                                        <th>Uraian</th>
                                        <th>Jumlah Harga (Rp)</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($grouped as $akun_id => $items)
                                        @php
                                            $collapseId = 'akun_' . $akun_id;
                                            $first = $items->first();
                                        @endphp

                                        <!-- HEADER AKUN -->
                                        <tr class="table-secondary" data-bs-toggle="collapse"
                                            data-bs-target="#{{ $collapseId }}" style="cursor: pointer;">

                                            <td><strong>{{ $first->akuns->kode_rek ?? '-' }}</strong></td>
                                            <td><strong>{{ $first->akuns->uraian ?? '-' }}</strong></td>
                                            <td><strong>{{ number_format($items->sum('jumlah_harga'), 0, ',', '.') }}</strong>
                                            </td>
                                        </tr>

                                        <!-- COLLAPSE DETAIL -->
                                        <tr class="collapse" id="{{ $collapseId }}">
                                            <td colspan="4" class="p-0">

                                                <div class="p-3">

                                                    <table class="table table-sm table-bordered mb-0">
                                                        <thead class="table-light">
                                                            <tr>
                                                                <th>Uraian</th>
                                                                <th>Koefisien</th>
                                                                <th>Satuan</th>
                                                                <th>Harga (Rp)</th>
                                                                <th>PPN (%)</th>
                                                                <th>Jumlah (Rp)</th>
                                                                <th>Keterangan (Rp)</th>
                                                                <th>Aksi</th>
                                                            </tr>
                                                        </thead>

                                                        <tbody>
                                                            @foreach ($items as $sub)
                                                                <tr>
                                                                    <td>{{ $sub->uraian }}</td>
                                                                    <td>{{ $sub->jumlah }}</td>
                                                                    <td>{{ $sub->satuan }}</td>
                                                                    <td>{{ number_format($sub->harga_satuan, 0, ',', '.') }}
                                                                    </td>
                                                                    <td>-</td>
                                                                    <td>{{ number_format($sub->jumlah_harga, 0, ',', '.') }}
                                                                    </td>
                                                                    <td>{{ $sub->keterangan }}</td>
                                                                    <td>
                                                                        <div
                                                                            class="d-flex align-items-center gap-2 flex-wrap">
                                                                            <a href="javascript:void(0)"
                                                                                class="btn btn-info btn-sm btn-edit"
                                                                                data-id="{{ $sub->id }}"
                                                                                data-uraian="{{ $sub->uraian }}"
                                                                                data-jumlah="{{ $sub->jumlah }}"
                                                                                data-satuan="{{ $sub->satuan }}"
                                                                                data-harga="{{ $sub->harga_satuan }}"
                                                                                data-keterangan="{{ $sub->keterangan }}"
                                                                                data-nama_blud="{{ $sub->nama_blud }}"
                                                                                data-nama_unit="{{ $sub->nama_unit }}"
                                                                                data-tahun_anggaran="{{ $sub->tahun_anggaran }}"
                                                                                data-program="{{ $sub->program }}"
                                                                                data-kegiatan="{{ $sub->kegiatan }}"
                                                                                data-subkegiatan="{{ $sub->subkegiatan }}"
                                                                                data-ruang="{{ $sub->ruang }}"
                                                                                data-spesifikasi="{{ $sub->spesifikasi }}"
                                                                                data-sumber_dana="{{ $sub->sumber_dana }}"
                                                                                data-bs-toggle="modal"
                                                                                data-bs-target="#modalEdit">
                                                                                Edit
                                                                            </a>

                                                                            @if ($canDeleteRenbut)
                                                                                <form
                                                                                    action="{{ route('rencana-kebutuhan.destroy', $sub->id) }}"
                                                                                    method="POST" class="m-0"
                                                                                    onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                                                                    @csrf
                                                                                    @method('DELETE')
                                                                                    <button type="submit"
                                                                                        class="btn btn-danger btn-sm">
                                                                                        Hapus
                                                                                    </button>
                                                                                </form>
                                                                            @endif
                                                                        </div>
                                                                    </td>

                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>

                                                </div>

                                            </td>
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

            <div class="modal fade" id="modalEdit" tabindex="-1">
                <div class="modal-dialog modal-md">
                    <form method="POST" id="formEdit">
                        @csrf
                        @method('PUT')

                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Rencana Kebutuhan</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">

                                <input type="hidden" name="id" id="edit-id">
                                <input type="hidden" name="nama_blud" id="edit-nama_blud">
                                <input type="hidden" name="nama_unit" id="edit-nama_unit">
                                <input type="hidden" name="tahun_anggaran" id="edit-tahun_anggaran">
                                <input type="hidden" name="program" id="edit-program">
                                <input type="hidden" name="kegiatan" id="edit-kegiatan">
                                <input type="hidden" name="subkegiatan" id="edit-subkegiatan">
                                <input type="hidden" name="ruang" id="edit-ruang">
                                <input type="hidden" name="spesifikasi" id="edit-spesifikasi">
                                <input type="hidden" name="sumber_dana" id="edit-sumber_dana">

                                <div class="mb-3">
                                    <label>Uraian</label>
                                    <input type="text" name="uraian" id="edit-uraian" class="form-control">
                                </div>

                                <div class="mb-3">
                                    <label>Jumlah</label>
                                    <input type="number" name="jumlah" id="edit-jumlah" class="form-control">
                                </div>

                                <div class="mb-3">
                                    <label>Satuan</label>
                                    <input type="text" name="satuan" id="edit-satuan" class="form-control">
                                </div>

                                <div class="mb-3">
                                    <label>Harga Satuan</label>
                                    <input type="number" name="harga_satuan" id="edit-harga" class="form-control">
                                </div>

                                <div class="mb-3">
                                    <label>Total Harga</label>
                                    <input type="text" id="edit-jumlah-harga" class="form-control" readonly>
                                </div>
                                <input type="hidden" name="jumlah_harga" id="edit-jumlah-harga-hidden">
                                <div class="mb-3">
                                    <label>Spesifikasi</label>
                                    <textarea name="keterangan" id="edit-keterangan" class="form-control"></textarea>
                                </div>

                            </div>

                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Simpan</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            @endsection @section('scripts')

            <script src="{{ URL::asset('assets/libs/moment/moment.min.js') }}"></script>
            <script src="{{ URL::asset('assets/libs/jquery-ui-dist/jquery-ui.min.js') }}"></script>

            <script src="{{ URL::asset('assets/libs/bootstrap-maxlength/bootstrap-maxlength.min.js') }}"></script>

            <script src="{{ URL::asset('assets/js/app.js') }}"></script>

            <script>
                function formatRupiah(angka) {
                    return new Intl.NumberFormat('id-ID').format(angka);
                }

                function hitungTotal() {
                    let jumlah = parseFloat(document.getElementById('edit-jumlah').value) || 0;
                    let harga = parseFloat(document.getElementById('edit-harga').value) || 0;

                    let total = jumlah * harga;

                    document.getElementById('edit-jumlah-harga').value = formatRupiah(total);
                    document.getElementById('edit-jumlah-harga-hidden').value = total;
                }

                document.querySelectorAll('.btn-edit').forEach(btn => {
                    btn.addEventListener('click', function() {

                        let id = this.dataset.id;

                        // FIELD YANG DIEDIT
                        document.getElementById('edit-id').value = id;
                        document.getElementById('edit-uraian').value = this.dataset.uraian;
                        document.getElementById('edit-jumlah').value = this.dataset.jumlah;
                        document.getElementById('edit-satuan').value = this.dataset.satuan;
                        document.getElementById('edit-harga').value = this.dataset.harga;
                        document.getElementById('edit-keterangan').value = this.dataset.keterangan;

                        // FIELD WAJIB VALIDASI (HIDDEN)
                        document.getElementById('edit-nama_blud').value = this.dataset.nama_blud;
                        document.getElementById('edit-nama_unit').value = this.dataset.nama_unit;
                        document.getElementById('edit-tahun_anggaran').value = this.dataset.tahun_anggaran;
                        document.getElementById('edit-program').value = this.dataset.program;
                        document.getElementById('edit-kegiatan').value = this.dataset.kegiatan;
                        document.getElementById('edit-subkegiatan').value = this.dataset.subkegiatan;
                        document.getElementById('edit-ruang').value = this.dataset.ruang;
                        document.getElementById('edit-spesifikasi').value = this.dataset.spesifikasi;
                        document.getElementById('edit-sumber_dana').value = this.dataset.sumber_dana;

                        document.getElementById('formEdit').action = `/rencana-kebutuhan/${id}`;

                        // hitung awal
                        setTimeout(() => {
                            hitungTotal();
                        }, 100);
                    });
                });

                document.getElementById('edit-jumlah').addEventListener('input', hitungTotal);
                document.getElementById('edit-harga').addEventListener('input', hitungTotal);
            </script>
        @endsection
