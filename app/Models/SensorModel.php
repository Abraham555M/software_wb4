<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Http\Controllers\respuesta;
use Illuminate\Support\Facades\DB;
use App\Models\Request;

class SensorModel extends Model
{
    protected $primaryKey = "sm_id";
    protected $table = "sensor_model";
    protected $fillable = [
        'sm_name',
        'sm_codename',
        'sm_brand',
        'sm_model',
        'parameter_id',
        'mu_id',
        'sm_max_limit',
        'sm_min_limit',
        'sm_status',
    ];
    static public function listado_datatable ($columnName, $columnSortOrder, $searchValue, $start, $rowperpage){
        if($rowperpage < 0){
            $rowperpage = null;
        }

        return DB::select(
            DB::raw("
                with
                datos_input as (
                    select
                    :skip::int as start,
                    :rowperpage::int as rowperpage,
                    :searchvalue::varchar(50) as palabra
                ),
                sensor_model_datos as (
                    select
					sm.sm_id
					,p.parameter_name
					,mu.mu_code
					,sm.sm_name
					,sm.sm_codename
					,sm.sm_model
					,sm.sm_max_limit
					,sm.sm_min_limit
					,sm.sm_status
					,count(sm.sm_id) over() as totalrecords
					from sensor_model sm
					JOIN parameter p  ON p.parameter_id = sm.parameter_id
					JOIN measurement_unit mu ON mu.mu_id = sm.mu_id
				),
                sensor_model_busqueda as (
                    select p.* , count(sm_id) over() as totalrecordswithfilter
                    from sensor_model_datos p
                    cross join datos_input di
                    where sm_name::text ilike  '%'||di.palabra||'%'
					or sm_codename::text ilike  '%'||di.palabra||'%'
					or sm_model::text ilike  '%'||di.palabra||'%'
					or sm_max_limit::text ilike  '%'||di.palabra||'%'
					or sm_min_limit::text ilike  '%'||di.palabra||'%'
                ),
                sensor_model_paginado as (
                    select
                    *
                    from sensor_model_busqueda
                    order by ".$columnName." ".$columnSortOrder."
                    offset (select start from datos_input)
                    limit (select rowperpage from datos_input)
                )
                select * from sensor_model_paginado
            "),
            ["searchvalue"=>$searchValue, "skip"=> $start, "rowperpage"=>$rowperpage ]
        );
    }
    static public function cambiar_estado($sm_id, $estado){
        return self::actualizar($sm_id,[
            "sm_status" => $estado
        ]);
    }

    static public function dar_baja ($sm_id){
        return self::cambiar_estado($sm_id, 0);
    }

    static public function dar_alta ($sm_id){
        return self::cambiar_estado($sm_id, 1);
    }

    static public function actualizar($sm_id, $data){
        if(empty($sm_id) || empty($data)){
            return respuesta::error("Datos no validos para realizar el cambio de informacion.");
        }

        $res = self::where("sm_id", $sm_id)
                ->update($data);

        if(isset($res)){
            return respuesta::ok();
        } else {
            return respuesta::error("No se ha logrado hacer el cambio de informacion.");
        }
    }

    static public function crear($data){
        $res = self::create($data);
        if(isset($res)){
            return respuesta::ok($res);
        } else {
            return respuesta::error("No se ha podido registrar");
        }
    }

    static public function get($sm_id)
    {
        if (empty($sm_id)) {
            return respuesta::error("Parametros incompletos");
        }
        $bs = self::where("sm_id", $sm_id)
            ->first();
        if (isset($bs)) {
            return respuesta::ok($bs);
        } else {
            return respuesta::error("Hubo un problema en la consulta.");
        }
    }

    static public function lista_sensor_model(){
        return DB::select(
            DB::raw("
                SELECT
                sm_id,
                sm_name
            FROM sensor_model;
            "),
            [ ]
        );
    }
}
