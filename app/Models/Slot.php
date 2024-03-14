<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Http\Controllers\respuesta;
use Illuminate\Support\Facades\DB;


class Slot extends Model
{
    protected $primaryKey = "slot_id";
    protected $table = "slot";

    protected $fillable = [
        'parameter_id',
        'block_id',
        'sensor_id',
        'up_danger_limit',
        'up_risk_limit',
        'down_risk_limit',
        'down_danger_limit',
        'slot_last_value',
        'slot_average_limit_state',
        'slot_average_value',
        'slot_config',
        'slot_status',
        'slot_visible',
        'slot_supervise',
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
                slot_datos as (
                    select
					s.slot_id
					,b.block_name
					,so.sensor_codename
					,p.parameter_name
					,s.up_danger_limit
					,s.up_risk_limit
				   	,s.down_risk_limit
				   	,s.down_danger_limit
				   	,ps.psis_value
                    ,s.slot_status
					,count(s.slot_id) over() as totalrecords
					from slot s
					JOIN sensor so ON s.sensor_id = so.sensor_id
					JOIN parameter p ON p.parameter_id = s.parameter_id
					JOIN block b ON b.block_id = s.block_id
				   	JOIN parameter_system ps ON ps.psis_code = s.psis_monitoring_status
                ),
                slot_busqueda as (
                    select p.* , count(slot_id) over() as totalrecordswithfilter
                    from slot_datos p
                    cross join datos_input di
                    where up_danger_limit::text ilike  '%'||di.palabra||'%'
					or up_risk_limit::text ilike  '%'||di.palabra||'%'
                ),
                slot_paginado as (
                    select
                    *
                    from slot_busqueda
                    order by ".$columnName." ".$columnSortOrder."
                    offset (select start from datos_input)
                    limit (select rowperpage from datos_input)
                )
                select * from slot_paginado
            "),
            ["searchvalue"=>$searchValue, "skip"=> $start, "rowperpage"=>$rowperpage ]
        );
    }
    static public function cambiar_estado($slot_id, $estado){
        return self::actualizar($slot_id,[
            "slot_status" => $estado
        ]);
    }

    static public function dar_baja ($slot_id){
        return self::cambiar_estado($slot_id, 0);
    }

    static public function dar_alta ($slot_id){
        return self::cambiar_estado($slot_id, 1);
    }

    static public function actualizar($slot_id, $data){
        if(empty($slot_id) || empty($data)){
            return respuesta::error("Datos no validos para realizar el cambio de informacion.");
        }

        $res = self::where("slot_id", $slot_id)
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

    static public function get($slot_id)
    {
        if (empty($slot_id)) {
            return respuesta::error("Parametros incompletos");
        }
        $bs = self::where("slot_id", $slot_id)
            ->first();
        if (isset($bs)) {
            return respuesta::ok($bs);
        } else {
            return respuesta::error("Hubo un problema en la consulta.");
        }
    }

    static public function lista_slot_sensor(){
        return DB::select(
            DB::raw("
                SELECT
                st.slot_id
                ,s.sensor_id
                ,CONCAT(sm.sm_name, ' - ', s.sensor_serial) AS concatenado
                FROM slot st
                JOIN sensor s ON s.sensor_id = st.sensor_id
                JOIN sensor_model sm ON sm.sm_id = s.sm_id
            "),
            [ ]
        );
    }
    static public function lista_slot_componentes(){
        return DB::select(
            DB::raw("
                SELECT
                s.slot_id
            ,CONCAT(s.slot_id, ' - ',b.block_codename, ' - ',se.sensor_serial, ' - ',p.parameter_name) AS concatenacion
                FROM slot st
                JOIN slot s ON s.slot_id = s.slot_id
                JOIN parameter p ON p.parameter_id = s.parameter_id
                JOIN block b ON b.block_id = s.block_id
                JOIN sensor se ON se.sensor_id = s.sensor_id
            "),
            [ ]
        );
    }
    static public function obtener_sensor_id_por_slot($slot_id) {
        $sensor_id = DB::table('slot')
            ->join('sensor', 'sensor.sensor_id', '=', 'slot.sensor_id')
            ->where('slot.slot_id', $slot_id)
            ->value('sensor.sensor_id');

        return $sensor_id ?? null;
    }
    static public function get_detalle($slot_id){
        if(empty($slot_id)){
            return respuesta::error("Parametros no validos.");
        }

        $res = DB::select(
            DB::raw('
                select
                    sl.slot_id as id
                    ,sl.block_id as id_block
                    ,sl.sensor_id as id_sensor
                    ,sl.up_danger_limit as "LMP"
                    ,sl.up_risk_limit as "LMR"
                    ,sl.down_risk_limit as "LIR"
                    ,sl.down_danger_limit as "LIP"
                    ,sl.slot_config as config
                    ,s.sensor_codename as codename
                    ,p.parameter_name
                    ,mu.mu_code as unit
                    ,sm.sm_max_limit as max_limit
                    ,sm.sm_min_limit as min_limit
                    ,sl.updated_at
                from slot sl
                left join sensor s
                on sl.sensor_id = s.sensor_id
                left join sensor_model sm
                on sm.sm_id = s.sm_id
                left join measurement_unit mu
                on mu.mu_id = sm.mu_id
                left join parameter p
				on p.parameter_id = sl.parameter_id
                where slot_id = :slot_id
                and slot_status = 1
                limit 1
            '),
            ["slot_id" => $slot_id ]
        );

        if(isset($res)){
            return respuesta::ok($res[0]);
        } else {
            return respuesta::error("No se puede obtener la informacion");
        }
    }

    static public function listarEstacion($block_id){
        if(empty($block_id)){
            return respuesta::error("Parametros no validos.");
        }

        $res = DB::select(
            DB::raw('
                select
                    sl.slot_id as id
                    ,sl.block_id as id_block
                    ,sl.sensor_id as id_sensor
                    ,sl.up_danger_limit as "LMP"
                    ,sl.up_risk_limit as "LMR"
                    ,sl.down_risk_limit as "LIR"
                    ,sl.down_danger_limit as "LIP"
                    ,sl.slot_config as config
                    ,sl.slot_average_value as average_value
                    ,sl.slot_supervise as supervise
                    ,s.sensor_codename as codename
                    ,p.parameter_name
                    ,mu.mu_code as unit
                    ,sm.sm_max_limit as max_limit
                    ,sm.sm_min_limit as min_limit
                    ,sl.updated_at
                from slot sl
                left join sensor s
                on sl.sensor_id = s.sensor_id
                left join sensor_model sm
                on sm.sm_id = s.sm_id
                left join measurement_unit mu
                on mu.mu_id = sm.mu_id
                left join parameter p
				on p.parameter_id = sl.parameter_id
                where block_id = :block_id
                and sl.slot_status = 1
                and sl.slot_visible = 1
            '),
            ["block_id" => $block_id ]
        );

        if(isset($res)){
            return respuesta::ok($res);
        } else {
            return respuesta::error("No se puede obtener la informacion");
        }
    }

    static public function update_last_value_sensor($slot_id, $value, $date = null)
    {
        if (empty($slot_id) || !isset($value)) {
            return respuesta::error("Parametros invalidos.");
        }

        if(empty($date)){
            $date = date("Y-m-d H:i:s");
        }

        $bs = self::where("slot_id", $slot_id)
            ->update(["slot_last_value" => $value, "updated_at" => $date]);
        if (isset($bs)) {
            return respuesta::ok($bs);
        } else {
            return respuesta::error("Hubo problemas en la consulta.");
        }
    }

    static public function update_average($id_block_sensor, $value)
    {
        if (empty($id_block_sensor) || !isset($value)) {
            return respuesta::error("Parametros invalidos.");
        }
        $bs = self::where("id", $id_block_sensor)
            ->update(["average_value" => $value, 'updated_at' => DB::raw('updated_at')]);
        if (isset($bs)) {
            return respuesta::ok($bs);
        } else {
            return respuesta::error("Hubo problemas en la consulta.");
        }
    }

    static public function get_sensor_information($id_sensor)
    {
        $result = DB::select(
            "
            select
                bs.*,
                sm.max_limit,
                sm.min_limit
            from block_sensors bs
                left join sensors s
                on s.id_sensor = bs.id_sensor
                left join sensor_models sm
                on sm.id_sensor_model = s.id_sensor_model
                where s.id_sensor = :id_sensor;
            ",
            ["id_sensor" => $id_sensor]
        );

        if (isset($result)) {
            return respuesta::ok($result[0]);
        } else {
            return respuesta::error("No se encontro el sensor.");
        }
    }
    static public function list_superviced()
    {
        $result = DB::select(
            "
            with
            sensor_supervice as (
                select
                bs.id,
                bs.id_sensor,
                bs.average_value,
                bs.updated_at
                from block_sensors bs
                where bs.supervise = 1
                and bs.active = 1
            )
            select * from sensor_supervice
            ",
            []
        );

        if (isset($result)) {
            return respuesta::ok($result);
        } else {
            return respuesta::error("No se encontro el sensor.");
        }
    }





}
