<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;
use Illuminate\Validation\ValidationException;
use App\Http\Controllers\respuesta;
use App\Models\UserBlock;
use App\Models\User;
use App\Models\Block;

use App\Models\ParameterSystem;

class UserBlockController extends Controller
{
    public function index() {
        $user_roles = ParameterSystem::list_byType('000005');
        $user_list = User::lista_user();
        $user_block = Block::lista_block();
        $lista = UserBlock::lista();

        return View::make('pages.user_block.index.content')
            ->with("psis_ub_role", $user_roles)
            ->with("lista_user", $user_list)
            ->with("lista_bloques", $user_block)
            ->with("lista", $lista);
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

        $lista = UserBlock::listado_datatable($columnName, $columnSortOrder, $searchValue, $start, $rowperpage );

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
        $ub_id = $request->input("ub_id", 0);

        return UserBlock::get($ub_id);
    }

    public function create (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }

        $data_request = $request->only(['user_id', 'block_id','ub_notification_status', 'psis_ub_role', 'ub_codename']);
        $data_request["ub_status"] = 1;
        /*
        $ub_notification_status = $request['psis_ub_role'];
        if($ub_notification_status == 'Inactivo'){
            $ub_notification_status = 0;
        }else{
            $ub_notification_status = 1;
        }
        $data_request["ub_status"] = $ub_notification_status;
        */
        return UserBlock::crear($data_request);
    }

    public function update (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }
        $ub_id = $request->input("ub_id", 0);
        $data_request = $request->only(['user_id', 'block_id', 'psis_ub_role', 'ub_notification_status', 'ub_codename']);

        return UserBlock::actualizar($ub_id, $data_request);
    }

    public function dar_baja (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }
        $ub_id = $request->input("ub_id", 0);

        return UserBlock::dar_baja($ub_id);
    }

    public function dar_alta (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }
        $ub_id = $request->input("ub_id", 0);

        return UserBlock::dar_alta($ub_id);
    }
}
