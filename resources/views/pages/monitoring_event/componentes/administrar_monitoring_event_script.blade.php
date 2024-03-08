{{-- <script> --}}

var crud = new crud_administracion();

$(document).ready(function() {
	crud.iniciar({
        title: "Monitoring Event",
        fields: [
            "slot_id",
            "parameter_id",
            "block_id",
            "sensor_id",
            "measurement_id",
            "psis_monitoring_status",
            "me_description",
            "me_limit_value"
        ],
        create_requiere : [],
        pk: "me_id",
        rutas : {
            crear: "crud/monitoring_event/create",
            obtener_data: "crud/monitoring_event/data",
            guardar_data: "crud/monitoring_event/update",
            dar_baja: "crud/monitoring_event/dar_baja",
            dar_alta: "crud/monitoring_event/dar_alta",
        }
    });

    crud.validation_before_create = function(){
        return true;
    }

    crud.validation_before_update = function(){
        return true;
    }

	$("body").on("click", ".btn-editar", function () {
        document.getElementById("lista-parameter").style.display = "block";
        document.getElementById("lista-block").style.display = "block";
        document.getElementById("lista-sensor").style.display = "block";
        $("#parameter_id").prop("disabled", true);
        $("#block_id").prop("disabled", true);
        $("#sensor_id").prop("disabled", true);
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
        document.getElementById("lista-parameter").style.display = "none";
        document.getElementById("lista-block").style.display = "none";
        document.getElementById("lista-sensor").style.display = "none";
        crud.modal_crear();
    });

    $("body").on("click", ".btn-confirmar", function () {
		crud.confirmar();
    });
});
