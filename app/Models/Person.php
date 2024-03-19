<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Http\Controllers\respuesta;
use Illuminate\Support\Facades\DB;
use App\Models\Request;


class Person extends Model
{
    protected $table = 'person';
    protected $primaryKey = 'person_id';

    protected $fillable = [
        'user_id',
        'psis_document_type',
        'document_number',
        'person_name',
        'person_profile_name',
        'person_lastname',
        'person_phone',
        'person_email',
        'person_birth_date',
        'person_address',
        'file_id',
        'creator_user_person',
        'person_status',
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
				person_datos as (
                    select
					p.person_id
                    ,u.user_id
					,u.name
					,CONCAT(p.person_name,' ',p.person_lastname) as nombre_completo
					,pe.psis_value
					,p.document_number
					,p.person_phone
					,p.person_email
					,p.person_address
                    ,p.person_status
					,count(p.person_id) over() as totalrecords
					from person p
                    JOIN user_table u ON u.user_id = p.user_id
					JOIN parameter_system pe ON pe.psis_code = p.psis_document_type
                ),
                person_busqueda as (
                    select p.* , count(person_id) over() as totalrecordswithfilter
                    from person_datos p
                    cross join datos_input di
                    where person_email::text ilike  '%'||di.palabra||'%'
					or document_number::text ilike  '%'||di.palabra||'%'
                ),
                person_paginado as (
                    select
                    *
                    from person_busqueda
                    order by ".$columnName." ".$columnSortOrder."
                    offset (select start from datos_input)
                    limit (select rowperpage from datos_input)
                )
                select * from person_paginado
            "),
            ["searchvalue"=>$searchValue, "skip"=> $start, "rowperpage"=>$rowperpage ]
        );
    }
    static public function cambiar_estado($person_id, $estado){
        return self::actualizar($person_id,[
            "person_status" => $estado
        ]);
    }

    static public function dar_baja ($person_id){
        return self::cambiar_estado($person_id, 0);
    }

    static public function dar_alta ($person_id){
        return self::cambiar_estado($person_id, 1);
    }

    static public function actualizar($person_id, $data){
        if(empty($person_id) || empty($data)){
            return respuesta::error("Datos no validos para realizar el cambio de informacion.");
        }

        $res = self::where("person_id", $person_id)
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

    static public function get($person_id){
        if(empty($person_id)){
            return respuesta::error("Datos no validos para la busqueda.");
        }
        $res = self::where("person_id", $person_id)
                ->first();

        if(isset($res)){
            return respuesta::ok($res);
        } else {
            return respuesta::error("No se ha encontrado data relacionada.");
        }
    }

    static public function obtener_status($user_id){
        $resultado = DB::select(
            DB::raw("
                SELECT
                p.person_status
                FROM person p
                JOIN user_table u ON p.user_id = u.user_id
                WHERE u.user_id = :user_id
            "),
            ["user_id" => $user_id]
        );
        // Devolver el resultado directamente o null si no hay resultados
        return $resultado ? $resultado : null;
    }

    static public function obtener_id($user_id){
        $resultado = DB::select(
            DB::raw("
                SELECT
                p.person_id
                FROM person p
                JOIN user_table u ON p.user_id = u.user_id
                WHERE u.user_id = :user_id
            "),
            ["user_id" => $user_id]
        );
        // Devolver el resultado directamente o null si no hay resultados
        return $resultado ? $resultado : null;
    }
}
