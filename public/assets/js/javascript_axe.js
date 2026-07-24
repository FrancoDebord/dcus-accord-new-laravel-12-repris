$(function(e){


    var app_url = $('meta[name="app_url"]').attr('content');

    /**
     * Créer une nouvelle étape
     */

    $("#creer-axe").on("click", function(e){


        // $('#action_etape').val("create");
        $(".active_axe").removeAttr("checked");
        $("#intitule_axe").val("").focus();
        $("#id_axe").val("");

        $("#modal-creer-modify-axe").modal(
            {
                "show":true,
                "keyboard" : false,
                "backdrop" : "static"
            }
        );
    });



    $("body").on("click", ".btn-change-axe",function(e){

        var id_axe = $(this).data("id-axe");
        var intitule = $(this).data("intitule");
        var active_axe = $(this).data("active");


        $("#intitule_axe").val(intitule).focus();
        $("#id_axe").val(id_axe);

        if(active_axe == "oui"){

            $("#active_axe_oui").attr("checked",true);
        }
        else{

            $("#active_axe_non").attr("checked",true);
        }

        $("#modal-creer-modify-axe").modal(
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

    $("#form-creer-modify-axe").on("submit", function(e){

        e.preventDefault();

        var id = $("#id_axe").val();
        var intitule_axe = $("#intitule_axe").val();
        var active = $('#active_axe_oui').is(":checked")?"oui":"non";


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.post(app_url + "admin/ajax/create-or-update-axe", {id, intitule_axe,active},  function(data, status2) {

            if(data.code_erreur === 0){

                alertify.success("Axe créé ou modifié avec succès...");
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

    $("body").on("click", ".btn-activer-desactiver-axe",function(e){

        e.preventDefault();


        var id = $(this).data("id-axe");
        var active = $(this).data("active");

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.post(app_url + "admin/ajax/activer-or-desactiver-axe", {id, active},  function(data, status2) {

            if(data.code_erreur === 0){

                alertify.success("Etat de l'Axe modifié avec succès...");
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

    $("body").on("click", ".btn-supprimer-axe",function(e){

        e.preventDefault()
        var id = $(this).data("id-axe");
        var intitule_axe= $(this).data("intitule-axe");

        alertify.confirm('Confirmation', 'Êtes-vous sûr de vouloir supprimer l\'axe :  <strong>'+intitule_axe+'</strong> ?',

                    function() {

                        $.ajaxSetup({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            }
                        });

                        $.post(app_url + "admin/ajax/supprimer-axe", {id}, function(data, status2) {

                            if(data.code_erreur === 0){

                                alertify.success("Axe supprimé avec succès...");

                            }
                            else{
                                alertify.error("Axe non supprimé. Une erreur s'est produite. Veuillez reessayer...");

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
