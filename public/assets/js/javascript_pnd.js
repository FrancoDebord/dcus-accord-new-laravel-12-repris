$(function(e){


    var app_url = $('meta[name="app_url"]').attr('content');

    /**
     * Créer une nouvelle étape
     */

    $("#creer-pnd").on("click", function(e){


        // $('#action_etape').val("create");
        $(".active_pnd").removeAttr("checked");
        $("#intitule_pnd").val("").focus();
        $("#id_pnd").val("");

        $("#modal-creer-modify-pnd").modal(
            {
                "show":true,
                "keyboard" : false,
                "backdrop" : "static"
            }
        );
    });



    $("body").on("click", ".btn-change-pnd",function(e){

        var id_pnd = $(this).data("id-pnd");
        var intitule = $(this).data("intitule");
        var active_pnd = $(this).data("active");


        $("#intitule_pnd").val(intitule).focus();
        $("#id_pnd").val(id_pnd);

        if(active_pnd == "oui"){

            $("#active_pnd_oui").attr("checked",true);
        }
        else{

            $("#active_pnd_non").attr("checked",true);
        }

        $("#modal-creer-modify-pnd").modal(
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

    $("#form-creer-modify-pnd").on("submit", function(e){

        e.preventDefault();

        var id = $("#id_pnd").val();
        var intitule_pnd = $("#intitule_pnd").val();
        var active = $('#active_pnd_oui').is(":checked")?"oui":"non";


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.post(app_url + "admin/ajax/create-or-update-pnd", {id, intitule_pnd,active},  function(data, status2) {

            if(data.code_erreur === 0){

                alertify.success("PND créé ou modifié avec succès...");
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

    $("body").on("click", ".btn-activer-desactiver-pnd",function(e){

        e.preventDefault();


        var id = $(this).data("id-pnd");
        var active = $(this).data("active");

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.post(app_url + "admin/ajax/activer-or-desactiver-pnd", {id, active},  function(data, status2) {

            if(data.code_erreur === 0){

                alertify.success("Etat de l'PND modifié avec succès...");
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

    $("body").on("click", ".btn-supprimer-pnd",function(e){

        e.preventDefault()
        var id = $(this).data("id-pnd");
        var intitule_pnd= $(this).data("intitule-pnd");

        alertify.confirm('Confirmation', 'Êtes-vous sûr de vouloir supprimer le PND :  <strong>'+intitule_pnd+'</strong> ?',

                    function() {

                        $.ajaxSetup({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            }
                        });

                        $.post(app_url + "admin/ajax/supprimer-pnd", {id}, function(data, status2) {

                            if(data.code_erreur === 0){

                                alertify.success("PND supprimé avec succès...");

                            }
                            else{
                                alertify.error("PND non supprimé. Une erreur s'est produite. Veuillez reessayer...");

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
