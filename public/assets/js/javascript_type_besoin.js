var app_url = $('meta[name="app_url"]').attr('content');


    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });


    $("#creer-type-besoin-par-defaut").on("click", function(e){

        e.preventDefault();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.post(app_url + "admin/ajax/type-besoin/create", function(data, status) {

            alertify.success(data.message)
        }, "json");
    });



    $("#creer-type-besoin").on("click", function(e){


        // $('#action_etape').val("create");
        $(".active_besoin").removeAttr("checked");
        $("#libelle_besoin").val("").focus();
        $("#id_type_besoin").val("");

        $("#modal-creer-modify-type-besoin").modal(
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

     $("#form-creer-modify-type-besoin").on("submit", function(e){

        e.preventDefault();

        var id = $("#id_type_besoin").val();
        var libelle_besoin = $("#libelle_besoin").val();
        var active_besoin = $('#active_besoin_oui').is(":checked")?"oui":"non";


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.post(app_url + "admin/ajax/create-or-update-type-besoin", {id, libelle_besoin,active_besoin},  function(data, status2) {

            if(data.code_erreur === 0){

                alertify.success("Type de besoin créé ou modifié avec succès...");
                window.location.reload();
            }
            else{

                alertify.error("L'opération ne s'est pas bien passée...");
            }

        }, "json");


    });



    $("body").on("click", ".btn-change-type_besoin",function(e){

        var id_type_besoin = $(this).data("id-type_besoin");
        var libelle_besoin = $(this).data("intitule");
        var active_besoin = $(this).data("active");


        $("#libelle_besoin").val(libelle_besoin).focus();
        $("#id_type_besoin").val(id_type_besoin);

        if(active_besoin == "oui"){

            $("#active_besoin_oui").attr("checked",true);
        }
        else{

            $("#active_besoin_non").attr("checked",true);
        }

        $("#modal-creer-modify-type-besoin").modal(
            {
                "show":true,
                "keyboard" : false,
                "backdrop" : "static"
            }
        );
    });



     /**
     * Activer ou désactiver
     */

      $("body").on("click", ".btn-activer-desactiver-type_besoin",function(e){

        e.preventDefault();


        var id = $(this).data("id-type_besoin");
        var active = $(this).data("active");

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.post(app_url + "admin/ajax/activer-or-desactiver-type-besoin", {id, active},  function(data, status2) {

            if(data.code_erreur === 0){

                alertify.success("Etat du type de besoin modifié avec succès...");
                window.location.reload();
            }
            else{

                alertify.error("L'opération ne s'est pas bien passée...");
            }

        }, "json");

    });


    /**
     * Supprimer un type de besoin
     */

     $("body").on("click", ".btn-supprimer-type_besoin",function(e){

        e.preventDefault()
        var id = $(this).data("id-type_besoin");
        var libelle_besoin= $(this).data("intitule-type_besoin");

        alertify.confirm('Confirmation', 'Êtes-vous sûr de vouloir supprimer le type de besoin :  <strong>'+libelle_besoin+'</strong> ?',

                    function() {

                        $.ajaxSetup({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            }
                        });

                        $.post(app_url + "admin/ajax/supprimer-type-besoin", {id}, function(data, status2) {

                            if(data.code_erreur === 0){

                                alertify.success("Type de besoin supprimé avec succès...");

                            }
                            else{
                                alertify.error("Type de besoin non supprimé. Une erreur s'est produite. Veuillez reessayer...");

                            }

                            window.location.reload();

                        }, "json");
                    }

                        ,
                    function() {

                        alertify.error("Suppression abandonnée...");

                    });



    });



