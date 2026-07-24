$(function() {


    var app_url = $('meta[name="app_url"]').attr('content');


    $('#intitule_role').editableSelect({ effects: 'slide' });

    $("#create-role").on("click", function(e){

        e.preventDefault();

        $("#modal-creer-role-user").modal(
            {
                "show":true,
                "keyboard" : false,
                "backdrop" : "static"
            }
        );
    });


    //cocher ou decocher les droits

    // $(".right-checkbox ").on("click",function(e){


    //     var role_name = $(this).data("role");
    //     var object = $(this).data("object");
    //     var object_definition = $(this).data("object-definition");
    //     var right = $(this).data("right");
    //     var etat_clique = $(this).is(":checked");


    //     $.ajaxSetup({
    //         headers: {
    //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    //         }
    //     });

    //     $.post(app_url + "admin/parametrages/gerer-utilisateur/mettre-en-session-droit-clique", {role_name,object,object_definition,right,etat_clique}, function(data, status2) {


    //     }, "json");

    // });



    $("#reinitialiser_droits").on("click", function(e){

        e.preventDefault();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.post(app_url + "admin/parametrages/gerer-utilisateur/detruire-session-droits",  function(data, status2) {


            window.location.reload();
        }, "json");


    });


    /**
     * onchange de #intitule_role_form
     */
    $("#intitule_role_form").change(function(e){


        var intitule_role = $(this).val();

        var route = app_url + "admin/parametrages/gerer-utilisateur/create-user-role?intitule_role="+intitule_role;

        window.location.href = route;
    });



    /**
     * attribuer les roles aux utilisateurs
     */

    $("body").on("click",".btn-attribuer-role",function(e){

        e.preventDefault();
        var id_user =$(this).data("user");
        var user_name =$(this).data("user-name");

        $("#attribuer_role_id_user").val(id_user);

        $("#titre_dialog_attribuer_droit").text("Attribuer ou modifier un rôle à : "+user_name);

        $("#modal-attribuer-role-user").modal(
            {
                "show":true,
                "keyboard" : false,
                "backdrop" : "static"
            }
        );
    });


    /**
     * Soumission du formulaire
     */
    $("#form-attribuer-role").on("submit", function(e){

        e.preventDefault();

        var user_id = $("#attribuer_role_id_user").val();
        var role_id = $("#attribuer_droit_intitule_role").val();


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.post(app_url + "admin/ajax/parametrages/attribuer-droit", {user_id, role_id},  function(data, status2) {

            if(data.message =="ok"){

                alertify.success("Droit bien attribué...");
                window.location.reload();
            }

        }, "json");


    });



    /**
     * Retirer un rôle à un utilisateur
     */

    $("body").on("click",".btn-retirer-droit",function(e){

        e.preventDefault();

        var user_id = $(this).data("user");
        var user_name = $(this).data("user-name");
        var role_id = $(this).data("role");
        var role_name = $(this).data("role-name");

        alertify.confirm('Confirmation', 'Êtes-vous sûr de vouloir rétirer le rôle <strong>'+role_name+'</strong> à l\'utilisateur <strong>'+user_name+'</strong> ?',

                function() {

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $.post(app_url + "admin/ajax/parametrages/retirer-role", {user_id, role_id}, function(data, status2) {

                        if(data.message == "ok"){

                            alertify.success("Rôle retiré avec succès...");

                        }
                        else{
                            alertify.error("Rôle non retiré. Une erreur s'est produite. Veuillez reessayer...");

                        }

                        window.location.reload();

                    }, "json");
                }

                    ,
                function() {

                    alertify.error("Suppression abandonnée...");

                });


    });


        /**
         * Modifier user name
         */

        $(".btn-modifier-user-name").on("click", function(e){

            e.preventDefault();

            var user_name = $(this).data("user-name");
            var user_id = $(this).data("user");

            $("#titre_dialog_modifier_user_name").text("Modifier le nom de l'utilisateur : "+user_name+"");

            $("#user_name_edit").val(user_name);
            $("#user_id_edit").val(user_id);

            $("#modal-modifier-user-name").modal(
                {
                    "show":true,
                    "keyboard" : false,
                    "backdrop" : "static"
                }
            );

        });


        /**
         * Soumission du formulaire
         */

        $("#form-modifier-user-name").on("submit", function(e){

            e.preventDefault();

            var user_id = $("#user_id_edit").val();
            var user_name = $("#user_name_edit").val();

            $.post(app_url + "admin/ajax/parametrages/modifier-nom", {user_id, user_name}, function(data, status2) {

                if(data.message == "ok"){

                    alertify.success("Nom modifié avec succès...");

                }
                window.location.reload();

            }, "json");

        });



        /**
         * Soumission du formulaire
         */

        $("body").on("click",".btn-activer-desactiver-compte",function(e){

            e.preventDefault();

            var user_id = $(this).data("user");

            $.post(app_url + "admin/ajax/parametrages/activer-desactiver-compte", {user_id}, function(data, status2) {

                if(data.message == "ok"){

                    alertify.success("L'état du compte changé avec succès...");

                }
                window.location.reload();

            }, "json");

        });



        /**
         * Supprimer un compte utilisateur
         */

         $("body").on("click",".btn-supprimer-compte",function(e){

            e.preventDefault();

            var user_id = $(this).data("user");
            var user_name = $(this).data("user-name");

            alertify.confirm('Confirmation', 'Êtes-vous sûr de vouloir supprimer le compte de :  <strong>'+user_name+'</strong> ?',

                    function() {

                        $.ajaxSetup({
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            }
                        });

                        $.post(app_url + "admin/ajax/parametrages/supprimer-compte", {user_id}, function(data, status2) {

                            if(data.message == "ok"){

                                alertify.success("Compte supprimé avec succès...");

                            }
                            else{
                                alertify.error("Compte non supprimé. Une erreur s'est produite. Veuillez reessayer...");

                            }

                            window.location.reload();

                        }, "json");
                    }

                        ,
                    function() {

                        alertify.error("Suppression abandonnée...");

                    });


        });


        /**
         * Cocher tout/Decocher tout des droits de lecture
         */
        $('.activer_desactiver_btn_lecture').on('click',function(e){

            e.stopImmediatePropagation();

            var texte = $(".activer_desactiver_btn_lecture").html();


            var btn = $(".activer_desactiver_btn_lecture");
            if(texte =="Cocher tout"){
                
                $('.lecture-checkbox').attr("checked",true);
                btn.html("Décocher tout");
                }else{

                    $('.lecture-checkbox').removeAttr("checked");
                   btn.html("Cocher tout");
                }

                // $('.lecture-checkbox').trigger("click");
        });


        /**
         * Cocher tout/Decocher tout des droits de creation
         */
        $('.activer_desactiver_btn_creation').on('click',function(e){

            e.stopImmediatePropagation();

            var texte = $(".activer_desactiver_btn_creation").html();

            var btn = $(".activer_desactiver_btn_creation");
            if(texte =="Cocher tout"){
                
                $('.creation-checkbox').attr("checked",true);
                btn.html("Décocher tout");
                }else{

                    $('.creation-checkbox').removeAttr("checked");
                   btn.html("Cocher tout");
                }
        });

        /**
         * Cocher tout/Decocher tout des droits d'édition
         */
        $('.activer_desactiver_btn_edition').on('click',function(e){

            e.stopImmediatePropagation();

            var texte = $(".activer_desactiver_btn_edition").html();

            var btn = $(".activer_desactiver_btn_edition");
            if(texte =="Cocher tout"){
                
                $('.edition-checkbox').attr("checked",true);
                btn.html("Décocher tout");
                }else{

                    $('.edition-checkbox').removeAttr("checked");
                   btn.html("Cocher tout");
                }
        });

        /**
         * Cocher tout/Decocher tout des droits d'édition
         */
        $('.activer_desactiver_btn_suppression').on('click',function(e){

            e.stopImmediatePropagation();

            var texte = $(".activer_desactiver_btn_suppression").html();

            var btn = $(".activer_desactiver_btn_suppression");
            if(texte =="Cocher tout"){
                
                $('.suppression-checkbox').attr("checked",true);
                btn.html("Décocher tout");
                }else{

                    $('.suppression-checkbox').removeAttr("checked");
                   btn.html("Cocher tout");
                }
        });
});
