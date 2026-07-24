@extends('admin.index')

@section('header-title')
    Gérer les tâches liées aux projets.
@endsection
@section('title')
    Gérer les tâches liées aux projets.
@endsection

@section('js')

@endsection


@section('content')
    <section class="section-bg">

        <div class="container-fluid">

            <div class="row card-header d-flex__ align-items-center has-shadow">
                <h3 class="h4">Veuillez fournir les renseignements ci-dessous</h3>


                <div class="col-12 mt-5">

                    <form action="#" method="POST" class="row">

                        @csrf


                        <div class="col-12  col-sm-6 form-group">

                            <label for="accord_id_tache">Sélectionner un accord pour filtrer les projets</label>

                            <select name="accord_id_tache" id="accord_id_tache" data-live-search="true"
                                class="form-control selectpicker show-tick">

                                <option value="">Sélectionner un accord</option>

                                @forelse ($all_accords as $accord)


                                    @if (session()->has('id_accord') && session()->get('id_accord') == $accord->id)

                                        <option value="{{ $accord->id }}" selected>{{ $accord->intitule }}</option>
                                    @else

                                        <option value="{{ $accord->id }}">{{ $accord->intitule }}</option>
                                    @endif
                                @empty

                                @endforelse

                            </select>
                        </div>

                        <div class="col-12  col-sm-6 form-group">

                            <label for="projet_id_tache">Sélectionner un projet</label>


                            <select name="projet_id_tache" id="projet_id_tache" data-live-search="true"
                                class="form-control selectpicker show-tick">

                                <option value="">Sélectionner un projet</option>

                                @if (session()->has('all_projets'))
                                    @forelse (session()->get("all_projets") as $projet)


                                        @if (session()->has('id_projet') && session()->get('id_projet') == $projet->id)

                                            <option value="{{ $projet->id }}" selected>{{ $projet->intitule_projet }}</option>
                                        @else

                                            <option value="{{ $projet->id }}">{{ $projet->intitule_projet }}</option>
                                        @endif
                                    @empty

                                @endforelse
                                @endif

                            </select>
                        </div>



                        <div class="col-12  col-sm-6 form-group">


                            <label for="objectif_specifique_id_tache">Sélectionner un objectif spécifique</label>

                            <select name="objectif_specifique_id_tache" id="objectif_specifique_id_tache"
                                data-live-search="true" class="form-control selectpicker show-tick">

                                <option value="">Sélectionner un objectif spécifique</option>

                                @if (session()->has('objectifs_specifiques_projet_session'))
                                    @forelse (session()->get("objectifs_specifiques_projet_session") as
                                        $objectif_specifique)


                                        @if (session()->has('objectif_specifique_selectionne') && session()->get('objectif_specifique_selectionne') == $objectif_specifique->id)

                                            <option value="{{ $objectif_specifique->id }}" selected>
                                                {{ $objectif_specifique->intitule }}</option>
                                        @else

                                            <option value="{{ $objectif_specifique->id }}">{{ $objectif_specifique->intitule }}
                                            </option>
                                        @endif
                                    @empty

                                @endforelse
                                @endif

                            </select>
                        </div>


                        <div class="col-12  col-sm-6 form-group">


                            <label for="action_id_tache">Sélectionner une action</label>

                            <select name="action_id_tache" id="action_id_tache" data-live-search="true"
                                class="form-control selectpicker show-tick">

                                <option value="">Sélectionner une action</option>

                                @if (session()->has('list_actions_objectif_specifique_tache'))
                                    @forelse (session()->get("list_actions_objectif_specifique_tache") as $action)


                                        @if (session()->has('action_selectionnee') && session()->get('action_selectionnee') == $action->id)

                                            <option value="{{ $action->id }}" selected>{{ $action->intitule }}</option>
                                        @else

                                            <option value="{{ $action->id }}">{{ $action->intitule }}</option>
                                        @endif
                                    @empty

                                @endforelse
                                @endif

                            </select>
                        </div>


                        <div class="col-12  col-sm-6 form-group">


                            <label for="activite_id_tache">Sélectionner l'activité dont vous voulez programmer les
                                tâches</label>

                            <select name="activite_id_tache" id="activite_id_tache" data-live-search="true"
                                class="form-control selectpicker show-tick">

                                <option value="">Sélectionner une activité</option>

                                @if (session()->has('list_activites_actions_tache'))
                                    @forelse (session()->get("list_activites_actions_tache") as $activite)


                                        @if (session()->has('activite_selectionnee') && session()->get('activite_selectionnee') == $activite->id)

                                            <option value="{{ $activite->id }}" selected>{{ $activite->intitule }}</option>
                                        @else

                                            <option value="{{ $activite->id }}">{{ $activite->intitule }}</option>
                                        @endif
                                    @empty

                                @endforelse
                                @endif

                            </select>
                        </div>


                    </form>
                </div>
            </div>

            <div class="row mt-3 mb-2 ">

                <div class="col-12 ">

                    @if (Auth::user()->isAuthorized('tache', 'create'))

                        <a href="{{ route('taches-activites.create') }}" class="btn btn-primary float-right"
                            id="ajouter_tache_1" data-id-activite="{{ session()->get('activite_selectionnee') ?? '' }}">

                            <i class="fa fa-user-plus">&nbsp;</i> Ajouter une nouvelle tâche
                        </a>

                    @endif
                </div>
            </div>

            <div class=" row mt-4 card-header d-flex align-items-center has-shadow">
                <h3 class="h4">Liste des tâches programmées</h3>
            </div>

            <div class=" row mt-3 card-body bg-white has-shadow">
                <div class="table-responsive w-100">
                    <table class=" w-100 table table-striped  table-bordered table-sm " id="table-taches-programmees">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Intitulé</th>
                                <th>Coût</th>
                                <th>Financement</th>
                                <th>Début</th>
                                <th>Fin</th>
                                <th>Structure resp.</th>
                                <th>Structure associée</th>
                                <th>Mode de passation</th>
                                {{--  <th>Activité concernée</th>  --}}
                                <th>Taux Exéc.</th>
                                <th>Etat Exéc.</th>
                                <th nowrap class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>


                            @if (session()->has('list_taches_activites'))

                                @php
                                $compteur = 1;
                                @endphp

                                @forelse (session()->get("list_taches_activites") as $tache)
                                    <tr class="ligne-tableau-tache" data-id-tache="{{ $tache->id }}">
                                        <th scope="row">{{ $compteur++ }}</th>
                                        <td>
                                            @if (Auth::user()->isAuthorized('tache', 'read'))

                                                <a href="{{ route("taches-activites.show",$tache->id) }}" class="mt-2 lien-intitule-tache" data-id-tache="{{ $tache->id }}">
                                                    {{ $tache->intitule }}
                                                </a>

                                            @endif
                                            &nbsp;

                                            @if (Auth::user()->isAuthorized('tache', 'edit'))


                                                <a href="#" class="mt-2  btn-outline-warning btn-sm btn-edit-tache-intitule"
                                                    data-id-tache="{{ $tache->id }}" data-intitule-tache="{{ $tache->intitule }}"
                                                    data-toggle="tooltip" title="modifier l'intitulé de cette tâche">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                            @endif

                                            <br />


                                        </td>
                                        <td>
                                            {{ number_format($tache->cout)." FCFA" }}
                                        </td>
                                        <td>
                                            {{ $tache->source_financement }}
                                        </td>
                                        <td>
                                            {{ $tache->date_debut }}
                                        </td>
                                        <td>
                                            {{ $tache->date_fin }}
                                        </td>
                                        <td>
                                            {{ $tache->structureResponsable->intitule_organe }}
                                        </td>

                                        <td>
                                            {{ $tache->structureAssociee->intitule_organe }}
                                        </td>
                                        <td>
                                            {{ $tache->mode_passation }}
                                        </td>
                                        {{--  <td>
                                            {{ $tache->activiteConcernee->intitule }}
                                        </td>  --}}
                                        <td nowrap class="text-center">
                                            
                                            <span class="pourcentage_execution_tache" data-id-tache="{{ $tache->id }}">

                                                {{ $tache->pourcentage_execution."%"}} &nbsp;
                                            </span>

                                            @if (Auth::user()->isAuthorized('tache', 'edit'))

                                                <a href="#" class="btn-outline-warning btn-sm modifier_niveau_execution_tache"  
                                                data-id-tache="{{ $tache->id }}" 
                                                data-pourcentage-execution-tache="{{ $tache->pourcentage_execution }}"
                                                data-etat-execution-tache="{{ $tache->etat_execution }}"
                                                data-toggle="tooltip" title="Modifier le pourcentage d'évolution de cette tâche"
                                                >
        
                                                <i class="fa fa-edit">&nbsp</i>
                                                
                                            </a>

                                            @endif
                                        </td>
                                        <td class="etat_execution_tache" data-id-tache="{{ $tache->id }}">
                                            {{ $tache->etat_execution }}
                                        </td>


                                        <td nowrap class="text-center">

                                            @if (Auth::user()->isAuthorized('tache', 'edit'))
                                            
                                            <a href="{{ route('taches-activites.edit', $tache->id) }}"
                                                class="btn bg-orange btn-sm mt-1" data-toggle="tooltip"
                                                title="Modifier cette tâche">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            
                                            @endif
                                            
                                            @if (Auth::user()->isAuthorized('tache', 'delete'))

                                                <a href="#" class="btn bg-red btn-supprimer-tache btn-sm mt-1"
                                                    data-id-tache="{{ $tache->id }}" data-toggle="tooltip"
                                                    title="Supprimer cette tâche">
                                                    <i class="fa fa-trash"></i>
                                                </a>
                                            @endif

                                            @if (Auth::user()->isAuthorized('tache', 'read'))

                                                <a href="{{ route("taches-activites.show",$tache->id) }}" class="btn bg-green btn-sm " data-toggle="tooltip"
                                                    title="Visualiser cette tâche">
                                                    <i class="fa fa-eye"></i>
                                                </a>

                                            @endif

                                        </td>
                                    </tr>
                                @empty


                            @endforelse
                            @endif

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
@endsection
