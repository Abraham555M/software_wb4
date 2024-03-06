<!-- Modal -->
<link href="ruta/a/tu/css/select2.min.css" rel="stylesheet" />
<script src="ruta/a/tu/js/jquery.min.js"></script>
<script src="ruta/a/tu/js/select2.min.js"></script>

<div class="modal fade" id="crudModal" tabindex="-1" role="dialog" aria-labelledby="ModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">

        <div class="modal-header" id="ModalLabel">
            <h4 class="modal-title" id="modal-title">Sender</h4>
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg></button>
        </div>
        <div class="modal-body">
            <form id="formulario_registrar_cliente" type="post" autocomplete="off" action="javascript:void(0);">

                <div class="row">

                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label>Sender Serial *</label>
                            <select class="form-control" name="sender_id" id="sender_id">
                                <option value="" disabled>Elije un serial</option>
                                @foreach ($lista_sender as $key => $rol)
                                    <option value="{{$rol->sender_id}}" >{{$rol->sender_serial}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label>Block name *</label>
                            <select class="form-control" name="block_id" id="block_id">
                                <option value="" disabled>Elije un block</option>
                                @foreach ($lista_block as $key => $rol)
                                <option value="{{$rol->block_id}}" >{{$rol->block_name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label>Date Start *</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon5"><i data-feather="clipboard"></i></span>
                                </div>
                                <input type="date" class="form-control" id="sb_date_start" name="sb_date_start" value="{{ old('sb_date_start') }}" placeholder="YYYY-MM-DD" autocomplete="off">
                            </div>
                        </div>
                    </div>


                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label>Date Finish *</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon5"><i data-feather="clipboard"></i></span>
                                </div>
                                <input type="date" class="form-control" id="sb_date_finish" name="sb_date_finish">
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
