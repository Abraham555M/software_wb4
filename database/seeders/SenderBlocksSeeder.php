<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\SenderBlock;


class SenderBlocksSeeder extends Seeder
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
        SenderBlock::truncate();

        DB::table('sender_block')->insert([
            [
                // 'sb_id' => 1,
                'block_id' => 4,
                'sender_id' => 1,
                'sb_date_start' => '02/05/22',
                'sb_date_finish' => '02/05/25',
                'sb_status' => 1,
            ]
        ]);
    }
}
