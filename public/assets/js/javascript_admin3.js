$(function(e){


    var app_url = $('meta[name="app_url"]').attr('content');
    var table_partenaires2 =   $("#table-list-partenaires-accord2").DataTable();
    var table_etablissement2 =   $("#table-list-etablissements-accord-ajouter").DataTable();


    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });



     /**
     * Selection de projet par l'accord
     */

    $("#accord_id_action_index").change(function(e){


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

            $("#projet_id_action,#projet_id_activite").html(html_options);

            $("#projet_id_action,#projet_id_activite").selectpicker("refresh");

            $("#projet_id_action,,#projet_id_activite").trigger("change");

        }, "json");


    });


    /**
     * Recuperation des partenaires d'un accord
     */


    $("#accord_cooperation_id_projet").on("change",function(e){

        var accord_cooperation_id = $(this).val();


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.get(app_url + "admin/ajax/getListPartenairesAccord", { accord_cooperation_id }, function(data, status) {

            var partenaire_beninois = data.partenaire_beninois_accord;

            var html_zone_repartition =
            '<div class="col-12 col-sm-6 form-group ">'+
            '<label for="partenaire_beninois">Partenaire béninois</label> '+
            '<input type="text" readonly value="'+partenaire_beninois.nom_structure+'" class="form-control"/>'+
            "<input type='hidden' name='partenaire_beninois_accord' value='"+partenaire_beninois.id+"'/>"
            +"</div>";

            html_zone_repartition+= "<div class='col-12 col-sm-6 form-group '>"+
            "<label for='partenaire_beninois'>Part de l'institution (Pays)</label> "+
            "<div class='input-group'>"+
                "<input type='number' name='part_partenaire_beninois' value='0' class='form-control'/>"+
                "<div class='input-group-append'>"+
                    "<span class='input-group-text'>F CFA</span>"+
                "</div>"+
                "</div>"+
            "</div>";


            var list_partenaires = data.list_partenaires;
            var compteur = 1;

            for(var key in list_partenaires){


                var partenaire = list_partenaires[key];


                html_zone_repartition +=
                "<div class='col-12 col-sm-6 form-group '>"+
                "<label for=''>Partenaire "+ (compteur) +"</label> "+
                '<input type="text"readonly value="'+partenaire.nom_structure+'" class="form-control"/>'+
                "<input type='hidden' name='partenaires[]' value='"+partenaire.id+"'/>"
                +"</div>"+
                "<div class='col-12 col-sm-6 form-group '>"+
                    "<label for='partenaire_beninois'>Part du partenaire "+(compteur++)+"</label> "+
                    "<div class='input-group'>"+
                        "<input type='number' name='parts[]' value='0' class='form-control'/>"+
                    "<div class='input-group-append'>"+
                        "<span class='input-group-text'>F CFA</span>"+
                    "</div>"+
                "</div>"+
                "</div>";

            }

            html_zone_repartition +=
            "<div class='col-12 col-sm-6 form-group '>"+
            "<label for=''>Besoin de financement</label> "+
            '<input type="text"readonly value="Part du besoin en financement" class="form-control"/>'+
            "<input type='hidden' name='besoin_financement' value='Besoin en financement'/>"
            +"</div>"+
            "<div class='col-12 col-sm-6 form-group '>"+
                "<label for='partenaire_beninois'>Montant</label> "+
                "<div class='input-group'>"+
                    "<input type='number' name='part_besoin_en_financement' value='0' class='form-control'/>"+
                "<div class='input-group-append'>"+
                    "<span class='input-group-text'>F CFA</span>"+
                "</div>"+
            "</div>"+
            "</div>";

            // alert(html_zone_repartition);
            $("#zone_repartition_cout").html(html_zone_repartition);

        },"json");



    });




    /**
     * Ajouter de nouveaux partenaires à un accord
     */
    $("body").on("click", ".btn-add-partenaires-accord",function(e){

        e.preventDefault();
        var accord_cooperation_id =$(this).data("id-accord-cooperation");

        if(accord_cooperation_id != ""){


            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            //on efface la session de ses variables sur les partenaires d'accord
            $.post(app_url + "admin/ajax/effacerSessionPartenairesAccords", function(data2, status) {

            });

            $("#modal-add-partenaires-accords").modal({
                "show": true,
                "backdrop": "static",
                "keyboard": false
            });



            $('#accord_cooperation_id_add_partenaire').val(accord_cooperation_id);

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.get(app_url + "admin/ajax/getListePartenairesAccordsOptionsPartenairesModal", {accord_cooperation_id}, function(data, status) {

                var html = data.html_options;

                $("#partenaire_id_partenaire_dialog2").html(html);

            }, "json");
        }
        else{

            alertify.error("Veuillez sélectionner d'abord un accord de coopération...");
        }

    });



    /**
     * SOumission formulaires partenaire accord
     */

    $("#form-add-add-partenaires-accords").on("submit", function(e) {

        e.preventDefault();

        var id_partenaire = $("#partenaire_id_partenaire_dialog2").val();
        var date_signature = $("#date_signature2").val();
        var etape_accord = $("#etape_accord_add_partenaire").val();
        var information_additionnelle = $("#information_additionnelle").val();


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.get(app_url + "admin/ajax/saveListePartenairesAccord", { id_partenaire, date_signature, information_additionnelle, etape_accord }, function(data, status) {

            if (data.message !== "ok") {

                $("#zone_message_add_partenaire").html(
                    "<p class='alert text-center alert-danger'>" + data.message + "</p>"
                )
            } else {

                var partenaire = data.partenaire;

                console.log(partenaire);

                table_partenaires2.row.add([
                    partenaire.id,
                    partenaire.nom_structure,
                    partenaire.etape_accord.intitule,
                    partenaire.information_additionnelle,
                    partenaire.categorie_partenaire,
                    partenaire.type_partenaire,
                    data.date_signature,
                    "<a href='#' class='btn btn-outline-primary btn-remove-partenaire-accord' data-id-ligne='" + data.derniere_ligne + "' data-id-partenaire='" + partenaire.id + "'> <i class='fa fa-trash'></i></a>"

                ]).draw("false");
            }

        }, "json");

    });



    /**
     * Controler la fermeture du dialog
     */

    $("#modal-add-partenaires-accords").on("hide.bs.modal", function(e){

        e.preventDefault();


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.get(app_url + "admin/ajax/verifierPartenairesAccordsEnregistres", function(data, status) {


            if(data == 1){


                alertify.confirm('Confirmation', 'Êtes-vous sûr de vouloir fermer cette fenêtre ? Les partenaires d\'accord non enregistrés seront perdus...',

                function() {


                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $.post(app_url + "admin/ajax/effacerSessionPartenairesAccords", function(data2, status) {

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
     * Generation automatique du champ de saisie d'information sur l'étape de l'accord
     */

    $("#etape_accord_add_partenaire").change(function(e) {

        var id_etape = $(this).val();



        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.get(app_url + "admin/ajax/getEtapeAccordById", { id_etape }, function(data, status) {

            var etape_accord = data.etape_accord;

            var html_form = "";

            console.log(etape_accord.type_information_additionnelle);

            if (etape_accord.type_information_additionnelle == "oui_non") {

                html_form = "<label for='information_additionnelle'>Choisir une réponse </label>" +

                    "<select name='information_additionnelle' required id='information_additionnelle' data-live-search='true' class='form-control selectpickers show-tick' >" +
                    "<option value='oui'>Oui</option>" +
                    "<option value='non'>Non</option>" +
                    "</select>";
            } else if (etape_accord.type_information_additionnelle == "text") {

                html_form = "<label for='information_additionnelle'>Donnez la précision </label>" +
                    "<input type='text' name='information_additionnelle' required id='information_additionnelle' class='form-control'/>";
            } else if (etape_accord.type_information_additionnelle == "date") {

                html_form = "<label for='information_additionnelle'>Donnez la date </label>" +
                    "<input type='date' name='information_additionnelle' required id='information_additionnelle' class='form-control'/>";
            }


            $("#zone_dependant_etape_2").html(html_form);

        }, "json");
    });




    $("#save_partenaires_accords").on("click", function(e){


        var accord_cooperation_id = $("#accord_cooperation_id_add_partenaire").val();


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.post(app_url + "admin/ajax/savePartenairesAccord", { accord_cooperation_id }, function(data, status) {


            if(data.code_erreur == 1){

                alertify.error(data.message);
            }
            else{

                alertify.success(data.message);

                table_partenaires2.clear().draw("false");

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.get(app_url + "admin/ajax/getListePartenairesAccordsOptionsPartenairesModal", {accord_cooperation_id}, function(data2, status2) {

                    var html = data2.html_options;

                    $("#partenaire_id_partenaire_dialog2").html(html);

                }, "json");
            }

        },"json");


    });

    /**
     * Supprimer un partenaire d'un accord de coopération
     */

    $("body").on("click",".btn-supprimer-partenaire-accord",function(e){

        e.preventDefault();

        var accord_cooperation_id = $(this).data("id-accord-cooperation");
        var partenaire_id = $(this).data("id-partenaire");

        alertify.confirm('Confirmation', 'Êtes-vous sûr de vouloir supprimer ce partenaire ? Cela supprimera aussi les établissements cibles issus de ce partenaire. ',

                function() {


                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $.post(app_url + "admin/ajax/deletePartenaireFromAccordCooperation", {accord_cooperation_id,partenaire_id}, function(data, status2) {


                        alertify.success(data.message);

                        $(".li-partenaire-accord[data-id-accord-cooperation='"+accord_cooperation_id+"'][data-id-partenaire='"+partenaire_id+"']").hide(500);

                    }, "json");
                }

                    ,
                function() {

                    alertify.error("Suppression abandonnée...");

                });


        });


        /**
         * Gestion des établissements cibles à ajouter
         */

        /**
     * Modal de selection des établissements cibles
     */

    $("body").on("click",".btn-add-etablissements-cibles-accord",function(e) {

        e.preventDefault();

        var accord_cooperation_id = $(this).data("id-accord-cooperation");


        if(accord_cooperation_id ==""){

            alertify.error("L'accord de coopération concerné n'existe pas...");
        }
        else{


            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            //on efface la session de ses variables
          $.post(app_url + "admin/ajax/effacerSessionEtablissements", function(data2, status) {

          });


          $("#modal-ajouter-etablissements-cibles").modal({
              "show": true,
              "backdrop": "static",
              "keyboard": false
          });




          $("#accord_cooperation_id_ajouter_etabl_cible").val(accord_cooperation_id);

          $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

          $.get(app_url + "admin/ajax/getListePartenairesAccordsOptionsPourEtablissementsCiblesModalAddBDD", {accord_cooperation_id},  function(data, status) {

              var html = data.html_options;

              $("#partenaire_beninois_id_ajouter_cible").html(html);

          }, "json");


          $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

          $.get(app_url + "admin/ajax/getListEtablissementOptionsBDD", function(data, status) {

              var html = data.html_options;

              $("#etablissement_cible_ajouter").html(html);

          }, "json");
        }
    });


    /**
     * Chargement des ecoles en fonction du partenaire béninois choisi
     */

    $("#partenaire_beninois_id_ajouter_cible").change(function(e) {

        var id_partenaire = $(this).val();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.get(app_url + "admin/ajax/list-etablissement-partenaire", { id_partenaire }, function(data, status) {


            var list_etablissements = data.list_etablissements;

            console.log(list_etablissements);

            var list_options = "<option value=''>Tous les établissements</option>";

            for (var key in list_etablissements) {

                var etablissement = list_etablissements[key];

                list_options += "<option value='" + etablissement.id + "'>" + etablissement.nom_structure + "</option>";
            }

            $("#etablissement_cible_ajouter").html(list_options);
        }, "json");

    });



     /**
     * SOumission formulaires etablissements cibles accord
     */

    $("#form-add-ajouter-etablissements-cibles").on("submit", function(e) {

        e.preventDefault();

        var id_etablissement = $("#etablissement_cible_ajouter").val();
        var partenaire_id = $("#partenaire_beninois_id_ajouter_cible").val();
        var appellation = $("#appellation_ajouter_cible").val();


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.post(app_url + "admin/ajax/saveListeEtablissementsCibleAccord", { partenaire_id, id_etablissement, appellation }, function(data, status) {


            if (data.message !== "ok") {

                $("#zone_message2_cible").html(
                    "<p class='alert text-center alert-danger'>" + data.message + "</p>"
                )
            } else {

                $("#zone_message2_cible").empty();

                var etablissement = data.etablissement;


                console.log(etablissement.nom_structure);

                table_etablissement2.row.add([
                    // (etablissement.id ==0) ? etablissement.id:"#",
                    etablissement.nom_structure!== undefined ? etablissement.nom_structure:"Tous les établissements",
                    (etablissement.partenaire_affilie != null )?etablissement.partenaire_affilie.nom_structure:"Tous les partenaires" ,
                    etablissement.appellation,
                    "<a href='#' class='btn btn-outline-primary btn-remove-etablissement-cible-accord' data-id-ligne='" + data.derniere_ligne + "'> <i class='fa fa-trash'></i></a>"

                ]).draw("false");
            }

        }, "json");

    });


    /**
     * supprimer une ligne du tableau des etablissements cibles à l'accord
     */

    $("#table-list-etablissements-accord-ajouter tbody").on("click", ".btn-remove-etablissement-cible-accord", function(e) {

        e.preventDefault();

        var id_ligne = $(this).data("id-ligne");

        var parent_tr = $(this).parents('tr');

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.post(app_url + "admin/ajax/deleteEtablissementCibleAccord", { id_ligne }, function(data, status) {

            parent_tr.hide(500);

        }, "json");
    });


    /**
     * Controler la fermeture du dialog
     */

    $("#modal-ajouter-etablissements-cibles").on("hide.bs.modal", function(e){

        e.preventDefault();


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.get(app_url + "admin/ajax/verifierEtablissementsEnregistres", function(data, status) {


            if(data == 1){


                alertify.confirm('Confirmation', 'Êtes-vous sûr de vouloir fermer cette fenêtre ? Les établissements cibles non enregistrés seront perdus...',

                function() {

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $.post(app_url + "admin/ajax/effacerSessionEtablissements", function(data2, status) {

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
     * Enregistrer les établissements cibles
     */

    $("#save_etablissements_cibles").on("click", function(e){


        var accord_cooperation_id = $("#accord_cooperation_id_ajouter_etabl_cible").val();


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });


        $.post(app_url + "admin/ajax/saveEtablissementsCiblesBDD", {accord_cooperation_id}, function(data, status) {

            if(data.code_erreur == 1){

                alertify.error(data.message);
            }
            else{

                alertify.success(data.message);

                table_etablissement2.clear().draw("false");

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.get(app_url + "admin/ajax/getListePartenairesAccordsOptionsPourEtablissementsCiblesModalAddBDD", {accord_cooperation_id},  function(data, status) {

                    var html = data.html_options;

                    $("#partenaire_beninois_id_ajouter_cible").html(html);

                }, "json");


                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });


                $.get(app_url + "admin/ajax/getListEtablissementOptionsBDD", function(data, status) {

                    var html = data.html_options;

                    $("#etablissement_cible_ajouter").html(html);

                }, "json");
            }
        });
    });


    /**
     * Supprimer un établissement cible d'un accord de coopération
     */

    $("body").on("click",".btn-supprimer-etablissement-cible",function(e){

        e.preventDefault();

        var accord_cooperation_id = $(this).data("id-accord-cooperation");
        var partenaire_id = $(this).data("id-partenaire");
        var etablissement_cible_id = $(this).data("id-etablissement-cible");

        alertify.confirm('Confirmation', 'Êtes-vous sûr de vouloir supprimer cet établissement cible ?',

                function() {

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });


                    $.post(app_url + "admin/ajax/deleteEtablissementCibleFromAccordCooperation", {accord_cooperation_id,partenaire_id,etablissement_cible_id}, function(data, status2) {


                        alertify.success(data.message);

                        $(".li-etablissement-cible[data-id-accord-cooperation='"+accord_cooperation_id+"'][data-id-partenaire='"+partenaire_id+"'][data-id-etablissement-cible='"+etablissement_cible_id+"']").hide(500);

                    }, "json");
                }

                    ,
                function() {

                    alertify.error("Suppression abandonnée...");

                });


        });



});
