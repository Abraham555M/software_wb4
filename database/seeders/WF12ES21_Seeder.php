<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Block;
use App\Models\Slot;
use App\Models\Sensor;
use App\Models\Sender;
use App\Models\UserBlock;
use App\Models\SensorSender;
use App\Models\SenderBlock;
use DB;

class WF12ES21_Seeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $lista = [
            [
                "block_serial" => "WF12-ES21-01",
                "sender_serial" => "jot00002",
                "user_id" => [1,2,3],
                "sensors_data" => [
                    [
                        "sensor_codename" => "PH",
                        "sensor_serial" => "WF12-01-PH",
                    ],[
                        "sensor_codename" => "TMP",
                        "sensor_serial" => "WF12-01-TMP",
                    ],[
                        "sensor_codename" => "CR",
                        "sensor_serial" => "WF12-01-CL",
                    ],[
                        "sensor_codename" => "CA",
                        "sensor_serial" => "PZEM16-001",
                    ],[
                        "sensor_codename" => "CD",
                        "sensor_serial" => "PZEM03-001",
                    ],[
                        "sensor_codename" => "Flujo",
                        "sensor_serial" => "YFS401-001",
                    ]
                ]
            ],[
                "block_serial" => "WF12-ES21-02",
                "sender_serial" => "jot00003",
                "user_id" => [1,2,3],
                "sensors_data" => [
                    [
                        "sensor_codename" => "PH",
                        "sensor_serial" => "WF12-02-PH",
                    ],[
                        "sensor_codename" => "TMP",
                        "sensor_serial" => "WF12-02-TMP",
                    ],[
                        "sensor_codename" => "CR",
                        "sensor_serial" => "WF12-02-CL",
                    ],[
                        "sensor_codename" => "CA",
                        "sensor_serial" => "PZEM16-002",
                    ],[
                        "sensor_codename" => "CD",
                        "sensor_serial" => "PZEM03-002",
                    ],[
                        "sensor_codename" => "Flujo",
                        "sensor_serial" => "YFS401-002",
                    ]
                ]
            ],[
                "block_serial" => "WF12-ES21-03",
                "sender_serial" => "jot00004",
                "user_id" => [1,2,3],
                "sensors_data" => [
                    [
                        "sensor_codename" => "PH",
                        "sensor_serial" => "WF12-03-PH",
                    ],[
                        "sensor_codename" => "TMP",
                        "sensor_serial" => "WF12-03-TMP",
                    ],[
                        "sensor_codename" => "CR",
                        "sensor_serial" => "WF12-03-CL",
                    ],[
                        "sensor_codename" => "CA",
                        "sensor_serial" => "PZEM16-003",
                    ],[
                        "sensor_codename" => "CD",
                        "sensor_serial" => "PZEM03-003",
                    ],[
                        "sensor_codename" => "Flujo",
                        "sensor_serial" => "YFS401-003",
                    ]
                ]
            ],[
                "block_serial" => "WF12-ES21-04",
                "sender_serial" => "jot00005",
                "user_id" => [1,2,3],
                "sensors_data" => [
                    [
                        "sensor_codename" => "PH",
                        "sensor_serial" => "WF12-04-PH",
                    ],[
                        "sensor_codename" => "TMP",
                        "sensor_serial" => "WF12-04-TMP",
                    ],[
                        "sensor_codename" => "CR",
                        "sensor_serial" => "WF12-04-CL",
                    ],[
                        "sensor_codename" => "CA",
                        "sensor_serial" => "PZEM16-004",
                    ],[
                        "sensor_codename" => "CD",
                        "sensor_serial" => "PZEM03-004",
                    ],[
                        "sensor_codename" => "Flujo",
                        "sensor_serial" => "YFS401-004",
                    ]
                ]
            ],[
                "block_serial" => "WF12-ES21-05",
                "sender_serial" => "jot00006",
                "user_id" => [1,2,3],
                "sensors_data" => [
                    [
                        "sensor_codename" => "PH",
                        "sensor_serial" => "WF12-05-PH",
                    ],[
                        "sensor_codename" => "TMP",
                        "sensor_serial" => "WF12-05-TMP",
                    ],[
                        "sensor_codename" => "CR",
                        "sensor_serial" => "WF12-05-CL",
                    ],[
                        "sensor_codename" => "CA",
                        "sensor_serial" => "PZEM16-005",
                    ],[
                        "sensor_codename" => "CD",
                        "sensor_serial" => "PZEM03-005",
                    ],[
                        "sensor_codename" => "Flujo",
                        "sensor_serial" => "YFS401-005",
                    ]
                ]
            ],[
                "block_serial" => "WF12-ES21-06",
                "sender_serial" => "jot00007",
                "user_id" => [1,2,3],
                "sensors_data" => [
                    [
                        "sensor_codename" => "PH",
                        "sensor_serial" => "WF12-06-PH",
                    ],[
                        "sensor_codename" => "TMP",
                        "sensor_serial" => "WF12-06-TMP",
                    ],[
                        "sensor_codename" => "CR",
                        "sensor_serial" => "WF12-06-CL",
                    ],[
                        "sensor_codename" => "CA",
                        "sensor_serial" => "PZEM16-006",
                    ],[
                        "sensor_codename" => "CD",
                        "sensor_serial" => "PZEM03-006",
                    ],[
                        "sensor_codename" => "Flujo",
                        "sensor_serial" => "YFS401-006",
                    ]
                ]
            ],[
                "block_serial" => "WF12-ES21-07",
                "sender_serial" => "jot00008",
                "user_id" => [1,2,3],
                "sensors_data" => [
                    [
                        "sensor_codename" => "PH",
                        "sensor_serial" => "WF12-07-PH",
                    ],[
                        "sensor_codename" => "TMP",
                        "sensor_serial" => "WF12-07-TMP",
                    ],[
                        "sensor_codename" => "CR",
                        "sensor_serial" => "WF12-07-CL",
                    ],[
                        "sensor_codename" => "CA",
                        "sensor_serial" => "PZEM16-007",
                    ],[
                        "sensor_codename" => "CD",
                        "sensor_serial" => "PZEM03-007",
                    ],[
                        "sensor_codename" => "Flujo",
                        "sensor_serial" => "YFS401-007",
                    ]
                ]
            ],[
                "block_serial" => "WF12-ES21-08",
                "sender_serial" => "jot00009",
                "user_id" => [1,2,3],
                "sensors_data" => [
                    [
                        "sensor_codename" => "PH",
                        "sensor_serial" => "WF12-08-PH",
                    ],[
                        "sensor_codename" => "TMP",
                        "sensor_serial" => "WF12-08-TMP",
                    ],[
                        "sensor_codename" => "CR",
                        "sensor_serial" => "WF12-08-CL",
                    ],[
                        "sensor_codename" => "CA",
                        "sensor_serial" => "PZEM16-008",
                    ],[
                        "sensor_codename" => "CD",
                        "sensor_serial" => "PZEM03-008",
                    ],[
                        "sensor_codename" => "Flujo",
                        "sensor_serial" => "YFS401-008",
                    ]
                ]
            ],[
                "block_serial" => "WF12-ES21-09",
                "sender_serial" => "jot00010",
                "user_id" => [1,2,3],
                "sensors_data" => [
                    [
                        "sensor_codename" => "PH",
                        "sensor_serial" => "WF12-09-PH",
                    ],[
                        "sensor_codename" => "TMP",
                        "sensor_serial" => "WF12-09-TMP",
                    ],[
                        "sensor_codename" => "CR",
                        "sensor_serial" => "WF12-09-CL",
                    ],[
                        "sensor_codename" => "CA",
                        "sensor_serial" => "PZEM16-009",
                    ],[
                        "sensor_codename" => "CD",
                        "sensor_serial" => "PZEM03-009",
                    ],[
                        "sensor_codename" => "Flujo",
                        "sensor_serial" => "YFS401-009",
                    ]
                ]
            ],[
                "block_serial" => "WF12-ES21-10",
                "sender_serial" => "jot00011",
                "user_id" => [1,2,3],
                "sensors_data" => [
                    [
                        "sensor_codename" => "PH",
                        "sensor_serial" => "WF12-10-PH",
                    ],[
                        "sensor_codename" => "TMP",
                        "sensor_serial" => "WF12-10-TMP",
                    ],[
                        "sensor_codename" => "CR",
                        "sensor_serial" => "WF12-10-CL",
                    ],[
                        "sensor_codename" => "CA",
                        "sensor_serial" => "PZEM16-010",
                    ],[
                        "sensor_codename" => "CD",
                        "sensor_serial" => "PZEM03-010",
                    ],[
                        "sensor_codename" => "Flujo",
                        "sensor_serial" => "YFS401-010",
                    ]
                ]
            ],[
                "block_serial" => "WF12-ES21-11",
                "sender_serial" => "jot00012",
                "user_id" => [1,2,3],
                "sensors_data" => [
                    [
                        "sensor_codename" => "PH",
                        "sensor_serial" => "WF12-11-PH",
                    ],[
                        "sensor_codename" => "TMP",
                        "sensor_serial" => "WF12-11-TMP",
                    ],[
                        "sensor_codename" => "CR",
                        "sensor_serial" => "WF12-11-CL",
                    ],[
                        "sensor_codename" => "CA",
                        "sensor_serial" => "PZEM16-011",
                    ],[
                        "sensor_codename" => "CD",
                        "sensor_serial" => "PZEM03-011",
                    ],[
                        "sensor_codename" => "Flujo",
                        "sensor_serial" => "YFS401-011",
                    ]
                ]
            ]
        ];

        foreach($lista as $estacion){
            self::creacion_estacion_WF12ES21($estacion);
        }
    }

    static public function creacion_estacion_WF12ES21 ( $lista ) {
        $now = date("Y-m-d h:i:s");

        $block_data = [
            "psis_block_type" => '000001',
            "block_codename" => $lista["block_serial"],
            "block_name" => $lista["block_serial"],
            "block_serial" => $lista["block_serial"],
            "block_latitude" => -11.9273733,
            "block_longitude" => -77.0604119,
            "parent_block_id" => 2,
            "block_status" => 1,
            "created_at" => $now,
            "updated_at" => $now
        ];

        $block = Block::create($block_data);

        $sender_data = [
            "st_id" => 1,
            "sender_serial" => $lista["sender_serial"],
            "sender_status" => 1,
            "sender_max_time_offline" => 60,
            "created_at" => $now,
            "updated_at" => $now
        ];

        $sender = Sender::create($sender_data);

        $user_block_data_tmp = [
            "user_id" => null,
            "block_id" => null,
            "psis_ub_role" => "000009",
            "ub_notification_status" => 0,
            "ub_status" => 1,
            "created_at" => $now,
            "updated_at" => $now
        ];

        foreach($lista["user_id"] as $usuario){
            $user_block_data_tmp["user_id"] = $usuario;
            $user_block_data_tmp["block_id"] = $block->block_id;

            UserBlock::create($user_block_data_tmp);
        }

        $sensor_data_tmp = [
            "sm_id" => null,
            "sensor_codename" => "",
            "sensor_serial" => "",
            "sensor_status" => 1,
            "created_at" => $now,
            "updated_at" => $now
        ];

        $slot_data_tmp = [
            "parameter_id" => null,
            "block_id" => null,
            "sensor_id" => null,
            "up_danger_limit" => null,
            "up_risk_limit" => null,
            "down_risk_limit" => 0,
            "down_danger_limit" => 0,
            "slot_average_limit_state" => 0,
            "slot_status" => 1,
            "slot_visible" => 1,
            "created_at" => $now,
            "updated_at" => $now
        ];

        $sensor_sender_data_tmp = [
            "sensor_id" => null,
            "sender_id" => null,
            "slot_id" => null,
            "ss_channel" => null,
            "ss_status" => 1,
            "created_at" => $now,
            "updated_at" => $now
        ];

        $sender_block_data = [
            "block_id" => null,
            "sender_id" => null,
            "sb_status" => 1,
            "created_at" => $now,
            "updated_at" => $now
        ];

        $formato_sensors_data = [
            "PH" => [
                "sm_id" => 1,
                "sensor_codename" => "PH",
                "parameter_id" => 1,
                "up_danger_limit" => 14,
                "up_risk_limit" => 14,
                "ss_channel" => "MDR2"
            ],
            "TMP" => [
                "sm_id" => 2,
                "sensor_codename" => "TMP",
                "parameter_id" => 4,
                "up_danger_limit" => 60,
                "up_risk_limit" => 60,
                "ss_channel" => "MDR1"
            ],
            "CR" => [
                "sm_id" => 3,
                "sensor_codename" => "CR",
                "parameter_id" => 7,
                "up_danger_limit" => 20,
                "up_risk_limit" => 20,
                "ss_channel" => "MDR0"
            ],
            "CA" => [
                "sm_id" => 13,
                "sensor_codename" => "CA",
                "parameter_id" => 14,
                "up_danger_limit" => 10,
                "up_risk_limit" => 10,
                "ss_channel" => "MDR5"
            ],
            "CD" => [
                "sm_id" => 14,
                "sensor_codename" => "CD",
                "parameter_id" => 15,
                "up_danger_limit" => 5000,
                "up_risk_limit" => 5000,
                "ss_channel" => "MDR4"
            ],
            "Flujo" => [
                "sm_id" => 15,
                "sensor_codename" => "Flujo",
                "parameter_id" => 9,
                "up_danger_limit" => 645,
                "up_risk_limit" => 645,
                "ss_channel" => "MDR3"
            ]
        ];

        foreach ($lista["sensors_data"] as $sd){
            $data_especifica = $formato_sensors_data[$sd["sensor_codename"]];

            $sensor_data_tmp["sensor_codename"] = $data_especifica["sensor_codename"];
            $sensor_data_tmp["sensor_serial"] = $sd["sensor_serial"];
            $sensor_data_tmp["sm_id"] = $data_especifica["sm_id"];
            $sensor_tmp = Sensor::create($sensor_data_tmp);

            $slot_data_tmp["parameter_id"] = $data_especifica["parameter_id"];
            $slot_data_tmp["block_id"] = $block->block_id;
            $slot_data_tmp["sensor_id"] = $sensor_tmp->sensor_id;
            $slot_data_tmp["up_danger_limit"] = $data_especifica["up_danger_limit"];
            $slot_data_tmp["up_risk_limit"] = $data_especifica["up_risk_limit"];
            $slot_tmp = Slot::create($slot_data_tmp);

            $sensor_sender_data_tmp["sensor_id"] = $sensor_tmp->sensor_id;
            $sensor_sender_data_tmp["sender_id"] = $sender->sender_id;
            $sensor_sender_data_tmp["slot_id"] = $slot_tmp->slot_id;
            $sensor_sender_data_tmp["ss_channel"] = $data_especifica["ss_channel"];
            SensorSender::create($sensor_sender_data_tmp);

            $sender_block_data["block_id"] = $block->block_id;
            $sender_block_data["sender_id"] = $sender->sender_id;
            SenderBlock::create($sender_block_data);

        }

    }

}
