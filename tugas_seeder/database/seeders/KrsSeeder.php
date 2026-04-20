<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KrsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    protected $table = 'krs';

    public function run(): void
    {
        $npmList = DB::table('mahasiswa')->pluck('npm');

        $kodeMkList = DB::table('matakuliah')->pluck('kode_matakuliah');

        for($i = 1; $i <= 15; $i++){
            DB::table('krs')->insert([
			    'npm' => $npmList->random(),
                'kode_matakuliah' => $kodeMkList->random(),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
		    ]);
        }
    }
}
