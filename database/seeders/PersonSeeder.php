<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use DateTime;
use Illuminate\Support\Facades\DB;
use App\Models\Person;

class PersonSeeder extends Seeder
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
        Person::truncate();


        DB::table('person')->insert([
            [
                'user_id' => 1,
                'person_name' => 'Lucas',
                'person_lastname' => 'Mateo',
                'psis_document_type' => 'DNI',
                'document_number' => '999999',
                'person_phone' => '11123123',
                'person_status' => 1,
                'person_email' => 'gggg@gmail.com',
                'person_address' => 'Av Prueba 123',
                'created_at' => $now,
                'updated_at' => $now
            ],[
                'user_id' => 2,
                'person_name' => 'Jose',
                'person_lastname' => 'Matias',
                'psis_document_type' => 'RUC',
                'document_number' => '23232323',
                'person_phone' => '9991919',
                'person_status' => 0,
                'person_email' => 'aaa@gmail.com',
                'person_address' => 'Jr Mas allá 194',
                'created_at' => $now,
                'updated_at' => $now
            ]
        ]);
    }
}
