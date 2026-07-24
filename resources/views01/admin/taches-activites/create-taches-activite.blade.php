@extends('admin.index')

@section('header-title')
    Gérer les tâches relatives aux projets
@endsection
@section('title')
    Gérer les tâches relatives aux projets
@endsection

@section('js')

@endsection


@php
    $form_action=route("taches-activites.store");
    $method="POST";

    if($tache->id){

        $form_action=route("taches-activites.update",$tache->id);
        $method="PUT";
    }
@endphp

@section('content')

    <section class="section-bg">

        <div class="container-fluid">



            @if (session('message'))

                <div class="row mb-2">

                    <div class="col-12 alert alert-success text-center">
                        {{ session('message') }}
                    </div>
                </div>
            @endif


            @if ($errors->any())
                <div class="alert alert-danger row mb-2">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="row mb-2 mt-2">
                <div class="col-12">

                    <a href="{{ route('taches-activites.index') }}" class="btn btn-primary">Retour</a>
                </div>
            </div>

            <div class="row">

                <div class="col-12">
                    <div class="card">
                        <div class="card-close">
                            <div class="dropdown">
                                <button type="button" id="closeCard1" data-toggle="dropdown" aria-haspopup="true"
                                    aria-expanded="false" class="dropdown-toggle"><i class="fa fa-ellipsis-v"></i></button>
                                <div aria-labelledby="closeCard1" class="dropdown-menu dropdown-menu-right has-shadow"><a
                                        href="#" class="dropdown-item remove"> <i class="fa fa-times"></i>Close</a><a
                                        href="#" class="dropdown-item edit"> <i class="fa fa-gear"></i>Edit</a></div>
                            </div>
                        </div>
                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Informations pour sélectionner une activité</h3>
                        </div>

                        <div class="card-body">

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
        
                                    <select name="activite_id_tache" id="activite_id_tache_form" data-live-search="true"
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
                </div>
            </div>


            <div class="row">

                <div class="col-12">
                    <div class="card">
                        <div class="card-close">
                            <div class="dropdown">
                                <button type="button" id="closeCard1" data-toggle="dropdown" aria-haspopup="true"
                                    aria-expanded="false" class="dropdown-toggle"><i class="fa fa-ellipsis-v"></i></button>
                                <div aria-labelledby="closeCard1" class="dropdown-menu dropdown-menu-right has-shadow"><a
                                        href="#" class="dropdown-item remove"> <i class="fa fa-times"></i>Close</a><a
                                        href="#" class="dropdown-item edit"> <i class="fa fa-gear"></i>Edit</a></div>
                            </div>
                        </div>
                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Informations de la tâche</h3>
                        </div>
                        <div class="card-body">
                            <p>Programmer une tâche.</p>

                            <form action="{{ $form_action }}" method="POST">
                                @csrf

                                <input type="hidden" name="_method" value="{{ $method }}" />
                                <input type="hidden" id="activite_obj_spec_id" name="activite_obj_spec_id" value="{{ session()->get("activite_selectionnee")??"" }}" />


                                <div class="row">

                                    <div class="form-group col-12 col-sm-6 col-md-6 ">
                                        <label class="form-control-label">Intitulé de la tâche</label>
                                        <input type="text" value="{{ old('intitule') ?? ($tache->intitule ?? '') }}"
                                            name="intitule" id="intitule" placeholder="Intitulé de la tâche"
                                            class="form-control @error('intitule') is-invalid @enderror">

                                        @error('intitule')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>


                                    <div class="form-group col-12 col-sm-6 col-md-6 ">
                                        <label class="form-control-label">Coût global de la tâche</label>
                                        <input type="number" value="{{ old('cout') ?? ($tache->cout ?? '') }}" name="cout"
                                            id="cout" placeholder="Coût total de cette tâche"
                                            class="form-control @error('cout') is-invalid @enderror">

                                        @error('cout')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6 ">
                                        <label class="form-control-label">Date de début</label>
                                        <input type="date" value="{{ old('date_debut') ?? ($tache->date_debut ?? '') }}"
                                            name="date_debut" id="date_debut" placeholder="YYYY-MM-DD"
                                            class="form-control @error('date_debut') is-invalid @enderror">

                                        @error('date_debut')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>


                                    <div class="form-group col-12 col-sm-6 col-md-6 ">
                                        <label class="form-control-label">Date de fin</label>
                                        <input type="date" value="{{ old('date_fin') ?? ($tache->date_fin ?? '') }}"
                                            name="date_fin" id="date_fin" placeholder="YYYY-MM-DD"
                                            class="form-control @error('date_fin') is-invalid @enderror">

                                        @error('date_fin')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>


                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label">Source de financement</label>

                                        <select name="source_financement" id="source_financement" data-live-search="true"
                                            data-selected-text-format="count > 4"
                                            class="form-control selectpicker show-tick  @error('source_financement') is-invalid @enderror">

                                            <option value="">Sélectionner une source de financement</option>
                                            @php
                                            $source_financements_tache= [
                                            "Budget","Financement","Fonds propres","Autre" ];

                                            $source_financements_selected = [];



                                            $source_financements_selected = old("source_financement") ??
                                            $tache->source_financement ??"";


                                            @endphp

                                            @forelse ($source_financements_tache as $key=>$source_financement)

                                                @if ($source_financement == $source_financements_selected)

                                                    <option value="{{ $source_financement }}" selected>
                                                        {{ ucfirst($source_financement) }}</option>
                                                @else
                                                    <option value="{{ $source_financement }}">{{ ucfirst($source_financement) }}
                                                    </option>

                                                @endif
                                            @empty

                                            @endforelse
                                        </select>

                                        @error('source_financement')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>

                                        @enderror
                                    </div>


                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label">Structure responsable</label>

                                        <select name="structure_responsable" id="structure_responsable"
                                            data-live-search="true" data-selected-text-format="count > 2"
                                            class="form-control selectpicker show-tick  @error('structure_responsable') is-invalid @enderror">

                                            <option value="">Sélectionner une structure</option>
                                            @php
                                            $structure_selected =
                                            old("structure_responsable")??$tache->structure_responsable ??"";
                                            @endphp

                                            @forelse ($all_organe_tutelle as $key=>$organe_tutelle)

                                                @if ($organe_tutelle->id == $structure_selected)

                                                    <option value="{{ $organe_tutelle->id }}" selected>
                                                        {{ ucfirst($organe_tutelle->intitule_organe) }}</option>
                                                @else
                                                    <option value="{{ $organe_tutelle->id }}">
                                                        {{ ucfirst($organe_tutelle->intitule_organe) }}</option>

                                                @endif
                                            @empty

                                            @endforelse
                                        </select>

                                        @error('structure_responsable')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>



                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label">Structure associée</label>

                                        <select name="structure_associee" id="structure_associee" data-live-search="true"
                                            data-selected-text-format="count > 2"
                                            class="form-control selectpicker show-tick  @error('structure_associee') is-invalid @enderror">

                                            <option value="">Sélectionner une structure</option>
                                            @php
                                            $structure_selected = old("structure_associee")??$tache->structure_associee
                                            ??"";
                                            @endphp

                                            @forelse ($all_organe_tutelle as $key=>$organe_tutelle)

                                                @if ($organe_tutelle->id == $structure_selected)

                                                    <option value="{{ $organe_tutelle->id }}" selected>
                                                        {{ ucfirst($organe_tutelle->intitule_organe) }}</option>
                                                @else
                                                    <option value="{{ $organe_tutelle->id }}">
                                                        {{ ucfirst($organe_tutelle->intitule_organe) }}</option>

                                                @endif
                                            @empty

                                            @endforelse
                                        </select>

                                        @error('structure_associee')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>


                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label">Mode de passation</label>

                                        <select name="mode_passation" id="mode_passation" data-live-search="true"
                                            data-selected-text-format="count > 4"
                                            class="form-control selectpicker show-tick  @error('mode_passation') is-invalid @enderror">

                                            <option value="">Sélectionner un mode d'exécution</option>
                                            @php
                                            $mode_passations_tache= [
                                            "AOOO","GG","AOR","DC","AOI","BC"
                                            ];

                                            $mode_passation_selected = old("mode_passation") ?? $tache->mode_passation ??"";

                                            @endphp

                                            @forelse ($mode_passations_tache as $key=>$mode_passation)

                                                @if ($mode_passation == $mode_passation_selected)

                                                    <option value="{{ $mode_passation }}" selected>
                                                        {{ ucfirst($mode_passation) }}</option>
                                                @else
                                                    <option value="{{ $mode_passation }}">{{ ucfirst($mode_passation) }}
                                                    </option>

                                                @endif
                                            @empty

                                            @endforelse
                                        </select>

                                        @error('mode_passation')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>

                                        @enderror
                                    </div>


                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label">Pourcentage d'exécution de cette tâche</label>

                                        <div class="w-100 mtop-10">

                                            @php
                                            $pourcentage = old("pourcentage_execution")??$tache->pourcentage_execution??0;

                                            @endphp
                                            <input type="range" min="0" max="100" step="0.25" value="{{ $pourcentage }}"
                                                id="pourcentage_execution" name="pourcentage_execution"
                                                class="  form-control-range @error('pourcentage_execution') is-invalid @enderror">

                                            <div class="input-group">

                                                <input type="number" id="textInput" class="form-control"  min="0" max="100" step="0.25"
                                                    value="{{ $pourcentage }}">

                                                <div class="input-group-append">
                                                    <span class="input-group-text">%</span>
                                                </div>
                                            </div>
                                        </div>


                                        @error('pourcentage_execution')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>

                                        @enderror
                                    </div>
                                    
                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label">Etat d'exécution de cette tâche</label>

                                        <select name="etat_execution" id="etat_execution" data-live-search="true"
                                            data-selected-text-format="count > 4"
                                            class="form-control selectpicker show-tick  @error('etat_execution') is-invalid @enderror">

                                            <option value="">Sélectionner un état </option>
                                            @php
                                            $etat_execution_tache= [
                                            "en cours","terminé","abandonné"
                                            ];

                                            $etat_execution_selected = old("etat_execution") ?? $tache->etat_execution ??"";

                                            @endphp

                                            @forelse ($etat_execution_tache as $key=>$etat_execution)

                                                @if ($etat_execution == $etat_execution_selected)

                                                    <option value="{{ $etat_execution }}" selected>
                                                        {{ ucfirst($etat_execution) }}</option>
                                                @else
                                                    <option value="{{ $etat_execution }}">{{ ucfirst($etat_execution) }}
                                                    </option>

                                                @endif
                                            @empty

                                            @endforelse
                                        </select>

                                        @error('etat_execution')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>

                                        @enderror
                                    </div>


                                    


                                    <div class="form-group col-12">
                                        <label class="form-control-label">Observation</label>

                                        @php
                                        $observation = old("observation")??$tache->observation??"";
                                        @endphp

                                        <textarea name="observation" id="observation"
                                            class="form-control zone_texte @error('observation') is-invalid @enderror"
                                            cols="30" rows="10">{{ $observation }}</textarea>

                                        @error('observation')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>


                                    <div class="form-group col-12">       
                                        <button type="submit" value="Signin" class="btn btn-primary">
                                            <i class="fa fa-plus-circle">&nbsp;</i> Enregistrer la tâche
                                        </button>
                                        <button type="reset" value="Signin" class="btn btn-danger">
                                            <i class="fa fa-eraser">&nbsp;</i> Effacer les champs
                                        </button>
                                      </div>



                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>




        </div>
    </section>

@endsection
