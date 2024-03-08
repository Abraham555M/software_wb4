<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;
use App\Http\Controllers\respuesta;
use App\Models\Sensor;
use App\Models\SensorModel;
use App\Models\ParameterSystem;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class SensorController extends Controller
{
    public function index() {
        $user_roles = ParameterSystem::list_byType('000002');
        $sensor_model_list = SensorModel::lista_sensor_model();

        return View::make('pages.sensor.index.content')
            ->with("psis_user_roles", $user_roles)
            ->with("lista_sensor_model", $sensor_model_list);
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

        $lista = Sensor::listado_datatable($columnName, $columnSortOrder, $searchValue, $start, $rowperpage );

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
        $sensor_id= $request->input("sensor_id", 0);

        return Sensor::get($sensor_id);
    }

    public function dar_baja (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }
        $sensor_id = $request->input("sensor_id", 0);

        return Sensor::dar_baja($sensor_id);
    }

    public function dar_alta (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }
        $sensor_id = $request->input("sensor_id", 0);

        return Sensor::dar_alta($sensor_id);
    }

    public function create (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }
        $data_request = $request->only(['sm_id', 'sensor_codename', 'sensor_serial']);
        $data_request["sensor_status"] = 1;

        // Validar que el sensor_serial sea único
        $validator = Validator::make($data_request, [
            'sensor_serial' => 'unique:sensor,sensor_serial',
        ]);
        if ($validator->fails()) {
            return respuesta::error("El campo Serial debe ser único.");
        }

        return Sensor::crear($data_request);
    }

    public function update (Request $request){
        $user_request = Auth::guard('web')->user();

        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }
        $sensor_id= $request->input("sensor_id", 0);
        $data_request = $request->only(['sm_id', 'sensor_codename', 'sensor_serial']);

        // Validar que el sensor_serial sea único
        $validator = Validator::make($data_request, [
            'sensor_serial' => 'unique:sensor,sensor_serial',
        ]);
        if ($validator->fails()) {
            return respuesta::error("El campo Serial debe ser único.");
        }

        return Sensor::actualizar($sensor_id, $data_request);
    }
}
