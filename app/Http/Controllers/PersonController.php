<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;
use App\Http\Controllers\respuesta;
use App\Models\Person;
use App\Models\User;
use App\Models\ParameterSystem;
use Faker\Provider\de_DE\Person as De_DEPerson;
use Illuminate\Validation\ValidationException;


class PersonController extends Controller
{
    public function index() {
        $user_roles = ParameterSystem::list_byType('000003');
        $psis_user_roles = ParameterSystem::list_byType('000002');
        $user_list = User::listar_usuarios_sin_personas();

        return View::make('pages.person.index.content')
            ->with("psis_document_type", $user_roles)
            ->with("lista_user",$user_list)
            ->with("psis_user_roles",$psis_user_roles);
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

        $lista = Person::listado_datatable($columnName, $columnSortOrder, $searchValue, $start, $rowperpage );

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
        $person_id = $request->input("person_id", 0);

        return Person::get($person_id);
    }

    public function dar_baja (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }
        $user_id= $request->input("person_id", 0);

        $personaResponse = Person::dar_baja($user_id);

        if ($personaResponse["estado"]) {
            $persona = Person::find($user_id);

            if ($persona) {
                $usuario_id = $persona->user_id;
                $usuarioResponse = User::cambiar_estado($usuario_id, 0);

                if ($usuarioResponse["estado"]) {
                    return respuesta::ok("Persona y usuario dados de baja correctamente.");
                } else {
                    return respuesta::error("Error al dar de baja al usuario.");
                }

            } else {
                return respuesta::error("No se encontró la persona.");
            }
        } else {
            return respuesta::error("Error al dar de baja a la persona.");
        }

    }

    public function dar_alta (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }
        $user_id= $request->input("person_id", 0);


        $personaResponse = Person::dar_alta($user_id);

        if ($personaResponse["estado"]) {
            $persona = Person::find($user_id);

            if ($persona) {
                $usuario_id = $persona->user_id;
                $usuarioResponse = User::cambiar_estado($usuario_id, 1);

                if ($usuarioResponse["estado"]) {
                    return respuesta::ok("Persona y usuario activados correctamente.");
                } else {
                    return respuesta::error("Error al activar el usuario.");
                }

            } else {
                return respuesta::error("No se encontró la persona.");
            }
        } else {
            return respuesta::error("Error al activar la persona.");
        }
    }
    public function create (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }
        $data_request = $request->only(['user_id', 'person_name', 'person_lastname', 'psis_document_type', 'document_number', 'person_phone', 'person_email', 'person_address']);
        $data_request["person_status"] = 1;

        return Person::crear($data_request);
    }

    public function update (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }
        $person_id = $request->input("person_id", 0);
        $data_request = $request->only(['person_name', 'person_lastname', 'psis_document_type', 'document_number', 'person_phone', 'person_email', 'person_address']);

        return Person::actualizar($person_id, $data_request);
    }
}
