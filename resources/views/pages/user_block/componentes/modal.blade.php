<!-- Modal -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.0/css/select2.min.css" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/JgiBpGaknLZg1qUws5O7dNInI" crossorigin="anonymous">
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.0/js/select2.min.js" integrity="sha384-vM1a9cFwnR5TKktFayFDBv4R3LJ/Cq5S5/S+L9VOE0ZbNcKC2L3dA3yCMVTG6p7q" crossorigin="anonymous"></script>

<div class="modal fade" id="crudModal" tabindex="-1" role="dialog" aria-labelledby="ModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">

        <div class="modal-header" id="ModalLabel">
            <h4 class="modal-title" id="modal-title">User Block</h4>
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg></button>
        </div>
        <div class="modal-body">
            <form id="formulario_registrar_cliente" type="post" autocomplete="off" action="javascript:void(0);">

                <div class="row">
                    <div class="col-12 col-md-6" id="block-list">
                        <div class="form-group">
                            <label>User Name *</label>
                            <select class="form-control" name="user_id" id="user_id">
                                @foreach ($lista_user as $key => $p)
                                <option value="{{$p->user_id}}" >{{$p->name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div id="miModal" class="modal">
                        <div class="modal-content">
                            <label for="miSelect">Selecciona algo:</label>
                            <select id="miSelect" class="mi-select" style="width: 100%;">
                                <!-- Opciones del select -->
                            </select>
                        </div>
                    </div>


                    <div class="col-12 col-md-6" id="block-list">
                        <div class="form-group">
                            <label>Name Block *</label>
                            <select class="form-control" name="block_id" id="block_id">
                                <option value="" disabled>Elije un block</option>
                                @foreach ($lista_bloques as $key => $p)
                                <option value="{{$p->block_id}}" >{{$p->block_name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label>Rol *</label>
                            <select class="form-control" name="psis_ub_role" id="psis_ub_role">
                                <option value="" disabled>Elije un rol</option>
                                @foreach ($psis_ub_role as $key => $rol)
                                <option value="{{$rol->psis_code}}" >{{$rol->psis_value}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label>Notification *</label>
                            <select class="form-control" name="ub_notification_status" id="ub_notification_status">
                                <option value="" disabled>Elije una notificación</option>
                                <option>0</option>
                                <option>1</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label>Notification Status *</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon5"><i data-feather="clipboard"></i></span>
                                </div>
                                <input type="text" class="form-control" id="ub_notification_status" name="ub_notification_status">
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label>Codename *</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon5"><i data-feather="clipboard"></i></span>
                                </div>
                                <input type="text" class="form-control" id="ub_codename" name="ub_codename">
                            </div>
                        </div>
                    </div>
                </div>
            </form>
            <div class="row">
                <div class="col-12">
                    <span>(*)Datos Obligatorios - La contraseña solo es obligatoria cuando se va a crear un registro.</span>
                </div>
            </div>

        </div>
        <div class="modal-footer">
            <button class="btn" data-dismiss="modal"> <i data-feather="x-circle"></i> Cerrar</button>
            <button type="button" class="btn btn-primary btn-confirmar">Confirmar</button>

        </div>
    </div>
    </div>
</div>
