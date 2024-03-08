<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Http\Controllers\respuesta;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\Request;


class SenderBlock extends Model
{
    protected $primaryKey = "sb_id";
    protected $table = "sender_block";
    protected $casts = [
        'sb_date_start' => 'date:Y-m-d',
    ];
    protected $fillable = [
        'block_id',
        'sender_id',
        'sb_date_start',
        'sb_date_finish',
        'sb_status',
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
                sender_block_datos as (
                    select
					sb.sb_id
					,s.sender_serial
					,b.block_name
					,sb.sb_date_start
					,sb.sb_date_finish
					,sb.sb_status

					,count(sb.sb_id) over() as totalrecords
					from sender_block sb
					JOIN block b  ON b.block_id = sb.block_id
					JOIN sender s ON s.sender_id = sb.sender_id
				),
                sender_block_busqueda as (
                    select p.* , count(sb_id) over() as totalrecordswithfilter
                    from sender_block_datos p
                    cross join datos_input di
                    where sb_date_start::text ilike  '%'||di.palabra||'%'
					or sb_date_finish::text ilike  '%'||di.palabra||'%'
                ),
                sender_block_paginado as (
                    select
                    *
                    from sender_block_busqueda
                    order by ".$columnName." ".$columnSortOrder."
                    offset (select start from datos_input)
                    limit (select rowperpage from datos_input)
                )
                select * from sender_block_paginado
            "),
            ["searchvalue"=>$searchValue, "skip"=> $start, "rowperpage"=>$rowperpage ]
        );
    }
    static public function cambiar_estado($sb_id, $estado){
        return self::actualizar($sb_id,[
            "sb_status" => $estado
        ]);
    }

    static public function dar_baja ($sb_id){
        return self::cambiar_estado($sb_id, 0);
    }

    static public function dar_alta ($sb_id){
        return self::cambiar_estado($sb_id, 1);
    }

    static public function actualizar($sb_id, $data){
        if(empty($sb_id) || empty($data)){
            return respuesta::error("Datos no validos para realizar el cambio de informacion.");
        }

        $res = self::where("sb_id", $sb_id)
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

    static public function get($sb_id)
    {
        if (empty($sb_id)) {
            return respuesta::error("Parametros incompletos");
        }
        $bs = self::where("sb_id", $sb_id)
            ->first();
        if (isset($bs)) {
            return respuesta::ok($bs);
        } else {
            return respuesta::error("Hubo un problema en la consulta.");
        }
    }



}
