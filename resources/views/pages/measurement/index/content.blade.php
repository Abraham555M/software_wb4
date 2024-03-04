@extends('layouts.app')

@section('titulo','MEASUREMENT')

@include("pages.measurement.index.script")
@include("pages.measurement.index.head")

@section('content')

    <div class="layout-px-spacing">

        <div class="row layout-top-spacing">

            <div class="col-md-12 col-12 layout-spacing">
                <div class="widget widget-chart-one">
                    <div class="widget-heading">
                        <h5 class="">Medición</h5>
                        <button class="btn btn-success mb-2 mr-2 btn-registrar"><i data-feather="plus-circle"></i> Crear</button>

                    </div>
                    <div class="widget-content">
                        <div class="table-responsive">
                            <table id="tabla_lista" class="table table-bordered mb-4">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Sensor name</th>
                                    <th>Up danger limit</th>
                                    <th>Up risk limit</th>
                                    <th>Down risk limit</th>
                                    <th>Down danger limit</th>
                                    <th>Date</th>
                                    <th>Value</th>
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

    @include("pages.measurement.componentes.modal");

@endsection
