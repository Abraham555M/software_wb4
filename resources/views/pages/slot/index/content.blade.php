@extends('layouts.app')

@section('titulo','SLOT')

@include("pages.slot.index.script")
@include("pages.slot.index.head")

@section('content')

    <div class="layout-px-spacing">

        <div class="row layout-top-spacing">

            <div class="col-md-12 col-12 layout-spacing">
                <div class="widget widget-chart-one">
                    <div class="widget-heading">
                        <h5 class="">Slot </h5>
                        <button class="btn btn-success mb-2 mr-2 btn-registrar"><i data-feather="plus-circle"></i> Crear</button>

                    </div>
                    <div class="widget-content">
                        <div class="table-responsive">
                            <table id="tabla_lista" class="table table-bordered mb-4">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Block Name</th>
                                        <th>Sensor Codename</th>
                                        <th>Parameter name</th>
                                        <th>Up Danger Limit</th>
                                        <th>Up Risk Limit</th>
                                        <th>Down Risk Limit</th>
                                        <th>Down Danger Limit</th>
                                        <th>Monithoring Status</th>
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

    @include("pages.slot.componentes.modal");

@endsection
