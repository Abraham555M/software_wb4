<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;
use Illuminate\Validation\ValidationException;
use App\Http\Controllers\respuesta;

use App\Models\SenderType;
use App\Models\ParameterSystem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SenderTypeController extends Controller
{
    public function index() {
        $user_roles = ParameterSystem::list_byType('000002');

        return View::make('pages.sender_type.index.content')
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
        
        $lista = SenderType::listado_datatable($columnName, $columnSortOrder, $searchValue, $start, $rowperpage );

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
        
        $st_id = $request->input("st_id", 0);

        return SenderType::get($st_id);

    }

    public function create (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }
        
        try {
            $validatedData = $request->validate([
                'st_model' => 'required|min:4',
                'st_brand' => 'required|min:3',
            ],[
                'st_model.required' => "El modelo es obligatorio",
                'st_model.min' => "El modelo del transmisor debe ser almenos de :min catacteres.",
                'st_brand.required' => "La marca es obligatorio",
                'st_brand.min' => "La marca del transmisor debe ser almenos de :min catacteres.",
            ]);

        } catch (ValidationException $e) {
            return respuesta::error($e->getMessage());
        }

        $data_request = $request->only(['st_name', 'st_model', 'st_brand', 'st_codename']);
        
        if($request->filled("st_codename")){
            $data_request["st_codename"] = strtolower($data_request['st_codename']);
        }
        
        return SenderType::crear($data_request);
    }

    public function update (Request $request){
        $user_request = Auth::guard('web')->user();
        
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }

        try {
            $validatedData = $request->validate([
                'st_model' => 'required|min:4',
                'st_brand' => 'required|min:3',
            ],[
                'st_model.required' => "El modelo es obligatorio",
                'st_model.min' => "El modelo del transmisor debe ser almenos de :min catacteres.",
                'st_brand.required' => "La marca es obligatorio",
                'st_brand.min' => "La marca del transmisor debe ser almenos de :min catacteres.",
            ]);

        } catch (ValidationException $e) {
            return respuesta::error($e->getMessage());
        }

        $st_id = $request->input("st_id", 0);
        $data_request = $request->only(['st_name', 'st_model', 'st_brand', 'st_codename']);

        if($request->filled("st_codename")){
            $data_request["st_codename"] = strtolower($data_request['st_codename']);
        }

        return SenderType::actualizar($st_id, $data_request);
    }

    public function dar_baja (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }

        $st_id = $request->input("st_id", 0);
        
        return SenderType::dar_baja($st_id);
    }

    public function dar_alta (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }

        $st_id = $request->input("st_id", 0);
        
        return SenderType::dar_alta($st_id);
    }
}
