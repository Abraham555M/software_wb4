<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Http\Controllers\respuesta;
use Illuminate\Support\Facades\DB;
use App\Models\Request;

class MonitoringEvent extends Model
{
    use HasFactory;

    protected $primaryKey = "me_id";
    protected $table = "monitoring_event";
    protected $fillable = [
        'psis_monitoring_status',
        'slot_id',
        'parameter_id',
        'block_id',
        'sensor_id',
        'measurement_id',
        'me_description',
        'me_limit_value',
        'me_status'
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
                monitoring_event_datos as (
                    select
					me.me_id
					,CONCAT(s.slot_id, ' - ',b.block_codename, ' - ',se.sensor_serial, ' - ',p.parameter_name) AS concatenacion
					,m.measurement_value
                    ,ps.psis_value
					,me.me_description
					,me.me_limit_value
					,me.me_status
					,count(me.me_id) over() as totalrecords
					from monitoring_event me
					JOIN measurement m ON m.measurement_id = me.measurement_id
                    JOIN parameter_system ps ON ps.psis_code = me.psis_monitoring_status
					JOIN slot s ON s.slot_id = me.slot_id
					JOIN parameter p ON p.parameter_id = me.parameter_id
					JOIN block b ON b.block_id = me.block_id
					JOIN sensor se ON se.sensor_id = me.sensor_id
                ),
                monitoring_event_busqueda as (
                    select p.* , count(me_id) over() as totalrecordswithfilter
                    from monitoring_event_datos p
                    cross join datos_input di
                    where me_limit_value::text ilike  '%'||di.palabra||'%'
                ),
                monitoring_event_paginado as (
                    select
                    *
                    from monitoring_event_busqueda
                    order by ".$columnName." ".$columnSortOrder."
                    offset (select start from datos_input)
                    limit (select rowperpage from datos_input)
                )
                select * from monitoring_event_paginado
            "),
            ["searchvalue"=>$searchValue, "skip"=> $start, "rowperpage"=>$rowperpage ]
        );
    }
    static public function cambiar_estado($me_id, $estado){
        return self::actualizar($me_id,[
            "me_status" => $estado
        ]);
    }
    static public function dar_baja ($me_id){
        return self::cambiar_estado($me_id, 0);
    }

    static public function dar_alta ($me_id){
        return self::cambiar_estado($me_id, 1);
    }

    static public function actualizar($me_id, $data){
        if(empty($me_id) || empty($data)){
            return respuesta::error("Datos no validos para realizar el cambio de informacion.");
        }
        $res = self::where("me_id", $me_id)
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

    static public function get($me_id)
    {
        if (empty($me_id)) {
            return respuesta::error("Parametros incompletos");
        }
        $bs = self::where("me_id", $me_id)
            ->first();
        if (isset($bs)) {
            return respuesta::ok($bs);
        } else {
            return respuesta::error("Hubo un problema en la consulta.");
        }
    }
}
