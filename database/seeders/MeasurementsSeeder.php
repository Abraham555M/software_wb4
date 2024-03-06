<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Measurement;

class MeasurementsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = date("Y-m-d h:i:s");
        Measurement::truncate();

        DB::table('measurement')->insert(
            [
                // 'me_id' => 1,
                'slot_id' => 1,
                'sensor_id' => 1,
                'measurement_date' => '07/07/12',
                'measurement_value' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );
    }
}
