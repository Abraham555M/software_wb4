<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;
use App\Http\Controllers\respuesta;
use App\Models\Sender;
use App\Models\SenderType;
use App\Models\ParameterSystem;
use Illuminate\Validation\ValidationException;

class SenderController extends Controller
{
    public function index() {
        $user_roles = ParameterSystem::list_byType('000002');
        $st_list = SenderType::lista_sender_type();

        return View::make('pages.sender.index.content')
            ->with("psis_user_roles", $user_roles)
            ->with("lista_st", $st_list);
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

        $lista = Sender::listado_datatable($columnName, $columnSortOrder, $searchValue, $start, $rowperpage );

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
        $sender_id= $request->input("sender_id", 0);

        return Sender::get($sender_id);

    }

    public function dar_baja (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }
        $sender_id = $request->input("sender_id", 0);

        return Sender::dar_baja($sender_id);
    }

    public function dar_alta (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }
        $sender_id = $request->input("sender_id", 0);

        return Sender::dar_alta($sender_id);
    }

    public function create (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }
        $data_request = $request->only(['st_id', 'sender_serial', 'sender_max_time_offline', 'sender_sim_number', 'sender_config', 'sender_last_heart_beat']);
        $data_request["sender_status"] = 1;

        return Sender::crear($data_request);
    }

    public function update (Request $request){
        $user_request = Auth::guard('web')->user();

        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }
        $sender_id = $request->input("sender_id", 0);
        $data_request = $request->only(['st_id', 'sender_serial', 'sender_max_time_offline', 'sender_sim_number', 'sender_config', 'sender_last_heart_beat']);

        return Sender::actualizar($sender_id, $data_request);
    }

}
