$(function(e){


    var app_url = $('meta[name="app_url"]').attr('content');
    $("#table-news").DataTable();

    /**
     * Supprimer une news
     */

    $("body").on("click",".btn-supprimer-news",function(e){

        e.preventDefault();

        var id_news = $(this).data("id-news");

        alertify.confirm('Confirmation', 'Êtes-vous sûr de vouloir supprimer cette actualité ?',

                function() {

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $.post(app_url + "admin/ajax/deleteNews", {id_news}, function(data, status2) {


                        alertify.success(data.message);

                        $(".ligne-tableau-news[data-id-news='"+id_news+"']").hide(500);

                    }, "json");
                }

                    ,
                function() {

                    alertify.error("Suppression abandonnée...");

                });


        });



    /**
     * Supprimer une bourse
     */

    $("body").on("click",".btn-supprimer-bourse",function(e){

        e.preventDefault();

        var id_bourse = $(this).data("id-bourse");


        alertify.confirm('Confirmation', 'Êtes-vous sûr de vouloir supprimer cette bourse ?',

                function() {

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $.post(app_url + "admin/ajax/deleteBourse", {id_bourse}, function(data, status2) {


                        alertify.success(data.message);

                        $(".ligne-tableau-bourse[data-id-bourse='"+id_bourse+"']").hide(500);

                    }, "json");
                }

                    ,
                function() {

                    alertify.error("Suppression abandonnée...");

                });


        });

});
