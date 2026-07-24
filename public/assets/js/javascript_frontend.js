$(function(e){


    var app_url = $('meta[name="app_url"]').attr('content');


    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    let btn_menu=$("#menu-toggle");
    btn_menu.on('click',function(e){
        let menu_id=$(this).attr('data-target');
        //alert(menu_id);
        $(menu_id).toggleClass('d-none');
    })



    $(".btn-view-accord").on("click", function(e){

        
        e.preventDefault();


        var id_accord = $(this).data("id-accord");

        var href = $(this).attr("href");

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });


        $.post(app_url + "ajax/incrementer-nb-vues", {id_accord}, function(data, status2) {


            document.location.href = href;


        }, "json");

    });


    $(".btn-download-accord").on("click", function(e){

        e.preventDefault();
        
        var id_accord = $(this).data("id-accord");
        var href = $(this).attr("href");

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.post(app_url + "ajax/incrementer-nb-download", {id_accord}, function(data, status2) {

            document.location.href = href;
        }, "json");

    });




    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });


    $.post(app_url + "ajax/statistique_an",  function(data, status) {


        if($("#line-chart").length > 0){
            new Chart(document.getElementById("line-chart"), {
                type: 'line',
                data: {
                labels: data.labels_an,
                datasets: [{
                    data: data.data_an,
                    label: "Les accords de coopération par an",
                    borderColor: "#3e95cd",
                    fill: false
                    }
                ]
                },
                options: {
                title: {
                    display: true,
                    text: 'Statistiques globales des accords de coopération'
                }
                }
            });
        }

    }, "json");


    //stat nombre 'accords par partenaires
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });


    $.post(app_url + "ajax/statistique_nb_accord_partenaire",  function(data, status) {


        if($("#line-chart2").length > 0){

            new Chart(document.getElementById("line-chart2"), {
                type: 'line',
                data: {
                labels: data.labels_stat_partenaires,
                datasets: [{
                    data: data.stat_accord_partenaires,
                    label: "Les accords de coopération par partenaire",
                    borderColor: "#3e95cd",
                    fill: false
                    }
                ]
                },
                options: {
                title: {
                    display: true,
                    text: 'Statistiques globales des accords de coopération par partenaire'
                }
                }
            });
        }

    }, "json");
});
