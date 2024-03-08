<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;
use Illuminate\Validation\ValidationException;
use App\Http\Controllers\respuesta;
use App\Models\Block;
use App\Models\BlockGroup;
use App\Models\User;
use App\Models\BlockGroupDetail;
use App\Models\ParameterSystem;
use Illuminate\Database\QueryException;

class BlockGroupController extends Controller
{
    public function index() {
        $user_roles = ParameterSystem::list_byType('000002');
        $user_list = User::lista_user_owner();

        return View::make('pages.block_group.index.content')
            ->with("psis_user_roles", $user_roles)
            ->with("lista_user_owner", $user_list);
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
        $usuario_id = auth()->user()->user_id;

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

        $data_request = $request->only(['block_group_name']);
        $lista_bloques = $request->input("detail", []);

        $data_request["user_id_owner"] = $usuario_id;
        $data_request["block_group_contador"] = 0;
        $data_request["block_group_status"] = 1;
        $blockGroup = BlockGroup::crear($data_request);
        if(!$blockGroup["estado"]){
            return respuesta::error("Se ha generado un error en la creación del grupo.");
        }
        $blockGroup = $blockGroup["payload"];

        if(empty($lista_bloques)){
            return respuesta::ok();
        }
        $blockGroupDetail = BlockGroup::actualizar_detalle_grupo_byUser($blockGroup["block_group_id"], self::array2StringQuery($lista_bloques), $usuario_id);

        if(!$blockGroupDetail["estado"]){
            return respuesta::error("Se ha creado el grupo, pero ocurrio un problema con la asignacion de estaciones.");
        }

        return respuesta::ok();
    }

    public function usuario_actualizar (Request $request){
        $usuario_id = auth()->user()->user_id;

        try {
            $validatedData = $request->validate([
                'block_group_id' => 'required',
                'block_group_name' => 'required|min:4',
                'detail' => 'required',
            ],[
                'block_group_id.required' => "No se ha proporcionado el identificador del grupo",
                'block_group_name.required' => "El nombre del grupo es obligatorio",
                'block_group_name.min' => "El nombre del grupo debe ser de almenos :min catacteres.",
                'detail.required' => "La lista de estaciones es obligatoria",
            ]);

        } catch (ValidationException $e) {
            return respuesta::error($e->getMessage());
        }

        $block_group_id = $request->input("block_group_id", 0);
        $data_request = $request->only(['block_group_name']);
        $lista_bloques = $request->input("detail", []);

        $blockGroup =  BlockGroup::actualizar_byUser($block_group_id, $data_request, $usuario_id);

        if(!$blockGroup["estado"]){
            return respuesta::error("Se ha generado un error en la creación del grupo.");
        }

        if(empty($lista_bloques)){
            return respuesta::ok();
        }

        $blockGroupDetail = BlockGroup::actualizar_detalle_grupo_byUser($block_group_id, self::array2StringQuery($lista_bloques), $usuario_id);

        if(!$blockGroupDetail["estado"]){
            return respuesta::error("Se ha creado el grupo, pero ocurrio un problema con la asignacion de estaciones.");
        }

        return respuesta::ok();

    }

    public function usuario_dar_baja ($block_group_id){
        // $user_request = Auth::guard('web')->user();
        $usuario_id = auth()->user()->user_id;

        return BlockGroup::dar_baja_byUser($block_group_id, $usuario_id);
    }

    public function usuario_dar_alta ($block_group_id){
        $usuario_id = auth()->user()->user_id;

        return BlockGroup::dar_alta_byUser($block_group_id, $usuario_id);
    }

    public function usuario_ver ($block_group_id){
        $usuario_id = auth()->user()->user_id;
        $blockGroup = BlockGroup::get_byUser($block_group_id, $usuario_id);
        if(!$blockGroup["estado"]){
            return respuesta::error("El grupo no ha sido encontrado.");
        }
        $blockGroup = $blockGroup["payload"];
        $blockGroup["detail"] = BlockGroupDetail::listar_byUser($block_group_id, $usuario_id);

        return respuesta::ok($blockGroup);
    }

    public function usuario_listar_estaciones (){
        $usuario_id = auth()->user()->user_id;

        return Block::listar_estaciones_byUser($usuario_id);
    }

    public function usuario_listar (Request $request){
        $usuario_id = auth()->user()->user_id;

        $data = $request->all();


        $columnName = $data["sort"]['column'];
        $columnSortOrder = $data["sort"]['direction'];
        $searchValue = (empty($data["search"]['query']))? '': $data["search"]['query'];
        $start = $data["pagination"]['currentPage'];
        $rowperpage = $data["pagination"]['pageSize'];
        $start = ($start - 1)*$rowperpage;

        $respuesta = [
            "data" => [],
            "pagination" => [
                "currentPage" => $data["pagination"]['currentPage'],
                "totalPages" => 0,
                "pageSize" => $rowperpage,
                "totalCount" => 0,
                "totalCountWithFilter" => 0
            ],
            "sort" => [
                "column" => $columnName,
                "direction" => $columnSortOrder
            ],
            "search" => [
                "query" => $searchValue
            ]
        ];

        try {
            $lista = BlockGroup::listado_datatable($columnName, $columnSortOrder, $searchValue, $start, $rowperpage );

        } catch (QueryException $e) {
            Log::error($e->getMessage());

            return $respuesta;
        }

        $totalRecords = (count($lista)>0)? $lista[0]->totalrecords: 0;
        $totalRecordswithFilter = (count($lista)>0)? $lista[0]->totalrecordswithfilter: 0;
        $totalPages = round(($totalRecords/$rowperpage), 0, PHP_ROUND_HALF_UP);

        $respuesta["data"] = $lista;
        $respuesta["pagination"]["totalPages"] = $totalPages;
        $respuesta["pagination"]["totalCount"] = $totalRecords;
        $respuesta["pagination"]["totalCountWithFilter"] = $totalRecordswithFilter;

        return $respuesta;
    }

}
