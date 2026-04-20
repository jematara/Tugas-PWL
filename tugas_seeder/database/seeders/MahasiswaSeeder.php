<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    protected $table = 'mahasiswa';

    protected $primaryKey = 'npm';

    public function run(): void
    {
        $nidnList = DB::table('dosen')->pluck('nidn');

        for($i = 1; $i <= 10; $i++){
            DB::table('mahasiswa')->insert([
			    'npm' => '11067890' . $i,
                'nidn' => $nidnList->random(),
                'nama' => 'Mahasiswa ' . $i,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
		    ]);
        }
    }
}
