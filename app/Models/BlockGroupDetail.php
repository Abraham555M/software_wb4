<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\respuesta;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;

class BlockGroupDetail extends Model
{
    protected $table = 'block_group_detail';
    protected $primaryKey = 'bgd_id';

    protected $fillable = [
        'block_group_id',
        'block_id',
        'bgd_status'
    ];

    static public function listar_byUser($block_group_id, $user_id){
        if(empty($block_group_id)){
            return respuesta::error("Datos no validos para la busqueda.");
        }

        $res = self::leftjoin('block', 'block.block_id', '=', 'block_group_detail.block_id')
            ->where("block_group_id", $block_group_id)
            ->select(
                'block.block_id',
                'block.block_codename',
                'block.block_name',
                'block.block_serial'
            )
            ->get();

        if(isset($res)){
            return $res;
        } else {
            return [];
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
                block_group_detail_datos as (
                    select
					bgd.bgd_id
					,bg.block_group_name
					,b.block_name
					,bgd.bgd_status
					,count(bgd.bgd_id) over() as totalrecords
					from block_group_detail bgd
					JOIN block_group bg ON bg.block_group_id = bgd.block_group_id
					JOIN block b ON b.block_id = bgd.block_id
                ),
                block_group_detail_busqueda as (
                    select p.* , count(bgd_id) over() as totalrecordswithfilter
                    from block_group_detail_datos p
                    cross join datos_input di
                    where bgd_status::text ilike  '%'||di.palabra||'%'
                ),
                block_group_detail_paginado as (
                    select
                    *
                    from block_group_detail_busqueda
                    order by ".$columnName." ".$columnSortOrder."
                    offset (select start from datos_input)
                    limit (select rowperpage from datos_input)
                )
                select * from block_group_detail_paginado
            "),
            ["searchvalue"=>$searchValue, "skip"=> $start, "rowperpage"=>$rowperpage ]
        );
    }
    static public function cambiar_estado($bgd_id, $estado){
        return self::actualizar($bgd_id,[
            "bgd_status" => $estado
        ]);
    }

    static public function dar_baja ($bgd_id){
        return self::cambiar_estado($bgd_id, 0);
    }

    static public function dar_alta ($bgd_id){
        return self::cambiar_estado($bgd_id, 1);
    }

    static public function actualizar($bgd_id, $data){
        if(empty($bgd_id) || empty($data)){
            return respuesta::error("Datos no validos para realizar el cambio de informacion.");
        }

        $res = self::where("bgd_id", $bgd_id)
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

    static public function get($bgd_id){
        if(empty($bgd_id)){
            return respuesta::error("Datos no validos para la busqueda.");
        }

        $res = self::where("bgd_id", $bgd_id)
                ->first();

        if(isset($res)){
            return respuesta::ok($res);
        } else {
            return respuesta::error("No se ha encontrado data relacionada.");
        }
    }
    
}
