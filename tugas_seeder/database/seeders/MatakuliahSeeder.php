<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MatakuliahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    protected $table = 'matakuliah';

    protected $primaryKey = 'kode_matakuliah';

    public function run(): void
    {
        for($i = 1; $i <= 5; $i++){
            DB::table('matakuliah')->insert([
			    'kode_matakuliah' => 'MK10110' . $i,
                'nama_matakuliah' => 'Matkul ' . $i,
                'sks' => rand(2, 3),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
		    ]);
        }
    }
}
