$(function(e){


    var app_url = $('meta[name="app_url"]').attr('content');

    /**
     * Créer une nouvelle étape
     */

    $("#creer-objectif-plan-strategique").on("click", function(e){


        // $('#action_etape').val("create");
        $(".active_obj_plan").removeAttr("checked");
        $("#intitule_objectif").val("").focus();
        $("#id_obj_plan").val("");

        $("#modal-creer-modify-obj-plan").modal(
            {
                "show":true,
                "keyboard" : false,
                "backdrop" : "static"
            }
        );
    });



    $("body").on("click", ".btn-change-objectif-plan",function(e){

        var id_nature = $(this).data("id-objectif-plan");
        var intitule = $(this).data("intitule");
        var active_obj_plan = $(this).data("active");


        $("#intitule_objectif").val(intitule).focus();
        $("#id_obj_plan").val(id_nature);

        if(active_obj_plan == "oui"){

            $("#active_obj_oui").attr("checked",true);
        }
        else{

            $("#active_obj_non").attr("checked",true);
        }

        $("#modal-creer-modify-obj-plan").modal(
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

    $("#form-creer-modify-obj-plan").on("submit", function(e){

        e.preventDefault();

        var id = $("#id_obj_plan").val();
        var intitule = $("#intitule_objectif").val();
        var active = $('#active_obj_oui').is(":checked")?"oui":"non";


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.post(app_url + "admin/ajax/create-or-update-obj-plan", {id, intitule,active},  function(data, status2) {

            if(data.code_erreur === 0){

                alertify.success("Objectif du plan stratégique créé ou modifié avec succès...");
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

    $("body").on("click", ".btn-activer-desactiver-objectif-plan",function(e){

        e.preventDefault();


        var id = $(this).data("id-objectif-plan");
        var active = $(this).data("active");

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.post(app_url + "admin/ajax/activer-or-desactiver-obj-plan", {id, active},  function(data, status2) {

            if(data.code_erreur === 0){

                alertify.success("Etat de l'objectif modifié avec succès...");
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

    $("body").on("click", ".btn-supprimer-objectif-plan",function(e){

        e.preventDefault()
        var id = $(this).data("id-objectif-plan");
        var intitule_obj= $(this).data("intitule-objectif-plan");

        alertify.confirm('Confirmation', 'Êtes-vous sûr de vouloir supprimer l\'objectif :  <strong>'+intitule_obj+'</strong> ?',

                    function() {

                        $.ajaxSetup({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            }
                        });

                        $.post(app_url + "admin/ajax/supprimer-obj-plan", {id}, function(data, status2) {

                            if(data.code_erreur === 0){

                                alertify.success("Objectif du plan stratégique supprimé avec succès...");

                            }
                            else{
                                alertify.error("Objectif du plan stratégique non supprimé. Une erreur s'est produite. Veuillez reessayer...");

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
