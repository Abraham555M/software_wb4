@extends('layouts.app')

@section('titulo','BLOCK GROUP DETAIL')

@include("pages.block_group_detail.index.script")
@include("pages.block_group_detail.index.head")

@section('content')

    <div class="layout-px-spacing">

        <div class="row layout-top-spacing">

            <div class="col-md-12 col-12 layout-spacing">
                <div class="widget widget-chart-one">
                    <div class="widget-heading">
                        <h5 class="">Block Group Detail </h5>
                        <button class="btn btn-success mb-2 mr-2 btn-registrar"><i data-feather="plus-circle"></i> Crear</button>

                    </div>
                    <div class="widget-content">
                        <div class="table-responsive">
                            <table id="tabla_lista" class="table table-bordered mb-4">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Block Name</th>
                                    <th>Block Group Name</th>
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

    @include("pages.block_group_detail.componentes.modal");

@endsection

