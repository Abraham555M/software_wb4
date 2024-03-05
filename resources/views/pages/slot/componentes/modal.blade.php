<!-- Modal -->

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/css/select2.min.css" rel="stylesheet" />
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/js/select2.min.js"></script>

<div class="modal fade" id="crudModal" tabindex="-1" role="dialog" aria-labelledby="ModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">

        <div class="modal-header" id="ModalLabel">
            <h4 class="modal-title" id="modal-title">Persona </h4>
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg></button>
        </div>
        <div class="modal-body">
            <form id="formulario_registrar_cliente" type="post" autocomplete="off" action="javascript:void(0);">

                <div class="row">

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

                    <div class="col-12 col-md-6" id="sensor-list">
                        <div class="form-group">
                            <label>Name Sensor *</label>
                            <select class="form-control" name="sensor_id" id="sensor_id">
                                <option value="" disabled>Elije un sensor</option>
                                @foreach ($lista_sensor as $key => $p)
                                <option value="{{$p->sensor_id}}" >{{$p->sensor_codename}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-12 col-md-6" id="parameter-list">
                        <div class="form-group">
                            <label>Name Parameter *</label>
                            <select class="form-control" name="parameter_id" id="parameter_id">
                                <option value="" disabled>Elije un parameter</option>
                                @foreach ($lista_parameter as $key => $p)
                                    <option value="{{$p->parameter_id}}">{{$p->parameter_name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label>Up Danger Limit *</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon5"><i data-feather="clipboard"></i></span>
                                </div>
                                <input type="number" class="form-control" id="up_danger_limit" name="up_danger_limit">
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label>Up Risk Limit</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon5"><i data-feather="clipboard"></i></span>
                                </div>
                                <input type="number" class="form-control" id="up_risk_limit" name="up_risk_limit">
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label>Down Risk Limit</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon5"><i data-feather="clipboard"></i></span>
                                </div>
                                <input type="number" class="form-control" id="down_risk_limit" name="down_risk_limit">
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label>Down Ranger Limit</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon5"><i data-feather="clipboard"></i></span>
                                </div>
                                <input type="number" class="form-control" id="down_danger_limit" name="down_danger_limit">
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label>Monithoring Status *</label>
                            <select class="form-control" name="psis_monitoring_status" id="psis_monitoring_status">
                                <option value="" disabled>Elije un rol</option>
                                @foreach ($psis_monitoring_status as $key => $rol)
                                <option value="{{$rol->psis_code}}" >{{$rol->psis_value}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label>Config *</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon5"><i data-feather="clipboard"></i></span>
                                </div>
                                <input type="text" class="form-control" id="slot_config" name="slot_config">
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label>Visible *</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon5"><i data-feather="clipboard"></i></span>
                                </div>
                                <input type="text" class="form-control" id="slot_visible" name="slot_visible">
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label>Supervise *</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="basic-addon5"><i data-feather="clipboard"></i></span>
                                </div>
                                <input type="text" class="form-control" id="slot_supervise" name="slot_supervise">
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
