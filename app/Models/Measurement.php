<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Http\Controllers\respuesta;
use Illuminate\Support\Facades\DB;

use Models\Slot;

use DateTime;
use DateTimeZone;

class Measurement extends Model
{
    protected $primaryKey = "measurement_id";
    protected $table = "measurement";

    protected $fillable = [
        'sensor_id',
        'slot_id',
        'measurement_date',
        'measurement_value'
    ];

    static public function ultimas_mediciones($slot_id, $last_date, $days=9){
        if(empty($slot_id) || empty($last_date)){
            return respuesta::error("Parametros insuficientes");
        }

    	$last_measure = (new DateTime($last_date, new DateTimeZone('America/Lima')))->modify('-'.intval($days).' Days');
        $m = self::where("slot_id", $slot_id)
            ->where("measurement_date", '>=', $last_measure->format("Y-m-d").' 00:00:00')
            ->select(
                "measurement_id",
                "measurement_date",
                "measurement_value"
            )
            ->orderBy('measurement_date', 'asc')
            ->get();

        if(isset($m)){
            return respuesta::ok($m);
        } else {
            return respuesta::error("Hubo un error mientras se buscaba la información.");
        }
    }

    static public function historico_mediciones($slot_id, $fecha_inicio, $fecha_final){
        if(empty($fecha_inicio) || empty($fecha_final)){
            return respuesta::error("Parametros incorrectos.", 401);
        }

        $inicio = new DateTime($fecha_inicio." 00:00:00", new DateTimeZone('America/Lima'));
        $final = new DateTime($fecha_final." 23:59:59", new DateTimeZone('America/Lima'));

        if($inicio > $final){
            return respuesta::error("Rango de fechas invalido.", 401);
        }

        $mediciones = self::where("slot_id", $slot_id)
                ->where("measurement_date", '>=', $inicio->format("Y-m-d").' 00:00:00')
                ->where("measurement_date", '<=', $final->format("Y-m-d").' 23:59:59')
                ->orderBy('measurement_date', 'asc')
                ->get();

        if(isset($mediciones)){
            return respuesta::ok($mediciones);
        } else {
            return respuesta::error("Hubo un error mientras se buscaba la información.");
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
                measurement_datos as (
                    select
                    m.measurement_id
					,s.sensor_id
					,st.slot_id
					,m.measurement_date
					,m.measurement_value
					,count(m.measurement_id) over() as totalrecords
                    from measurement m
					JOIN sensor s ON m.sensor_id = s.sensor_id
					JOIN slot st ON st.slot_id = m.slot_id
                ),
                measurement_busqueda as (
                    select b.* , count(measurement_id) over() as totalrecordswithfilter
                    from measurement_datos b
                    cross join datos_input di
                    where measurement_date ::text ilike '%'||di.palabra||'%'
                    or measurement_value::text ilike '%'||di.palabra||'%'
                ),
                measurement_paginado as (
                    select
                    *
                    from measurement_busqueda
                    order by ".$columnName." ".$columnSortOrder."
                    offset (select start from datos_input)
                    limit (select rowperpage from datos_input)
                )
                select * from measurement_paginado
            "),
            ["searchvalue"=>$searchValue, "skip"=> $start, "rowperpage"=>$rowperpage ]
        );
    }
    static public function cambiar_estado($measurement_id, $estado){
        return self::actualizar($measurement_id,[
            "measurement_status" => $estado
        ]);
    }

    static public function dar_baja ($measurement_id){
        return self::cambiar_estado($measurement_id, 0);
    }

    static public function dar_alta ($measurement_id){
        return self::cambiar_estado($measurement_id, 1);
    }

    static public function crear($data){
        $res = self::create($data);
        if(isset($res)){
            return respuesta::ok($res);
        } else {
            return respuesta::error("No se ha podido registrar");
        }
    }

    static public function get($measurement_id)
    {
        if (empty($measurement_id)) {
            return respuesta::error("Parametros incompletos");
        }

        $bs = self::where("measurement_id", $measurement_id)
            ->first();
        if (isset($bs)) {
            return respuesta::ok($bs);
        } else {
            return respuesta::error("Hubo un problema en la consulta.");
        }
    }

    static public function actualizar($measurement_id, $data){
        if(empty($measurement_id) || empty($data)){
            return respuesta::error("Datos no validos para realizar el cambio de informacion.");
        }

        $res = self::where("measurement_id", $measurement_id)
                ->update($data);

        if(isset($res)){
            return respuesta::ok();
        } else {
            return respuesta::error("No se ha logrado hacer el cambio de informacion.");
        }
    }
    static public function lista_measurement(){
        return DB::select(
            DB::raw("
                SELECT
                measurement_id,
                measurement_value
                FROM measurement;
            "),
            [ ]
        );
    }
}
