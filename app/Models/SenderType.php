<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Http\Controllers\respuesta;
use Illuminate\Support\Facades\DB;

class SenderType extends Model
{
    protected $primaryKey = "st_id";
    protected $table = "sender_type";
    protected $fillable = [
        'st_name',
        'st_model',
        'st_brand',
        'st_codename',
        'st_status',
    ];
    protected static $status = 'st_status';

    // Static method to get the primary key name
    public static function getPrimaryKeyName()
    {
        return (new static)->getKeyName();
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
                st_datos as (
                    select
					st.st_id
					,st.st_name
					,st.st_model
					,st.st_brand
					,st.st_codename
                    ,st.st_status
					,count(st.st_id) over() as totalrecords
					from sender_type st
                ),
                st_busqueda as (
                    select st.* , count(st_id) over() as totalrecordswithfilter
                    from st_datos st
                    cross join datos_input di
                    where st_name ilike  '%'||di.palabra||'%'
                    or st_model ilike  '%'||di.palabra||'%'
					or st_brand ilike  '%'||di.palabra||'%'
					or st_codename ilike  '%'||di.palabra||'%'
                ),
                st_paginado as (
                    select
                    *
                    from st_busqueda
                    order by ".$columnName." ".$columnSortOrder."
                    offset (select start from datos_input)
                    limit (select rowperpage from datos_input)
                )
                select * from st_paginado
            "),
            ["searchvalue"=>$searchValue, "skip"=> $start, "rowperpage"=>$rowperpage ]
        );
    }

    static public function get($id){
        if(empty($id)){
            return respuesta::error("Datos no validos para la busqueda.");
        }

        $res = self::where(self::getPrimaryKeyName(), $id)
                ->first();
        if(isset($res)){
            return respuesta::ok($res);
        } else {
            return respuesta::error("No se ha encontrado data relacionada.");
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

    static public function cambiar_estado($id, $estado){

        return self::actualizar($id,[
            self::$status => $estado
        ]);
    }

    static public function dar_baja ($id){
        return self::cambiar_estado($id, 0);
    }

    static public function dar_alta ($id){
        return self::cambiar_estado($id, 1);
    }

    static public function actualizar($id, $data){
        if(empty($id) || empty($data)){
            return respuesta::error("Datos no validos para realizar el cambio de informacion.");
        }

        $res = self::where(self::getPrimaryKeyName(), $id)
                ->update($data);

        if(isset($res)){
            return respuesta::ok();
        } else {
            return respuesta::error("No se ha logrado hacer el cambio de informacion.");
        }
    }

    static public function lista_sender_type(){
        return DB::select(
            DB::raw("
            SELECT
           	st_id
            ,st_name
			,st_model
            FROM sender_type
            "),
            [ ]
        );
    }


}
