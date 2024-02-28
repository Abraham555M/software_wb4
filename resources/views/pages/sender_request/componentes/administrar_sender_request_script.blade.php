{{-- <script> --}}

var crud = new crud_administracion();

$(document).ready(function() {
	crud.iniciar({
        title: "Sender Request",
        fields: [
            "sender_id",
            "sr_user_agent",
            "sr_datetime_sender",
            "sr_header",
            "psis_sr_status",
        ],
        create_requiere : [],
        pk: "sr_id",
        rutas : {
            crear: "crud/sender_request/create",
            obtener_data: "crud/sender_request/data",
            guardar_data: "crud/sender_request/update",
            dar_baja: "crud/sender_request/dar_baja",
            dar_alta: "crud/sender_request/dar_alta",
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
