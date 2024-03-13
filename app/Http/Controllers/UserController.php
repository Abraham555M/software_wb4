<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;
use Illuminate\Validation\ValidationException;
use App\Http\Controllers\respuesta;
use App\Models\User;
use App\Models\Person;
use App\Models\ParameterSystem;
use Illuminate\Contracts\Auth\UserProvider;

class UserController extends Controller
{
    public function index() {
        $psis_document_type = ParameterSystem::list_byType('000003');
        $psis_user_roles = ParameterSystem::list_byType('000002');
        $lista_user = User::listar_usuarios_sin_personas();

        return View::make('pages.user_table.index.content')
            ->with("psis_document_type", $psis_document_type)
            ->with("psis_user_roles", $psis_user_roles)
            ->with("lista_user", $lista_user);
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

        $lista = User::listado_datatable($columnName, $columnSortOrder, $searchValue, $start, $rowperpage );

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
        $user_id = $request->input("user_id", 0);

        return User::get($user_id);

    }

    public function create (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }
        try {
            $validatedData = $request->validate([
                'name' => 'required|min:4',
                'user_email' => 'required|email:rfc|min:4',
                // 'password' => 'required|string|min:6|regex:/^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-_]).{6,}$/', // Mayuscula, minuscula, número, caracter [#?!@$%^&*-_]
                'password' => 'required|string|min:6|regex:/^(?=.*[a-z])(?=.*[A-Z]).*$/', // Mayuscula, minuscula, número, caracter [#?!@$%^&*-_]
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
        }
        $data_request = $request->only(['name', 'user_email', 'psis_user_role']);
        $data_request["user_status"] = 1;

        $data_request["name"] = strtolower($data_request['name']);
        $data_request["user_email"] = strtolower($data_request['user_email']);

        $data_request["password"] = Hash::make($request->input("password"));

        return User::crear($data_request);
    }

    public function update (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }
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
        $user_id = $request->input("user_id", 0);
        $data_request = $request->only(['name', 'user_email', 'psis_user_role']);

        $data_request["name"] = strtolower($data_request['name']);
        $data_request["user_email"] = strtolower($data_request['user_email']);
        if ($request->filled('password')) {
            $data_request["password"] = Hash::make($request->input("password"));
        }

        return User::actualizar($user_id, $data_request);
    }

    public function dar_baja (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }

        $user_id = $request->input("user_id", 0);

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

        $user_id = $request->input("user_id", 0);

        $personaResponse = Person::dar_alta($user_id);

        if ($personaResponse["estado"]) {
            $persona = Person::find($user_id);

            if ($persona) {
                $usuario_id = $persona->user_id;
                $usuarioResponse = User::cambiar_estado($usuario_id, 1);

                if ($usuarioResponse["estado"]) {
                    return respuesta::ok("Persona y usuario dados de alta correctamente.");
                } else {
                    return respuesta::error("Error al dar de alta al usuario.");
                }
            } else {
                return respuesta::error("No se encontró la persona.");
            }
        } else {
            return respuesta::error("Error al dar de alta a la persona.");
        }
    }
}
