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
}
