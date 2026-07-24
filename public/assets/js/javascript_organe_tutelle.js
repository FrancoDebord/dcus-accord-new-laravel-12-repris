$(function(e){


    var app_url = $('meta[name="app_url"]').attr('content');

    /**
     * Créer une nouvelle étape
     */

    $("#creer-organe-tutelle").on("click", function(e){


        // $('#action_etape').val("create");
        $(".active_organe").removeAttr("checked");
        $("#intitule_organe").val("").focus();
        $("#id_organe").val("");

        $("#modal-creer-modify-organe-tutelle").modal(
            {
                "show":true,
                "keyboard" : false,
                "backdrop" : "static"
            }
        );
    });



    $("body").on("click", ".btn-change-organe-tutelle",function(e){

        var id_organe = $(this).data("id-organe-tutelle");
        var intitule = $(this).data("intitule");
        var active_organe = $(this).data("active");


        $("#intitule_organe").val(intitule).focus();
        $("#id_organe").val(id_organe);

        if(active_organe == "oui"){

            $("#active_organe_oui").attr("checked",true);
        }
        else{

            $("#active_organe_non").attr("checked",true);
        }

        $("#modal-creer-modify-organe-tutelle").modal(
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

    $("#form-creer-modify-organe-tutelle").on("submit", function(e){

        e.preventDefault();

        var id = $("#id_organe").val();
        var intitule_organe = $("#intitule_organe").val();
        var active = $('#active_organe_oui').is(":checked")?"oui":"non";


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.post(app_url + "admin/ajax/create-or-update-organe-tutelle", {id, intitule_organe,active},  function(data, status2) {

            if(data.code_erreur === 0){

                alertify.success("Organe de tutelle créé ou modifié avec succès...");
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

    $("body").on("click", ".btn-activer-desactiver-organe-tutelle",function(e){

        e.preventDefault();


        var id = $(this).data("id-organe-tutelle");
        var active = $(this).data("active");

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.post(app_url + "admin/ajax/activer-or-desactiver-organe-tutelle", {id, active},  function(data, status2) {

            if(data.code_erreur === 0){

                alertify.success("Etat de l'organe de tutelle modifié avec succès...");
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

    $("body").on("click", ".btn-supprimer-organe-tutelle",function(e){

        e.preventDefault()
        var id = $(this).data("id-organe-tutelle");
        var intitule_organe= $(this).data("intitule-organe-tutelle");

        alertify.confirm('Confirmation', 'Êtes-vous sûr de vouloir supprimer l\'organe :  <strong>'+intitule_organe+'</strong> ?',

                    function() {

                        $.ajaxSetup({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            }
                        });

                        $.post(app_url + "admin/ajax/supprimer-organe-tutelle", {id}, function(data, status2) {

                            if(data.code_erreur === 0){

                                alertify.success("Organe de tutelle supprimé avec succès...");

                            }
                            else{
                                alertify.error("Organe de tutelle non supprimé. Une erreur s'est produite. Veuillez reessayer...");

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
