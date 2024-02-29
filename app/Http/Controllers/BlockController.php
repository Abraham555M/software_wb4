<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;
use Illuminate\Validation\ValidationException;
use App\Http\Controllers\respuesta;

use App\Models\Block;
use App\Models\ParameterSystem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use stdClass;

class BlockController extends Controller
{
    public function index() {
        $user_roles = ParameterSystem::list_byType('000002');

        return View::make('pages.block.index.content')
            ->with("psis_user_roles", $user_roles);
    }

    public function lista_ajax (Request $request){
        ## Read value
        $draw = $request->get('draw');
        $start = $request->get("start");
        $rowperpage = $request->get("length"); // Rows display per page

        $columnIndex_arr = $request->get('order');
        $columnName_arr = $request->get('columns');
        $order_arr = $request->get('order');
        $search_arr = $request->get('search');

        $columnIndex = $columnIndex_arr[0]['column']; // Column index
        $columnName = $columnName_arr[$columnIndex]['data']; // Column name
        $columnSortOrder = $order_arr[0]['dir']; // asc or desc
        $searchValue = (is_null($search_arr['value'])) ? '' : $search_arr['value']; // Search value
        
        $lista = Block::listado_datatable($columnName, $columnSortOrder, $searchValue, $start, $rowperpage );

        $totalRecords = (count($lista)>0)? $lista[0]->totalrecords: 0;
        $totalRecordswithFilter = (count($lista)>0)? $lista[0]->totalrecordswithfilter: 0;

        $response = [
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordswithFilter,
            "aaData" => $lista
        ];

        return json_encode($response);
    }

    public function data (Request $request)
    {
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }
        
        $block_id = $request->input("block_id", 0);

