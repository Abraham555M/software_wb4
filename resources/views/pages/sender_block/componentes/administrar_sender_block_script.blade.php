{{-- <script> --}}
    <link href="ruta/a/tu/css/select2.min.css" rel="stylesheet" />
    <script src="ruta/a/tu/js/jquery.min.js"></script>
    <script src="ruta/a/tu/js/select2.min.js"></script>

var crud = new crud_administracion();

$(document).ready(function() {
	crud.iniciar({
        title: "Sender Block",
        fields: [
            "sender_id",
            "block_id",
            "sb_date_start",
            "sb_date_finish",
        ],
        create_requiere : [],
        pk: "sb_id",
        rutas : {
            crear: "crud/sender_block/create",
            obtener_data: "crud/sender_block/data",
            guardar_data: "crud/sender_block/update",
            dar_baja: "crud/sender_block/dar_baja",
            dar_alta: "crud/sender_block/dar_alta",
        }
    });

    crud.validation_before_create = function(){
        $('#sender_id').select2({
            theme: 'bootstrap', // Puedes cambiar el tema según tus preferencias
            allowClear: true    // Puedes permitir despejar la selección si lo deseas
            // Otras opciones de configuración...
        });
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
