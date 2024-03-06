@section('script')

<script src="{{asset('plugins/moment//moment.js')}}"></script>

<script src="https://unpkg.com/feather-icons"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/v/dt/jszip-2.5.0/dt-1.13.4/b-2.3.6/b-colvis-2.3.6/b-html5-2.3.6/b-print-2.3.6/date-1.4.0/fc-4.2.2/r-2.4.1/sc-2.1.1/datatables.min.js"></script>


<script>
    $(function () {

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        var tabla_ajax =  $('#tabla_lista').DataTable({
        processing: true,
        serverSide: true,
        //scrollX: true,
        initComplete : function() {
            var input = $('.dataTables_filter input').unbind(),
            self = this.api(),
            $searchButton = $('<button class="btn btn-success mb-2 ml-2">')
                       .text('Buscar')
                       .click(function() {
                          self.search(input.val()).draw();
                       })
            $('.dataTables_filter').append($searchButton);
        },
        // ajax: "venta_lista_ajax",
            ajax: {
                "url": "crud/slot/lista_ajax",
                "data": function (d) {
                        // d.tipo_comprobante_id = $("#tipo-comprobante").val()
                },
            },
            "pageLength": 25,
            "language": {
                "lengthMenu": "Mostrando _MENU_ ficheros por página",
                "zeroRecords": "No se encontraron ficheros",
                "info": "Mostrando páginas del _PAGE_ al _PAGES_",
                "infoEmpty": "No hay ficheros disponibles",
                "infoFiltered": "(Filtrado de un total _MAX_ de ficheros)",
                "search": "Buscar",
                "prev": "Anterior",
                "processing": '<i class="fa fa-spinner fa-spin fa-3x fa-fw"></i><span class="sr-only">Loading...</span> ',
                "paginate": {
                    "first": "First",
                    "last": "Last",
                    "next": ">",
                    "previous": "<"
                },
            },
            order: [[ 0, "desc" ]],
            dom: 'Bfrtip',
            buttons: [
                {
                    extend: 'csvHtml5',
                    title: 'Usuarios',
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4],
                    },
                    action: exportAllDataTable
                },
                {
                    extend: 'excelHtml5',
                    title: 'Usuarios',
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4],
                    },
                    action: exportAllDataTable
                },
                {
                    extend: 'pdf',
                    title: 'Usuarios',
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4],
                    },
                    action: exportAllDataTable
                },
                {
                    extend: 'print',
                    title: 'Usuarios',
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4],
                    },
                    action: exportAllDataTable
                },
            ],
            columns: [
                { data: 'slot_id' },
                { data: 'block_name' },
                { data: 'sensor_codename' },
                { data: 'parameter_name' },
                { data: 'up_danger_limit' },
                { data: 'up_risk_limit' },
                { data: 'down_risk_limit' },
                { data: 'down_danger_limit' },
                {
                    data: 'psis_value',
                    render: function( data, type, row ) {
                        switch (data) {
                            case 'NORMAL':
                                return '<span class="shadow-none badge badge-primary">Normal</span>';
                            break;
                            case 'DESCONECTADO':
                                return '<span class="shadow-none badge badge-warning">Desconectado</span>';
                            break;
                            default:
                                return '<span class="shadow-none badge badge-danger">Error</span>';
                            break;
					    }
                    }
                },
                {
                    data: 'slot_status',
                    render: function( data, type, row ) {
                        switch (data) {
                            case 1:
                                return '<span class="shadow-none badge badge-primary">Activo</span>';
                            break;
                            case 0:
                                return '<span class="shadow-none badge badge-danger">Inactivo</span>';
                            break;
                            default:
                                return '<span class="shadow-none badge badge-warning">No conocido</span>';
					    }
                    }
                },
                {
					data: 'slot_id',
					render: function( data, type, row ) {
						let boton_editar = '<span title="Editar" row_id="'+data+'" class="icon-option icon-option-primary btn-editar"><i data-feather="edit"></i></span>';

						let marca_estado = row["slot_status"];
						let boton_estado = "";
						if(marca_estado == 1 ){
							boton_estado = '<span title="Dar Baja" row_id="'+data+'" class="icon-option icon-option-delete btn-dar-baja"><i data-feather="x-circle"></i></span>';
						} else if(marca_estado == 0){
							boton_estado = '<span title="Dar Alta" row_id="'+data+'" class="icon-option icon-option-activate btn-dar-alta"><i data-feather="check-circle"></i></span>';
						}

						return boton_editar+' '+boton_estado;
					}
				}
            ],
            "drawCallback": function( settings ) {
                feather.replace();
            }
        });

        function exportAllDataTable(e, dt, button, config) {
            var self = this;
            var oldStart = dt.settings()[0]._iDisplayStart;
            $(".preloader").show();
            dt.one('preXhr', function (e, s, data) {
                // Just this once, load all data from the server...
                data.start = 0;
                data.length = -1;
                dt.one('preDraw', function (e, settings) {
                    // Call the original action function
                    if (button[0].className.indexOf('buttons-copy') >= 0) {
                        $.fn.dataTable.ext.buttons.copyHtml5.action.call(self, e, dt, button, config);
                    } else if (button[0].className.indexOf('buttons-excel') >= 0) {
                        $.fn.dataTable.ext.buttons.excelHtml5.available(dt, config) ?
                            $.fn.dataTable.ext.buttons.excelHtml5.action.call(self, e, dt, button, config) :
                            $.fn.dataTable.ext.buttons.excelFlash.action.call(self, e, dt, button, config);
                    } else if (button[0].className.indexOf('buttons-csv') >= 0) {
                        $.fn.dataTable.ext.buttons.csvHtml5.available(dt, config) ?
                            $.fn.dataTable.ext.buttons.csvHtml5.action.call(self, e, dt, button, config) :
                            $.fn.dataTable.ext.buttons.csvFlash.action.call(self, e, dt, button, config);
                    } else if (button[0].className.indexOf('buttons-pdf') >= 0) {
                        $.fn.dataTable.ext.buttons.pdfHtml5.available(dt, config) ?
                            $.fn.dataTable.ext.buttons.pdfHtml5.action.call(self, e, dt, button, config) :
                            $.fn.dataTable.ext.buttons.pdfFlash.action.call(self, e, dt, button, config);
                    } else if (button[0].className.indexOf('buttons-print') >= 0) {
                        $.fn.dataTable.ext.buttons.print.action(e, dt, button, config);
                    }
                    dt.one('preXhr', function (e, s, data) {
                        // DataTables thinks the first item displayed is index 0, but we're not drawing that.
                        // Set the property to what it was before exporting.
                        settings._iDisplayStart = oldStart;
                        data.start = oldStart;
                    });
                    // Reload the grid with the original page. Otherwise, API functions like table.cell(this) don't work properly.
                    setTimeout(dt.ajax.reload, 0);
                    // Prevent rendering of the full data to the DOM
                    $(".preloader").hide();
                    return false;
                });
            });
            // Requery the server with the new one-time export settings
            dt.ajax.reload();
        }

        @include('inc.crud_administrador_script');
        @include('pages.slot.componentes.administrar_slot_script');

    });


</script>

@endsection
