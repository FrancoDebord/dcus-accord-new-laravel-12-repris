$(function(){


    var app_url = $('meta[name="app_url"]').attr('content');


    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    var table = $("#table-list-accords-entre-deux-partenaires ").DataTable(
        {
        dom: 'Bfrtip',
        buttons: [
            'copyHtml5',
            'excelHtml5',
            // 'csvHtml5',
            // 'pdfHtml5',
            {
                extend: 'pdfHtml5',
                orientation: 'portrait',
                pageSize: 'LEGAL',
                charset: 'utf-8',
                text : "Exporter en PDF",
                filename:"Point des accords de coopération ",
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
                filename: 'Point des accords de coopération ',
                bom: true
            }
        ]
    } 
    );



    /**
     * Voir les accords entre deux partenaires
     */
    $("body").on("click",".lien-accords-entre-deux-partenaires",function(e){


        e.preventDefault();

        var partenaire_principal_id = $(this).data("partenaire_principal_id");
        var partenaire_secondaire_id = $(this).data("partenaire_secondaire_id");


        $.get(app_url + "admin/ajax/get-accords-entre-deux-partenaires", { partenaire_principal_id,partenaire_secondaire_id },
             function(data, status) {


           if(data.code_erreur == 1){

                alertify.error(data.message);
           }
           else
           {

                var list_accords = data.accords;
                var partenaire_1 = data.partenaire_1;
                var partenaire_2 = data.partenaire_2;

                $("#titre-dialog-view-accord-entre-deux-partenaires").html(
                    "Voir les accords en deux partenaires : <strong class='text-danger'>"+partenaire_1.sigle +" et "+partenaire_2.sigle+"</strong>"
                )

                var list_lignes = "";
                for(var i in list_accords){

                    var accord = list_accords[i];
                    var document_accord = "<span class='text-danger'> Aucun document pour le moment</span>";

                    if(accord.document != ""){
                        document_accord = "<a href='"+data.path_to_doc+accord.document+"' class='btn btn-outline-warning' download> <i class='fa fa-download'>&nbsp;</i> </a>";
                    }

                    var ligne = "<tr>"+

                    "<td>"+accord.intitule+"</td>"+
                    "<td>"+accord.date_premiere_signature_accord+"</td>"+
                    "<td>"+accord.nature_accord+"</td>"+
                    "<td> "+document_accord+"</td>"+
                    "</tr>";


                    list_lignes+=ligne;
                }

                // $("#table-list-accords-entre-deux-partenaires tbody").html(list_lignes);

                 table.clear();
                 table.rows.add($(list_lignes)).draw();

                $("#modal-view-accords-entre-deux-partenaires").modal({
                    show : true,
                    backdrop : "static"
                })
           }
        }, "json");
    })



     /**
     * Voir les accords entre deux partenaires
     */
     $("body").on("click",".btn-voir-accord-un-seul-partenaire",function(e){


        e.preventDefault();

        var partenaire_principal_id = $(this).data("partenaire_principal_id");


        $.get(app_url + "admin/ajax/get-accords-un-seul-partenaire", { partenaire_principal_id },
             function(data, status) {


           if(data.code_erreur == 1){

                alertify.error(data.message);
           }
           else
           {

                var list_accords = data.accords;
                var partenaire_1 = data.partenaire_1;
              

                $("#titre-dialog-view-accord-entre-deux-partenaires").html(
                    "Voir les différents accords du partenaire : <strong class='text-danger'>"+partenaire_1.sigle 
                )

                var list_lignes = "";
                for(var i in list_accords){

                    var accord = list_accords[i];
                    var document_accord = "<span class='text-danger'> Aucun document pour le moment</span>";

                    if(accord.document != ""){
                        document_accord = "<a href='"+data.path_to_doc+accord.document+"' class='btn btn-outline-warning' download> <i class='fa fa-download'>&nbsp;</i> </a>";
                    }

                    var ligne = "<tr>"+

                    "<td>"+accord.intitule+"</td>"+
                    "<td>"+accord.date_premiere_signature_accord+"</td>"+
                    "<td>"+accord.nature_accord+"</td>"+
                    "<td> "+document_accord+"</td>"+
                    "</tr>";


                    list_lignes+=ligne;
                }

                // $("#table-list-accords-entre-deux-partenaires tbody").html(list_lignes);
                
                
                table.clear();
                 table.rows.add($(list_lignes)).draw();

                $("#modal-view-accords-entre-deux-partenaires").modal({
                    show : true,
                    backdrop : "static"
                })
           }
        }, "json");
    })

})