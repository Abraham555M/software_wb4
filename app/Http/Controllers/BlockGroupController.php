<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;
use Illuminate\Validation\ValidationException;
use App\Http\Controllers\respuesta;
use App\Models\BlockGroup;
use App\Models\ParameterSystem;


class BlockGroupController extends Controller
{
    public function index() {
        $user_roles = ParameterSystem::list_byType('000002');

        return View::make('pages.block_group.index.content')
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

        $lista = BlockGroup::listado_datatable($columnName, $columnSortOrder, $searchValue, $start, $rowperpage );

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
    public function data (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }

        $block_group_id = $request->input("block_group_id", 0);

        return BlockGroup::get($block_group_id);
    }

    public function create (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }


        $data_request = $request->only(['block_group_name', 'user_id_owner', 'block_group_contador']);
        $data_request["block_group_status"] = 1;
        return BlockGroup::crear($data_request);
    }

    public function update (Request $request){
        $user_request = Auth::guard('web')->user();

        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }

        $block_group_id = $request->input("block_group_id", 0);
        $data_request = $request->only(['block_group_name', 'user_id_owner', 'block_group_contador']);

        return BlockGroup::actualizar($block_group_id, $data_request);
    }

    public function dar_baja (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }

        $block_group_id  = $request->input("block_group_id", 0);

        return BlockGroup::dar_baja($block_group_id );
    }

    public function dar_alta (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }

        $block_group_id  = $request->input("block_group_id", 0);

        return BlockGroup::dar_alta($block_group_id);
    }


    /******************
    Web service para API
    ********************/
    
    public function usuario_crear (Request $request){
        $user_request = Auth::guard('web')->user();
        $usuario_id = $user_request["user_id"];
        
        try {
            $validatedData = $request->validate([
                'block_group_name' => 'required|min:4',
                'detail' => 'required',
            ],[
                'block_group_name.required' => "El nombre del grupo es obligatorio",
                'block_group_name.min' => "El nombre del grupo debe ser de almenos :min catacteres.",
                'detail.required' => "La lista de estaciones es obligatoria",
            ]);

        } catch (ValidationException $e) {
            return respuesta::error($e->getMessage());
        }



        return respuesta::ok($request->all());
    }

    public function usuario_actualizar (Request $request){
        $user_request = Auth::guard('web')->user();
        $usuario_id = $user_request["user_id"];

        return respuesta::ok($request->all());
    }

    public function usuario_dar_baja ($block_group_id){
        $user_request = Auth::guard('web')->user();
        $usuario_id = $user_request["user_id"];

        return respuesta::ok($block_group_id);
    }

    public function usuario_dar_alta ($block_group_id){
        $user_request = Auth::guard('web')->user();
        $usuario_id = $user_request["user_id"];

        return respuesta::ok($block_group_id);
    }

    public function usuario_ver ($block_group_id){
        $user_request = Auth::guard('web')->user();
        $usuario_id = $user_request["user_id"];

        return respuesta::ok($block_group_id);
    }

    public function usuario_listar (){
        $user_request = Auth::guard('web')->user();
        $usuario_id = $user_request["user_id"];

        $respuesta = '
        {
            "data": [
              {
                "block_group_id": 1,
                "block_group_name": "Group A",
                "block_group_contador": 100
              },
              {
                "block_group_id": 2,
                "block_group_name": "Group B",
                "block_group_contador": 150
              }
            ],
            "pagination": {
              "currentPage": 1,
              "totalPages": 5,
              "pageSize": 10,
              "totalCount": 50
            },
            "sort": {
              "column": "block_group_name",
              "direction": "asc"
            },
            "search": {
              "query": "search_term"
            }
          }
        ';

        return respuesta::ok();
    }

}
