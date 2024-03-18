<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Http\Controllers\respuesta;
use Illuminate\Support\Facades\DB;

class UserBlock extends Model
{
    protected $primaryKey = "ub_id";
    protected $table = "user_block";
    protected $fillable = [
        'user_id',
        'block_id',
        'psis_ub_role',
        'ub_notification_status',
        'ub_codename',
        'ub_status',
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
				user_block_datos as (
                    SELECT
                    ub.ub_id,
                    ut.name,
                    b.block_name,
                    p.psis_value,
                    CASE
                        WHEN ub.ub_notification_status = 1 THEN 'Activo'
                        WHEN ub.ub_notification_status = 0 THEN 'Inactivo'
                    END AS ub_notification_status,
                    ub.ub_codename,
                    ub.ub_status,
                    COUNT(ub.ub_id) OVER () AS totalrecords
                    FROM user_block ub
                    JOIN user_table ut ON ub.user_id = ut.user_id
                    JOIN block b ON ub.block_id = b.block_id
                    JOIN parameter_system p ON p.psis_code = ub.psis_ub_role
                ),
                user_block_busqueda as (
                    select p.* , count(ub_id) over() as totalrecordswithfilter
                    from user_block_datos p
                    cross join datos_input di
                    where ub_codename::text ilike '%'||di.palabra||'%'
                    or name::text ilike '%'||di.palabra||'%'
                    or ub_notification_status::text ilike '%'||di.palabra||'%'
                    or block_name::text ilike '%'||di.palabra||'%'
                ),
                user_block_paginado as (
                    select
                    *
                    from user_block_busqueda
                    order by ".$columnName." ".$columnSortOrder."
                    offset (select start from datos_input)
                    limit (select rowperpage from datos_input)
                )
                select * from user_block_paginado
            "),
            ["searchvalue"=>$searchValue, "skip"=> $start, "rowperpage"=>$rowperpage ]
        );
    }
    static public function cambiar_estado($ub_id, $estado){
        return self::actualizar($ub_id,[
            "ub_status" => $estado
        ]);
    }

    static public function dar_baja ($ub_id){
        return self::cambiar_estado($ub_id, 0);
    }

    static public function dar_alta ($ub_id){
        return self::cambiar_estado($ub_id, 1);
    }

    static public function actualizar($ub_id, $data){
        if(empty($ub_id) || empty($data)){
            return respuesta::error("Datos no validos para realizar el cambio de informacion.");
        }

        $res = self::where("ub_id", $ub_id)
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

    static public function get($ub_id){
        if(empty($ub_id)){
            return respuesta::error("Datos no validos para la busqueda.");
        }

        $res = self::where("ub_id", $ub_id)
                ->first();

        if(isset($res)){
            return respuesta::ok($res);
        } else {
            return respuesta::error("No se ha encontrado data relacionada.");
        }
    }

    static public function lista_noti_status($noti_status){
        if($noti_status == 'INACTIVO'){
            return 0;
        }
        return 1;
    }
    static public function lista(){
        return $arreglo = ['ACIVO', 'INACTIVO'];
    }
}

