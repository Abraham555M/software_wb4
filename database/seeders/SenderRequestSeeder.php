<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\SenderRequest;

class SenderRequestSeeder extends Seeder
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
        SenderRequest::truncate();


        DB::table('sender_request')->insert([
            [
                // 'sr_id' => 1,
                'sender_id' => 1,
                'sender_serial' => 'j00012',
                'sr_user_agent' => 'admin',
                'sr_datetime_sender' => $now,
                'sr_header' => 'prueba',
                'psis_sr_status' => '000017',
                'created_at' => $now,
                'updated_at' => $now
            ]
        ]);
    }
}
