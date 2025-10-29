<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run()
    {
        DB::table('kontrak')->insert([
            'kontrak_no' => 'AGR00001',
            'client_name' => 'SUGUS',
            'otr' => 240000000,
        ]);

        $cicilan = 12907000;
        $start = '2024-01-25';

        for ($i = 1; $i <= 18; $i++) {
            $tanggal = date('Y-m-d', strtotime("$start + " . ($i - 1) . " months"));
            DB::table('jadwal_angsuran')->insert([
                'kontrak_no' => 'AGR00001',
                'angsuran_ke' => $i,
                'angsuran_per_bulan' => $cicilan,
                'tanggal_jatuh_tempo' => $tanggal,
            ]);
        }
    }
}
