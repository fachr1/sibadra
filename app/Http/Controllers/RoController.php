<?php

namespace App\Http\Controllers;

use App\Models\RencanaKebutuhan;
use App\Models\Akun;
use App\Models\RincianObjek;
use App\Models\UnitBlud;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class RoController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $query = RencanaKebutuhan::with('akuns');

        if (strcasecmp((string) $user->role, 'Superuser') !== 0) {
            $query->where('nama_blud', $user->upt);
        }

        $renbut = $query->get()
            ->filter(fn ($item) => !empty(optional($item->akuns)->kode_rek));

        $grouped = $renbut->groupBy('akun_id');

        $akuns = Akun::all();

        return view('rincian-objek', compact('grouped', 'akuns'));
    }
    
    // Method 2: RBA PDF
    public function downloadPdf()
    {
        $user = auth()->user();

        $query = RencanaKebutuhan::with('akuns');

        // selain Superuser, batasi berdasarkan BLUD user login
        if (strcasecmp((string) $user->role, 'Superuser') !== 0) {
            $query->where('nama_blud', $user->upt);
        }

        $renbut = $query->get()
            ->filter(fn ($item) => !empty(optional($item->akuns)->kode_rek))
            ->sortBy('akun_id', SORT_NATURAL | SORT_FLAG_CASE);

        $grouped = $renbut
            ->sortBy(fn ($item) => optional($item->akuns)->kode_rek, SORT_NATURAL | SORT_FLAG_CASE)
            ->groupBy(fn ($item) => optional($item->akuns)->kode_rek);

        $penandatangan = UnitBlud::query()
            ->whereRaw('LOWER(nama) = ?', [strtolower(trim((string) $user->upt))])
            ->first();

        $pdf = Pdf::loadView('pdf.rba', compact('grouped', 'user', 'penandatangan'))
            ->setPaper('A4', 'landscape');

        return $pdf->download('rba.pdf');
    }


    public function store(Request $request)
    {
        $request->validate([
            'rencana_kebutuhan_id' => 'required',
            'uraian' => 'required',
            'koefisien' => 'required',
            'satuan' => 'required',
            'harga' => 'required',
            'ppn' => 'required',
            'jumlah' => 'required',
        ]);

        RincianObjek::create($request->all());

        return redirect()->route('rincian-objek.index')
            ->with('success', 'Data Rincian Objek berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'rencana_kebutuhan_id' => 'required',
            'uraian' => 'required',
            'koefisien' => 'required',
            'satuan' => 'required',
            'harga' => 'required',
            'ppn' => 'required',
            'jumlah' => 'required',
        ]);

        $ro = RincianObjek::find($id);
        $ro->update($request->all());

        return redirect()->route('rincian-objek.index')
            ->with('success', 'Data Rincian Objek berhasil diperbarui');
    }

    public function destroy($id)
    {
        $ro = RincianObjek::find($id);
        $ro->delete();

        return redirect()->route('rincian-objek.index')
            ->with('success', 'Data Rincian Objek berhasil dihapus');
    }

    // public function search(Request $request)
    // {
    //     $search = $request->q;

    //     $data = Akun::where('nama','like',"%$search%")
    //             ->limit(20)
    //             ->get();

    //     return response()->json(
    //     $data->map(function($item){
    //         return [
    //             'id' => $item->id,
    //             'text' => $item->uraian
    //         ];
    //         })
    //     );
    // }
}
