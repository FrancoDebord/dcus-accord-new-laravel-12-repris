$(function(e){

    var app_url = $('meta[name="app_url"]').attr('content');


    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });


    $(".radio_type_partie").on("click", function(e){


        var type_partie = $(this).val();


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.get(app_url + "admin/ajax/getPartenairesAccordCadre", { type_partie }, function(data, status) {

            var html_options = "<option value=''>Sélectionner</option>";

            var list_institutions_ou_pays = data.list_institutions_ou_pays;
            if(type_partie =="pays"){


                for(var key in list_institutions_ou_pays){

                    html_options+=" <option value='"+list_institutions_ou_pays[key].id+"'>"+list_institutions_ou_pays[key].nom_pays+"</option>";
                }

            }
            else{

                for(var key in list_institutions_ou_pays){

                    html_options+=" <option value='"+list_institutions_ou_pays[key].id+"'>"+list_institutions_ou_pays[key].intitule+"</option>";
                }
            }

            $("#identifiant_partie_enregistrement_accord").html(html_options).selectpicker("refresh");
        }, "json");
    });


     /**
     * Suppression de accord de coopération
     */
    $("body").on("click", ".btn-supprimer-accord-cadre", function(e) {

        e.preventDefault();


        var id_accord = $(this).data("id-accord-cadre");

        alertify.confirm('Confirmation', 'Êtes-vous sûr de vouloir supprimer cet accord cadre ?',

            function() {

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.post(app_url + "admin/accord-cadre/" + id_accord, { _method: "DELETE" }, function(data, status) {

                    alertify.success("Accord-cadre supprimé...")
                    $(".ligne-tableau-accord-cadre[data-id-accord-cadre='" + id_accord + "']").hide(500);
                }, "json");

            }

            ,
            function() {
                alertify.error('Suppression abandonnée..')
            });


    });



    /**
     * GESTION DE L'INTERROGATION DES ACCORDS
     */

    $(".radio_partenaire_ou_region").on("click",function(e){

            var element_choisi = $(this).val();
            var radio_type_accord = $("#radio_type_accord").val();

            if(element_choisi == "partenaire"){

                if(radio_type_accord == "accord_cadre"){

                    $("#div_partenaire_accord_cadre").removeClass("d-none");
                    $("#div_partenaire_accord_cooperation").addClass("d-none");
                    $("#div_pays").addClass("d-none");
                    $("#div_partenaire_region").addClass("d-none");
                }
                else{

                    $("#div_partenaire_accord_cadre").addClass("d-none");
                    $("#div_partenaire_accord_cooperation").removeClass("d-none");
                    $("#div_pays").addClass("d-none");
                    $("#div_partenaire_region").addClass("d-none");
                }
            }
            else if(element_choisi =="pays"){

                $("#div_partenaire_accord_cadre").addClass("d-none");
                $("#div_partenaire_accord_cooperation").addClass("d-none");
                $("#div_pays").removeClass("d-none");
                $("#div_partenaire_region").addClass("d-none");

            }
            else{
                //region

                $("#div_partenaire_accord_cadre").addClass("d-none");
                $("#div_partenaire_accord_cooperation").addClass("d-none");
                $("#div_pays").addClass("d-none");
                $("#div_partenaire_region").removeClass("d-none");

            }

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });


            $.get(app_url + "admin/ajax/getElementsCriteriaForPartenaireAndRegion", { element_choisi }, function(data, status) {

                
                if(element_choisi == "partenaire"){
                    
                    if(radio_type_accord == "accord_cadre"){
                        
                        $("#partenaire_accord_cadre").html(data.html_options).selectpicker("refresh");

                    }
                    else{

                        $("#partenaire_accord_cooperation").html(data.html_options).selectpicker("refresh");

                    }
                }
                else if(element_choisi == "pays"){

                    $("#partenaire_pays").html(data.html_options).selectpicker("refresh");
                }
                else{
                    
                    //region
                    
                    $("#partenaire_region").html(data.html_options).selectpicker("refresh");

                }

            }, "json");


    });


    $("#radio_type_accord").on("change",function(e){

            var type_accord = $(this).val();


            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.post(app_url + "admin/ajax/mettreEnSessionTypeAccordChoisi", { type_accord }, function(data, status) {

            }, "json");


            if(type_accord == "accord_cadre"){

                $("#div_initiateur_accord").hide(500);
                $("#div_beneficiaires_accord").hide(500);
                $("#div_etat_accord_cooperation").hide(500);
            }
            else{
                $("#div_initiateur_accord").show(500);
                $("#div_beneficiaires_accord").show(500);
                $("#div_etat_accord_cooperation").show(500);
            }


    });



     /**
     * Mise en session du partenaire beninois choisi
     */

    $("#partenaire_beninois_id_interrogation_accord").on("change",function(e) {

        var partenaire_beninois = $(this).val();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.post(app_url + "admin/ajax/mettreEnSessionPartenaireBeninois", { partenaire_beninois }, function(data, status) {

            var etablissement_partenaire_beninois = data.etablissement_partenaire_beninois;

        

            var html_options="<option value=''>Tous les établissements</option>";

            for(var key in etablissement_partenaire_beninois){

                html_options+="<option value='"+etablissement_partenaire_beninois[key].id+"'>"+etablissement_partenaire_beninois[key].nom_structure+"</option>";
            }

            $("#etablissement_partenaire_beninois").html(html_options).selectpicker("refresh");

        }, "json");


    });

    $("#partenaire_beneficiaire").on("change",function(e) {

        var partenaire_beneficiaire = $(this).val();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        
        // $.post(app_url + "admin/ajax/mettreEnSessionPartenaireBeninois", { partenaire_beninois }, function(data, status) {
        $.post(app_url + "admin/ajax/mettreEnSessionPartenaireBeneficiaire", { partenaire_beneficiaire }, function(data, status) {

            var etablissement_partenaire_beneficiaire = data.etablissement_partenaire_beneficiaire;

        

            var html_options="<option value=''>Tous les établissements</option>";

            for(var key in etablissement_partenaire_beneficiaire){

                html_options+="<option value='"+etablissement_partenaire_beneficiaire[key].id+"'>"+etablissement_partenaire_beneficiaire[key].nom_structure+"</option>";
            }

            $("#etablissement_partenaire_beneficiaire").html(html_options).selectpicker("refresh");

        }, "json");


    });


    });



