@extends('layouts.app')

@section('titulo','SENSOR SENDER')

@include("pages.sensor_sender.index.script")
@include("pages.sensor_sender.index.head")

@section('content')

    <div class="layout-px-spacing">

        <div class="row layout-top-spacing">

            <div class="col-md-12 col-12 layout-spacing">
                <div class="widget widget-chart-one">
                    <div class="widget-heading">
                        <h5 class="">Sensor Sender </h5>
                        <button class="btn btn-success mb-2 mr-2 btn-registrar"><i data-feather="plus-circle"></i> Crear</button>

                    </div>
                    <div class="widget-content">
                        <div class="table-responsive">
                            <table id="tabla_lista" class="table table-bordered mb-4">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Sensor value</th>
                                    <th>Sender Serial</th>
                                    <th>Channel</th>
                                    <th>Config</th>
                                    <th>Estatus</th>
                                    <th>Options</th>
                                </tr>
                            </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>

    @include("pages.sensor_sender.componentes.modal");

@endsection
