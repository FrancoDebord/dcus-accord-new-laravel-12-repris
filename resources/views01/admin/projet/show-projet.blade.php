@extends('admin.index')

@section('header-title')
    Informations sur le projet
@endsection


@section('title')
    Informations sur le projet
@endsection


@section('content')
    <section class="section-bg">

        <div class="container-fluid">

            <div class="row mb-2 mtop-20">
                <div class="col-12">

                  <a href="{{ route("projet.index") }}" class="btn btn-primary">Retour</a>
                </div>
            </div>


            <div class="row">
                <div class="col-12">
                    <div class="card">

                        <div class="card-close">
                            <div class="dropdown">
                                <button type="button" id="closeCard1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-ellipsis-v"></i></button>
                                <div aria-labelledby="closeCard1" class="dropdown-menu dropdown-menu-right has-shadow"><a href="#" class="dropdown-item remove"> <i class="fa fa-times"></i>Close</a><a href="#" class="dropdown-item edit"> <i class="fa fa-gear"></i>Edit</a></div>
                            </div>
                        </div>

                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Détails des infos sur le projet  :
                                <span class="badge-warning p-2">{{ $projet ? $projet->intitule_projet :" Projet inexistant"}} </span>
                                &nbsp;

                                @if (Auth::user()->isAuthorized('projet', 'edit'))

                                    <a href="{{ route("projet.edit",$projet->id) }}" class="btn btn-outline-warning btn-sm btn-edit-intitule-projet "
                                        data-id-projet="{{ $projet->id }}"
                                        data-intitule-projet="{{ $projet->intitule_projet }}" data-toggle="tooltip"
                                        title="modifier l'intitulé de ce projet">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                @endif


                                @if (Auth::user()->isAuthorized('projet', 'read'))
                                    &nbsp;
                                    <a href="{{ route("genererPDFProjet",["id_projet"=>$projet->id]) }}" class="btn btn-outline-warning btn-sm  "
                                        target="_blank"
                                        data-id-projet="{{ $projet->id }}"
                                        data-intitule-projet="{{ $projet->intitule_projet }}" data-toggle="tooltip"
                                        title="Imprimer ce projet">
                                        <i class="fa fa-print"></i>
                                    </a>

                                @endif
                            </h3>
                        </div>

                        <div class="card-body">

                            <div class="row">

                                <div class="col-12 col-sm-6">
                                    Pourcentage d'exécution : <span class="badge badge-info p-2">{{ $projet ? $projet->pourcentage_execution:0.0 }}%</span>
                                </div>
                                <div class="col-12 col-sm-6">
                                    Etat actuel de ce projet : <span class="badge badge-info p-2">{{ $projet? $projet->etat_execution : "Projet inexistant"}}</span>
                                </div>

                                <div class="col-12 text-center mt-3">

                                    @if (Auth::user()->isAuthorized('tache', 'read'))

                                        <a href="{{ route("detailTachesActivitesActionsObjectifSpecifiqueProjetAccord",["id_projet"=>$projet? $projet->id:0]) }}" class="">
                                            Détails
                                        </a>
                                    @endif
                                    
                                </div>

                                <div class="progress w-100 mt-3" style="height: 35px">

                                    @php
                                        $class_bg = "bg-success";

                                        if($projet){

                                            if($projet->pourcentage_execution < 30){

                                                $class_bg="bg-danger";
                                            }
                                            elseif($projet->pourcentage_execution < 60){

                                                $class_bg="bg-warning";
                                            }
                                            else
                                            {
                                                $class_bg="bg-success";
                                            }
                                        }
                                    @endphp
                                    <div class="progress-bar progress-bar-striped   {{ $class_bg }}" role="progressbar" style="width: {{  $projet ? $projet->pourcentage_execution:0.0  }}%" aria-valuenow="{{  $projet ? $projet->pourcentage_execution:0.0  }}" aria-valuemin="0" aria-valuemax="100"> {{  $projet ? $projet->pourcentage_execution:0.0  }}% d'exécution</div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="row">
                <div class="col-12">
                    <div class="card">

                        <div class="card-close">
                            <div class="dropdown">
                                <button type="button" id="closeCard1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-ellipsis-v"></i></button>
                                <div aria-labelledby="closeCard1" class="dropdown-menu dropdown-menu-right has-shadow"><a href="#" class="dropdown-item remove"> <i class="fa fa-times"></i>Close</a><a href="#" class="dropdown-item edit"> <i class="fa fa-gear"></i>Edit</a></div>
                            </div>
                        </div>

                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Informations du projet</h3>
                        </div>

                        <div class="card-body">

                            <div class="row">


                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Intitulé du projet : </h4>  
                                    {{ $projet->intitule_projet }}

                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Référence du projet : </h4>  
                                    {{ $projet->reference_projet }}

                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Nature du projet : </h4>  
                                    {{ $projet->nature_projet }}

                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Pilier : </h4>  
                                    {{ $projet->pilier->intitule_pilier??"" }}

                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Axe : </h4>  
                                    {{ $projet->axe->intitule_axe??"" }}

                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Secteur d'activité : </h4>  
                                    {{ ucfirst($projet->secteurActiviteProjet->intitule_secteur??"") }}

                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Organe de tutelle : </h4>  
                                    {{ ucfirst($projet->organeTutelle->intitule_organe??"") }}

                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Arrimage ODD : </h4>  
                                    {{ ucfirst($projet->arrimageOdd->intitule_objectif??"") }}

                                </div>

                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Arrimage PND : </h4>  
                                    {{ ucfirst($projet->arrimagePnd->intitule_pnd??"") }}

                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Objectif Plan stratégique : </h4>  
                                    {{ ucfirst($projet->objectifPlanStrategiqueStructure->intitule??"") }}

                                </div>

                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Objectif global : </h4>  
                                    {{ ucfirst($projet->objectif_global) }}

                                </div>
                              
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Carte potentielle du projet : </h4>  
                                    {{ ucfirst($projet->carte_potentiel_financement) }}

                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Coût global du projet : </h4>  
                                    {{ ucfirst($projet->cout_global) }}

                                </div>

                                <div class="col-12 mt-5">

                                    <h3>Les zones d'intervention de ce projet</h3>
                                </div>


                                <div class="col-12 col-sm-6 mt-3">
                                    <h4>Départements concernés : </h4>  
                                
                                    <ul class="ma-liste">

                                    
                                    @forelse ($projet->zone_departements_affichage as $departement)
                                        
                                        <li>
                                            <a href="#">
                                                {{ $departement->nom_departement }}
                                            </a>
                                        </li>
                                    @empty
                                     
                                    <li>

                                        <p class="alert alert-info text-center">
                                            Aucun département entier...
                                        </p>
                                    </li>
                                    @endforelse
                                </ul>

                                </div>



                                <div class="col-12 col-sm-6  mt-3">
                                    <h4>Communes concernées : </h4>  
                                
                                    <ul class="ma-liste">

                                    
                                    @forelse ($projet->zone_communes_affichage as $commune)
                                        
                                        <li>
                                            <a href="#">
                                                {{ $commune->nom_commune }}
                                            </a>
                                        </li>
                                    @empty
                                     
                                    <li>

                                        <p class="alert alert-info text-center">
                                            Aucune commune entière...
                                        </p>
                                    </li>
                                    @endforelse
                                </ul>

                                </div>



                                <div class="col-12 col-sm-6  mt-3">
                                    <h4>Arrondissements concernés : </h4>  
                                
                                    <ul class="ma-liste">

                                    
                                    @forelse ($projet->zone_arrondissements_affichage as $arrondissement)
                                        
                                        <li>
                                            <a href="#">
                                                {{ $arrondissement->nom_arrondissement }}
                                            </a>
                                        </li>
                                    @empty
                                     
                                    <li>

                                        <p class="alert alert-info text-center">
                                            Aucun arrondissement entier...
                                        </p>
                                    </li>
                                    @endforelse
                                </ul>

                                </div>
                                
                                
                                
                                <div class="col-12 col-sm-6 mt-3">
                                    <h4>Villages ou quartiers de ville concernés : </h4>  
                                
                                    <ul class="ma-liste">

                                    
                                    @forelse ($projet->zone_villages_affichage as $village)
                                        
                                        <li>
                                            <a href="#">
                                                {{ $village->nom_village }}
                                            </a>
                                        </li>
                                    @empty
                                     
                                    <li>

                                        <p class="alert alert-info text-center">
                                            Aucun village entier...
                                        </p>
                                    </li>
                                    @endforelse
                                </ul>

                                </div>


                                {{-- <div class="col-12 col-sm-6 mt-3">
                                    <h4>Les objectifs spécifiques : </h4>  
                                
                                    <ul class="ma-liste">

                                    
                                    @forelse ($projet->list_objectifs_specifiques as $objectif_specifique)
                                        
                                        <li>
                                            <a href="{{ route("objectif-specifique.show",$objectif_specifique->id) }}">
                                                {{ $objectif_specifique->intitule }} ({{ $objectif_specifique->listeActionsObjectifSpecifique? count($objectif_specifique->listeActionsObjectifSpecifique):0 }} actions)
                                            </a>
                                        </li>
                                    @empty
                                    
                                    <li>
                                        <p class="alert alert-info text-center">
                                            Aucun objectif spécifique...
                                        </p>
                                    </li>
                                    @endforelse
                                </ul>

                                </div> --}}

                                <div class="col-12 mt-3">
                                    <h4>Description du projet : </h4>  
                                    {{ ucfirst($projet->description_projet) }}

                                </div>


                                <div class="col-12 mt-3">


                                    @if (Auth::user()->isAuthorized('projet', 'edit'))

                                        <a href="{{ route("projet.edit",$projet->id) }}" class="btn btn-primary">
                                            <i class="fa fa-edit">&nbsp;</i> Editer
                                        </a>
                                    @endif


                                    @if (Auth::user()->isAuthorized('projet', 'delete'))

                                        <a href="#" class="btn btn-danger btn-supprimer-projet" data-id-projet="{{ $projet->id }}">
                                            <i class="fa fa-trash">&nbsp;</i> Supprimer ce projet
                                        </a>
                                    @endif


                                    {{-- <a href="{{ route("projet.create") }}" class="btn btn-outline-info" data-id-projet="{{ $projet->id }}">
                                        <i class="fa fa-plus-circle">&nbsp;</i> Ajouter une structure à ce projet
                                    </a> --}}

                                </div>
                            </div>


                        </div>
                    </div>
                </div>

                    
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">

                        <div class="card-close">
                            <div class="dropdown">
                                <button type="button" id="closeCard1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-ellipsis-v"></i></button>
                                <div aria-labelledby="closeCard1" class="dropdown-menu dropdown-menu-right has-shadow"><a href="#" class="dropdown-item remove"> <i class="fa fa-times"></i>Close</a><a href="#" class="dropdown-item edit"> <i class="fa fa-gear"></i>Edit</a></div>
                            </div>
                        </div>

                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4"> Liste des objectifs spécifiques </h3>
                        </div>

                        <div class="card-body">

                            <div class="row">

                                <div class="col-12">
                            
                                    <ul class="ma-liste row">

                                        @forelse ( $projet->list_objectifs_specifiques  as $objectif_specifique)
                                            
                                            @if (Auth::user()->isAuthorized('objectif_specifique', 'read'))
                                                <li class="col-12 col-sm-6 mt-2">


                                                    
                                                    <a href="{{ route("objectif-specifique.show",$objectif_specifique->id) }}">
                                                        {{ $objectif_specifique->intitule }} ({{ $objectif_specifique->listeActionsObjectifSpecifique? count($objectif_specifique->listeActionsObjectifSpecifique):0 }} actions)
                                                    </a>
                                                </li>
                                            @endif
                                        @empty
                                            <li class="alert alert-warning col-12 text-center">
                                                Aucun objectif spécifique
                                            </li>
                                        @endforelse                                
                                    </ul>


                                    @if (Auth::user()->isAuthorized('objectif_specifique', 'create'))

                                        <a href="#" class="btn btn-outline-warning" id="add_nouvel_objectif_specifique" data-id-projet="{{ $projet->id }}">
                                        
                                            <i class="fa fa-plus-circle">&nbsp;</i> Ajouter un nouvel objectif spécifique
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>



            <div class="row">
                <div class="col-12">
                    <div class="card">

                        <div class="card-close">
                            <div class="dropdown">
                                <button type="button" id="closeCard1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-ellipsis-v"></i></button>
                                <div aria-labelledby="closeCard1" class="dropdown-menu dropdown-menu-right has-shadow"><a href="#" class="dropdown-item remove"> <i class="fa fa-times"></i>Close</a><a href="#" class="dropdown-item edit"> <i class="fa fa-gear"></i>Edit</a></div>
                            </div>
                        </div>

                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4"> Liste des résultats attendus </h3>
                        </div>

                        <div class="card-body">

                            <div class="row">

                                <div class="col-12">
                            
                                    <ul class="ma-liste row">

                                        @forelse ( $projet->list_resultats_attendus  as $resultat_attendu)
                                            <li class="col-12 col-sm-6 mt-2">
                                                <a href="#">
                                                    {{ $resultat_attendu->intitule }} 
                                                </a>
                                            </li>
                                        @empty
                                            <li class="alert alert-warning col-12 text-center">
                                                Aucun résultat attendu pour le moment.
                                            </li>
                                        @endforelse                                
                                    </ul>


                                    @if (Auth::user()->isAuthorized('resultat_attendu', 'create'))
                                        <a href="#" class="btn btn-outline-warning" id="add_nouveau_resultat_attendu" data-id-projet="{{ $projet->id }}">
                                        
                                            <i class="fa fa-plus-circle">&nbsp;</i> Ajouter un nouveau résultat attendu
                                        </a>

                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <section class="row dashboard-counts no-padding-bottom mtop-40">
                <div class="container-fluid">
                  <div class="row bg-white has-shadow">
                    <!-- Item -->
                    <div class="col-sm-6 col-lg-6">
                      <div class="item d-flex align-items-center">
                        <div class="icon bg-violet"><i class="fa fa-university"></i></div>
                        <div class="title"><span>Nombre d'<br>objectifs spécifiques</span>
                          <div class="progress">
                            <div role="progressbar" style="width: 25%; height: 4px;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100" class="progress-bar bg-violet"></div>
                          </div>
                        </div>
                        <div class="number">
                            <strong>{{ count($projet->list_objectifs_specifiques) }} </strong>
                            &nbsp;
                            @if (Auth::user()->isAuthorized('objectif_specifique', 'read'))

                                <a href="{{ route("detailObjectifsSpecifiquesProjetAccord",["id_projet"=>$projet->id]) }}" class="xx-small badge btn-link ">
                                    <i class="fa fa-more">&nbsp;</i> Détails
                                </a>
                            @endif
                            
                        </div>
                      </div>
                    </div>
                    <!-- Item -->
                    <div class="col-sm-6 col-lg-6">
                      <div class="item d-flex align-items-center">
                        <div class="icon bg-red"><i class="fa fa-university"></i></div>
                        <div class="title"><span>Nombre <br>d'actions au total</span>
                          <div class="progress">
                            <div role="progressbar" style="width: 70%; height: 4px;" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100" class="progress-bar bg-red"></div>
                          </div>
                        </div>
                        <div class="number">
                            <strong>{{ $count_actions}}</strong></div>
                            &nbsp;

                            @if (Auth::user()->isAuthorized('actions', 'read'))

                                <a href="{{ route("detailActionsObjectifSpecifiqueProjetAccord",["id_projet"=>$projet->id]) }}" class="xx-small badge btn-link ">
                                    <i class="fa fa-more">&nbsp;</i> Détails
                                </a>
                            @endif
                      </div>
                    </div>


                    <!-- Item -->
                    <div class="col-sm-6 col-lg-6">
                      <div class="item d-flex align-items-center">
                        <div class="icon bg-info"><i class="fa fa-bullseye"></i></div>
                        <div class="title"><span>Nombre <br>d'activités au total</span>
                          <div class="progress">
                            <div role="progressbar" style="width: 70%; height: 4px;" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100" class="progress-bar bg-red"></div>
                          </div>
                        </div>
                        <div class="number">
                            <strong>{{ $count_activites}}</strong>
                            &nbsp;

                            @if (Auth::user()->isAuthorized('activites', 'read'))

                                <a href="{{ route("detailActivitesActionsObjectifSpecifiqueProjetAccord",["id_projet"=>$projet->id]) }}" class="xx-small badge btn-link ">
                                    <i class="fa fa-more">&nbsp;</i> Détails
                                </a>
                            @endif
                        </div>
                      </div>
                    </div>
                    <!-- Item -->
                    <div class="col-sm-6 col-lg-6">
                      <div class="item d-flex align-items-center">
                        <div class="icon bg-warning"><i class="fa fa-building"></i></div>
                        <div class="title"><span>Nombre <br>de tâches au total</span>
                          <div class="progress">
                            <div role="progressbar" style="width: 70%; height: 4px;" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100" class="progress-bar bg-red"></div>
                          </div>
                        </div>
                        <div class="number">
                            <strong>{{ $count_taches}}</strong>
                            &nbsp;

                            @if (Auth::user()->isAuthorized('tache', 'read'))

                                <a href="{{ route("detailTachesActivitesActionsObjectifSpecifiqueProjetAccord",["id_projet"=>$projet->id]) }}" class="xx-small badge btn-link ">
                                    <i class="fa fa-more">&nbsp;</i> Détails
                                </a>
                            @endif
                        </div>
                      </div>
                    </div>
                    
                  </div>
                </div>
              </section>



        </div>
    </section>
@endsection