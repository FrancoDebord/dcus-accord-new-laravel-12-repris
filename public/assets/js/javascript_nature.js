$(function(e){


    var app_url = $('meta[name="app_url"]').attr('content');

    /**
     * Créer une nouvelle étape
     */

    $("#creer-nature").on("click", function(e){


        // $('#action_etape').val("create");
        $(".active_nature").removeAttr("checked");
        $("#intitule_nature").val("").focus();
        $("#id_nature").val("");

        $("#modal-creer-modify-nature").modal(
            {
                "show":true,
                "keyboard" : false,
                "backdrop" : "static"
            }
        );
    });



    $("body").on("click", ".btn-change-nature",function(e){

        var id_nature = $(this).data("id-nature");
        var intitule = $(this).data("intitule");
        var active_nature = $(this).data("active");


        $("#intitule_nature").val(intitule).focus();
        $("#id_nature").val(id_nature);

        if(active_nature == "oui"){

            $("#active_nature_oui").attr("checked",true);
        }
        else{

            $("#active_nature_non").attr("checked",true);
        }

        $("#modal-creer-modify-nature").modal(
            {
                "show":true,
                "keyboard" : false,
                "backdrop" : "static"
            }
        );
    });



    /**
     * soumission du formulaire de etape
     */

    $("#form-creer-modify-nature").on("submit", function(e){

        e.preventDefault();

        var id = $("#id_nature").val();
        var intitule_nature = $("#intitule_nature").val();
        var active = $('#active_nature_oui').is(":checked")?"oui":"non";


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.post(app_url + "admin/ajax/create-or-update-nature-accord", {id, intitule_nature,active},  function(data, status2) {

            if(data.code_erreur === 0){

                alertify.success("Nature créée ou modifiée avec succès...");
                window.location.reload();
            }
            else{

                alertify.error("L'opération ne s'est pas bien passée...");
            }

        }, "json");


    });


    /**
     * Activer ou désactiver
     */

    $("body").on("click", ".btn-activer-desactiver-nature",function(e){

        e.preventDefault();


        var id = $(this).data("id-nature");
        var active = $(this).data("active");

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.post(app_url + "admin/ajax/activer-or-desactiver-nature-accord", {id, active},  function(data, status2) {

            if(data.code_erreur === 0){

                alertify.success("Etat de la nature modifié avec succès...");
                window.location.reload();
            }
            else{

                alertify.error("L'opération ne s'est pas bien passée...");
            }

        }, "json");

    });


    /**
     * Supprimer une étape d'accord
     */

    $("body").on("click", ".btn-supprimer-nature",function(e){

        e.preventDefault()
        var id = $(this).data("id-nature");
        var intitule_nature= $(this).data("intitule-nature");

        alertify.confirm('Confirmation', 'Êtes-vous sûr de vouloir supprimer la nature :  <strong>'+intitule_nature+'</strong> ?',

                    function() {

                        $.ajaxSetup({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            }
                        });

                        $.post(app_url + "admin/ajax/supprimer-nature-accord", {id}, function(data, status2) {

                            if(data.code_erreur === 0){

                                alertify.success("Nature d'accord supprimée avec succès...");

                            }
                            else{
                                alertify.error("Nature d'accord non supprimée. Une erreur s'est produite. Veuillez reessayer...");

                            }

                            window.location.reload();

                        }, "json");
                    }

                        ,
                    function() {

                        alertify.error("Suppression abandonnée...");

                    });



    });
});
