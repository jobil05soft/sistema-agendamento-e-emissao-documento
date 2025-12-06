
$(document).ready(function () {
    $('#tb_servico').DataTable({

        info: true,
        ordering: false,
        paging: true,

        language:
        {
            "decimal": "",
            "emptyTable": "Não foram encontrados registos correspondentes",
            "info": "Mostrando _START_ a _END_ de entradas _TOTAL_",
            "infoEmpty": "Mostrando 0 a 0 de 0 entradas",
            "infoFiltered": "",
            "infoPostFix": "",
            "thousands": ",",
            "lengthMenu": "Apresentar _MENU_",
            "loadingRecords": "Loading...",
            "processing": "",
            "search": "Pesquisar:",
            "zeroRecords": "Não foram encontrados registos correspondentes",
            "aria": {
                "orderable": "Ordenar por esta coluna",
                "orderableReverse": "Ordem inversa desta coluna"
            }
        },
        dom: 'Bfrtip', // Define o layout da tabela (Botões no topo)
        buttons: [
            {
                extend: 'excel',
                text: 'Exportar Excel',
                className: 'btn btn-success'
            },
            {
                extend: 'pdf',
                text: 'Exportar PDF',
                className: 'btn btn-danger'
            },
            {
                extend: 'print',
                text: 'Imprimir',
                className: 'btn btn-primary'
            }
        ]


    });

});

$(document).ready(function () {
    $('#tabela').DataTable({

        info: true,
        ordering: false,
        paging: true,

        language:
        {
            "decimal": "",
            "emptyTable": "Não foram encontrados registos correspondentes",
            "info": "Mostrando _START_ a _END_ de entradas _TOTAL_",
            "infoEmpty": "Mostrando 0 a 0 de 0 entradas",
            "infoFiltered": "",
            "infoPostFix": "",
            "thousands": ",",
            "lengthMenu": "Apresentar _MENU_",
            "loadingRecords": "Loading...",
            "processing": "",
            "search": "Pesquisar:",
            "zeroRecords": "Não foram encontrados registos correspondentes",
            "aria": {
                "orderable": "Ordenar por esta coluna",
                "orderableReverse": "Ordem inversa desta coluna"
            }
        },
        dom: 'Bfrtip', // Define o layout da tabela (Botões no topo)
        buttons: [
            {
                extend: 'excel',
                text: 'Exportar Excel',
                className: 'btn btn-success'
            },
            {
                extend: 'pdf',
                text: 'Exportar PDF',
                className: 'btn btn-danger'
            },
            {
                extend: 'print',
                text: 'Imprimir',
                className: 'btn btn-primary'
            }
        ]


    });


});


// 
// buttons: [
//     'copy', // Copiar para o clipboard
//     'csv',  // Exportar como CSV
//     'excel', // Exportar como Excel
//     'pdf',  // Exportar como PDF
//     'print' // Imprimir
// ]
