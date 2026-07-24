<div class="card-body bg-white has-shadow row">
    <div class="table-responsive col-12">
        <table class="table table-striped table-bordered table-sm  w-100" id="table-projets-accords-operationnels">
            <thead>
                <tr>
                    <th data-toggle="tooltip" title="Intitulé du projet">Intitulé du projet</th>
                    <th data-toggle="tooltip" title="Nature du projet">Nature du projet</th>
                    <th data-toggle="tooltip" title="Accord concerné">Accord concerné</th>
                    <th data-toggle="tooltip" title="Secteur d'activité">Secteur</th>
                    <th data-toggle="tooltip" title="Pilier">Pilier</th>
                    <th data-toggle="tooltip" title="Axe">Axe</th>
                    <th data-toggle="tooltip" title="ODD">ODD</th>
                    <th data-toggle="tooltip" title="PND">PND</th>
                    <th data-toggle="tooltip" title="Objectif du Plan Stratégique">Obj. Strat.</th>
                    <th data-toggle="tooltip" title="Date de début">Date Début</th>
                    <th data-toggle="tooltip" title="Niveau d'exécution">Niveau d'exécution</th>
                    <th data-toggle="tooltip" title="Etat d'exécution">Etat d'exécution</th>
                    <th data-toggle="tooltip" title="Détails">Détails.</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>


                @forelse (session()->get("list_projets_associes_accords_operationnels")??[] as $projet)
                    <tr class="ligne-tableau-projet" data-id-projet="{{ $projet->id }}">
                        <td>{{ $projet->intitule_projet }}</td>
                        <td>{{ $projet->nature_projet}}</td>
                        <td>{{ $projet->accordConcerne? $projet->accordConcerne->intitule:"Accord non renseigné"}}</td>
                       
                        <td>
                            {{ $projet->secteurActiviteProjet? $projet->secteurActiviteProjet->intitule_secteur:"Secteur non renseigné"}}
                        </td>
                        <td>
                            {{ $projet->pilier? $projet->pilier->intitule_pilier:"Pilier non renseigné"}}
                        </td>
                     
                        <td>
                            {{ $projet->axe? $projet->axe->intitule_axe:"Axe non renseigné"}}
                        </td>
                        <td>
                            {{ $projet->arrimageOdd? $projet->arrimageOdd->intitule_odd:"Odd non renseigné"}}
                        </td>
                        <td>
                            {{ $projet->arrimagePnd? $projet->arrimagePnd->intitule_pnd:"Pnd non renseigné"}}
                        </td>
                        <td>
                            {{ $projet->objectifPlanStrategiqueStructure? $projet->objectifPlanStrategiqueStructure->intitule:"Objectif Plan stratégique non renseigné"}}
                        </td>
                        <td>
                            {{ date("d/m/Y",strtotime($projet->created_at))}}
                        </td>
                        <td>
                            {{ $projet->pourcentage_execution." %" }}
                        </td>
                        <td>
                            {{ $projet->etat_execution }}
                        </td>
                        <td>
                            {{ $projet->listeObjectifsSpecifiques->count()." Objectifs spécifiques  " }} <br>
                            {{ $projet->count_actions." Action(s)  " }} <br>
                            {{ $projet->count_activites." Activité(s)  " }} <br>
                            {{ $projet->count_taches." tâche(s)  " }} <br>
                            {{ $projet->listeResultatsAttendus->count()." Résultats attendus" }} <br>
                        </td>
                     

                    

                        <td>

                            <a href="{{ route('projet.show', $projet->id) }}"
                                class="btn bg-green btn-sm mt-1" data-toggle="tooltip" title="Visualiser ce projet">
                                <i class="fa fa-eye"></i>
                            </a>

                           
                        </td>
                    </tr>
                @empty
                @endforelse



            </tbody>

            <tfoot>
                <tr>
                    <th data-toggle="tooltip" title="Intitulé du projet">Intitulé du projet</th>
                    <th data-toggle="tooltip" title="Nature du projet">Nature du projet</th>
                    <th data-toggle="tooltip" title="Accord concerné">Accord concerné</th>
                    <th data-toggle="tooltip" title="Secteur d'activité">Secteur</th>
                    <th data-toggle="tooltip" title="Pilier">Pilier</th>
                    <th data-toggle="tooltip" title="Axe">Axe</th>
                    <th data-toggle="tooltip" title="ODD">ODD</th>
                    <th data-toggle="tooltip" title="PND">PND</th>
                    <th data-toggle="tooltip" title="Objectif du Plan Stratégique">Obj. Strat.</th>
                    <th data-toggle="tooltip" title="Date de début">Date Début</th>
                    <th data-toggle="tooltip" title="Niveau d'exécution">Niveau d'exécution</th>
                    <th data-toggle="tooltip" title="Etat d'exécution">Etat d'exécution</th>
                    <th data-toggle="tooltip" title="Détails">Détails.</th>
                    <th>Actions</th>
                </tr>
            </tfoot>

        </table>
    </div>
</div>
