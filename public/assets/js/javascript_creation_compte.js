$(function(e){


    var app_url = $('meta[name="app_url"]').attr('content');


    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    /**
     * Selection des établissements selon l'université
     */

    $("#universite_id_creation_compte").on("change", function(e){

        var id_partenaire_id_list_js = $(this).val();


        $.get(app_url + "ajax/list-etablissement-partenaire-creation-compte", { id_partenaire_id_list_js }, function(data, status) {

            console.log(data);

            if(data.message =="ok"){

                var list_etablissements = data.list_etablissements;

                var options = "<option value=''>--Sélectionner une structure-- </option>";

                for (var i=0,c=list_etablissements.length; i<c; i++){

                    console.log(list_etablissements);

                        var option = "<option value='"+list_etablissements[i].id+"'>"+list_etablissements[i].nom_structure+" </option>";

                        options += option;
                }

                $("#structure_affiliee_id_creation_compte").html(options);
                $("#structure_affiliee_id_creation_compte").selectpicker("refresh");
            }

        }, "json");


    });


});