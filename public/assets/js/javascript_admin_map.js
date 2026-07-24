$(function(e){

    $("#table-partenaires-beninois-accord").DataTable(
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
                filename:"Point des accords de coopération des universités béninoises",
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
                filename: 'Point des accords de coopération des universités béninoises',
                bom: true
            }
        ]
    } 
    );




    var app_url = $('meta[name="app_url"]').attr('content');


    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // var center = [9.63085981923104, 2.4159203333851176]; //Benin

    // var map = L.map('map_accord').setView(center, 7);

    // var markers = new L.MarkerClusterGroup();
    // L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    //     maxZoom: 19,
    //     attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    // }).addTo(map);



    // $.get(app_url + "admin/ajax/get-list-partenaires-beninois-plus-accords",function(data, status) {

    //     var all_partenaires_beninois = data.all_partenaires_beninois;

    //     for(var i in all_partenaires_beninois){

    //         var partenaire = all_partenaires_beninois[i];


    //         markers.addLayer([partenaire.longitude_partenaire,partenaire.latitude_partenaire])
    //     }
    // }, "json");

  

  

    // markers.addLayer(L.marker(center))

    // map.addLayer(markers);


   

})