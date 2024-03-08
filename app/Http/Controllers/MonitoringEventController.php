<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;
use Illuminate\Validation\ValidationException;
use App\Http\Controllers\respuesta;
use App\Models\MonitoringEvent;
use App\Models\Parameter;
use App\Models\Block;
use App\Models\Slot;
use App\Models\Sensor;
use App\Models\Measurement;
use App\Models\ParameterSystem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class MonitoringEventController extends Controller
{
    public function index() {
        $user_roles = ParameterSystem::list_byType('000006');
        $measurement_list = Measurement::lista_measurement();
        $slot_list = Slot::lista_slot_componentes();
        $sensor_list = Sensor::lista_sensor();
        $block_list = Block::lista_block();
        $parameter_list = Parameter::lista_parameter();

        return View::make('pages.monitoring_event.index.content')
            ->with("psis_monitoring_status", $user_roles)
            ->with("lista_measurement",  $measurement_list)
            ->with("lista_slot", $slot_list)
            ->with("lista_parameter",  $parameter_list)
            ->with("lista_sensor", $sensor_list)
            ->with("lista_block", $block_list);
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

        $lista = MonitoringEvent::listado_datatable($columnName, $columnSortOrder, $searchValue, $start, $rowperpage );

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
        $me_id = $request->input("me_id", 0);

        return MonitoringEvent::get($me_id);

    }
    public function create (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }
        $data_request = $request->only(['measurement_id', 'slot_id', 'psis_monitoring_status', 'me_description', 'me_limit_value']);
        $data_request["me_status"] = 1;

        $slot_id = $data_request['slot_id'];
        $sensor_id = Slot::obtener_sensor_id_por_slot($slot_id);
        $parameter_id = Parameter::obtener_parameter_id_por_slot($slot_id);
        $block_id = block::obtener_block_id_por_slot($slot_id);

        $data_request["sensor_id"] = $sensor_id;
        $data_request["parameter_id"] =  $parameter_id;
        $data_request["block_id"] =  $block_id;

        return MonitoringEvent::crear($data_request);
    }

    public function update (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }
        $me_id = $request->input("me_id", 0);
        $data_request = $request->only(['measurement_id', 'slot_id', 'psis_monitoring_status', 'me_description', 'me_limit_value']);

        $slot_id = $data_request['slot_id'];
        $sensor_id = Slot::obtener_sensor_id_por_slot($slot_id);
        $parameter_id = Parameter::obtener_parameter_id_por_slot($slot_id);
        $block_id = block::obtener_block_id_por_slot($slot_id);

        $data_request["sensor_id"] = $sensor_id;
        $data_request["parameter_id"] =  $parameter_id;
        $data_request["block_id"] =  $block_id;
        
        return MonitoringEvent::actualizar($me_id, $data_request);
    }

    public function dar_baja (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }
        $me_id = $request->input("me_id", 0);

        return MonitoringEvent::dar_baja($me_id);
    }

    public function dar_alta (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }
        $me_id = $request->input("me_id", 0);

        return MonitoringEvent::dar_alta($me_id);
    }
}
