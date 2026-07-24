$(function(e){


    var app_url = $('meta[name="app_url"]').attr('content');

    /**
     * Créer une nouvelle étape
     */

    $("#creer-odd").on("click", function(e){


        // $('#action_etape').val("create");
        $(".active_odd").removeAttr("checked");
        $("#intitule_odd").val("").focus();
        $("#id_odd").val("");

        $("#modal-creer-modify-odd").modal(
            {
                "show":true,
                "keyboard" : false,
                "backdrop" : "static"
            }
        );
    });



    $("body").on("click", ".btn-change-odd",function(e){

        var id_odd = $(this).data("id-odd");
        var intitule = $(this).data("intitule");
        var active_odd = $(this).data("active");


        $("#intitule_odd").val(intitule).focus();
        $("#id_odd").val(id_odd);

        if(active_odd == "oui"){

            $("#active_odd_oui").attr("checked",true);
        }
        else{

            $("#active_odd_non").attr("checked",true);
        }

        $("#modal-creer-modify-odd").modal(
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

    $("#form-creer-modify-odd").on("submit", function(e){

        e.preventDefault();

        var id = $("#id_odd").val();
        var intitule_objectif = $("#intitule_odd").val();
        var active = $('#active_odd_oui').is(":checked")?"oui":"non";


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.post(app_url + "admin/ajax/create-or-update-odd", {id, intitule_objectif,active},  function(data, status2) {

            if(data.code_erreur === 0){

                alertify.success("Odd créé ou modifié avec succès...");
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

    $("body").on("click", ".btn-activer-desactiver-odd",function(e){

        e.preventDefault();


        var id = $(this).data("id-odd");
        var active = $(this).data("active");

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.post(app_url + "admin/ajax/activer-or-desactiver-odd", {id, active},  function(data, status2) {

            if(data.code_erreur === 0){

                alertify.success("Etat de l'Odd modifié avec succès...");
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

    $("body").on("click", ".btn-supprimer-odd",function(e){

        e.preventDefault()
        var id = $(this).data("id-odd");
        var intitule_odd= $(this).data("intitule-odd");

        alertify.confirm('Confirmation', 'Êtes-vous sûr de vouloir supprimer l\'ODD :  <strong>'+intitule_odd+'</strong> ?',

                    function() {

                        $.ajaxSetup({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            }
                        });

                        $.post(app_url + "admin/ajax/supprimer-odd", {id}, function(data, status2) {

                            if(data.code_erreur === 0){

                                alertify.success("Odd supprimé avec succès...");

                            }
                            else{
                                alertify.error("Odd non supprimé. Une erreur s'est produite. Veuillez reessayer...");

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
