<?php

namespace App\Http\Controllers;

use App\Models\RencanaKebutuhan;
use App\Models\User;
use App\Models\Akun;
use App\Models\UnitBlud;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;
use Barryvdh\DomPDF\Facade\Pdf;

class RenbutController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $query = RencanaKebutuhan::withTrashed()
            ->with('akuns')
            ->orderByRaw('deleted_at IS NULL DESC');

        if (strcasecmp((string) $user->role, 'Superuser') !== 0) {
            $query->where('nama_blud', $user->upt);
        }

        $renbut = $query->get();

        return view('rencana-kebutuhan', compact('renbut'));
    }

    // Method 1: rincian-objek PDF (dengan optional nama_unit)
    public function downloadPdf(Request $request)
    {
        $user = auth()->user();
        $namaUnit = $request->query('nama_unit');

        $query = RencanaKebutuhan::query();

        // selain Superuser, batasi berdasarkan BLUD user login
        if (strcasecmp((string) $user->role, 'Superuser') !== 0) {
            $query->where('nama_blud', $user->upt);
        }

        if (!empty($namaUnit)) {
            $query->where('nama_unit', $namaUnit);
        }

        $renbut = $query->get()
            ->sortBy('nama_unit', SORT_NATURAL | SORT_FLAG_CASE);

        $grouped = $renbut->groupBy('nama_unit');

        $penandatangan = UnitBlud::query()
            ->whereRaw('LOWER(nama) = ?', [strtolower(trim((string) $user->upt))])
            ->first();

        $pdf = Pdf::loadView('pdf.rincian-objek', compact(
            'grouped',
            'user',
            'namaUnit',
            'penandatangan'
        ))->setPaper('A4', 'landscape');

        $fileName = $namaUnit
            ? 'rincian-rencana-kebutuhan-' . Str::slug($namaUnit) . '.pdf'
            : 'rincian-rencana-kebutuhan.pdf';

        return $pdf->download($fileName);
    }

    public function indexPerUnit()
    {
        $user = auth()->user();

        $query = RencanaKebutuhan::with('akuns');

        if (strcasecmp((string) $user->role, 'Superuser') !== 0) {
            $query->where('nama_blud', $user->upt);
        }

        $renbut = $query->get()
            ->sortBy('nama_unit', SORT_NATURAL | SORT_FLAG_CASE);

        $grouped = $renbut->groupBy('nama_unit');

        return view('renbut-per-unit', compact('grouped'));
    }

    public function input()
    {
        $renbut = RencanaKebutuhan::all();
        $akuns = Akun::all();
        // $user = User::all();
        return view('rencana-kebutuhan-input', compact('renbut', 'akuns'));
    }

    public function edit($id)
    {
        $renbut = RencanaKebutuhan::findOrFail($id);
        $akuns = Akun::all();
        // $user = User::all();
        return view('rencana-kebutuhan-edit', compact('renbut', 'akuns'));
    }

    public function data()
    {
        $data = RencanaKebutuhan::with('akuns')->get();

        return DataTables::of($data)
        ->addColumn('akun_nama', function ($row) {
            return $row->akun->nama ?? null;
        })
        ->make(true);
    }

    public function select2(Request $request)
    {
        $data = Akun::query()
            ->when($request->q, function ($q) use ($request) {
                $q->where('kode_rek', 'like', '%' . $request->q . '%')
                ->orWhere('uraian', 'like', '%' . $request->q . '%');
            })
            ->limit(20)
            ->get();

        return response()->json(
            $data->map(function ($item) {
                return [
                    'id' => $item->id, // yang disimpan
                    'text' => $item->kode_rek . ' - ' . $item->uraian // yang ditampilkan
                ];
            })
        );
    }

    public function updateAkun(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:rencana_kebutuhans,id',
            'akun_id' => 'nullable|exists:akuns,id'
        ]);

        $item = RencanaKebutuhan::findOrFail($request->id);
        $item->akun_id = $request->akun_id;
        $item->save();

        return response()->json([
            'success' => true
        ]);
    }
    
    public function updateSumberDana(Request $request)
    {
        $request->validate([
        'id' => 'required',
        'sumber_dana' => 'nullable|in:APBD,APBN,BLUD,HIBAH,LAINNYA'
        ]);

        $item = RencanaKebutuhan::findOrFail($request->id);
        $item->sumber_dana = $request->sumber_dana;
        $item->save();

        return response()->json([
            'success' => true
        ]);
    }

    

public function store(Request $request)
{
    $validated = $request->validateWithBag('createRenbut', [
        'nama_blud' => ['required', 'string', 'max:255'],
        'tahun_anggaran' => ['required', 'digits:4'],
        'nama_unit' => ['required', 'string', 'max:255'],
        'program' => ['required', 'string'],
        'kegiatan' => ['required', 'string'],
        'subkegiatan' => ['required', 'string'],
        'uraian' => ['required', 'string', 'max:255'],
        'spesifikasi' => ['required', 'string', 'max:255'],
        'ruang' => ['required', 'string', 'max:255'],
        'satuan' => ['required', 'string', 'max:255'],
        'keterangan' => ['required', 'string', 'max:255'],
        'jumlah' => ['required', 'numeric', 'min:1'],
        'harga_satuan' => ['required', 'numeric', 'min:0'],
    ]);

    $validated['jumlah_harga'] = $validated['jumlah'] * $validated['harga_satuan'];

    RencanaKebutuhan::create($validated);

    return redirect()->route('rencana-kebutuhan.index')
        ->with('success', 'Rencana kebutuhan berhasil ditambahkan.');
}
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_blud' => 'required',
            'nama_unit' => 'required',
            'tahun_anggaran' => 'required',
            'program' => 'required',
            'kegiatan' => 'required',
            'subkegiatan' => 'required',
            'nama_barjas' => 'nullable',
            'jumlah' => 'required',
            'harga_satuan' => 'required',
            'jumlah_harga' => 'required',
            'satuan' => 'required',
            'ruang' => 'required',
            'keterangan' => 'required',
            'sumber_dana' => 'nullable',
            'spesifikasi' => 'required',
            'uraian' => 'required',
        ]);

        $renbut = RencanaKebutuhan::find($id);
        $renbut->update($request->only([
                'uraian',
                'jumlah',
                'satuan',
                'harga_satuan',
                'keterangan',
                'jumlah_harga',
            ]));

        return redirect()->route('rincian-objek.index')
            ->with('success', 'Rencana Kebutuhan berhasil diperbarui');
    }

    public function destroy($id)
    {
        abort_unless(
            auth()->check() && in_array(strtolower(trim((string) auth()->user()->role)), ['kepala puskesmas', 'klaster 1'], true),
            403,
            'Akses ditolak.'
        );

        $renbut = RencanaKebutuhan::findOrFail($id);
        $renbut->delete();

        return redirect()->route('rba')
            ->with('success', 'Rencana Kebutuhan berhasil dihapus');
    }

    public function search(Request $request)
    {
        $search = $request->q;

        $data = Akun::where('nama','like',"%$search%")
                ->limit(20)
                ->get();

        return response()->json(
        $data->map(function($item){
            return [
                'id' => $item->id,
                'text' => $item->uraian
            ];
            })
        );
    }
}
