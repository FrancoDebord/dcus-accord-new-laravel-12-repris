$(function(e){


    $("#table-projets-accords-operationnels").DataTable(
        {
        dom: 'Bfrtip',
        buttons: [
            'copyHtml5',
            'excelHtml5',
            // 'csvHtml5',
            // 'pdfHtml5',
            {
                extend: 'pdfHtml5',
                orientation: 'landscape',
                pageSize: 'LEGAL',
                charset: 'utf-8',
                text : "Exporter en PDF",
                filename:"Point des projets liés aux accords opérationnalisés",
                customize: function ( doc ) {
                    doc['footer']=(function(page, pages) {
                        return {
                        columns: [
                        
                        {
                        alignment: 'center',
                        text: [
                        { text: page.toString(), italics: true },
                        ' sur ',
                        { text: pages.toString(), italics: true }
                        ]
                        }
                        ],
                        margin: [10, 0]
                        }
                        });
                    
                }
            
            },
            {
                extend: 'csv',
                text: 'Exporter CSV',
                charset: 'utf-8',
                extension: '.csv',
                fieldSeparator: ';',
                fieldBoundary: '',
                filename: 'Point des projets liés aux accords opérationnalises',
                bom: true
            }
        ]
    } 
    );

})