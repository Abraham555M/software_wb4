<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Http\Controllers\respuesta;
use Illuminate\Support\Facades\DB;

class SenderRequest extends Model
{
    use HasFactory;

    protected $primaryKey = "sr_id";
    protected $table = "sender_request";
    protected $fillable = [
        'sender_serial',
        'sender_id',
        'sr_content_request',
        'sr_user_agent',
        'sr_auth',
        'sr_datetime_sender',
        'sr_header',
        'psis_sr_status',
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
                sender_request_datos as (
                    select
					sr.sr_id
					,s.sender_serial
					,sr.sr_user_agent
					,sr.sr_datetime_sender
					,sr.sr_header
					,p.psis_value
					,count(sr.sr_id) over() as totalrecords
					from sender_request sr
					JOIN sender s ON s.sender_id = sr.sender_id
					JOIN parameter_system p ON p.psis_code = sr.psis_sr_status
				),
                sender_request_busqueda as (
                    select p.* , count(sr_id) over() as totalrecordswithfilter
                    from sender_request_datos p
                    cross join datos_input di
                    where sr_user_agent::text ilike  '%'||di.palabra||'%'
					or sr_datetime_sender::text ilike  '%'||di.palabra||'%'
					or sr_header::text ilike  '%'||di.palabra||'%'
                ),
                sender_request_paginado as (
                    select
                    *
                    from sender_request_busqueda
                    order by ".$columnName." ".$columnSortOrder."
                    offset (select start from datos_input)
                    limit (select rowperpage from datos_input)
                )
                select * from sender_request_paginado
            "),
            ["searchvalue"=>$searchValue, "skip"=> $start, "rowperpage"=>$rowperpage ]
        );
    }
    static public function listado_datatable_p ($columnName, $columnSortOrder, $searchValue, $start, $rowperpage){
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
				sender_request_datos as (
                    select
					sr.sr_id
					,s.sender_serial
					,sr.sr_user_agent
					,sr.sr_datetime_sender
					,sr.sr_header
					,p.psis_value
					,count(sr.sr_id) over() as totalrecords
					from sender_request sr
					JOIN sender s ON s.sender_id = sr.sender_id
					JOIN parameter_system p ON p.psis_code = sr.psis_sr_status
				),
                sender_request_busqueda as (
                    select p.* , count(sr_id) over() as totalrecordswithfilter
                    from sender_request_datos p
                    cross join datos_input di
                    where sr_user_agent::text ilike  '%'||di.palabra||'%'
					or sr_datetime_sender::text ilike  '%'||di.palabra||'%'
					or sr_header::text ilike  '%'||di.palabra||'%'
                ),
                sender_request_paginado as (
                    select
                    *
                    from sender_request_busqueda
                    order by ".$columnName." ".$columnSortOrder."
                    offset (select start from datos_input)
                    limit (select rowperpage from datos_input)
                )
                select * from sender_request_paginado
            "),
            ["searchvalue"=>$searchValue, "skip"=> $start, "rowperpage"=>$rowperpage ]
        );
    }
    /*
    static public function cambiar_estado($sr_id, $estado){
        return self::actualizar($sr_id,[
            "psis_sr_status" => $estado
        ]);
    }*/

    static public function dar_baja ($sr_id){
        return self::cambiar_estado($sr_id, 0);
    }

    static public function dar_alta ($sr_id){
        return self::cambiar_estado($sr_id, 1);
    }

    static public function actualizar($sr_id, $data){
        if(empty($sr_id) || empty($data)){
            return respuesta::error("Datos no validos para realizar el cambio de informacion.");
        }

        $res = self::where("sr_id", $sr_id)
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

    static public function get($sr_id)
    {
        if (empty($sr_id)) {
            return respuesta::error("Parametros incompletos");
        }
        $bs = self::where("sr_id", $sr_id)
            ->first();
        if (isset($bs)) {
            return respuesta::ok($bs);
        } else {
            return respuesta::error("Hubo un problema en la consulta.");
        }
    }
}
