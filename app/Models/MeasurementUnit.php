<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Http\Controllers\respuesta;
use Illuminate\Support\Facades\DB;

class MeasurementUnit extends Model
{
    protected $primaryKey = "mu_id";
    protected $table = "measurement_unit";
    protected $fillable = [
        'mu_code',
        'mu_group',
        'mu_status',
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
                measurement_unit_datos as (
                    select
					mu.mu_id
					,mu.mu_code
					,mu.mu_group
					,mu.mu_status
					,count(mu.mu_id) over() as totalrecords
					from measurement_unit mu
                ),
                measurement_unit_busqueda as (
                    select p.* , count(mu_id) over() as totalrecordswithfilter
                    from measurement_unit_datos p
                    cross join datos_input di
                    where mu_code::text ilike  '%'||di.palabra||'%'
					or mu_group::text ilike  '%'||di.palabra||'%'
                ),
                measurement_unit_paginado as (
                    select
                    *
                    from measurement_unit_busqueda
                    order by ".$columnName." ".$columnSortOrder."
                    offset (select start from datos_input)
                    limit (select rowperpage from datos_input)
                )
                select * from measurement_unit_paginado
            "),
            ["searchvalue"=>$searchValue, "skip"=> $start, "rowperpage"=>$rowperpage ]
        );
    }
    static public function cambiar_estado($mu_id, $estado){
        return self::actualizar($mu_id,[
            "mu_status" => $estado
        ]);
    }

    static public function dar_baja ($mu_id){
        return self::cambiar_estado($mu_id, 0);
    }

    static public function dar_alta ($mu_id){
        return self::cambiar_estado($mu_id, 1);
    }

    static public function actualizar($mu_id, $data){
        if(empty($mu_id) || empty($data)){
            return respuesta::error("Datos no validos para realizar el cambio de informacion.");
        }

        $res = self::where("mu_id", $mu_id)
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

    static public function get($mu_id)
    {
        if (empty($mu_id)) {
            return respuesta::error("Parametros incompletos");
        }
        $bs = self::where("mu_id", $mu_id)
            ->first();
        if (isset($bs)) {
            return respuesta::ok($bs);
        } else {
            return respuesta::error("Hubo un problema en la consulta.");
        }
    }

    static public function lista_measurement_unit(){
        return DB::select(
            DB::raw("
            SELECT
            mu_id
            ,mu_code
            FROM measurement_unit
            "),
            [ ]
        );
    }

}

