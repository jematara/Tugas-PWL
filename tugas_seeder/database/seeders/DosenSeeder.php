<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DosenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    protected $table = 'dosen';

    protected $primaryKey = 'nidn';

    public function run(): void
    {
        for($i = 1; $i <= 5; $i++){
            DB::table('dosen')->insert([
			    'nidn' => '110123450' . $i,
                'nama' => 'Dosen ' . $i,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
		    ]);
        }
    }
}
