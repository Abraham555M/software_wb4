<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;
use App\Http\Controllers\respuesta;
use App\Models\SenderBlock;
use App\Models\Block;
use App\Models\Sender;
use App\Models\ParameterSystem;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class SenderBlockController extends Controller
{
    public function index() {
        $user_roles = ParameterSystem::list_byType('000002');
        $block_list = Block::lista_block();
        $sender_list = Sender::lista_sender();

        return View::make('pages.sender_block.index.content')
            ->with("psis_user_roles", $user_roles)
            ->with("lista_block", $block_list )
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

        $lista = SenderBlock::listado_datatable($columnName, $columnSortOrder, $searchValue, $start, $rowperpage );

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
        $sb_id = $request->input("sb_id", 0);

        return SenderBlock::get($sb_id);
    }

    public function dar_baja (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }
        $sb_id = $request->input("sb_id", 0);

        return SenderBlock::dar_baja($sb_id);
    }

    public function dar_alta (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }
        $sb_id = $request->input("sb_id", 0);

        return SenderBlock::dar_alta($sb_id);
    }


    public function create (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }
        $data = $request->all();
        // Formatear la fecha antes de guardarla
        $data['sb_date_start'] = Carbon::createFromFormat('Y-m-d', $data['sb_date_start']);

        $data_request = $request->only(['block_id', 'sender_id', 'sb_date_start', 'sb_date_finish']);
        $data_request["sb_status"] = 1;

        return SenderBlock::crear($data_request);
    }

    public function update (Request $request){
        $user_request = Auth::guard('web')->user();

        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }
        $sb_id = $request->input("sb_id", 0);
        $data_request = $request->only(['block_id', 'sender_id', 'sb_date_start', 'sb_date_finish']);

        return SenderBlock::actualizar($sb_id, $data_request);
    }
}
