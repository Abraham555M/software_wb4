{{-- <script> --}}

var crud = new crud_administracion();

$(document).ready(function() {
	crud.iniciar({
        title: "Transmisor",
        fields: [
            {
                name: "st_name",
                id_field: "name",
                requiere: false
            },
            {
                name: "st_model",
                id_field: "model"
            },
            {
                name: "st_brand",
                id_field: "brand",
            },
            {
                name: "st_codename",
                id_field: "codename",
                requiere: false 
            }
        ],
        create_requiere : ["model", "brand"],
        pk: "st_id",
        rutas : {
            crear: "crud/sender_type/create",
            obtener_data: "crud/sender_type/data",
            guardar_data: "crud/sender_type/update",
            dar_baja: "crud/sender_type/dar_baja",
            dar_alta: "crud/sender_type/dar_alta",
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