{{-- <script> --}}

var crud = new crud_administracion();

$(document).ready(function() {
	var ss = $(".basic").select2({
        tags: true,
    });
    crud.iniciar({

        title: "User Block",
        fields: [
            "user_id",
            "block_id",
            "psis_ub_role",
            "ub_notification_status",
            "ub_codename",
        ],
        create_requiere : [],
        pk: "ub_id",
        rutas : {
            crear: "crud/user_block/create",
            obtener_data: "crud/user_block/data",
            guardar_data: "crud/user_block/update",
            dar_baja: "crud/user_block/dar_baja",
            dar_alta: "crud/user_block/dar_alta",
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
