<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Http\Controllers\respuesta;
use Illuminate\Support\Facades\DB;
use App\Models\Request;


class Parameter extends Model
{
    use HasFactory;

    protected $primaryKey = "parameter_id";
    protected $table = "parameter";
    protected $fillable = [
        'parameter_codename',
        'parameter_name',
        'parameter_description',
        'parameter_status'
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
                parameter_datos as (
                    select
					p.parameter_id
					,p.parameter_codename
					,p.parameter_name
					,p.parameter_description
					,p.parameter_status

					,count(p.parameter_id) over() as totalrecords
					from parameter p
                ),
                parameter_busqueda as (
                    select p.* , count(parameter_id) over() as totalrecordswithfilter
                    from parameter_datos p
                    cross join datos_input di
                    where parameter_codename::text ilike  '%'||di.palabra||'%'
					or parameter_name::text ilike  '%'||di.palabra||'%'
					or parameter_description::text ilike  '%'||di.palabra||'%'
                ),
                parameter_paginado as (
                    select
                    *
                    from parameter_busqueda
                    order by ".$columnName." ".$columnSortOrder."
                    offset (select start from datos_input)
                    limit (select rowperpage from datos_input)
                )
                select * from parameter_paginado
            "),
            ["searchvalue"=>$searchValue, "skip"=> $start, "rowperpage"=>$rowperpage ]
        );
    }
    static public function cambiar_estado($parameter_id, $estado){
        return self::actualizar($parameter_id,[
            "parameter_status" => $estado
        ]);
    }

    static public function dar_baja ($parameter_id){
        return self::cambiar_estado($parameter_id, 0);
    }

    static public function dar_alta ($parameter_id){
        return self::cambiar_estado($parameter_id, 1);
    }

    static public function actualizar($parameter_id, $data){
        if(empty($parameter_id) || empty($data)){
            return respuesta::error("Datos no validos para realizar el cambio de informacion.");
        }

        $res = self::where("parameter_id", $parameter_id)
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

    static public function get($parameter_id)
    {
        if (empty($parameter_id)) {
            return respuesta::error("Parametros incompletos");
        }

        $bs = self::where("parameter_id", $parameter_id)
            ->first();
        if (isset($bs)) {
            return respuesta::ok($bs);
        } else {
            return respuesta::error("Hubo un problema en la consulta.");
        }
    }

    static public function lista_parameter(){
        return DB::select(
            DB::raw("
            SELECT
            parameter_id,
            parameter_name
            FROM parameter;
            "),
            [ ]
        );
    }
    static public function obtener_parameter_id_por_slot($slot_id) {
        return DB::table('slot')
            ->join('parameter', 'parameter.parameter_id', '=', 'slot.parameter_id')
            ->where('slot.slot_id', $slot_id)
            ->value('parameter.parameter_id');
    }




}
