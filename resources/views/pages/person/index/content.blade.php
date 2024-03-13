@extends('layouts.app')

@section('titulo','PERSON')

@include("pages.person.index.script")
@include("pages.person.index.head")

@section('content')

    <div class="layout-px-spacing">

        <div class="row layout-top-spacing">

            <div class="col-md-12 col-12 layout-spacing">
                <div class="widget widget-chart-one">
                    <div class="widget-heading">
                        <h5 class="">Personas </h5>
                        <button class="btn btn-success mb-2 mr-2 btn-registrar-persona"><i data-feather="plus-circle"></i> Crear</button>

                    </div>
                    <div class="widget-content">
                        <div class="table-responsive">
                            <table id="tabla_lista" class="table table-bordered mb-4">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>User</th>
                                    <th>Name</th>
                                    <th>Tipo documento</th>
                                    <th>Documento</th>
                                    <th>Numero</th>
                                    <th>Correo</th>
                                    <th>Direccion</th>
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

    @include("pages.person.componentes.modal_persona");
    @include("pages.user_table.componentes.modal_user");

@endsection
