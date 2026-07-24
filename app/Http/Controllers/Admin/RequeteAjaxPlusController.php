<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\ActiviteHorsProjet;
use App\Models\EnseignantsInternationaux;
use App\Models\EtudiantsInternationaux;
use App\Models\Participants;
use Illuminate\Support\Facades\DB;

class RequeteAjaxPlusController extends Controller
{

      /**
     * Supprimer une activité hors projet
     */
    public function softDeleteAciviteHP(Request $request){

        $id = $request->id_activithorproj;
        $activite = ActiviteHorsProjet::find($id);


        $activite->delete();
        DB::table('act_hors_projet_parts')->where("activites_hors_projet_id", $id)->delete();
        //on supprime d'abord tous les tuples concernant cete activité dans la table pivot
        // ActiviteHorsProjetParticipant::where("activites_hors_projet_id", $id)->delete();

        return response()->json([
            "message"=>"suppression activité effectuée avec succès",
        ]);
    }

    /**
     * Supprimer un étudiant
     */
    public function softDeleteEtudiant(Request $request){

        $id = $request->id_etudiant;
        $etudiant = EtudiantsInternationaux::find($id);


        $etudiant->delete();

        return response()->json([
            "message"=>"suppression de l'étudiant effectuée avec succès",
        ]);
    }

    /**
     * Supprimer un enseignant
     */
    public function softDeleteEnseignant(Request $request){

        $id = $request->id_enseignant;
        $enseignant = EnseignantsInternationaux::find($id);


        $enseignant->delete();

        return response()->json([
            "message"=>"suppression de l'enseignant effectuée avec succès",
        ]);
    }

      /**
     * Supprimer un participant
     */
    public function softDeleteParticipant(Request $request){

        $id = $request->id_participant;
        $participant = Participants::find($id);


        $participant->delete();

        return response()->json([
            "message"=>"suppression activité effectuée avec succès",
        ]);
    }
}
