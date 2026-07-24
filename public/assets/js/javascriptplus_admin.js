$(function(e) {

    var app_url = $('meta[name="app_url"]').attr('content');


    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    /**
     * Suppression d'une activité hors projet
     */
    $("body").on("click", ".btn-supprimer-activitehp", function(e) {

            e.preventDefault();
            // alert('je suis la');
            var id_activithorproj = $(this).data("id-activitehp");

            alertify.confirm('Confirmation', 'Êtes-vous sûr de vouloir supprimer cette activité ?',

                function() {

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $.post(app_url + "admin/ajax/deleteActivite", { id_activithorproj }, function(data, status) {


                        alertify.success(data.message)
                        $(".ligne-tableau-activite-hp[data-id-activitehp='" + id_activithorproj + "']").hide(500);
                    }, "json");

                }

                ,
                function() {
                    alertify.error('Suppression abandonnée..')
                })


        })

        /**
         * Suppression d'un étudiant
         */
    $("body").on("click", ".btn-supprimer-etudiant", function(e) {

        e.preventDefault();
        // alert('je suis la');
        var id_etudiant = $(this).data("id-etudiant");

        alertify.confirm('Confirmation', 'Êtes-vous sûr de vouloir supprimer cet étudiant ?',

            function() {


                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.post(app_url + "admin/ajax/deleteEtudiant", { id_etudiant }, function(data, status) {


                    alertify.success(data.message)
                    $(".ligne-tableau-etudiant[data-id-etudiant='" + id_etudiant + "']").hide(500);
                }, "json");

            }

            ,
            function() {
                alertify.error('Suppression abandonnée..')
            })


    })


        /**
         * Suppression d'un enseignant
         */
    $("body").on("click", ".btn-supprimer-enseignant", function(e) {

        e.preventDefault();
        // alert('je suis la');
        var id_enseignant = $(this).data("id-enseignant");

        alertify.confirm('Confirmation', 'Êtes-vous sûr de vouloir supprimer cet enseignant ?',

            function() {


                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.post(app_url + "admin/ajax/softDeleteEnseignant", { id_enseignant }, function(data, status) {


                    alertify.success(data.message)
                    $(".ligne-tableau-enseignant[data-id-enseignant='" + id_enseignant + "']").hide(500);
                }, "json");

            }

            ,
            function() {
                alertify.error('Suppression abandonnée..')
            })


    })

    /**
     * Suppression d'un participant
     */
    $("body").on("click", ".btn-supprimer-participant", function(e) {

        e.preventDefault();
        // alert('je suis la');
        var id_participant = $(this).data("id-participant");

        alertify.confirm('Confirmation', 'Êtes-vous sûr de vouloir supprimer cet participant ?',

            function() {


                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.post(app_url + "admin/ajax/deleteParticipant", { id_participant }, function(data, status) {


                    alertify.success(data.message)
                    $(".ligne-tableau-participant[data-id-participant='" + id_participant + "']").hide(500);
                }, "json");

            }

            ,
            function() {
                alertify.error('Suppression abandonnée..')
            })


    })

    /**
     * Modal pour selectionner les partenaires potentiels dans les besoins
     */

    $("#ajouter_partenaire_potentiel").on("click", function(e) {
        // alert('ouiii');

        e.preventDefault();

        $("#modal-ajouter-partenaire-potenciel").modal({
            "show": true,
            "backdrop": "static",
            "keyboard": false
        });

    });

})
