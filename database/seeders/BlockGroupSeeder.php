<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\BlockGroup;
use App\Models\BlockGroupDetail;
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
                'user_id_owner' => 1,
                'block_group_contador' => 3,
                'block_group_status' => 1,
                'created_at' => $now,
                'updated_at' => $now
            ],[
                // 'person_id' => 1,
                'block_group_name' => 'SUNASS 2021',
                'user_id_owner' => 1,
                'block_group_contador' => 1,
                'block_group_status' => 1,
                'created_at' => $now,
                'updated_at' => $now
            ]
        ]);

        BlockGroupDetail::truncate();

        DB::table('block_group_detail')->insert([
            [
                // 'bgd_id' => 1,
                'block_group_id' => 1,
                'block_id' => 6,
                'bgd_status' => 1,
                'created_at' => $now,
                'updated_at' => $now
            ],[
                // 'bgd_id' => 2,
                'block_group_id' => 1,
                'block_id' => 10,
                'bgd_status' => 1,
                'created_at' => $now,
                'updated_at' => $now
            ],[
                // 'bgd_id' => 3,
                'block_group_id' => 1,
                'block_id' => 11,
                'bgd_status' => 1,
                'created_at' => $now,
                'updated_at' => $now
            ],[
                // 'bgd_id' => 4,
                'block_group_id' => 2,
                'block_id' => 9,
                'bgd_status' => 1,
                'created_at' => $now,
                'updated_at' => $now
            ],
        ]);

    }
}
