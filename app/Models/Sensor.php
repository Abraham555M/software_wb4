<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Http\Controllers\respuesta;
use Illuminate\Support\Facades\DB;
use App\Models\Request;

class Sensor extends Model
{

    protected $primaryKey = "sensor_id";
    protected $table = "sensor";
    protected $fillable = [
        'sm_id',
        'sensor_codename',
        'sensor_serial',
        'sensor_status',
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
                sensor_datos as (
                    select
                    s.sensor_id
                    ,sm.sm_name
                    ,s.sensor_codename
                    ,s.sensor_serial
                    ,s.sensor_status
                    ,count(s.sensor_id) over() as totalrecords
                    from sensor s
                    JOIN sensor_model sm ON s.sm_id = sm.sm_id
                ),
                sensor_busqueda as (
                    select p.* , count(sensor_id) over() as totalrecordswithfilter
                    from sensor_datos p
                    cross join datos_input di
                    where sensor_codename::text ilike  '%'||di.palabra||'%'
                    or sensor_serial::text ilike  '%'||di.palabra||'%'
                ),
                sensor_paginado as (
                    select
                    *
                    from sensor_busqueda
                    order by ".$columnName." ".$columnSortOrder."
                    offset (select start from datos_input)
                    limit (select rowperpage from datos_input)
                )
                select * from sensor_paginado
            "),
            ["searchvalue"=>$searchValue, "skip"=> $start, "rowperpage"=>$rowperpage ]
        );
    }
    static public function cambiar_estado($sensor_id, $estado){
        return self::actualizar($sensor_id,[
            "sensor_status" => $estado
        ]);
    }

    static public function dar_baja ($sensor_id){
        return self::cambiar_estado($sensor_id, 0);
    }

    static public function dar_alta ($sensor_id){
        return self::cambiar_estado($sensor_id, 1);
    }

    static public function actualizar($sensor_id, $data){
        if(empty($sensor_id) || empty($data)){
            return respuesta::error("Datos no validos para realizar el cambio de informacion.");
        }

        $res = self::where("sensor_id", $sensor_id)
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

    static public function get($sensor_id)
    {
        if (empty($sensor_id)) {
            return respuesta::error("Parametros incompletos");
        }

        $bs = self::where("sensor_id", $sensor_id)
            ->first();
        if (isset($bs)) {
            return respuesta::ok($bs);
        } else {
            return respuesta::error("Hubo un problema en la consulta.");
        }
    }

    static public function lista_sensor(){
        return DB::select(
            DB::raw("
            SELECT
            MAX(sensor_id) AS sensor_id,
            sensor_codename
            FROM sensor
            GROUP BY sensor_codename;
            "),
            [ ]
        );
    }
    static public function lista_sensor_name(){
        return DB::select(
            DB::raw("
            SELECT
            MAX(s.sensor_id) AS sensor_id
            ,sm.sm_name
            FROM sensor s
			JOIN sensor_model sm ON sm.sm_id = s.sm_id
            GROUP BY sm_name;
            "),
            [ ]
        );
    }
    static public function lista_sensor_serial(){
        return DB::select(
            DB::raw("
            SELECT
            sensor_id,
            CONCAT(sensor_codename,' - ',sensor_serial) as sensor_value
            FROM sensor
            "),
            [ ]
        );
    }

}
