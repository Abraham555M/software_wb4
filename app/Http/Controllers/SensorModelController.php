<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;
use Illuminate\Validation\ValidationException;
use App\Http\Controllers\respuesta;
use App\Models\MeasurementUnit;
use App\Models\Parameter;
use App\Models\SensorModel;
use App\Models\ParameterSystem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class SensorModelController extends Controller
{
    public function index() {
        $user_roles = ParameterSystem::list_byType('000002');
        $mu_list = MeasurementUnit::lista_measurement_unit();
        $parameter_list = Parameter::lista_parameter();

        return View::make('pages.sensor_model.index.content')
            ->with("psis_user_roles", $user_roles)
            ->with("lista_mu", $mu_list)
            ->with("lista_parameter", $parameter_list);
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

        $lista = SensorModel::listado_datatable($columnName, $columnSortOrder, $searchValue, $start, $rowperpage );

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
        $sm_id= $request->input("sm_id", 0);

        return SensorModel::get($sm_id);

    }
    public function create (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }
        $data_request = $request->only(['parameter_id', 'mu_id', 'sm_name', 'sm_codename', 'sm_model', 'sm_max_limit', 'sm_min_limit']);
        $data_request["sm_status"] = 1;

          // Validar que el sensor_serial sea único
          $validator = Validator::make($data_request, [
            'sm_model' => 'unique:sensor_model,sm_model',
        ]);
        if ($validator->fails()) {
            return respuesta::error("El campo Model debe ser único.");
        }

        return SensorModel::crear($data_request);
    }

    public function update (Request $request){
        $user_request = Auth::guard('web')->user();

        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }
        $sm_id= $request->input("sm_id", 0);
        $data_request = $request->only(['parameter_id', 'mu_id', 'sm_name', 'sm_codename', 'sm_model', 'sm_max_limit', 'sm_min_limit']);

         // Validar que el sensor_serial sea único
         $validator = Validator::make($data_request, [
            'sm_model' => 'unique:sensor_model,sm_model',
        ]);
        if ($validator->fails()) {
            return respuesta::error("El campo Model debe ser único.");
        }

        return SensorModel::actualizar($sm_id, $data_request);
    }

    public function dar_baja (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }
        $sm_id = $request->input("sm_id", 0);

        return SensorModel::dar_baja($sm_id);
    }

    public function dar_alta (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }
        $sm_id= $request->input("sm_id", 0);

        return SensorModel::dar_alta($sm_id);
    }
}
