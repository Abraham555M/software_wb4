{{-- <script> --}}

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
        // Obtén el valor del campo de fecha
        const sbDateStartInput = document.getElementById('sb_date_start');
        const fechaInicio = new Date(sbDateStartInput.value);

        // Formatea la fecha como "YYYY-MM-DD"
        const fechaFormateada = `${fechaInicio.getFullYear()}-${String(fechaInicio.getMonth() + 1).padStart(2, '0')}-${String(fechaInicio.getDate()).padStart(2, '0')}`;

        // Asigna la fecha formateada al campo de fecha
        sbDateStartInput.value = fechaFormateada;

        // Continúa con tu lógica para confirmar y enviar al servidor
        crud.confirmar();
    });
    // Agrega la siguiente sección para formatear la fecha al cargar la página
    const sbDateStartInput = document.getElementById('sb_date_start');
    const fechaInicio = new Date(sbDateStartInput.value);
    const formatoFechaInicio = fechaInicio.toLocaleDateString('es-ES', { year: 'numeric', month: 'numeric', day: 'numeric' });
    sbDateStartInput.value = formatoFechaInicio;
});
