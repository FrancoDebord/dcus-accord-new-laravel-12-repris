
$(function(e){


    var app_url = $('meta[name="app_url"]').attr('content');


    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });


    var table_taches_programmees =   $("#table-taches-programmees").DataTable();

    /**
     * Selection de projet par l'accord
     */

    $("#accord_id_tache").change(function(e){


        var accord_id = $(this).val();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.get(app_url + "admin/ajax/getProjetListParAccordId", { accord_id }, function(data, status) {


            var html_options="";
            

            var all_projets = data.all_projets;

            
            html_options="<option value=''>Sélectionner un projet</option>";
            
            for(var key in all_projets ){
                
                
                html_options+="<option value='"+all_projets[key].id+"'>"+all_projets[key].intitule_projet+"</option>";
            }
            
            $("#projet_id_tache").html(html_options);
        
            $("#projet_id_tache").selectpicker("refresh");

            $("#projet_id_tache").trigger("change");
            
        }, "json");


    });


    /**
     * Selection des objectifs spécifiques à partir du projet
     */

    $("#projet_id_tache").change(function(e){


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

                
                html_options="<option value=''>Sélectionner un objectif spécifique</option>";
                
                for(var key in list_objectifs_specifiques ){
                    
                    
                    html_options+="<option value='"+list_objectifs_specifiques[key].id+"'>"+list_objectifs_specifiques[key].intitule+"</option>";
                }
                
            }
            $("#objectif_specifique_id_tache").html(html_options);
        
            $("#objectif_specifique_id_tache").selectpicker("refresh");

            $("#objectif_specifique_id_tache").trigger("change");
            
        }, "json");
    });




    /**
     * Selection des actions à partir d'un objectif spécifique
     */

    $("#objectif_specifique_id_tache").change(function(e){


        var objectif_specifique_id = $(this).val();


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.get(app_url + "admin/ajax/getListActionsObjectifSpecifiqueTache", { objectif_specifique_id }, function(data, status) {


            var html_options="";
            
            if(data.code_erreur == 0){


                var list_actions = data.list_actions;

                
                html_options="<option value='' >Sélectionner une action</option>";
                
                for(var key in list_actions ){
                    
                    
                    html_options+="<option value='"+list_actions[key].id+"'>"+list_actions[key].intitule+"</option>";
                }
                
            }
            $("#action_id_tache").html(html_options);
        
            $("#action_id_tache").selectpicker("refresh");

            $("#action_id_tache").trigger("change");
            
        }, "json");
    });


    /**
     * Selection des activités à partir d'une action
     */

    $("#action_id_tache").change(function(e){


        var action_id = $(this).val();


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.get(app_url + "admin/ajax/getListActivitesAction", { action_id }, function(data, status) {


            var html_options="";
            
            if(data.code_erreur == 0){


                var list_activites = data.list_activites;

                
                html_options="<option value=''>Sélectionner une activité</option>";
                
                for(var key in list_activites ){
                    
                    
                    html_options+="<option value='"+list_activites[key].id+"'>"+list_activites[key].intitule+"</option>";
                }
                
            }
            $("#activite_id_tache, #activite_id_tache_form").html(html_options);
        
            $("#activite_id_tache,#activite_id_tache_form").selectpicker("refresh");

            $("#activite_id_tache,#activite_id_tache_form").trigger("change");
            
        }, "json");
    });




    /**
     * conversion de la valeur de range en double
     */

    $("#pourcentage_execution,#pourcentage_execution2").change(function(e){

        $("#textInput,#textInput2").val($(this).val());

        if($(this).val() == 100){

            $('#etat_execution,#etat_execution2').selectpicker("val","terminé");
        }
        else if($(this).val() < 100){
            
            $('#etat_execution,#etat_execution2').selectpicker("val","en cours");
        }

    });
    $("#textInput,#textInput2").keyup(function(e){

        $("#pourcentage_execution,#pourcentage_execution2").val($(this).val());

        $("#pourcentage_execution,#pourcentage_execution2").trigger("change");

    });


    /**
     * Mise en session de l'id de l'activité sur le formulaire
     */
    $("#activite_id_tache_form").change(function(e){

        var activite_id = $(this).val();

        $("#activite_obj_spec_id").val( activite_id);

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.post(app_url + "admin/ajax/mettreEnSessionActiviteSelectionnee", { activite_id }, function(data, status) {

        },"json");


    });




    /**
     * recuperation des taches par l'activité
     */
    $("#activite_id_tache").change(function(e){

        var activite_id = $(this).val();


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.get(app_url + "admin/ajax/getListTachesActivite", { activite_id }, function(data, status) {


            table_taches_programmees.clear();


            if(data.code_erreur == 0){

                var list_taches = data.list_taches;

                var compteur=1;

                for(var key in list_taches){

                    table_taches_programmees.row.add([
                        compteur++,
                        '<a href="'+list_taches[key].url_show+'" class="mt-2 lien-intitule-tache" data-id-tache="'+ list_taches[key].id+'">'+
                        list_taches[key].intitule+
                    '</a>'+
                    '&nbsp;'+
                    '<a href="#" class="mt-2  btn-outline-warning btn-sm btn-edit-tache-intitule" '+
                        'data-id-tache="{{ $tache->id }}" data-intitule-tache="'+ list_taches[key].intitule+'" '+
                        'data-toggle="tooltip" title="modifier l\'intitulé de cette tâche">' +
                        '<i class="fa fa-edit"></i> '+
                    '</a>',

                    
                        list_taches[key].cout,
                        list_taches[key].source_financement,
                        list_taches[key].date_debut,
                        list_taches[key].date_fin,
                        list_taches[key].structure_associee.intitule_organe,
                        list_taches[key].structure_responsable.intitule_organe,
                        list_taches[key].mode_passation,
                        // list_taches[key].activite_concernee.intitule,
                        list_taches[key].pourcentage_execution+"%",
                        list_taches[key].etat_execution,
                        '<a href="'+list_taches[key].url_edit+'" '+
                            ' class="btn bg-orange btn-sm mt-1" data-toggle="tooltip"'+
                            ' title="Modifier cette tâche"> '+
                            ' <i class="fa fa-edit"></i>'+
                        '</a>'+
                        '<a href="#" class="btn bg-red btn-supprimer-tache btn-sm mt-1" '+
                            'data-id-tache="'+list_taches[key].id+'" data-toggle="tooltip" '+
                            ' title="Supprimer cette tâche">'+
                            '<i class="fa fa-trash"></i>'+
                        '</a>'+

                        '<a href="'+list_taches[key].url_show+'" class="btn bg-green btn-sm " data-toggle="tooltip" '+
                            'title="Visualiser cette tâche"> '+
                            '<i class="fa fa-eye"></i>'+
                        '</a>'
        
                    ]).draw("false");
                }
            }
        },"json");


    });



    $(document).on("click",".btn-supprimer-tache",function(e){

        e.preventDefault();

        var id_tache = $(this).data("id-tache");

        alertify.confirm('Confirmation', 'Êtes-vous sûr de vouloir supprimer cette tâche ?',
                
                function() {
                    

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $.post(app_url + "admin/ajax/supprimerTacheBaseDeDonnees", { id_tache }, function(data, status) {


                        if(data.code_erreur ==1){
            
                            alertify.error(data.message);
                        }
                        else{
                            
                            alertify.success(data.message);
                            
                            $("tr[data-id-tache='"+id_tache+"']").hide(500);
                            
                        }
                    },"json");
                    
                }
                
                ,
                function() {
                    
                    alertify.error("Suppression abandonnée...");
                    
                });

    });





    /**
     * Modal de edit de tache
     */

    $("body").on("click",".btn-edit-tache-intitule", function(e){


        e.preventDefault();

        var tache_id = $(this).data("id-tache");
        var tache_intitule = $(this).data("intitule-tache");


        $("#modal-edit-tache").modal({
            "show": true,
            "backdrop": "static",
            "keyboard": false
        });

        $("#tache_id_edit").val(tache_id);
        $("#tache_intitule_edit").val(tache_intitule);

        
    });
    
    
    /**
     * soumission du formulaire d'édition de la tâche
     */
    
    $("#form-edit-tache").on("submit", function(e){
        
        e.preventDefault();
        
        var tache_id_edit= $("#tache_id_edit").val();
        var tache_intitule_edit= $("#tache_intitule_edit").val();
        
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.post(app_url + "admin/ajax/editerIntituleATache", { tache_id_edit,tache_intitule_edit }, function(data, status) {
            
            
            if(data.code_erreur == 0){
                
                alertify.success(data.message);
                
                $(".lien-intitule-tache[data-id-tache='"+tache_id_edit+"']").text(tache_intitule_edit);
            }
            else{
                
                alertify.error(data.message);
            }
            
        }, "json");
    });
    
    
    /**
     * Modal de modifier evolution  de tache
     */
    
    $("body").on("click", ".modifier_niveau_execution_tache", function(e){
    
    
        e.preventDefault();
    
        var tache_id = $(this).data("id-tache");
        var pourcentage_execution = $(this).attr("data-pourcentage-execution-tache");
        var etat_execution = $(this).attr("data-etat-execution-tache");


    
        $("#modal-modifier-pourcentage-execution-tache").modal({
            "show": true,
            "backdrop": "static",
            "keyboard": false
        });
    
        $("#tache_id_edit").val(tache_id);
        $("#pourcentage_execution2,#textInput2").val(pourcentage_execution);
        $("#etat_execution2").selectpicker("val",etat_execution);
    
        
    });


    /**
     * soumission du formulaire d'édition de la tâche
     */
    
    $("#form-modifier-pourcentage-execution-tache").on("submit", function(e){
        
        e.preventDefault();
        
        var tache_id_edit= $("#tache_id_edit").val();
        var pourcentage_execution= $("#pourcentage_execution2").val();
        var etat_execution= $("#etat_execution2").val();
        

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        
        $.post(app_url + "admin/ajax/modifierPourcentageExecutionTache", { tache_id_edit,etat_execution,pourcentage_execution }, function(data, status) {
            
            
            if(data.code_erreur == 0){
                
                alertify.success(data.message);
                
                $("a[data-pourcentage-execution-tache][data-id-tache='"+tache_id_edit+"']").attr("data-pourcentage-execution-tache",pourcentage_execution);
                $("a[data-etat-execution-tache][data-id-tache='"+tache_id_edit+"']").attr("data-etat-execution-tache",etat_execution);


                $(".pourcentage_execution_tache[data-id-tache='"+tache_id_edit+"']").text(pourcentage_execution+"%");
                $(".etat_execution_tache[data-id-tache='"+tache_id_edit+"']").text(etat_execution);
            }
            else{
                
                alertify.error(data.message);
            }
            
        }, "json");
    })
    
});
