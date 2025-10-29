<?php

namespace App\Http\Controllers;

use App\Models\Kontrak;
use Illuminate\Support\Facades\DB;

class SoalController extends Controller
{
    public function index()
    {
        $kontrak = Kontrak::find('AGR00001');
        $dp = $kontrak->otr * 0.20;
        $pokok = $kontrak->otr - $dp;
        $angsuran = 12907000;

        // SOAL 2: Query Total Jatuh Tempo
        $totalJatuhTempo = DB::table('jadwal_angsuran')
            ->where('kontrak_no', 'AGR00001')
            ->where('tanggal_jatuh_tempo', '<=', '2024-08-14')
            ->sum('angsuran_per_bulan');

        // SOAL 3: Query Denda
        $denda = DB::table('jadwal_angsuran')
            ->join('kontrak', 'jadwal_angsuran.kontrak_no', '=', 'kontrak.kontrak_no')
            ->where('jadwal_angsuran.kontrak_no', 'AGR00001')
            ->where('tanggal_jatuh_tempo', '>', '2024-05-25')
            ->where('tanggal_jatuh_tempo', '<=', '2024-08-14')
            ->selectRaw("
                jadwal_angsuran.kontrak_no,
                kontrak.client_name,
                jadwal_angsuran.angsuran_ke as installment_no,
                ('2024-08-14'::date - tanggal_jatuh_tempo) as hari_keterlambatan,
                (12907000 * 0.001 * ('2024-08-14'::date - tanggal_jatuh_tempo))::int as total_denda
            ")
            ->get();

        return view('soal', compact('kontrak', 'dp', 'pokok', 'angsuran', 'totalJatuhTempo', 'denda'));
    }
}
