{{-- <script> --}}

var crud = new crud_administracion();

$(document).ready(function() {
	crud.iniciar({
        title: "Sender",
        fields: [
            "st_id",
            "sender_serial",
            "sender_max_time_offline",
            "sender_sim_number",
            "sender_config"
        ],
        create_requiere : [],
        pk: "sender_id",
        rutas : {
            crear: "crud/sender/create",
            obtener_data: "crud/sender/data",
            guardar_data: "crud/sender/update",
            dar_baja: "crud/sender/dar_baja",
            dar_alta: "crud/sender/dar_alta",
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
