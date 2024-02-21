<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\respuesta;
use App\Models\Measurement;
use Response;
use App\Models\Block;
use DateTime;
use DateTimeZone;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;
use App\Models\Slot;
use App\Models\ParameterSystem;
use Illuminate\Validation\ValidationException;

class SlotController extends Controller
{
    public function index() {
        $user_roles = ParameterSystem::list_byType('000002');

        return View::make('pages.slot.index.content')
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

        $lista = Slot::listado_datatable($columnName, $columnSortOrder, $searchValue, $start, $rowperpage );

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

        $slot_id = $request->input("slot_id", 0);

        return Slot::get($slot_id);

    }

    public function dar_baja (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }

        $slot_id = $request->input("slot_id", 0);

        return Slot::dar_baja($slot_id);
    }

    public function dar_alta (Request $request){
        $user_request = Auth::guard('web')->user();
        if( $user_request["psis_user_role"] != '000023' ){
            return respuesta::error("No cuenta con permisos para realizar la acción.");
        }

        $slot_id = $request->input("slot_id", 0);

        return Slot::dar_alta($slot_id);
    }

    public function ver($slot_id){
    	$slot = Slot::get_detalle($slot_id);
		if(!$slot["estado"]){
			return $slot;
		}

		$slot = $slot["payload"];
		$medicion = Measurement::ultimas_mediciones($slot_id, $slot->updated_at);
		if($medicion["estado"]){
			$medicion = $medicion["payload"];
			$data = [
				"value" => [],
				"date" => [],
				"timestamp" => [],
			];

			foreach ($medicion as $medida) {
				$fecha = new DateTime($medida["measurement_date"], new DateTimeZone('America/Lima'));
				array_push($data["value"], $medida["measurement_value"]);
				array_push($data["date"], $medida["measurement_date"]);
				array_push($data["timestamp"], $fecha->getTimestamp());
			}

			$slot->data = $data;
			$slot->last = (count($medicion) > 0)? $medicion[(count($medicion)-1)] : [];
			return respuesta::ok($slot);
		} else {
			return $medicion;
		}
    }

	public function historico($slot_id, Request $request){
        $fecha_inicio = $request->input('fecha_inicio', "");
        $fecha_fin = $request->input('fecha_fin', "");
        $slot_id = intval($slot_id);

        $slot = Slot::get_detalle($slot_id);
		if(!$slot["estado"]){
			return $slot;
		}

        $slot = $slot["payload"];
		$medicion = Measurement::historico_mediciones($slot_id, $fecha_inicio, $fecha_fin);
		if($medicion["estado"]){
			$medicion = $medicion["payload"];
			$data = [
				"value" => [],
				"date" => [],
				"timestamp" => [],
			];

			foreach ($medicion as $medida) {
				$fecha = new DateTime($medida["measurement_date"], new DateTimeZone('America/Lima'));
				array_push($data["value"], $medida["measurement_value"]);
				array_push($data["date"], $medida["measurement_date"]);
				array_push($data["timestamp"], $fecha->getTimestamp());
			}

			$slot->data = $data;
			$slot->last = (count($medicion) > 0)? $medicion[(count($medicion)-1)] : [];
			return respuesta::ok($slot);
		} else {
			return $medicion;
		}

    }
}
