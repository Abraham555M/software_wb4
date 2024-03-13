var crud = new crud_administracion();

$(document).ready(function() {
    crud.iniciar({
        title: "Block Group",
        fields: [
            "block_group_name",
            "user_id_owner",
            "block_group_contador"
        ],
        create_requiere : [],
        pk: "block_group_id",
        rutas : {
            crear: "crud/block_group/create",
            obtener_data: "crud/block_group/data",
            guardar_data: "crud/block_group/update",
            dar_baja: "crud/block_group/dar_baja",
            dar_alta: "crud/block_group/dar_alta",
        },
        // Inicializar Select2 para los campos necesarios
        onInit: function() {
            $('#user_id_owner').select2();
        }
    });

    crud.validation_before_create = function(){
        // Aquí puedes realizar otras validaciones si es necesario
        return true;
    }

    crud.validation_before_update = function(){
        // Aquí puedes realizar otras validaciones si es necesario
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
