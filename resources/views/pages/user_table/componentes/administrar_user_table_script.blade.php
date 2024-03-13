{{-- <script> --}}

var crud_usuario = new crud_administracion();

$(document).ready(function() {
	crud_usuario.iniciar({
        title: "User",
        fields: [
            "person_id",
            "name",
            "user_email",
            "psis_user_role",
            "password",
            "password_confirmation",
        ],
        create_requiere : [],
        pk: "user_id",
        rutas : {
            crear: "crud/user/create",
            obtener_data: "crud/user/data",
            guardar_data: "crud/user/update",
            dar_baja: "crud/user/dar_baja",
            dar_alta: "crud/user/dar_alta",
        }
    });

    crud_usuario.modal.id="#crudModalusuario";

    crud_usuario.validation_before_create_usuario = function(){
        let password = $("#password").val();
        let password_confirmation= $("#password_confirm").val();
        if(password == password_confirmation){
            return true;
        }

        crud_usuario.mensaje_error = "Debe colocar la misma contraseña en la confirmación.";
        return false;
    }

    crud_usuario.validation_before_update_usuario = function(){
        let password = $("#password").val();
        let password_confirmation= $("#password_confirm").val();
        if(password == "" && password_confirmation == ""){
            return true;
        }

        if(password == password_confirmation){
            return true
        }
        crud_usuario.mensaje_error = "Debe colocar la misma contraseña en la confirmación.";
        return false;
    }

	$("body").on("click", ".btn-editar-usuario", function () {
		let row_id = $(this).attr("row_id");
        crud_usuario.modal_editar(row_id);
    });

    $("body").on("click", ".btn-dar-baja-usuario", function () {
		let row_id = $(this).attr("row_id");
        crud_usuario.dar_baja(row_id, ()=>{
            tabla_ajax.ajax.reload();
        });
    });

    $("body").on("click", ".btn-dar-alta-usuario", function () {
		let row_id = $(this).attr("row_id");
        crud_usuario.dar_alta(row_id, ()=>{
            tabla_ajax.ajax.reload();
        });
    });

    $("body").on("click", ".btn-registrar-usuario", function () {
        crud_usuario.modal_crear();
    });

    $("body").on("click", ".btn-confirmar-usuario", function () {
		crud_usuario.confirmar();
    });
});
