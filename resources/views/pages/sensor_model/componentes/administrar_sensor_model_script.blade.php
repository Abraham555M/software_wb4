{{-- <script> --}}

var crud = new crud_administracion();

$(document).ready(function() {
	crud.iniciar({
        title: "Sensor Model",
        fields: [
            "parameter_id",
            "mu_id",
            "sm_name",
            "sm_codename",
            "sm_model",
            "sm_max_limit",
            "sm_min_limit",
        ],
        create_requiere : [],
        pk: "sm_id",
        rutas : {
            crear: "crud/sensor_model/create",
            obtener_data: "crud/sensor_model/data",
            guardar_data: "crud/sensor_model/update",
            dar_baja: "crud/sensor_model/dar_baja",
            dar_alta: "crud/sensor_model/dar_alta",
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
