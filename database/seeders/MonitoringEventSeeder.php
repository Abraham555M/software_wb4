<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\MonitoringEvent;

class MonitoringEventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = date("Y-m-d h:i:s");
        MonitoringEvent::truncate();

        DB::table('monitoring_event')->insert(
            [
                // 'me_id' => 1,
                'parameter_id' => 1,
                'block_id' => 1,
                'sensor_id' => 1,
                'slot_id' => 1,
                'measurement_id' => 1,
                'me_description' => "NINGUNO",
                'me_limit_value' => 2,
                'psis_monitoring_status' => '000024',
                'me_status' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );
    }
}
