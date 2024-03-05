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
            "psis_monitoring_status"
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
        let password = $("#password").val();
        let password_confirmation= $("#password_confirm").val();
        if(password == password_confirmation){
            return true;
        }

        crud.mensaje_error = "Debe colocar la misma contraseña en la confirmación.";
        return false;
    }

    crud.validation_before_update = function(){
        let password = $("#password").val();
        let password_confirmation= $("#password_confirm").val();
        if(password == "" && password_confirmation == ""){
            return true;
        }

        if(password == password_confirmation){
            return true
        }
        crud.mensaje_error = "Debe colocar la misma contraseña en la confirmación.";
        return false;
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
