
$(function() {
        $('#contract').DataTable({
              processing: true,
              serverSide: true,
              responsive: true,
              ajax: "{{route('contratos.index')}}",
            //   ajax: 'contratos',

              dataType: 'json',
              type: "POST",
              lengthMenu: [[10, 20, 25,-1],[10, 20, 25,"TODOS"]],
              order: [1,"asc" ],
              columns: [

                {data: 'numero_contrato'},
                {data: 'rut'},
                {data: 'cliente'},
                {data: 'numero_medidor'},
                {data: 'estado_medidor'},
                {data: 'fecha_incorporacion'},
                {data: 'action', name: 'action', orderable: false, searchable: false},
            ],
        });
    });


