@extends('layouts.app')

@section('titulo','MONITORING EVENT')

@include("pages.monitoring_event.index.script")
@include("pages.monitoring_event.index.head")

@section('content')

    <div class="layout-px-spacing">

        <div class="row layout-top-spacing">

            <div class="col-md-12 col-12 layout-spacing">
                <div class="widget widget-chart-one">
                    <div class="widget-heading">
                        <h5 class="">Monitoring Event </h5>
                        <button class="btn btn-success mb-2 mr-2 btn-registrar"><i data-feather="plus-circle"></i> Crear</button>

                    </div>
                    <div class="widget-content">
                        <div class="table-responsive">
                            <table id="tabla_lista" class="table table-bordered mb-4">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Parameter Name</th>
                                    <th>Block Name</th>
                                    <th>Sensor Codename</th>
                                    <th>Monitoring Status</th>
                                    <th>Decription</th>
                                    <th>Limit Value</th>
                                    <th>Status</th>
                                    <th>Opciones</th>
                                </tr>
                            </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>

    @include("pages.monitoring_event.componentes.modal");

@endsection

