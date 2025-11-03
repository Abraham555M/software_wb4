<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\respuesta;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;

class BlockGroup extends Model
{
    protected $table = 'block_group';
    protected $primaryKey = 'block_group_id';

    protected $fillable = [
        'block_group_name',
        'user_id_owner',
        'block_group_contador',
        'block_group_status'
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
                block_group_datos as (
                    select
					bg.block_group_id
					,bg.block_group_name
					,ut.name
					,bg.block_group_contador
					,bg.block_group_status

					,count(bg.block_group_id) over() as totalrecords
					from block_group bg
					JOIN user_table ut ON ut.user_id = bg.user_id_owner
                ),
                block_group_busqueda as (
                    select p.* , count(block_group_id) over() as totalrecordswithfilter
                    from block_group_datos p
                    cross join datos_input di
                    where block_group_name::text ilike  '%'||di.palabra||'%'
					or block_group_contador::text ilike  '%'||di.palabra||'%'
                ),
                block_group_paginado as (
                    select
                    *
                    from block_group_busqueda
                    order by ".$columnName." ".$columnSortOrder."
                    offset (select start from datos_input)
                    limit (select rowperpage from datos_input)
                )
                select * from block_group_paginado
            "),
            ["searchvalue"=>$searchValue, "skip"=> $start, "rowperpage"=>$rowperpage ]
        );
    }
    static public function cambiar_estado($block_group_id, $estado){
        return self::actualizar($block_group_id,[
            "block_group_status" => $estado
        ]);
    }

    static public function dar_baja ($block_group_id){
        return self::cambiar_estado($block_group_id, 0);
    }

    static public function dar_alta ($block_group_id){
        return self::cambiar_estado($block_group_id, 1);
    }

    static public function actualizar($block_group_id, $data){
        if(empty($block_group_id) || empty($data)){
            return respuesta::error("Datos no validos para realizar el cambio de informacion.");
        }

        $res = self::where("block_group_id", $block_group_id)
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

    static public function get($block_group_id){
        if(empty($block_group_id)){
            return respuesta::error("Datos no validos para la busqueda.");
        }

        $res = self::where("block_group_id", $block_group_id)
                ->first();

        if(isset($res)){
            return respuesta::ok($res);
        } else {
            return respuesta::error("No se ha encontrado data relacionada.");
        }
    }

    static public function actualizar_detalle_grupo_byUser ($block_group_id, $block_list, $user_id){

        try {
            $actualizacion = DB::select(
                DB::raw("
                    with
                    datos_input as
                    (
                        select
                        :block_list::int[] as in_ary_block_id
                        ,:block_group_id::int as in_block_group_id
                    ),
                    datos as(
                        select
                        *
                        from block_group_detail bgd
                        full join (select in_block_group_id,unnest(in_ary_block_id) as in_block_id from datos_input) di
                            on bgd.block_id=di.in_block_id
                            and bgd.block_group_id=di.in_block_group_id
                        where bgd.block_group_id = (select distinct in_block_group_id from datos_input) or bgd.bgd_id is null
                    ),
                    insert_datos as(
                        insert into block_group_detail(block_group_id,block_id,bgd_status)
                        select in_block_group_id,in_block_id,1
                        from datos
                        where bgd_id is null
                        returning *
                    ),
                    delete_datos as(
                        delete from block_group_detail
                        using datos d
                        where d.bgd_id=block_group_detail.bgd_id
                        and d.in_block_id is null
                        returning *
                    ),
                    update_contador as(
                        update block_group
                        set block_group_contador=array_length(di.in_ary_block_id,1)
                        from datos_input di
                        where di.in_block_group_id=block_group.block_group_id
                        returning *
                    )
                    select * from datos;
                "),
                ["block_group_id"=>$block_group_id, "block_list"=> $block_list ]
            );

        } catch (QueryException $e) {
            Log::error($e->getMessage());

            return respuesta::error("No se ha podido actualizar los registros del grupo.");
        }
        return respuesta::ok();
    }

    static public function actualizar_byUser ($block_group_id, $data, $user_id){
        if(empty($block_group_id) || empty($data)){
            return respuesta::error("Datos no validos para realizar el cambio de informacion.");
        }

        $res = self::where("block_group_id", $block_group_id)
                ->where("user_id_owner", $user_id)
                ->update($data);

        if(isset($res)){
            return respuesta::ok();
        } else {
            return respuesta::error("No se ha logrado hacer el cambio de informacion.");
        }
    }

    static public function dar_baja_byUser ($block_group_id, $user_id){
        return self::cambiar_estado($block_group_id, 0);
    }

    static public function dar_alta_byUser ($block_group_id, $user_id){
        return self::cambiar_estado($block_group_id, 1);
    }

    static public function get_byUser($block_group_id, $user_id){
        if(empty($block_group_id)){
            return respuesta::error("Datos no validos para la busqueda.");
        }
        $id_owner = self::obtener_id_owner($user_id);
        if($user_id != $id_owner){
            return respuesta::error("No pueden ser iguales");
        }

        $res = self::where("block_group_id", $block_group_id)
                ->first();

        if(isset($res)){
            return respuesta::ok($res);
        } else {
            return respuesta::error("No se ha encontrado data relacionada.");
        }
    }
    static public function lista_block_group(){
        return DB::select(
            DB::raw("
                SELECT
                block_group_id,
                block_group_name
                FROM block_group;
            "),
            [ ]
        );
    }
    public function obtener_id_owner($user_id){
        return DB::select(
            DB::raw("
            SELECT
            SELECT
            block_group_id,
            user_id_owner
            FROM block_group
            where user_id_owner = :user_id
            "),
            ['user_id'=>$user_id]
        );
    }

}
