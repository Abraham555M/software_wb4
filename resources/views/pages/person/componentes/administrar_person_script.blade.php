{{-- <script> --}}

var crud = new crud_administracion();

$(document).ready(function() {
	crud.iniciar({
        title: "Usuario",
        fields: [
          "user_id",
          "person_name",
          "person_lastname",
          "psis_document_type",
          "document_number",
          "person_phone",
          "person_email",
          "person_address",
        ],
        create_requiere : [],
        pk: "person_id",
        rutas : {
            crear: "crud/person/create",
            obtener_data: "crud/person/data",
            guardar_data: "crud/person/update",
            dar_baja: "crud/person/dar_baja",
            dar_alta: "crud/person/dar_alta",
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
