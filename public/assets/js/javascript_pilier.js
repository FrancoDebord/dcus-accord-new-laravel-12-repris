$(function(e){


    var app_url = $('meta[name="app_url"]').attr('content');

    /**
     * Créer une nouvelle étape
     */

    $("#creer-pilier").on("click", function(e){


        // $('#action_etape').val("create");
        $(".active_pilier").removeAttr("checked");
        $("#intitule_pilier").val("").focus();
        $("#id_pilier").val("");

        $("#modal-creer-modify-pilier").modal(
            {
                "show":true,
                "keyboard" : false,
                "backdrop" : "static"
            }
        );
    });



    $("body").on("click", ".btn-change-pilier",function(e){

        var id_pilier = $(this).data("id-pilier");
        var intitule = $(this).data("intitule");
        var active_pilier = $(this).data("active");


        $("#intitule_pilier").val(intitule).focus();
        $("#id_pilier").val(id_pilier);

        if(active_pilier == "oui"){

            $("#active_pilier_oui").attr("checked",true);
        }
        else{

            $("#active_pilier_non").attr("checked",true);
        }

        $("#modal-creer-modify-pilier").modal(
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

    $("#form-creer-modify-pilier").on("submit", function(e){

        e.preventDefault();

        var id = $("#id_pilier").val();
        var intitule_pilier = $("#intitule_pilier").val();
        var active = $('#active_pilier_oui').is(":checked")?"oui":"non";


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.post(app_url + "admin/ajax/create-or-update-pilier", {id, intitule_pilier,active},  function(data, status2) {

            if(data.code_erreur === 0){

                alertify.success("Pilier créé ou modifié avec succès...");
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

    $("body").on("click", ".btn-activer-desactiver-pilier",function(e){

        e.preventDefault();


        var id = $(this).data("id-pilier");
        var active = $(this).data("active");

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.post(app_url + "admin/ajax/activer-or-desactiver-pilier", {id, active},  function(data, status2) {

            if(data.code_erreur === 0){

                alertify.success("Etat de l'Pilier modifié avec succès...");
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

    $("body").on("click", ".btn-supprimer-pilier",function(e){

        e.preventDefault()
        var id = $(this).data("id-pilier");
        var intitule_pilier= $(this).data("intitule-pilier");

        alertify.confirm('Confirmation', 'Êtes-vous sûr de vouloir supprimer le pilier :  <strong>'+intitule_pilier+'</strong> ?',

                    function() {

                        $.ajaxSetup({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            }
                        });

                        $.post(app_url + "admin/ajax/supprimer-pilier", {id}, function(data, status2) {

                            if(data.code_erreur === 0){

                                alertify.success("Pilier supprimé avec succès...");

                            }
                            else{
                                alertify.error("Pilier non supprimé. Une erreur s'est produite. Veuillez reessayer...");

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
