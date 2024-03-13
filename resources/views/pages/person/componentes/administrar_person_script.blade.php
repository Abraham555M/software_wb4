{{-- <script> --}}

var crud_persona = new crud_administracion();

$(document).ready(function() {
	crud_persona.iniciar({
        title: "Person",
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
    crud_persona.modal.id="#crudModalpersona";

    crud_persona.validation_before_create_persona = function(){
        return true;
    }

    crud_persona.validation_before_update_persona = function(){
       return true;
    }

	$("body").on("click", ".btn-editar-persona", function () {
        document.getElementById("lista-usuarios").style.display = "none";
		let row_id = $(this).attr("row_id");
        crud_persona.modal_editar(row_id);
    });

    $("body").on("click", ".btn-dar-baja-persona", function () {
		let row_id = $(this).attr("row_id");
        crud_persona.dar_baja(row_id, ()=>{
            tabla_ajax.ajax.reload();
        });
    });

    $("body").on("click", ".btn-dar-alta-persona", function () {
		let row_id = $(this).attr("row_id");
        crud_persona.dar_alta(row_id, ()=>{
            tabla_ajax.ajax.reload();
        });
    });

    $("body").on("click", ".btn-registrar-persona", function () {
        document.getElementById("lista-usuarios").style.display = "block";
        crud_persona.modal_crear();
    });

    $("body").on("click", ".btn-confirmar-persona", function () {
		crud_persona.confirmar();
    });
});
