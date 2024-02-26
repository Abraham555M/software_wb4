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

class BlockController extends Controller
{
    public function index() {
        $user_roles = ParameterSystem::list_byType('000001');

        return View::make('pages.block.index.content')
            ->with("psis_block_type", $user_roles);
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
        /*
        try {
            $validatedData = $request->validate([
                'psis_block_type' => 'required|min:6',
                'block_codename' => 'required|min:4',
                'block_name' => 'required|min:4',
                'block_serial' => 'required|min:6',
                'parent_block_id' => 'required',
                'block_longitude' => 'required',
                'block_latitude' => 'required',
                'block_description' => 'required'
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
        }*/
        $data_request = $request->only(['psis_block_type', 'block_codename', 'block_name', 'block_serial', 'block_longitude', 'block_latitude', 'block_description']);
        $data_request["block_status"] = 1;

        return Block::crear($data_request);
    }

    public function update (Request $request){
        $user_request = Auth::guard('web')->user();

        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }
        /*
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
        */
        $block_id = $request->input("block_id", 0);
        $data_request = $request->only(['psis_block_type', 'block_codename', 'block_name', 'block_serial', 'block_longitude', 'block_latitude', 'block_description']);

        return Block::actualizar($block_id, $data_request);
    }

    public function dar_baja (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }

        $block_id = $request->input("block_id", 0);

        return Block::dar_baja($block_id);
    }

    public function dar_alta (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }

        $block_id = $request->input("block_id", 0);

        return Block::dar_alta($block_id);
    }
}
