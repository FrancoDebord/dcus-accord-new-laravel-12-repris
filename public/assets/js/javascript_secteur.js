$(function(e){


    var app_url = $('meta[name="app_url"]').attr('content');

    /**
     * Créer une nouvelle étape
     */

    $("#creer-secteur").on("click", function(e){


        // $('#action_etape').val("create");
        $(".active_secteur").removeAttr("checked");
        $("#intitule_secteur").val("").focus();
        $("#id_secteur").val("");

        $("#modal-creer-modify-secteur").modal(
            {
                "show":true,
                "keyboard" : false,
                "backdrop" : "static"
            }
        );
    });



    $("body").on("click", ".btn-change-secteur",function(e){

        var id_secteur = $(this).data("id-secteur");
        var intitule = $(this).data("intitule");
        var active_secteur = $(this).data("active");


        $("#intitule_secteur").val(intitule).focus();
        $("#id_secteur").val(id_secteur);

        if(active_secteur == "oui"){

            $("#active_secteur_oui").attr("checked",true);
        }
        else{

            $("#active_secteur_non").attr("checked",true);
        }

        $("#modal-creer-modify-secteur").modal(
            {
                "show":true,
                "keyboard" : false,
                "backdrop" : "static"
            }
        );
    });



    /**
     * soumission du formulaire de secteur
     */

    $("#form-creer-modify-secteur").on("submit", function(e){

        e.preventDefault();

        var id = $("#id_secteur").val();
        var intitule_secteur = $("#intitule_secteur").val();
        var active = $('#active_secteur_oui').is(":checked")?"oui":"non";


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.post(app_url + "admin/ajax/create-or-update-secteur", {id, intitule_secteur,active},  function(data, status2) {

            if(data.code_erreur === 0){

                alertify.success("Secteur créé ou modifié avec succès...");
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

    $("body").on("click", ".btn-activer-desactiver-secteur",function(e){

        e.preventDefault();


        var id = $(this).data("id-secteur");
        var active = $(this).data("active");

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.post(app_url + "admin/ajax/activer-or-desactiver-secteur", {id, active},  function(data, status2) {

            if(data.code_erreur === 0){

                alertify.success("Etat du secteur modifié avec succès...");
                window.location.reload();
            }
            else{

                alertify.error("L'opération ne s'est pas bien passée...");
            }

        }, "json");

    });


    /**
     * Supprimer un secteur
     */

    $("body").on("click", ".btn-supprimer-secteur",function(e){

        e.preventDefault()
        var id = $(this).data("id-secteur");
        var intitule_secteur= $(this).data("intitule-secteur");

        alertify.confirm('Confirmation', 'Êtes-vous sûr de vouloir supprimer le Secteur :  <strong>'+intitule_secteur+'</strong> ?',

                    function() {

                        $.ajaxSetup({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            }
                        });

                        $.post(app_url + "admin/ajax/supprimer-secteur", {id}, function(data, status2) {

                            if(data.code_erreur === 0){

                                alertify.success("Secteur supprimé avec succès...");

                            }
                            else{
                                alertify.error("Secteur non supprimé. Une erreur s'est produite. Veuillez reessayer...");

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
