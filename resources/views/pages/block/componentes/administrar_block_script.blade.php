{{-- <script> --}}

var crud = new crud_administracion();

$(document).ready(function() {
	crud.iniciar({
        title: "Block",
        fields: [
            "name",
            {
                name: "psis_user_role",
                id_field: "user_rol"
            },
            {
                name: "user_email",
                id_field: "user-email",
                requiere_create: true,
                requiere_update: false,
            },
            {
                name: "password",
                requiere_create: true,
                requiere_update: false,
            },
            {
                name: "password_confirmation",
                send: false,
                requiere: false
            }
        ],
        create_requiere : [],
        pk: "block_id",
        rutas : {
            crear: "crud/block/create",
            obtener_data: "crud/block/data",
            guardar_data: "crud/block/update",
            dar_baja: "crud/block/dar_baja",
            dar_alta: "crud/block/dar_alta",
        }
    });

    crud.validation_before_create = function(){
        return true;
    }

    crud.validation_before_update = function(){
        return truen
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
