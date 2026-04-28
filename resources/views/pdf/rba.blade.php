<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        table, th, td { border: 1px solid black; }
        th { background: #eee; }
        .text-center { text-align: center; }
        table {
            page-break-inside: avoid;
        }
    </style>
</head>
<body>

<div class="text-center">
    <h3>RINCIAN RENCANA KEBUTUHAN</h3>
    <div>BLUD {{ $user->upt ?? 'BLUD Puskesmas' }} Pemerintah Kota Sukabumi</div>
    <div>Tahun Anggaran 2027</div>
</div>

<br>
<br>

<table style="width: 100%; border: none; font-size: 12px;">
    <tr>
        <td style="width: 150px; border: none;"><strong>Program</strong></td>
        <td style="width: 10px; border: none;">:</td>
        <td style="border: none;">
            1.02.01 - PROGRAM PENUNJANG URUSAN PEMERINTAHAN DAERAH KABUPATEN/KOTA
        </td>
    </tr>
    <tr>
        <td style="border: none;"><strong>Kegiatan</strong></td>
        <td style="border: none;">:</td>
        <td style="border: none;">
            1.02.01.2.10 - Peningkatan Pelayanan BLUD
        </td>
    </tr>
    <tr>
        <td style="border: none;"><strong>Sub Kegiatan</strong></td>
        <td style="border: none;">:</td>
        <td style="border: none;">
            1.02.01.2.10.0001 - Pelayanan dan Penunjang Pelayanan BLUD
        </td>
    </tr>
</table>

<br>
@php
    $grandTotal = 0;
@endphp

<table style="width: 100%; border-collapse: collapse; font-size: 11px; border: 1px solid black; page-break-inside: auto;">
    <thead style="display: table-header-group;">
        <tr style="background: #ddd;">
            <th style="border: 1px solid black;">Kode Rekening</th>
            <th style="border: 1px solid black;">Uraian</th>
            <th style="border: 1px solid black;">Koefisien</th>
            <th style="border: 1px solid black;">Harga Satuan (Rp)</th>
            <th style="border: 1px solid black;">Jumlah Harga (Rp)</th>
            <th style="border: 1px solid black;">Satuan</th>
            <th style="border: 1px solid black;">Ruang</th>
            <th style="border: 1px solid black;">Keterangan</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($grouped as $klaster => $items)
            @php
                $subtotal = $items->sum('jumlah_harga');
                $grandTotal += $subtotal;
            @endphp

            @php
                $uraian = optional($items->first()->akuns)->uraian;
            @endphp

            {{-- Header per group --}}
            <tr style="background-color: #f2f2f2;">
                <td><strong>{{ $klaster }}</strong></td>
                <td><strong>{{ $uraian }}</strong></td>
                <td colspan="6"></td>
            </tr>

            <!-- DATA ITEM -->
            @foreach ($items as $item)
                <tr>
                    <td style="border: 1px solid black;">  </td>
                    
                    <td style="border: 1px solid black;">
                        {{ $item->uraian }} <br>
                        <small>Spesifikasi: {{ $item->spesifikasi }}</small>
                    </td>

                    <td style="border: 1px solid black;">{{ $item->jumlah }}</td>

                    <td style="border: 1px solid black;">
                        {{ number_format($item->harga_satuan, 0, ',', '.') }}
                    </td>

                    <td style="border: 1px solid black;">
                        {{ number_format($item->jumlah_harga, 0, ',', '.') }}
                    </td>

                    <td style="border: 1px solid black;">{{ $item->satuan }}</td>
                    <td style="border: 1px solid black;">{{ $item->ruang }}</td>
                    <td style="border: 1px solid black;">{{ $item->keterangan }}</td>
                </tr>
            @endforeach

            <!-- SUBTOTAL -->
            <tr>
                <td colspan="4" style="border: 1px solid black; text-align: center;">
                    <strong>Subtotal </strong>
                </td>
                <td style="border: 1px solid black;">
                    <strong>{{ number_format($subtotal, 0, ',', '.') }}</strong>
                </td>
                <td colspan="3" style="border: 1px solid black;"></td>
            </tr>
        @endforeach

        <!-- GRAND TOTAL -->
        <tr>
            <td colspan="4" style="border: 1px solid black; text-align: center; background: #ddd;">
                <strong>Total </strong>
            </td>
            <td style="border: 1px solid black; background: #ddd;">
                <strong>{{ number_format($grandTotal, 0, ',', '.') }}</strong>
            </td>
            <td colspan="3" style="border: 1px solid black; background: #ddd;"></td>
        </tr>

    </tbody>
</table>

<div style="page-break-inside: avoid;">
    <table style="width: 100%; margin-top: 30px; text-align: center; border: none; border-collapse: collapse;">
        <tr>
            <td style="width: 70%; vertical-align: top; border: none;">
                <br><br>
                <br>
                
            </td>
            <td style="width: 30%; vertical-align: top; border: none;">
                Sukabumi, {{ date('d F Y') }}<br><br>
                Kepala {{ Auth::user()->upt }}<br>
            </td>
        </tr>

        <tr>
            <td style="height: 80px; border: none;"></td>
            <td style="border: none;"></td>
        </tr>

        <tr>
            <td style="border: none;">
                <br>
            </td>
            <td style="border: none;">
                <strong>{{ $penandatangan->kepala ?? 'Nama Lengkap' }}</strong><br>
                NIP. {{ $penandatangan->nip_kapus ?? '_______________' }}
            </td>
        </tr>
    </table>
</div>
<div style="clear: both;"></div>

</body>
</html>