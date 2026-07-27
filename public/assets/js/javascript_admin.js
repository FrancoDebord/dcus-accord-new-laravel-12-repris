$(function(e) {



    if( /Android|webOS|iPhone|iPad|iPod|BlackBerry/i.test(navigator.userAgent) ) {
        $('.selectpicker').selectpicker('mobile');
        }


    // $(".table").DataTable();
    $("#table-list-participant").DataTable();

    $("#table-accord").DataTable();

    $("#table-accord-resultats").DataTable(
        {
        dom: 'Bfrtip',
        buttons: [
            'copyHtml5',
            'excelHtml5',
            // 'csvHtml5',
            // 'pdfHtml5',
            {
                extend: 'pdfHtml5',
                orientation: 'landscape',
                pageSize: 'LEGAL',
                charset: 'utf-8',
                text : "Exporter en PDF",
                filename:"Point des accords de coopération",
                customize: function ( doc ) {
                    doc['footer']=(function(page, pages) {
                        return {
                        columns: [
                        
                        {
                        alignment: 'center',
                        text: [
                        { text: page.toString(), italics: true },
                        ' sur ',
                        { text: pages.toString(), italics: true }
                        ]
                        }
                        ],
                        margin: [10, 0]
                        }
                        });
                    
                }
            
            },
            {
                extend: 'csv',
                text: 'Exporter CSV',
                charset: 'utf-8',
                extension: '.csv',
                fieldSeparator: ';',
                fieldBoundary: '',
                filename: 'Point des accords',
                bom: true
            }
        ]
    } 
    );

    $("#table-list-partenaires").DataTable();
    $("#list-structures-affiliees").DataTable();
    $("#list-activites-hors-projet").DataTable();
    $("#table-projets-details").DataTable();

    var table_partenaires =   $("#table-list-partenaires-accord").DataTable();
    var table_etablissement =   $("#table-list-etablissements-accord").DataTable();
    var table_objectifs_specifiques =   $("#table-list-objectifs-specifiques").DataTable();
    var table_objectifs_specifiques2 =   $("#table-list-objectifs-specifiques2").DataTable();
    var table_resultats_attendus=   $("#table-list-resultats-attendus").DataTable();
    var table_resultats_attendus2=   $("#table-list-resultats-attendus2").DataTable();
    var table_actions =   $("#table-list-actions").DataTable();
    // $('.summernote').summernote();

    var app_url = $('meta[name="app_url"]').attr('content');


    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });



    /**
     * Suppression de partenaire
     */
    $("body").on("click", ".btn-supprimer-partenaire", function(e) {

        e.preventDefault();


        var id_partenaire = $(this).data("id-partenaire");

        alertify.confirm('Confirmation', 'Êtes-vous sûr de vouloir supprimer ce partenaire ?',

            function() {

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.post(app_url + "admin/ajax/deletePartenaire", { id_partenaire }, function(data, status) {

                    alertify.success(data.message)
                    $(".ligne-tableau-partenaire[data-id-partenaire='" + id_partenaire + "']").hide(500);
                }, "json");

            }

            ,
            function() {
                alertify.error('Suppression abandonnée..')
            });


    });

    /**
     * nom structure keyup
     */
    $('.slugify').keyup(function(e) {

        var texte = $(this).val();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.post(app_url + "admin/ajax/slugify", { texte }, function(data, status) {

            $(".slug-element").val(data);

        }, "text");
    });


    /**
     *
     * Suppression de structures affiliées aux partenaires
     */

    $("body").on("click", ".btn-supprimer-structure", function(e) {

        e.preventDefault();

        var id_structure = $(this).data("id-structure");

        alertify.confirm('Confirmation', 'Êtes-vous sûr de vouloir supprimer cette structure ?',

            function() {


                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.post(app_url + "admin/ajax/deleteStructureAffiliee", { id_structure }, function(data, status) {

                    alertify.success(data.message)
                    $(".ligne-tableau-structure-partenaire[data-id-structure='" + id_structure + "']").hide(500);
                }, "json");

            }

            ,
            function() {
                alertify.error('Suppression abandonnée..')
            });


    });


    /**
     * Chargement des ecoles en fonction du partenaire béninois choisi
     */

    $("#partenaire_beninois_id").on("change", function(e) {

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

            $("#etablissement_cible").html(list_options);
        }, "json");


    });



    /**
     * Modal pour selectionner les partenaires
     */

    $("#select-partenaires").on("click", function(e) {

        e.preventDefault();


        $("#modal-select-partenaires").modal({
            "show": true,
            "backdrop": "static",
            "keyboard": false
        });


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.get(app_url + "admin/ajax/getListePartenairesAccordsOptionsPartenairesModal", function(data, status) {

            var html = data.html_options;

            $("#partenaire_id_partenaire_dialog").html(html);

        }, "json");
    });



    /**
     * SOumission formulaires partenaire accord
     */

    $("#form-add-select-partenaires").on("submit", function(e) {

        e.preventDefault();

        var id_partenaire = $("#partenaire_id_partenaire_dialog").val();
        var date_signature = $("#date_signature").val();
        var etape_accord = $("#etape_accord").val();
        var information_additionnelle = $("#information_additionnelle").val();


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.get(app_url + "admin/ajax/saveListePartenairesAccord", { id_partenaire, date_signature, information_additionnelle, etape_accord }, function(data, status) {

            if (data.message !== "ok") {

                $("#zone_message").html(
                    "<p class='alert text-center alert-danger'>" + data.message + "</p>"
                )
            } else {

                var partenaire = data.partenaire;

                console.log(partenaire);

                table_partenaires.row.add([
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
     * supprimer une ligne du tableau des partenaires à l'accord
     */

    $("#table-list-partenaires-accord tbody").on("click", ".btn-remove-partenaire-accord", function(e) {

        e.preventDefault();

        var id_partenaire = $(this).data("id-partenaire");
        var id_ligne = $(this).data("id-ligne");

        var parent_tr = $(this).parents('tr');


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.post(app_url + "admin/ajax/deletePartenaireAccord", { id_partenaire, id_ligne }, function(data, status) {

            parent_tr.hide(500);

        }, "json");
    });


    /**
     * Modal de selection des établissements cibles
     */

    $("#select-etablissements-cibles").on("click",function(e) {

        e.preventDefault();


        $("#modal-select-etablissements").modal({
            "show": true,
            "backdrop": "static",
            "keyboard": false
        });


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.get(app_url + "admin/ajax/getListePartenairesAccordsOptionsPourEtablissementsCiblesModal", function(data, status) {

            var html = data.html_options;

            $("#partenaire_beninois_id").html(html);

        }, "json");

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.get(app_url + "admin/ajax/getListEtablissementOptions", function(data, status) {

            var html = data.html_options;

            $("#etablissement_cible").html(html);

        }, "json");
    });




    /**
     * SOumission formulaires etablissements cibles accord
     */

    $("#form-add-select-etablissements").on("submit",function(e) {

        e.preventDefault();

        var id_etablissement = $("#etablissement_cible").val();
        var partenaire_id = $("#partenaire_beninois_id").val();
        var appellation = $("#appellation").val();


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.post(app_url + "admin/ajax/saveListeEtablissementsCibleAccord", { partenaire_id, id_etablissement, appellation }, function(data, status) {

            if (data.message !== "ok") {

                $("#zone_message2").html(
                    "<p class='alert text-center alert-danger'>" + data.message + "</p>"
                )
            } else {

                $("#zone_message2").empty();

                var etablissement = data.etablissement;


                console.log(etablissement.nom_structure);

                table_etablissement.row.add([
                    (etablissement.id ==0) ? etablissement.id:"#",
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

    $("#table-list-etablissements-accord tbody").on("click", ".btn-remove-etablissement-cible-accord", function(e) {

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
     * on ecoute la fermeture de la boite de dialog de modification ou d'ajout de tuile
     *pour rafraichir la page
     */

    $("#modal-select-etablissements").on("hide.bs.modal", function(e) {

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.get(app_url + "admin/ajax/getListEtablissementsCiblesAccordsUL", function(data, status) {

            var html = data.html_ul;

            $("#zone_liste_etablissements_cibles").html(html);

        }, "json");
    });




    $("#modal-select-partenaires").on("hide.bs.modal", function(e) {

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.get(app_url + "admin/ajax/getListPartenairesAccordsUL", function(data, status) {

            var html = data.html_ul;

            $("#zone_listes_partenaires").html(html);

        }, "json");

        $("#modal-select-etablissements").trigger("hide.bs.modal")
    });


    /**
     * Generation automatique du champ de saisie d'information sur l'étape de l'accord
     */

    $("#etape_accord").on("change", function(e) {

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


            $("#zone_dependant_etape").html(html_form);

        }, "json");
    });


    /**
     * Mise en session du partenaire beninois choisi
     */

    $("#partenaire_beninois_id_enregistrement_accord").on("change", function(e) {

        var partenaire_beninois = $(this).val();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.post(app_url + "admin/ajax/mettreEnSessionPartenaireBeninois", { partenaire_beninois }, function(data, status) {

            var etablissement_partenaire_beninois = data.etablissement_partenaire_beninois;

            console.log(etablissement_partenaire_beninois);

            var html_options="<option value=''>Tous les établissements</option>";

            for(var key in etablissement_partenaire_beninois){

                html_options+="<option value='"+etablissement_partenaire_beninois[key].id+"'>"+etablissement_partenaire_beninois[key].nom_structure+"</option>";
            }

            $("#etablissement_partenaire_beninois").html(html_options).selectpicker("refresh");

        }, "json");


    });


    /**
     * Suppression de accord de coopération
     */
    $("body").on("click", ".btn-supprimer-accord", function(e) {

        e.preventDefault();


        var id_accord = $(this).data("id-accord-cooperation");

        alertify.confirm('Confirmation', 'Êtes-vous sûr de vouloir supprimer cet accord de coopération ?',

            function() {

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.post(app_url + "admin/accord-cooperation/" + id_accord, { _method: "DELETE" }, function(data, status) {

                    alertify.success("Accord supprimé...")
                    $(".ligne-tableau-accord[data-id-accord-cooperation='" + id_accord + "']").hide(500);
                }, "json");

            }

            ,
            function() {
                alertify.error('Suppression abandonnée..')
            });


    });



 /**
     * Modal pour selectionner les partenaires
     */

    $("#specifier-resultats-attendus").on("click", function(e) {

        e.preventDefault();


        $("#modal-specifier-resultat-attendu").modal({
            "show": true,
            "backdrop": "static",
            "keyboard": false
        });

    });


    /**
     * soumission formulaire objectifs spécifiques
     */

    $("#form-add-specifier-resultat-attendu").on("submit",function(e){

        e.preventDefault();
        var intitule_resultat = $("#resultat_attendu").val();


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });


        $.post(app_url + "admin/ajax/mettreEnSessionResultatAttendu", { intitule_resultat }, function(data, status) {


            if(data.code_erreur == 0){

                alertify.success(data.message)


                table_resultats_attendus.row.add([
                    data.numero_ligne,
                    intitule_resultat,
                    "<a href='#' class='btn btn-outline-primary btn-remove-resultat-attendu' data-id-ligne='" + data.numero_ligne + "'> <i class='fa fa-trash'></i></a>"

                ]).draw("false");

                $("#resultat_attendu").val("").focus();
            }
            else{
                    alertify.error(data.message)

            }



        }, "json");
    });


     /**
     * Fermeture du modal de objectifs spécifiques
     */

    $("#modal-specifier-resultat-attendu").on("hide.bs.modal", function(e) {

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });


        $.get(app_url + "admin/ajax/getListResultatsAttendusUL", function(data, status) {

            var html = data.html_ul;

            $("#zone_resultats_attendus").html(html);

        }, "json");

    });


     /**
     * supprimer une ligne du tableau des objectifs spécifiques
     */

    $("#table-list-resultats-attendus tbody").on("click", ".btn-remove-resultat-attendu", function(e) {

        e.preventDefault();

        var id_ligne = $(this).data("id-ligne");

        var parent_tr = $(this).parents('tr');


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });


        $.post(app_url + "admin/ajax/deleteResultatAttendu", { id_ligne }, function(data, status) {

            parent_tr.hide(500);

        }, "json");
    });




 /**
     * Modal pour selectionner les objectifs spécifiques
     */

    $("#specifier-objectif-specifique").on("click", function(e) {

        e.preventDefault();


        $("#modal-specifier-objectif-specifique").modal({
            "show": true,
            "backdrop": "static",
            "keyboard": false
        });

    });

    /**
     * soumission formulaire objectifs spécifiques
     */

    $("#form-add-specifier-objectif-specifique").on("submit",function(e){

        e.preventDefault();
        var intitule_objectif = $("#objectif_specifique").val();


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.post(app_url + "admin/ajax/mettreEnSessionObjectifSpecifique", { intitule_objectif }, function(data, status) {


            if(data.code_erreur == 0){

                alertify.success(data.message)


                table_objectifs_specifiques.row.add([
                    data.numero_ligne,
                    intitule_objectif,
                    "<a href='#' class='btn btn-outline-primary btn-remove-objectif-specifique' data-id-ligne='" + data.numero_ligne + "'> <i class='fa fa-trash'></i></a>"

                ]).draw("false");

                $("#objectif_specifique").val("").focus();
           }
           else{
                    alertify.error(data.message)

           }



        }, "json");
    });


    /**
     * Fermeture du modal de objectifs spécifiques
     */

    $("#modal-specifier-objectif-specifique").on("hide.bs.modal", function(e) {

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });


        $.get(app_url + "admin/ajax/getListObjectifsSpecifiquesUL", function(data, status) {

            var html = data.html_ul;

            $("#zone_objectifs_specifiques").html(html);

        }, "json");

    });


    /**
     * supprimer une ligne du tableau des objectifs spécifiques
     */

    $("#table-list-objectifs-specifiques tbody").on("click", ".btn-remove-objectif-specifique", function(e) {

        e.preventDefault();

        var id_ligne = $(this).data("id-ligne");

        var parent_tr = $(this).parents('tr');



        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.post(app_url + "admin/ajax/deleteObjectifSpecifique", { id_ligne }, function(data, status) {

            parent_tr.hide(500);

        }, "json");
    });




     /**
     * Suppression de projet
     */
    $("body").on("click", ".btn-supprimer-projet", function(e) {

        e.preventDefault();


        var id_projet = $(this).data("id-projet");

        alertify.confirm('Confirmation', 'Êtes-vous sûr de vouloir supprimer ce projet ?',

            function() {


                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });


                $.post(app_url + "admin/ajax/supprimerProjet", { id_projet }, function(data, status) {

                    alertify.success(data.message)
                    $(".ligne-tableau-projet[data-id-projet='" + id_projet + "']").hide(500);
                }, "json");

            }

            ,
            function() {
                alertify.error('Suppression abandonnée..')
            });


    });


    /**
     * On change de projet sur index actions projet
     */

    $("#projet_id_action").on("change",function(e){


        var id_projet = $(this).val();
        var table_actions_obj =  $("#table-actions").DataTable();

        // $("#table-actions tbody").empty();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.get(app_url + "admin/ajax/getListObjectifsSpecifiquesProjet", { id_projet }, function(data, status) {

            table_actions_obj.clear().draw("false");


            var list_objectifs_specifiques_actions = data.list_objectifs_specifiques_actions;

            var compteur=1;

            for(var key in list_objectifs_specifiques_actions){

                var html_ul_actions="<ul>";

                var listActions = list_objectifs_specifiques_actions[key].liste_actions_objectif_specifique;


                for(var key2 in listActions ){

                    console.log(listActions[key2].intitule);

                    html_ul_actions+="<li data-id-action='"+listActions[key2].id+"'> "+
                        "<span class='col '>"+
                            " <a href='#' class='lien-intitule-action' data-id-action='"+listActions[key2].id+"' >"+listActions[key2].intitule+"</a> "+
                        "</span>"+
                        "<span class='col mtop-20'>"+
                            " <a href='#' class='btn btn-outline-danger pull-right btn-supprimer-action-bdd btn-sm' data-toggle='tooltip' title='Supprimer cette action'  data-id-action='"+listActions[key2].id+"'>"+
                                "<i class='fa fa-trash'></i>"
                            +"</a> "+
                            "&nbsp;"+
                            "<a href='#' class='btn-outline-warning btn-sm btn-edit-action-intitule'  data-intitule-action='"+listActions[key2].intitule+"' data-id-action='"+listActions[key2].id+"' data-toggle='tooltip' title='modifier l\'intitulé de cette action'>"+
                                "<i class='fa fa-edit'></i>"+
                            "</a>"+
                        "</span>"+
                    "</li>";
                }

                html_ul_actions+="</ul>";

                table_actions_obj.row.add([
                    compteur,
                    "<a href='#' class='mt-2 lien-intitule-obj-specifique' data-id-objectif-specifique='"+list_objectifs_specifiques_actions[key].id+"'>"+list_objectifs_specifiques_actions[key].intitule+"</a>"+
                    "&nbsp;"+
                    "<a href='#' class='mt-2  btn-outline-warning btn-sm btn-edit-objectif-intitule'  data-intitule-objectif-specifique='"+list_objectifs_specifiques_actions[key].intitule+"' data-id-objectif-specifique='"+list_objectifs_specifiques_actions[key].id+"' data-toggle='tooltip' title='modifier l\'intitulé de cet objectif'>"+
                        "<i class='fa fa-edit'></i>"+
                    "</a>"+
                    "<br/>"+
                    "<span class='col mt-2'>"
                    +"<a href='#' class='btn bg-orange btn-sm btn-gerer-action' data-id-objectif-specifique='"+list_objectifs_specifiques_actions[key].id+"' data-intitule-objectif-specifique='"+list_objectifs_specifiques_actions[key].intitule+"'> <i class='fa fa-plus-circle'>&nbsp;</i>Ajouter des actions</a> &nbsp;"
                    +"<a href='#' class='btn btn-outline-secondary btn-sm btn-supprimer-objectif-specifique ' data-id-objectif-specifique='"+list_objectifs_specifiques_actions[key].id+"' data-intitule-objectif-specifique='"+list_objectifs_specifiques_actions[key].intitule+"'> <i class='fa fa-trash'>&nbsp;</i>Supprimer cet objectif</a>"
                    +"</span>"
                    ,
                    html_ul_actions,

                    "<a href='"+list_objectifs_specifiques_actions[key].objectif_view_link+"' class='btn bg-green  btn-sm' data-toggle='tooltip' title='visualiser ces actions'> <i class='fa fa-eye'>&nbsp;</i></a>"

                ]).draw("false");

                compteur++;
            }

        }, "json");

    });


    /**
     * Modal de actions
     */

    $("body").on("click",".btn-gerer-action,#add_nouvelle_action", function(e){


        var objectif_specifique_id = $(this).data("id-objectif-specifique");
        var objectif_specifique_intitule = $(this).data("intitule-objectif-specifique");



        $("#modal-specifier-actions").modal({
            "show": true,
            "backdrop": "static",
            "keyboard": false
        });

        $("#objectif_specifique_id").val(objectif_specifique_id);

        $("#title-dialog").text("Renseigner les actions de l'objectif : "+objectif_specifique_intitule);

    });


    /**
     * Controler la fermeture du dialog
     */

    $("#modal-specifier-actions").on("hide.bs.modal", function(e){

        e.preventDefault();


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.get(app_url + "admin/ajax/verifierSiActionsEnregistrees", function(data, status) {


            if(data == 1){


                alertify.confirm('Confirmation', 'Êtes-vous sûr de vouloir fermer cette fenêtre ? Vos actions non enregistrées seront perdues',

                function() {

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $.post(app_url + "admin/ajax/effacerSessionActions", function(data2, status) {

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

    $("#form-add-specifier-actions").on("submit",function(e){

        e.preventDefault();
        var intitule_action = $("#action").val();


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.post(app_url + "admin/ajax/mettreEnSessionAction", { intitule_action }, function(data, status) {


           if(data.code_erreur == 0){

                alertify.success(data.message)


                table_actions.row.add([
                    data.numero_ligne,
                    intitule_action,
                    "<a href='#' class='btn btn-outline-primary btn-remove-action' data-id-ligne='" + data.numero_ligne + "'> <i class='fa fa-trash'></i></a>"

                ]).draw("false");

                $("#action").val("").focus();
           }
           else{
                    alertify.error(data.message)

           }



        }, "json");
    });


     /**
     * supprimer une ligne du tableau des actions
     */

    $("#table-list-actions tbody").on("click", ".btn-remove-action", function(e) {

        e.preventDefault();

        var id_ligne = $(this).data("id-ligne");

        var parent_tr = $(this).parents('tr');

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.post(app_url + "admin/ajax/deleteAction", { id_ligne }, function(data, status) {

            parent_tr.hide(500);

        }, "json");
    });


    /***
     * Enregistrer les actions dans la base de données
     */

    $("#save_actions").on("click", function(e){


        var objectif_specifique_id = $("#objectif_specifique_id").val();


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.post(app_url + "admin/ajax/enregistrerActionsObjectifSpecifique", { objectif_specifique_id }, function(data, status) {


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


    $(document).on("click",".btn-supprimer-action-bdd",function(e){

        e.preventDefault();

        var id_action = $(this).data("id-action");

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

                            $("li[data-id-action='"+id_action+"']").hide(500);

                        }
                    },"json");

                }

                ,
                function() {

                    alertify.error("Suppression abandonnée...");

                });


    });




    /**
     * Supprimer objectif spécifique depuis la base de données
     */


    $(document).on("click",".btn-supprimer-objectif-specifique",function(e){

        e.preventDefault();

        var objectif_specifique_id = $(this).data("id-objectif-specifique");

        var parent_tr = $(this).parents("tr");

        alertify.confirm('Confirmation', 'Êtes-vous sûr de vouloir supprimer cet objectif spécifique ? Il sera supprimé avec les actions qui vont avec..',

                function() {

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $.post(app_url + "admin/ajax/supprimerObjectifSpecifiqueFromBaseDeDonnees", { objectif_specifique_id }, function(data, status) {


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

                    alertify.error("Suppression abandonnéee...");

                });


    });



    /**
     * AJouter des objectifs spécifiques dans la base de données
     */

    $("#ajouter_objectif_specifique").on("click", function(e){

        e.preventDefault();
        var projet_id = $("#projet_id_action").val();

        if(projet_id != ""){

            $("#modal-specifier-objectif-specifique-bdd").modal({
                "show": true,
                "backdrop": "static",
                "keyboard": false
            });

            $('#projet_id').val(projet_id);
        }
        else{

            alertify.error("Veuillez sélectionner d'abord un projet...");
        }

    });


    $("#add_nouvel_objectif_specifique").on("click", function(e){

        e.preventDefault();
        var projet_id = $(this).data("id-projet");

        if(projet_id != ""){

            $("#modal-specifier-objectif-specifique-bdd").modal({
                "show": true,
                "backdrop": "static",
                "keyboard": false
            });

            $('#projet_id').val(projet_id);
        }
        else{

            alertify.error("Veuillez sélectionner d'abord un projet...");
        }

    });


    /**
     * Enregistrer nouveau résultat attendu
     */
    $("#add_nouveau_resultat_attendu").on("click", function(e){

        e.preventDefault();
        var projet_id = $(this).data("id-projet");

        if(projet_id != ""){

            
            $("#modal-specifier-resultat-attendu-bdd").modal({
                "show": true,
                "backdrop": "static",
                "keyboard": false
            });

            $('#projet_id').val(projet_id);
        }
        else{

            alertify.error("Veuillez sélectionner d'abord un projet...");
        }

    });


    /**
     * Enregistrer nouveau résultat attendu
     */
    $("#add_nouveau_resultat_attendu_index").on("click", function(e){

        e.preventDefault();
        var projet_id =$("#projet_id_action").val();

        if(projet_id != ""){

            $("#modal-specifier-resultat-attendu-bdd").modal({
                "show": true,
                "backdrop": "static",
                "keyboard": false
            });

            $('#projet_id').val(projet_id);
        }
        else{

            alertify.error("Veuillez sélectionner d'abord un projet...");
        }

    });

    /**
     *
     */
    $("#form-add-specifier-objectif-specifique-bdd").on("submit",function(e){

        e.preventDefault();

        var intitule_objectif = $("#objectif_specifique2").val();


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

            $.post(app_url + "admin/ajax/mettreEnSessionObjectifsSpecifiquesBDD", { intitule_objectif }, function(data, status) {


                if(data.code_erreur == 0){

                    alertify.success(data.message)


                    table_objectifs_specifiques2.row.add([
                        data.numero_ligne,
                        intitule_objectif,
                        "<a href='#' class='btn btn-outline-primary btn-remove-objectif-specifique-dialog' data-id-ligne='" + data.numero_ligne + "'> <i class='fa fa-trash'></i></a>"

                    ]).draw("false");

                    $("#objectif_specifique2").val("").focus();
            }
            else{
                        alertify.error(data.message)

            }



            }, "json");


    });



    /**
     *
     */
    $("#form-add-specifier-resultat-attendu-bdd").on("submit",function(e){

        e.preventDefault();

        var intitule_resultat = $("#resultat_attendu2").val();


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });


            $.post(app_url + "admin/ajax/mettreEnSessionResultatsAttendusBDD", { intitule_resultat }, function(data, status) {


                if(data.code_erreur == 0){

                    alertify.success(data.message)


                    table_resultats_attendus2.row.add([
                        data.numero_ligne,
                        intitule_resultat,
                        "<a href='#' class='btn btn-outline-primary btn-remove-resultat-attendu-dialog' data-id-ligne='" + data.numero_ligne + "'> <i class='fa fa-trash'></i></a>"

                    ]).draw("false");

                    $("#resultat_attendu2").val("").focus();
            }
            else{
                        alertify.error(data.message)

            }



            }, "json");


    });



    /**
     * Controler la fermeture du dialog des objectifs spécifiques
     */

    $("#modal-specifier-objectif-specifique-bdd").on("hide.bs.modal", function(e){

        e.preventDefault();


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });


        $.get(app_url + "admin/ajax/verifierSiObjectifsSpecifiquesEnregistres", function(data, status) {


            if(data == 1){


                alertify.confirm('Confirmation', 'Êtes-vous sûr de vouloir fermer cette fenêtre ? Vos objectifs spécifiques non enregistrés seront perdus',

                function() {

                    $.post(app_url + "admin/ajax/effacerSessionObjectifsSpecifiques", function(data2, status) {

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
     * Controler la fermeture du dialog des résultats attendus
     */

    $("#modal-specifier-resultat-attendu-bdd").on("hide.bs.modal", function(e){

        e.preventDefault();


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });


        $.get(app_url + "admin/ajax/verifierSiResultatsAttendusEnregistres", function(data, status) {


            if(data == 1){


                alertify.confirm('Confirmation', 'Êtes-vous sûr de vouloir fermer cette fenêtre ? Vos résultats attendus non enregistrés seront perdus',

                function() {

                    $.post(app_url + "admin/ajax/effacerSessionResultatsAttendus", function(data2, status) {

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
     * supprimer une ligne du tableau des obkjectifs spécifiques
     */

    $("#table-list-objectifs-specifiques2 tbody").on("click", ".btn-remove-objectif-specifique-dialog", function(e) {

        e.preventDefault();

        var id_ligne = $(this).data("id-ligne");

        var parent_tr = $(this).parents('tr');


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.post(app_url + "admin/ajax/deleteObjectifSpecifiqueDialog", { id_ligne }, function(data, status) {

            parent_tr.hide(500);

        }, "json");
    });


    /**
     * supprimer une ligne du tableau des résultats attendus
     */

    $("#table-list-resultats-attendus2 tbody").on("click", ".btn-remove-resultat-attendu-dialog", function(e) {

        e.preventDefault();

        var id_ligne = $(this).data("id-ligne");

        var parent_tr = $(this).parents('tr');

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.post(app_url + "admin/ajax/deleteResultatAttenduDialog", { id_ligne }, function(data, status) {

            parent_tr.hide(500);

        }, "json");
    });



     /***
     * Enregistrer les objectifs spécifiques dans la base de données
     */

    $("#save_objectifs_specifiques").on("click", function(e){


        var projet_id = $("#projet_id").val();


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });


        $.post(app_url + "admin/ajax/enregistrerObjectifsSpecifiquesProjet", { projet_id }, function(data, status) {


            if(data.code_erreur == 0){

                alertify.success(data.message);
            }
            else{

                alertify.error(data.message);
            }

        }, "json");
    });

     /***
     * Enregistrer les objectifs spécifiques dans la base de données
     */

    $("#save_resultats_attendus").on("click", function(e){


        var projet_id = $("#projet_id").val();


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });


        $.post(app_url + "admin/ajax/enregistrerResultatsAttendusProjet", { projet_id }, function(data, status) {


            if(data.code_erreur == 0){

                alertify.success(data.message);
            }
            else{

                alertify.error(data.message);
            }

        }, "json");
    });


    /**
     * Modal de edit de objectif spécifique
     */

    $("body").on("click",".btn-edit-objectif-intitule", function(e){


        e.preventDefault();

        var objectif_specifique_id = $(this).data("id-objectif-specifique");
        var objectif_specifique_intitule = $(this).data("intitule-objectif-specifique");


        $("#modal-edit-intitule-objectif").modal({
            "show": true,
            "backdrop": "static",
            "keyboard": false
        });

        $("#objectif_specifique_id_edit").val(objectif_specifique_id);
        $("#objectif_specifique_intitule_edit").val(objectif_specifique_intitule);


    });

    /**
     * soumission du formulaire d'édition de l'objectif specifique
     */

    $("#form-edit-intitule-objectif").on("submit",function(e){

        e.preventDefault();

        var objectif_specifique_id_edit= $("#objectif_specifique_id_edit").val();
        var objectif_specifique_intitule_edit= $("#objectif_specifique_intitule_edit").val();

        $.post(app_url + "admin/ajax/editerIntituleObjectif", { objectif_specifique_id_edit,objectif_specifique_intitule_edit }, function(data, status) {


            if(data.code_erreur == 0){

                alertify.success(data.message);

                $(".lien-intitule-obj-specifique[data-id-objectif-specifique='"+objectif_specifique_id_edit+"']").text(objectif_specifique_intitule_edit);
            }
            else{

                alertify.error(data.message);
            }

        }, "json");
    })





    /**
     * Modal de edit de action
     */

    $("body").on("click",".btn-edit-action-intitule", function(e){


        e.preventDefault();

        var action_id = $(this).data("id-action");
        var action_intitule = $(this).data("intitule-action");


        $("#modal-edit-action").modal({
            "show": true,
            "backdrop": "static",
            "keyboard": false
        });

        $("#action_id_edit").val(action_id);
        $("#action_intitule_edit").val(action_intitule);


    });

    /**
     * soumission du formulaire d'édition de l'action
     */

    $("#form-edit-action").on("submit",function(e){

        e.preventDefault();

        var action_id_edit= $("#action_id_edit").val();
        var action_intitule_edit= $("#action_intitule_edit").val();


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });


        $.post(app_url + "admin/ajax/editerIntituleAction", { action_id_edit,action_intitule_edit }, function(data, status) {


            if(data.code_erreur == 0){

                alertify.success(data.message);

                $(".lien-intitule-action[data-id-action='"+action_id_edit+"']").text(action_intitule_edit);
            }
            else{

                alertify.error(data.message);
            }

        }, "json");
    });


    /**
     * Gestion des sélections d'université ou de structures affiliées par l'utilisateur
     */

    $(".select_universite_user,#universite_user").on("change", function(event){

        var id_partenaire = $(this).val();

        

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.get(app_url + "admin/ajax/list-etablissement-partenaire-index-accord", { id_partenaire }, function(data, status) {


            var list_etablissements = data.list_etablissements;

            console.log(list_etablissements);

            var list_options = "<option value=''>Tous les établissements</option>";

            for (var key in list_etablissements) {

                var etablissement = list_etablissements[key];

                list_options += "<option value='" + etablissement.id + "'>" + etablissement.nom_structure + "</option>";
            }

           

            $(".select_structure_affiliee_user").html(list_options).selectpicker("refresh");
        }, "json");


    //    document.getElementById("form-universite-user").submit();

    });

    $(".select_structure_affiliee_user").on("change", function(event){

    //    document.getElementById("form-universite-user").submit();

    });



    /**
     * Selection des partenaires d'un accord
     */

    $("#accord_cooperation_id_projet").on("change",function(evt){

        var accord_cooperation_id = $(this).val();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.get(app_url + "admin/ajax/getListePartenairesAccord", { accord_cooperation_id }, function(data, status) {


            var list_partenaires = data.partenaires;

            console.log(list_partenaires);

            var list_options = "";

            for (var key in list_partenaires) {

                var partenaire = list_partenaires[key];

                list_options += "<option value='" + partenaire.id + "'>" + partenaire.nom_structure + "</option>";
            }

            $("#partenaires_impliques").html(list_options);

            $("#partenaires_impliques").selectpicker('refresh');
            
        }, "json");
    });


});
