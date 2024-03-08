<!-- Modal -->
<div class="modal fade" id="crudModal" tabindex="-1" role="dialog" aria-labelledby="ModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">

        <div class="modal-header" id="ModalLabel">
            <h4 class="modal-title" id="modal-title">Monitorign Event</h4>
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg></button>
        </div>
        <div class="modal-body">
            <form id="formulario_registrar_cliente" type="post" autocomplete="off" action="javascript:void(0);">

                <div class="row">

                    <div class="col-12 col-md-6" id = 'lista-parameter'>
                        <div class="form-group">
                            <label>Parameter Name *</label>
                            <select class="form-control" name="parameter_id" id="parameter_id">
                                <option value="" disabled>Elije un parameter</option>
                                @foreach ($lista_parameter as $key => $rol)
                                <option value="{{$rol->parameter_id}}" >{{$rol->parameter_name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-12 col-md-6" id = 'lista-block'>
                        <div class="form-group">
                            <label>Block Name *</label>
                            <select class="form-control" name="block_id" id="block_id">
                                <option value="" disabled>Elije un rol</option>
                                @foreach ($lista_block as $key => $rol)
                                <option value="{{$rol->block_id}}" >{{$rol->block_name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-12 col-md-6" id = 'lista-sensor'>
                        <div class="form-group">
                            <label>Sensor Codename *</label>
                            <select class="form-control" name="sensor_id" id="sensor_id">
                                <option value="" disabled>Elije un sensor</option>
                                @foreach ($lista_sensor as $key => $rol)
                                <option value="{{$rol->sensor_id}}" >{{$rol->sensor_codename}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-12 col-md-6" id = 'lista-parameter'>
                        <div class="form-group">
                            <label>Slot Id *</label>
                            <select class="form-control" name="slot_id" id="slot_id">
                                <option value="" disabled>Elije un parameter</option>
                                @foreach ($lista_slot as $key => $rol)
                                <option value="{{$rol->slot_id}}" >{{$rol->concatenacion}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-12 col-md-6" id = 'lista-sensor'>
                        <div class="form-group">
                            <label>Measurement value *</label>
                            <select class="form-control" name="measurement_id" id="measurement_id">
                                <option value="" disabled>Elije un sensor</option>
                                @foreach ($lista_measurement as $key => $rol)
                                <option value="{{$rol->measurement_id}}" >{{$rol->measurement_value}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label>Monitoring Status *</label>
                            <select class="form-control" name="psis_monitoring_status" id="psis_monitoring_status">
                                <option value="" disabled>Elije un status</option>
                                @foreach ($psis_monitoring_status as $key => $rol)
                                <option value="{{$rol->psis_code}}" >{{$rol->psis_value}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label>Description *</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon5"><i data-feather="clipboard"></i></span>
                                </div>
                                <input type="text" class="form-control" id="me_description" name="me_description">
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label>Limit Value *</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon5"><i data-feather="clipboard"></i></span>
                                </div>
                                <input type="number" class="form-control" id="me_limit_value" name="me_limit_value">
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
