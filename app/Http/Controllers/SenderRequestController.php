<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use App\Http\Controllers\respuesta;
use App\Models\SenderRequest;
use App\Models\Sender;
use App\Models\ParameterSystem;
use Illuminate\Validation\ValidationException;

class SenderRequestController extends Controller
{
    public function index() {
        $user_roles = ParameterSystem::list_byType('000004');
        $sender_list = Sender::lista_sender();

        return View::make('pages.sender_request.index.content')
            ->with("psis_sr_status", $user_roles)
            ->with("lista_sender", $sender_list);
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

        $lista = SenderRequest::listado_datatable_p($columnName, $columnSortOrder, $searchValue, $start, $rowperpage );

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
        $sr_id= $request->input("sr_id", 0);

        return SenderRequest::get($sr_id);
    }

    public function dar_baja (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }
        $sr_id = $request->input("sr_id", 0);

        return SenderRequest::dar_baja($sr_id);
    }

    public function dar_alta (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }

        $sr_id = $request->input("sr_id", 0);

        return SenderRequest::dar_alta($sr_id);
    }

    public function create (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }
        $data_request = $request->only(['sender_id', 'sr_user_agent', 'sr_datetime_sender', 'sr_header', 'psis_sr_status']);

        return SenderRequest::crear($data_request);
    }

    public function update (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }
        $sr_id= $request->input("sr_id", 0);
        $data_request = $request->only(['sender_id', 'sr_user_agent', 'sr_datetime_sender', 'sr_header', 'psis_sr_status']);

        return SenderRequest::actualizar($sr_id, $data_request);
    }
}
