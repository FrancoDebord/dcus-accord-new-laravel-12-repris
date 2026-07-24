$(function(e){


    var app_url = $('meta[name="app_url"]').attr('content');

    /**
     * Créer une nouvelle étape
     */

    $("#creer-etape").on("click", function(e){


        // $('#action_etape').val("create");
        $(".active_use").removeAttr("checked");
        $("#intitule_etape").val("").focus();
        $("#id_etape").val("");

        var dd = document.getElementById('information_additionnelle');
        dd.selectedIndex = 0;

        $("#modal-creer-modify-etape").modal(
            {
                "show":true,
                "keyboard" : false,
                "backdrop" : "static"
            }
        );
    });



    $("body").on("click", ".btn-change-etape",function(e){

        var id_etape = $(this).data("id-etape");
        var intitule = $(this).data("intitule");
        var active_use = $(this).data("active");
        var information_additionnelle = $(this).data("type-info");

        // $('#action_etape').val("edit");
        $("#intitule_etape").val(intitule).focus();
        $("#id_etape").val(id_etape);

        if(active_use == "oui"){

            $("#active_use_oui").attr("checked",true);
        }
        else{

            $("#active_use_non").attr("checked",true);
        }

        var dd = document.getElementById('information_additionnelle');
        var trouve = false;

        for (var i = 0; i < dd.options.length; i++) {

            if (dd.options[i].value === information_additionnelle) {
                dd.selectedIndex = i;
                trouve = true;

                break;
            }
        }

        //si rien ne correspond, on remet l'option 0 à selected par defaut
        if (trouve === false)
        {
            dd.selectedIndex = 0;
        }

        $("#modal-creer-modify-etape").modal(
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

    $("#form-creer-modify-etape").on("submit", function(e){

        e.preventDefault();

        var id = $("#id_etape").val();
        var intitule = $("#intitule_etape").val();
        var type_information_additionnelle = $("#information_additionnelle").val();
        var active_use = $('#active_use_oui').is(":checked")?"oui":"non";


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.post(app_url + "admin/ajax/create-or-update-etape-accord", {id, intitule,type_information_additionnelle,active_use},  function(data, status2) {

            if(data.code_erreur === 0){

                alertify.success("Etape créée ou modifiée avec succès...");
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

    $("body").on("click", ".btn-activer-desactiver",function(e){

        e.preventDefault();

        var id = $(this).data("id-etape");
        var active_use = $(this).data("active");

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.post(app_url + "admin/ajax/activer-or-desactiver-etape-accord", {id, active_use},  function(data, status2) {

            if(data.code_erreur === 0){

                alertify.success("Etat de l'étape modifié avec succès...");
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

    $("body").on("click", ".btn-supprimer-etape",function(e){

        e.preventDefault();
        var id = $(this).data("id-etape");
        var intitule_etape= $(this).data("intitule-etape");

        alertify.confirm('Confirmation', 'Êtes-vous sûr de vouloir supprimer l\'étape :  <strong>'+intitule_etape+'</strong> ?',

                    function() {

                        $.ajaxSetup({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            }
                        });

                        $.post(app_url + "admin/ajax/supprimer-etape-accord", {id}, function(data, status2) {

                            if(data.code_erreur === 0){

                                alertify.success("Etape supprimée avec succès...");

                            }
                            else{
                                alertify.error("Etape non supprimée. Une erreur s'est produite. Veuillez reessayer...");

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
