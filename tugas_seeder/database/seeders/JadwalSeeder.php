<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

use function Symfony\Component\Clock\now;

class JadwalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    protected $table = 'jadwal';

    public function run(): void
    {
        $kodeMkList = DB::table('matakuliah')->pluck('kode_matakuliah');

        $nidnList = DB::table('dosen')->pluck('nidn');

        $kelasList = ['A', 'B', 'C', 'D', 'E'];

        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

        for($i = 1; $i <= 15; $i++){
            DB::table('jadwal')->insert([
                'kode_matakuliah' => $kodeMkList->random(),
			    'nidn' => $nidnList->random(),
                'kelas' => $kelasList[array_rand($kelasList)],
                'hari' => $hariList[array_rand($hariList)],
                'jam' => Carbon::createFromTimestamp(rand(
                    strtotime('2026-01-01 08:00:00'),
                    strtotime('2026-01-15 16:00:00')
                )),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
		    ]);
        }
    }
}
