<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Http\Controllers\respuesta;
use Illuminate\Support\Facades\DB;

class SensorSender extends Model
{
    protected $primaryKey = "ss_id";
    protected $table = "sensor_sender";

    protected $fillable = [
        'sensor_id',
        'sender_id',
        'slot_id',
        'ss_channel',
        'ss_config',
        'ss_status',
    ];

    static public function get_byChannel ($channel, $sender_id){
        if(empty($sender_id) || empty($channel)){
            return respuesta::error("Parametros no validos");
        }

        $res = DB::select(
            DB::raw('
            select
                ss.*
                ,s.slot_last_value
                ,s.slot_average_value
                ,s.updated_at as slot_updated_at
            from sensor_sender ss
            left join slot s on
            s.slot_id = ss.slot_id
            where ss.sender_id = :sender_id
            and ss.ss_channel = :channel
            '),
            ["channel" => $channel, "sender_id" => $sender_id ]
        );

        if(isset($res)){
            if(count($res) > 0){
                return respuesta::ok($res[0]);
            } else {
                return respuesta::error("No se encuentra registros relacionados");
            }
        } else {
            return respuesta::error("Registro no encontrado");
        }
    }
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
                sensor_sender_datos as (
                    select
					ss.ss_id
					,CONCAT(s.sensor_codename, ' - ',s.sensor_serial) as sensor_value
					,se.sender_serial
					,ss.ss_channel
                    ,ss.ss_config
					,ss.ss_status
					,count(ss.ss_id) over() as totalrecords
					from sensor_sender ss
					JOIN sensor s  ON s.sensor_id = ss.sensor_id
					JOIN sender se ON se.sender_id = ss.sender_id

				),
                sensor_sender_busqueda as (
                    select p.* , count(ss_id) over() as totalrecordswithfilter
                    from sensor_sender_datos p
                    cross join datos_input di
                    where ss_channel::text ilike  '%'||di.palabra||'%'
                ),
                sensor_sender_paginado as (
                    select
                    *
                    from sensor_sender_busqueda
                    order by ".$columnName." ".$columnSortOrder."
                    offset (select start from datos_input)
                    limit (select rowperpage from datos_input)
                )
                select * from sensor_sender_paginado
            "),
            ["searchvalue"=>$searchValue, "skip"=> $start, "rowperpage"=>$rowperpage ]
        );
    }
    static public function cambiar_estado($ss_id, $estado){
        return self::actualizar($ss_id,[
            "ss_status" => $estado
        ]);
    }

    static public function dar_baja ($ss_id){
        return self::cambiar_estado($ss_id, 0);
    }

    static public function dar_alta ($ss_id){
        return self::cambiar_estado($ss_id, 1);
    }

    static public function actualizar($ss_id, $data){
        if(empty($ss_id) || empty($data)){
            return respuesta::error("Datos no validos para realizar el cambio de informacion.");
        }

        $res = self::where("ss_id", $ss_id)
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

    static public function get($ss_id){
        if(empty($ss_id)){
            return respuesta::error("Datos no validos para la busqueda.");
        }
        $res = self::where("ss_id", $ss_id)
                ->first();

        if(isset($res)){
            return respuesta::ok($res);
        } else {
            return respuesta::error("No se ha encontrado data relacionada.");
        }
    }

}