        return Block::get($block_id);

    }

    public function create (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }
        
        try {
            $validatedData = $request->validate([
                'psis_block_type' => 'required|min:6',
                'block_codename' => 'required|min:4',
                'block_name' => 'required|min:4',
                'block_serial' => 'required|min:6',
                'parent_block_id' => 'required',
                'block_longitude' => 'required',
                'block_latitude' => 'required',
                'block_altitude' => 'required',
                'block_description' => 'required',
                // 'password' => 'required|string|min:6|regex:/^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-_]).{6,}$/', // Mayuscula, minuscula, número, caracter [#?!@$%^&*-_]
                'password' => 'required|string|min:6|regex:/^(?=.*[a-z])(?=.*[A-Z]).*$/', // Mayuscula, minuscula, número, caracter [#?!@$%^&*-_]
            ],[
                'name.required' => "El usuario es obligatorio",
                'name.min' => "El nombre de usuario debe ser almenos :min catacteres.",
                'user_email.required' => "El correo electrónico es obligatorio",
                'user_email.min' => "El correo electrónico debe tener almenos :min caracteres.",
                'user_email.email' => "El correo electrónico no es valido.",
                'password.required' => "La contraseña es obligatorio.",
                'password.min' => "La contraseña debe tener almenos :min caracteres.",
                // 'password.regex' => "La contraseña no es suficientemente segura (Mayuscula, minuscula, número, caracter especial).",
                'password.regex' => "La contraseña no es suficientemente segura (Mayuscula, minuscula).",
            ]);

        } catch (ValidationException $e) {
            return respuesta::error($e->getMessage());
        }

        $data_request = $request->only(['name', 'user_email', 'psis_user_role']);
        
        $data_request["name"] = strtolower($data_request['name']);
        $data_request["user_email"] = strtolower($data_request['user_email']);
        
        $data_request["password"] = Hash::make($request->input("password"));

        return respuesta::ok($data_request);    
    }

    public function update (Request $request){
        $user_request = Auth::guard('web')->user();
        
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }

        try {
            $validatedData = $request->validate([
                'name' => 'required|min:4',
                'user_email' => 'required|email:rfc|min:4',
            ],[
                'name.required' => "El usuario es obligatorio",
                'name.min' => "El nombre de usuario debe ser almenos :min catacteres.",
                'user_email.required' => "El correo electrónico es obligatorio",
                'user_email.min' => "El correo electrónico debe tener almenos :min caracteres.",
                'user_email.email' => "El correo electrónico no es valido.",
            ]);

        } catch (ValidationException $e) {
            return respuesta::error($e->getMessage());
        }

        $user_id = $request->input("user_id", 0);
        $data_request = $request->only(['name', 'user_email', 'psis_user_role']);

        $data_request["name"] = strtolower($data_request['name']);
        $data_request["user_email"] = strtolower($data_request['user_email']);

        if ($request->filled('password')) {
            $data_request["password"] = Hash::make($request->input("password"));
        }

        return Block::actualizar($user_id, $data_request);
    }

    public function dar_baja (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }

        $user_id = $request->input("user_id", 0);
        
        return Block::dar_baja($user_id);
    }

    public function dar_alta (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }

        $user_id = $request->input("user_id", 0);
        
        return Block::dar_alta($user_id);
    }

    public function detalle_estacion ($block_id){
        $jsonString = '
        {
            "estado":true,
            "mensaje":"OK",
            "status":200,
            "payload":{
               "block_id":'.$block_id.',
               "block_codename":"WF13-ES22-01",
               "block_name":"Sapallanga",
               "block_longitude":"-75.1446031000",
               "block_latitude":"-12.1153296000",
               "updated_at":"2024-02-28 18:14:39",
               "sensors":[
                  {
                     "slot_id":3,
                     "block_id":5,
                     "sensor_id":3,
                     "sensor_codename":"Cloro Residual",
                     "parameter_name":"Cloro Residual",
                     "unit_code":"mg/L",
                     "psis_monitoring_status":"000026",
                     "psis_monitoring_status_value":"ERROR",
                     "last_measurement":{
                        "measurement_id":1279646,
                        "measurement_date":"2024-02-28 18:14:39",
                        "measurement_value":"0.0127"
                     }
                  },
                  {
                     "slot_id":3,
                     "block_id":5,
                     "sensor_id":3,
                     "sensor_codename":"Temperatura",
                     "parameter_name":"Temperatura",
                     "unit_code":"°C",
                     "psis_monitoring_status":"000024",
                     "psis_monitoring_status_value":"NORMAL",
                     "last_measurement":{
                        "measurement_id":1279646,
                        "measurement_date":"2024-02-28 14:14:39",
                        "measurement_value":"23.5"
                     }
                  },
                  {
                     "slot_id":3,
                     "block_id":5,
                     "sensor_id":3,
                     "sensor_codename":"PH",
                     "parameter_name":"PH",
                     "unit_code":"pH",
                     "psis_monitoring_status":"000024",
                     "psis_monitoring_status_value":"NORMAL",
                     "last_measurement":{
                        "measurement_id":1279646,
                        "measurement_date":"2024-02-28 15:14:39",
                        "measurement_value":"8.54"
                     }
                  },
                  {
                     "slot_id":3,
                     "block_id":5,
                     "sensor_id":3,
                     "sensor_codename":"Turbiedad",
                     "parameter_name":"Turbiedad",
                     "unit_code":"NTU",
                     "psis_monitoring_status":"000024",
                     "psis_monitoring_status_value":"NORMAL",
                     "last_measurement":{
                        "measurement_id":1279646,
                        "measurement_date":"2024-02-28 15:54:39",
                        "measurement_value":"4.58"
                     }
                  },
                  {
                     "slot_id":3,
                     "block_id":5,
                     "sensor_id":3,
                     "sensor_codename":"Caudal de muestra",
                     "parameter_name":"Caudal",
                     "unit_code":"L/h",
                     "psis_monitoring_status":"000024",
                     "psis_monitoring_status_value":"NORMAL",
                     "last_measurement":{
                        "measurement_id":1279646,
                        "measurement_date":"2024-02-28 16:14:39",
                        "measurement_value":"24.5"
                     }
                  }
               ],
               "eventos":[
                  {
                     "block_event_id":5,
                     "psis_event_type":"000027",
                     "psis_event_type_value":"Cloro fuera de rango",
                     "block_event_description":"Parámetro cloro con valor de 0.49mg/L, inferior a 0.5 mg/L",
                     "created_at":"2024-02-28 16:16:39"
                  },
                  {
                     "block_event_id":6,
                     "psis_event_type":"000028",
                     "psis_event_type_value":"Turbidez fuera de rango",
                     "block_event_description":"Parámetro cloro con valor de 0.49mg/L, inferior a 0.5 mg/L",
                     "created_at":"2024-02-28 20:14:39"
                  },
                  {
                     "block_event_id":7,
                     "psis_event_type":"000029",
                     "psis_event_type_value":"Turbidez nomral",
                     "block_event_description":"Parámetro cloro con valor de 0.49mg/L, inferior a 0.5 mg/L",
                     "created_at":"2024-02-28 06:14:39"
                  }
               ]
            }
         }
        ';

        // $jsonString = preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $jsonString);
        $data = json_decode($jsonString, true);


         return $data;
    }
}
