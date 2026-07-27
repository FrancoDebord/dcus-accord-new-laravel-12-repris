/**
 * Étape 9 module 4 (Projets et activités) : gestionnaires de suppression pour
 * les entités dont le destroy() réel n'existait pas avant cette réécriture
 * (objectif spécifique, action, activité, tâche, activité hors-projet,
 * participant, étudiant/enseignant international). Chaque bouton porte
 * data-id + data-redirect (URL de la page à laquelle revenir après succès,
 * puisque ce sont des pages de détail, pas des lignes de tableau à masquer).
 */
(function ($) {
    function confirmerEtSupprimer(selecteur, message) {
        $(document).on("click", selecteur, function (e) {
            e.preventDefault();

            var id = $(this).data("id");
            var url = $(this).data("delete-url");
            var redirect = $(this).data("redirect");

            alertify.confirm("Confirmation", message, function () {
                $.ajaxSetup({
                    headers: {
                        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
                    },
                });

                $.post(url, { _method: "DELETE" }, function () {
                    alertify.success("Suppression effectuée...");
                    window.location.href = redirect;
                }, "json");
            }, function () {
                alertify.error("Suppression abandonnée...");
            });
        });
    }

    confirmerEtSupprimer(".btn-supprimer-objectif-specifique", "Êtes-vous sûr de vouloir supprimer cet objectif spécifique ?");
    confirmerEtSupprimer(".btn-supprimer-action", "Êtes-vous sûr de vouloir supprimer cette action ?");
    confirmerEtSupprimer(".btn-supprimer-activite", "Êtes-vous sûr de vouloir supprimer cette activité ?");
    confirmerEtSupprimer(".btn-supprimer-tache", "Êtes-vous sûr de vouloir supprimer cette tâche ?");
    confirmerEtSupprimer(".btn-supprimer-activitehp", "Êtes-vous sûr de vouloir supprimer cette activité hors-projet ?");
    confirmerEtSupprimer(".btn-supprimer-participant", "Êtes-vous sûr de vouloir supprimer ce participant ?");
    confirmerEtSupprimer(".btn-supprimer-etudiant", "Êtes-vous sûr de vouloir supprimer cet étudiant ?");
    confirmerEtSupprimer(".btn-supprimer-enseignant", "Êtes-vous sûr de vouloir supprimer cet enseignant ?");
})(jQuery);
