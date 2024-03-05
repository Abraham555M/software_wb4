<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Http\Controllers\respuesta;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\Request;


class Sender extends Model
{
    protected $table = 'sender';
    protected $primaryKey = 'sender_id';
    protected $fillable = [
        'st_id',
        'sender_serial',
        'sender_energy_level',
        'sender_sim_number',
        'sender_config',
        'sender_status',
        'sender_last_heart_beat',
        'sender_max_time_offline',
    ];

    static public function get_bySerial($serial){
        if(empty($serial)){
            return respuesta::error("Parametro no valido");
        }

        $res = self::where("sender_serial", $serial)
                ->first();
        if(isset($res)){
            return respuesta::ok($res);
        } else {
            return respuesta::error("No se ha encontrado el registro");
        }
    }

    static public function update_heart_beat($sender_id){
        if(empty($sender_id)){
         return respuesta::error("Parametros no validos.");
        }

        $res = self::where("sender_id", $sender_id)
                    ->update(["sender_last_heart_beat" => Carbon::now()]);

        if(isset($res)){
            return respuesta::ok();
        } else {
            return respuesta::error("No se ha podido realizar la accion.");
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
                sender_datos as (
                    select
					s.sender_id
					,st.st_name
					,s.sender_serial
					,s.sender_max_time_offline
					,s.sender_sim_number
					,s.sender_config
					,s.sender_last_heart_beat
					,s.sender_status
					,count(s.sender_id) over() as totalrecords
					from sender s
					JOIN sender_type st  ON s.st_id = st.st_id
				),
                sender_busqueda as (
                    select p.* , count(sender_id) over() as totalrecordswithfilter
                    from sender_datos p
                    cross join datos_input di
                    where st_name::text ilike  '%'||di.palabra||'%'
					or sender_serial::text ilike  '%'||di.palabra||'%'
					or sender_max_time_offline::text ilike  '%'||di.palabra||'%'
                ),
                sender_paginado as (
                    select
                    *
                    from sender_busqueda
                    order by ".$columnName." ".$columnSortOrder."
                    offset (select start from datos_input)
                    limit (select rowperpage from datos_input)
                )
                select * from sender_paginado
            "),
            ["searchvalue"=>$searchValue, "skip"=> $start, "rowperpage"=>$rowperpage ]
        );
    }
    static public function cambiar_estado($sender_id, $estado){
        return self::actualizar($sender_id,[
            "sender_status" => $estado
        ]);
    }

    static public function dar_baja ($sender_id){
        return self::cambiar_estado($sender_id, 0);
    }

    static public function dar_alta ($sender_id){
        return self::cambiar_estado($sender_id, 1);
    }

    static public function actualizar($sender_id, $data){
        if(empty($sender_id) || empty($data)){
            return respuesta::error("Datos no validos para realizar el cambio de informacion.");
        }
        $res = self::where("sender_id", $sender_id)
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

    static public function get($sender_id)
    {
        if (empty($sender_id)) {
            return respuesta::error("Parametros incompletos");
        }
        $bs = self::where("sender_id", $sender_id)
            ->first();
        if (isset($bs)) {
            return respuesta::ok($bs);
        } else {
            return respuesta::error("Hubo un problema en la consulta.");
        }
    }

    static public function lista_sender(){
        return DB::select(
            DB::raw("
                SELECT
                sender_id,
                sender_serial
                FROM sender;
            "),
            [ ]
        );
    }

}
