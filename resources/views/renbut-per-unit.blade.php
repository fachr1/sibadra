    @extends('layouts.master')
    @section('title')
        Rekap Rencana Kebutuhan per Unit
    @endsection
    @section('css')
        <!-- DataTables -->
        <link href="{{ asset('assets/libs/datatables/dataTables.min.css') }}" rel="stylesheet" type="text/css">
        <style>
            @media print {
                body * {
                    visibility: hidden;
                }

                .card,
                .card * {
                    visibility: visible;
                }

                .card {
                    position: absolute;
                    left: 0;
                    top: 0;
                    width: 100%;
                }

                button {
                    display: none;
                }

                table {
                    font-size: 12px;
                }
            }
        </style>
    @endsection
    @section('body')

        <body data-sidebar="dark">
            @endsection @section('content')
            <div class="page-title-box">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h6 class="page-title">Rekap Rencana Kebutuhan per Unit</h6>
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item">
                                <a href="#">SINATRA</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Rekap Rencana Kebutuhan per Unit</li>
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
                                <h5 class="mb-1 fw-bold text-uppercase">Rincian Rencana Kebutuhan per Unit</h5>
                                <div class="fw-semibold">BLUD {{ Auth::user()->upt }}</div>
                                <div class="fw-semibold">Pemerintah Kota Sukabumi</div>
                                <div class="mt-1">Tahun Anggaran 2027</div>
                            </div>
                        </div>
                        <div class="card-body pb-0">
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

                                <a href="{{ route('rincian.pdf') }}" class="btn btn-success">
                                    <i class="fas fa-file-pdf"></i> Unduh Semua (PDF)
                                </a>

                            </div>
                        </div>
                        <div class="card-body">

                            <table class="table table-striped table-bordered">
                                <thead class="table-dark">
                                    <tr>
                                        <th style="width: 30%">Nama Unit</th>
                                        <th>Total Anggaran (Rp)</th>
                                        <th style="width: 180px;" class="text-center">Unduh per Klaster</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($grouped as $klaster => $items)
                                        @php
                                            $collapseId = 'klaster_' . Str::slug($klaster, '_');
                                            $total = $items->sum('jumlah_harga');
                                        @endphp

                                        <!-- HEADER KLASTER -->
                                        <tr class="table-secondary">
                                            <td>
                                                <button type="button"
                                                    class="btn btn-link p-0 text-decoration-none text-dark fw-bold"
                                                    data-bs-toggle="collapse" data-bs-target="#{{ $collapseId }}"
                                                    aria-expanded="false" aria-controls="{{ $collapseId }}">
                                                    <i class="ti-angle-double-down me-2"></i>
                                                    {{ $klaster }}
                                                </button>
                                            </td>

                                            <td>
                                                <strong>{{ number_format($total, 0, ',', '.') }}</strong>
                                            </td>

                                            <td class="text-center">
                                                <a href="{{ route('rincian.pdf', ['nama_unit' => $klaster]) }}"
                                                    class="btn btn-sm btn-outline-success btn-download-pdf"
                                                    onclick="event.stopPropagation();">
                                                    <i class="fas fa-file-pdf"></i> PDF {{ $klaster }}
                                                </a>
                                            </td>
                                        </tr>

                                        <!-- CONTENT -->
                                        <tr>
                                            <td colspan="3" class="p-0">
                                                <div id="{{ $collapseId }}" class="collapse">

                                                    <table class="table table-sm table-bordered mb-0">
                                                        <thead class="table-light">
                                                            <tr>
                                                                <th style="width: 40px"></th>
                                                                <th>Uraian</th>
                                                                <th>Koefisien</th>
                                                                <th>Harga Satuan (Rp)</th>
                                                                <th>Jumlah Harga (Rp)</th>
                                                                <th>Satuan</th>
                                                                <th>Ruang</th>
                                                                <th>Keterangan</th>
                                                            </tr>
                                                        </thead>

                                                        <tbody>
                                                            @foreach ($items as $item)
                                                                @php
                                                                    $detailId = 'detail_' . $item->id;
                                                                @endphp

                                                                <!-- ROW ITEM -->
                                                                <tr class="toggle-detail" data-bs-toggle="collapse"
                                                                    data-bs-target="#{{ $detailId }}">

                                                                    <td class="text-center">
                                                                        <i class="bi bi-plus-circle"></i>
                                                                    </td>

                                                                    <td>{{ $item->uraian }} <br> Spesifikasi :
                                                                        {{ $item->spesifikasi }}</td>
                                                                    <td>{{ $item->jumlah }}</td>
                                                                    <td>{{ number_format($item->harga_satuan, 0, ',', '.') }}
                                                                    </td>
                                                                    <td>{{ number_format($item->jumlah_harga, 0, ',', '.') }}
                                                                    </td>
                                                                    <td>{{ $item->satuan }}</td>
                                                                    <td>{{ $item->ruang }}</td>
                                                                    <td>{{ $item->keterangan }}</td>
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
            @endsection @section('scripts')
            <script src="{{ URL::asset('assets/libs/moment/moment.min.js') }}"></script>
            <script src="{{ URL::asset('assets/libs/jquery-ui-dist/jquery-ui.min.js') }}"></script>
            <script src="{{ URL::asset('assets/libs/bootstrap-maxlength/bootstrap-maxlength.min.js') }}"></script>
            <script src="{{ URL::asset('assets/js/pages/form-advanced.init.js') }}"></script>
            <script src="{{ URL::asset('assets/js/app.js') }}"></script>

            <script>
                document.querySelectorAll('.toggle-detail').forEach(row => {
                    row.addEventListener('click', function() {
                        let icon = this.querySelector('i');
                        setTimeout(() => {
                            if (this.nextElementSibling.classList.contains('show')) {
                                icon.classList.remove('bi-plus-circle');
                                icon.classList.add('bi-dash-circle');
                            } else {
                                icon.classList.remove('bi-dash-circle');
                                icon.classList.add('bi-plus-circle');
                            }
                        }, 200);
                    });
                });
            </script>

            <script>
                function printPage() {
                    window.print();
                }
            </script>

            <script>
                document.querySelectorAll('.btn-download-pdf').forEach(btn => {
                    btn.addEventListener('click', function(e) {
                        e.stopPropagation();
                    });
                });
            </script>
        @endsection
