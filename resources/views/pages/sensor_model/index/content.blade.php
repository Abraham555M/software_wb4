@extends('layouts.app')

@section('titulo','MODELO DE SENSOR')

@include("pages.sensor_model.index.script")
@include("pages.sensor_model.index.head")

@section('content')

    <div class="layout-px-spacing">

        <div class="row layout-top-spacing">

            <div class="col-md-12 col-12 layout-spacing">
                <div class="widget widget-chart-one">
                    <div class="widget-heading">
                        <h5 class="">Modelos de sensor </h5>
                        <button class="btn btn-success mb-2 mr-2 btn-registrar"><i data-feather="plus-circle"></i> Crear</button>

                    </div>
                    <div class="widget-content">
                        <div class="table-responsive">
                            <table id="tabla_lista" class="table table-bordered mb-4">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre Parametro</th>
                                    <th>Measurement Code</th>
                                    <th>Nombre</th>
                                    <th>Nombre Clave</th>
                                    <th>Modelo</th>
                                    <th>Max limite</th>
                                    <th>Min limite</th>
                                    <th>Estado</th>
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

    @include("pages.sensor_model.componentes.modal");

@endsection
