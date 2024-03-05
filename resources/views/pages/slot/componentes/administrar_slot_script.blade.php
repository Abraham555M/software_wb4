{{-- <script> --}}

var crud = new crud_administracion();

$(document).ready(function() {
	crud.iniciar({
        title: "SLOT",
        fields: [
            "block_id",
            "sensor_id",
            "parameter_id",
            "up_danger_limit",
            "up_risk_limit",
            "down_risk_limit",
            "down_danger_limit",
            "psis_monitoring_status",
            "slot_config",
            "slot_visible",
            "slot_supervise"
        ],
        create_requiere : [],
        pk: "slot_id",
        rutas : {
            crear: "crud/slot/create",
            obtener_data: "crud/slot/data",
            guardar_data: "crud/slot/update",
            dar_baja: "crud/slot/dar_baja",
            dar_alta: "crud/slot/dar_alta",
        }
    });

    crud.validation_before_create = function(){
        $('#parameter_id').select2();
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
