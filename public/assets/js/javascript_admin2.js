$(function(e){

    var app_url = $('meta[name="app_url"]').attr('content');


    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });


    var table_activites =   $("#table-activites").DataTable();
    var table_activites_dialog =   $("#table-list-activites").DataTable();

    /**
     * Selection des objectifs spécifiques à partir du projet
     */

    $("#projet_id_activite").change(function(e){


        var projet_id = $(this).val();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.get(app_url + "admin/ajax/getListObjectifSpecifiquesProjet", { projet_id }, function(data, status) {


            var html_options="";
            
            if(data.code_erreur == 0){


                var list_objectifs_specifiques = data.list_objectifs_specifiques;

                
                html_options="<option >Sélectionner un objectif spécifique</option>";
                
                for(var key in list_objectifs_specifiques ){
                    
                    
                    html_options+="<option value='"+list_objectifs_specifiques[key].id+"'>"+list_objectifs_specifiques[key].intitule+"</option>";
                }
                
            }
            $("#objectif_specifique_id_action").html(html_options);
        
            $("#objectif_specifique_id_action").selectpicker("refresh");

            $("#objectif_specifique_id_action").trigger("change");
            
        }, "json");
    });




    /**
     * Selection des activites et des acitivités à partir d'un objectif specifique
     */

    $("#objectif_specifique_id_action").on("change",function(e){


        var objectif_specifique_id_action = $(this).val();

        table_activites.clear().draw("false");
        
        if(objectif_specifique_id_action == null){

                alertify.warning("Choisissez d'abord un objectif");
        }
        else{

            //on met l'id de l'objectif sur le bouton d'ajout des actions
            $("#ajouter_action").attr("data-id-objectif-specifique", objectif_specifique_id_action);


            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });


            $.get(app_url + "admin/ajax/getListActionsObjectifSpecifique", { objectif_specifique_id_action }, function(data, status) {
    
    
    
                if(data.code_erreur == 0){
    
    
                    var list_actions = data.list_actions;
    
                
                    if(list_actions.length ==0){


                        alertify.error("Aucune action disponible pour le moment...");
                    }
                    else{

                        var compteur=1;
    
                for(var key in list_actions){
    
                    var html_ul_activites="<ul>";
    
                    var list_activites = list_actions[key].liste_activites;
                    
                    
                    for(var key2 in list_activites ){
                        
                        console.log(list_activites[key2].intitule);
    
                        html_ul_activites+="<li data-id-activite='"+list_activites[key2].id+"'> "+
                            "<span class='col '>"+
                                " <a href='#' class='lien-intitule-activite' data-id-activite='"+list_activites[key2].id+"' >"+list_activites[key2].intitule+"</a> "+
                            "</span>"+
                            "<span class='col mtop-20'>"+
                                " <a href='#' class='btn btn-outline-danger pull-right btn-supprimer-activite-bdd btn-sm' data-toggle='tooltip' title='Supprimer cette activité'  data-id-activite='"+list_activites[key2].id+"'>"+
                                    "<i class='fa fa-trash'></i>"
                                +"</a> "+
                                "&nbsp;"+
                                "<a href='#' class='btn-outline-warning btn-sm btn-edit-activite-intitule'  data-intitule-activite='"+list_activites[key2].intitule+"' data-id-activite='"+list_activites[key2].id+"' data-toggle='tooltip' title='modifier l\'intitulé de cette activité'>"+
                                    "<i class='fa fa-edit'></i>"+
                                "</a>"+
                            "</span>"+
                        "</li>";
                    }
                    
                    html_ul_activites+="</ul>";
    
                    table_activites.row.add([
                        compteur,
                        "<a href='#' class='mt-2 lien-intitule-action' data-id-action='"+list_actions[key].id+"'>"+list_actions[key].intitule+"</a>"+
                        "&nbsp;"+
                        "<a href='#' class='mt-2  btn-outline-warning btn-sm btn-edit-action-intitule'  data-intitule-action='"+list_actions[key].intitule+"' data-id-action='"+list_actions[key].id+"' data-toggle='tooltip' title='modifier l\'intitulé de cette action'>"+
                            "<i class='fa fa-edit'></i>"+
                        "</a>"+
                        "<br/>"+
                        "<span class='col mt-2'>"
                        +"<a href='#' class='btn bg-orange btn-sm btn-gerer-activite' data-id-action='"+list_actions[key].id+"' data-intitule-action='"+list_actions[key].intitule+"'> <i class='fa fa-plus-circle'>&nbsp;</i>Ajouter des activités</a> &nbsp;"
                        +"<a href='#' class='btn btn-outline-secondary btn-sm btn-supprimer-action ' data-id-action='"+list_actions[key].id+"' data-intitule-action='"+list_actions[key].intitule+"'> <i class='fa fa-trash'>&nbsp;</i>Supprimer cette action</a>"
                        +"</span>"
                        ,
                        html_ul_activites,
    
                        "<a href='"+list_actions[key].action_view_link+"' class='btn bg-green  btn-sm' data-toggle='tooltip' title='visualiser ces activités'> <i class='fa fa-eye'>&nbsp;</i></a>"
        
                    ]).draw("false");
    
                    compteur++;
                }

                    }
                    
    
    
                }
            
            }, "json");
        }
    });



    /**
     * Modal de activites
     */

    $("body").on("click",".btn-gerer-activite,#add_nouvelle_activite", function(e){


        var action_id = $(this).data("id-action");
        var action_intitule = $(this).data("intitule-action");


        $("#modal-specifier-activites").modal({
            "show": true,
            "backdrop": "static",
            "keyboard": false
        });

        $("#action_id").val(action_id);

        $("#title-dialog").text("Renseigner les activités de l'action : "+action_intitule);

    });


    /**
     * Controler la fermeture du dialog
     */

    $("#modal-specifier-activites").on("hide.bs.modal", function(e){

        e.preventDefault();
        

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.get(app_url + "admin/ajax/verifierSiActivitesEnregistrees", function(data, status) {
            
            
            if(data == 1){
                
                
                alertify.confirm('Confirmation', 'Êtes-vous sûr de vouloir fermer cette fenêtre ? Vos activités non enregistrées seront perdues',
                
                function() {
                    

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $.post(app_url + "admin/ajax/effacerSessionActivites", function(data2, status) {

                        window.location.reload();
                    });


                    }

                    ,
                    function() {
                    
                    
                });
            }
            else{

                window.location.reload();
            }
        
        });

        
    });


    /**
     * soumission formulaire objectifs spécifiques
     */

    $("#form-add-specifier-activites").on("submit", function(e){

        e.preventDefault();
        var intitule_activite = $("#activite").val();


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });


        $.post(app_url + "admin/ajax/mettreEnSessionActivite", { intitule_activite }, function(data, status) {

           
           if(data.code_erreur == 0){

                alertify.success(data.message)


                table_activites_dialog.row.add([
                    data.numero_ligne,
                    intitule_activite,
                    "<a href='#' class='btn btn-outline-primary btn btn-remove-activite-action' data-id-ligne='" + data.numero_ligne + "'> <i class='fa fa-trash'></i></a>"

                ]).draw("false");

                $("#activite").val("").focus();
           }
           else{
                    alertify.error(data.message)

           }
           


        }, "json");
    });


     /**
     * supprimer une ligne du tableau des activites
     */

    $("#table-list-activites tbody").on("click", ".btn-remove-activite-action", function(e) {

        e.preventDefault();

        var id_ligne = $(this).data("id-ligne");

        var parent_tr = $(this).parents('tr');


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.post(app_url + "admin/ajax/deleteActiviteDialog", { id_ligne }, function(data, status) {

            parent_tr.hide(500);

        }, "json");
    });


    /***
     * Enregistrer les actions dans la base de données
     */

    $("#save_activites").on("click", function(e){


        var action_id = $("#action_id").val();


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });


        $.post(app_url + "admin/ajax/enregistrerActivitesAction", { action_id }, function(data, status) {


            if(data.code_erreur == 0){

                alertify.success(data.message);
            }
            else{
                
                alertify.error(data.message);
            }
            
        }, "json");
    });



     /**
     * Supprimer Action depuis la base de données
     */

    
    $(document).on("click",".btn-supprimer-activite-bdd",function(e){

        e.preventDefault();

        var id_activite = $(this).data("id-activite");

        alertify.confirm('Confirmation', 'Êtes-vous sûr de vouloir supprimer cette activité ?',
                
                function() {
                    

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });


                    $.post(app_url + "admin/ajax/supprimerActiviteFromBaseDeDonnees", { id_activite }, function(data, status) {


                        if(data.code_erreur ==1){
            
                            alertify.error(data.message);
                        }
                        else{
                            
                            alertify.success(data.message);
                            
                            $("li[data-id-activite='"+id_activite+"']").hide(500);
                            
                        }
                    },"json");
                    
                }
                
                ,
                function() {
                    
                    alertify.error("Suppression abandonnée...");
                    
                });

    });


      /**
     * Supprimer Action depuis la base de données
     */

    
    $(document).on("click",".btn-supprimer-action",function(e){

        e.preventDefault();

        var id_action = $(this).data("id-action");

        var parent_tr = $(this).parents("tr");

        alertify.confirm('Confirmation', 'Êtes-vous sûr de vouloir supprimer cette action ? Cela supprimera aussi les acticités liées à cette action',
                
                function() {
                    
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $.post(app_url + "admin/ajax/supprimerActionFromBaseDeDonnees", { id_action }, function(data, status) {

                        if(data.code_erreur ==1){
            
                            alertify.error(data.message);
                        }
                        else{
                            
                            alertify.success(data.message);
                            parent_tr.hide(500);
                            
                        }
                    },"json");
                    
                }
                
                ,
                function() {
                    
                    alertify.error("Suppression abandonnée...");
                    
                });

    });


    /**
     * Ajouter de nouvelles actions
     */

    $("#ajouter_action").on("click", function(e){

        e.preventDefault();


        var objectif_specifique_id = $(this).data("id-objectif-specifique");
        
        if(objectif_specifique_id != "" && objectif_specifique_id != null){

            
            $("#modal-specifier-actions").modal({
                "show": true,
                "backdrop": "static",
                "keyboard": false
            });
    
            $("#objectif_specifique_id").val(objectif_specifique_id);
        }
        else{

            alertify.error("Veuillez sélectionner d'abord un objectif spécifique...");
        }



    });


     /**
     * Modal de edit de activite
     */

    $("body").on("click",".btn-edit-activite-intitule", function(e){


        e.preventDefault();

        var activite_id = $(this).data("id-activite");
        var activite_intitule = $(this).data("intitule-activite");


        $("#modal-edit-activite").modal({
            "show": true,
            "backdrop": "static",
            "keyboard": false
        });

        $("#activite_id_edit").val(activite_id);
        $("#activite_intitule_edit").val(activite_intitule);

        
    });

    /**
     * soumission du formulaire d'édition de l'activité
     */

    $("#form-edit-activite").on("submit", function(e){

        e.preventDefault();

        var activite_id_edit= $("#activite_id_edit").val();
        var activite_intitule_edit= $("#activite_intitule_edit").val();


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        
        $.post(app_url + "admin/ajax/editerIntituleActivite", { activite_id_edit,activite_intitule_edit }, function(data, status) {


            if(data.code_erreur == 0){

                alertify.success(data.message);

                $(".lien-intitule-activite[data-id-activite='"+activite_id_edit+"']").text(activite_intitule_edit);
            }
            else{
                
                alertify.error(data.message);
            }
            
        }, "json");
    })

});