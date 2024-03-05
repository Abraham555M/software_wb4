<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\BlockGroup;
use Illuminate\Support\Facades\DB;

class BlockGroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = date("Y-m-d h:i:s");
        // https://bcrypt-generator.com/
        BlockGroup::truncate();


        DB::table('block_group')->insert([
            [
                // 'person_id' => 1,
                'block_group_name' => 'PRUEBAS DTU',
                'user_id_owner' => 2,
                'block_group_contador' => 5,
                'block_group_status' => 0,
                'created_at' => $now,
                'updated_at' => $now
            ],[
                // 'person_id' => 1,
                'block_group_name' => 'SUNASS 2021',
                'user_id_owner' => 5,
                'block_group_contador' => 10,
                'block_group_status' => 1,
                'created_at' => $now,
                'updated_at' => $now
            ]
        ]);
    }
}
