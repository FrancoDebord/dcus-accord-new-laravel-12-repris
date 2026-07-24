$(function(e) {

    var app_url = $('meta[name="app_url"]').attr('content');

    var table_partenaires_potentiels = $("#table-list-partenaires-potentiels-besoins").DataTable();
    var tablelistbesoins = $("#tablelistbesoins").DataTable();


    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    /**recuperation de la région ou continent pour afficher
     les partenaires correspondants */
    $("#region_part_potentiel").change(function() {
        // e.preventDefault();
        var region_choisi = $(this).val();
        // alert(region_choisi);

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.post(app_url + "admin/ajax/Partenaireparregion", { region_choisi }, function(data, status) {

            var listPartenaires = data.listpartenaire;
            console.log(listPartenaires);
            var html_options = "";
            // var html_options = "<option value =''>Sélectionner un partenaire</option> ";
            for (var key in listPartenaires) {
                var partenaire = listPartenaires[key];
                html_options += "<option value = '" + partenaire.id + "'> " + partenaire.intitule + "</option> ";

            }
            $("#part_potentiel").html(html_options);
            $("#part_potentiel").selectpicker("refresh");




        }, "json");


    });


    /** mettre en sessions les universités choisies */
    $("#ajouter_partenaire_potentiel_form").on("click", function(e) {
        e.preventDefault();

        var list_partenaires_potentiels = $("#part_potentiel").val();



        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.post(app_url + "admin/ajax/mettreSessionPartenairePotentiel", { list_partenaires_potentiels }, function(data, status) {

            var messages = data.messages;

            for (var key1 in messages) {

                if (messages[key1].code == 0) {

                    alertify.success(messages[key1].message)
                } else {

                    alertify.error(messages[key1].message)
                }

            }

            var list_partenaires = data.list_partenaires;

            for (var key in list_partenaires) {

                table_partenaires_potentiels.row.add([
                    list_partenaires[key].intitule,
                    "<a href='#' class='btn btn-outline-primary btn btn-remove-partenaire-potentiel' data-id-partenaire='" + list_partenaires[key].id + "'> <i class='fa fa-trash'></i></a>"

                ]).draw("false");
            }


            $("#part_potentiel").selectpicker("val", "")

        }, "json");
    });





    $("body").on("click", ".btn-remove-partenaire-potentiel", function(e) {
        e.preventDefault();

        var id_partenaire = $(this).data("id-partenaire");

        var parent_tr = $(this).parents("tr");


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.post(app_url + "admin/ajax/supprimerPartenairePotentiel", { id_partenaire }, function(data, status) {

            alertify.success(data.message);

            parent_tr.hide(500);


        }, "json");


    });



    $("#modal-ajouter-partenaire-potenciel").on("hide.bs.modal", function(e) {



        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.get(app_url + "admin/ajax/getListPartenairesPotentielsOL", function(data, status) {

            $("#zone_listes_partenaires_potentiels").html(data);

        }, "html");
    });

    $("#libelle_besoin").change(function(e) {
        var list_type_besoin = $(this).val();
        var exist_autre = list_type_besoin.indexOf("autre");
        // alert(exist_autre);
        if (exist_autre !== -1) {
            $(".hides").show();

        }

    })

    $("#ajouter_list_besoins").on("click", function(e) {
        // alert('ouiii');

        e.preventDefault();

        $("#modal-ajouter-list-besoin").modal({
            "show": true,
            "backdrop": "static",
            "keyboard": false
        });

    });

    /** mettre en sessions lestypes de besoins en session */
    $("#ajouter_besoin_form").on("click", function(e) {
        // alert("je suiop");
        e.preventDefault();

        var type_besoin = $("#libelle_besoin").val();
        var autre_besoin = $("#autre_besoin").val();
        if (type_besoin == "autre") {
            var type_besoin_ok = autre_besoin;
        } else {
            type_besoin_ok = type_besoin;
        }
        var description_besoin = $("#description_besoin").val();


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.post(app_url + "admin/ajax/mettreSessionListBesoin", {
                type_besoin_ok,
                description_besoin
            },

            function(data, status) {

                if (data.code_erreur == 0) {

                    alertify.success(data.message)


                    tablelistbesoins.row.add([
                        data.tab_typebesoin.besoin,
                        data.tab_typebesoin.description,
                        "<a href='#' class='btn btn-outline-primary btn btn-remove-typebesoin-action' data-id-ligne='" + data.numero_ligne + "'> <i class='fa fa-trash'></i></a>"

                    ]).draw("false");

                    $("#libelle_besoin").val("").focus();
                    $("#autre_besoin").val("").focus();
                    $("#description_besoin").val("").focus();
                } else {
                    alertify.error(data.message)

                }




            }, "json");
    });

    $("#modal-ajouter-list-besoin").on("hide.bs.modal", function(e) {


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.get(app_url + "admin/ajax/getListBesoinOL", function(data, status) {

            $("#zone_listes_besoins").html(data);

        }, "html");
    });



    /**
     * Affichage des structures affiliées en fonction du demandeur
     */

    $("#demandeur_besoin").change(function(e){


        var id_demandeur = $(this).val();
        if(id_demandeur != ""){

            $.get(app_url + "admin/ajax/getStructuresAffilieesDemandeurBesoin", {id_demandeur}, function(data, status) {


                var list_structures_affiliees = data.list_structures;
                var html_options="<option value=''>Sélectionner une structure</option>";

                for(var key in list_structures_affiliees){

                    html_options+="<option value='"+list_structures_affiliees[key].id+"'>"+list_structures_affiliees[key].nom_structure+"</option>";
                }

                $("#struct_aff_ben").html(html_options);
                // $("#struct_aff_ben").selectpicker("update");

            }, "json");
        }
    });
});
