<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Measurement;
use App\Models\Sensor;
use App\Models\Slot;
use App\Models\ParameterSystem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\View;

class MeasurementController extends Controller
{
    public function index() {
        $user_roles = ParameterSystem::list_byType('000002');
        $slot_list= Slot::lista_slot_sensor();

        return View::make('pages.measurement.index.content')
        ->with("psis_user_roles", $user_roles)
        ->with("slot_list", $slot_list);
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

        $lista = Measurement::listado_datatable($columnName, $columnSortOrder, $searchValue, $start, $rowperpage );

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

        $measurement_id = $request->input("measurement_id", 0);

        return Measurement::get($measurement_id);

    }
    public function dar_baja (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }

        $measurement_id = $request->input("measurement_id", 0);

        return Measurement::dar_baja($measurement_id);
    }

    public function dar_alta (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }

        $measurement_id = $request->input("measurement_id", 0);

        return Measurement::dar_alta($measurement_id);
    }

    public function create (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }
        $data_request = $request->only(['slot_id', 'measurement_date', 'measurement_value']);
        $slot_id = $data_request['slot_id'];

        $sensor_id = Slot::obtener_sensor_id_por_slot($slot_id);
        if($sensor_id == null){
            return respuesta::error("No existe sensor_id con esos parametros");
        }
        $data_request["sensor_id"] = $sensor_id;
        return Measurement::crear($data_request);
    }

    public function update (Request $request){
        $user_request = Auth::guard('web')->user();

        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }
        $measurement_id = $request->input("measurement_id", 0);
        $data_request = $request->only(['slot_id', 'measurement_date', 'measurement_value']);
        $slot_id = $data_request['slot_id'];

        $sensor_id = Slot::obtener_sensor_id_por_slot($slot_id);
        if($sensor_id == null){
            return respuesta::error("No existe sensor_id con esos parametros");
        }
        $data_request["sensor_id"] = $sensor_id;

        return Measurement::actualizar($measurement_id, $data_request);
    }

}
