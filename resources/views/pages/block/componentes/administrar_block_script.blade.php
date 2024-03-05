{{-- <script> --}}

var crud = new crud_administracion();

$(document).ready(function() {
	crud.iniciar({
        title: "Block",
        fields: [
            "psis_block_type",
            "block_codename",
            "block_name",
            "block_serial",
            "block_longitude",
            "block_latitude",
            "block_description",
            "block_reporting_period",
            "block_config",
        ],
        create_requiere : [],
        pk: "block_id",
        rutas : {
            crear: "crud/block/create",
            obtener_data: "crud/block/data",
            guardar_data: "crud/block/update",
            dar_baja: "crud/block/dar_baja",
            dar_alta: "crud/block/dar_alta",
        }
    });

    crud.validation_before_create = function(){
        return true;
    }

    crud.validation_before_update = function(){
        return true;
    }

	$("body").on("click", ".btn-editar", function () {
		let row_id = $(this).attr("row_id");
        crud.modal_editar(row_id);
    });

    $("body").on("click", ".btn-dar-baja", function () {
		let row_id = $(this).attr("row_id");
        crud.dar_baja(row_id, ()=>{
            tabla_ajax.ajax.reload();
        });
    });

    $("body").on("click", ".btn-dar-alta", function () {
		let row_id = $(this).attr("row_id");
        crud.dar_alta(row_id, ()=>{
            tabla_ajax.ajax.reload();
        });
    });

    $("body").on("click", ".btn-registrar", function () {
        crud.modal_crear();
    });

    $("body").on("click", ".btn-confirmar", function () {
		crud.confirmar();
    });
});
