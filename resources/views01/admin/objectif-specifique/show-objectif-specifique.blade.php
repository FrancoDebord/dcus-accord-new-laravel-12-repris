@extends('admin.index')

@section('header-title')
    Visualiser les infos d'un objectif spécifique
@endsection

@section('title')
    Visualiser les infos d'un objectif spécifique
@endsection

@section('js')
    
@endsection


@section('content')
    <section class="section-bg">
        <div class="container-fluid">

            <div class="row mb-2 mtop-20">
                <div class="col-12">

                    <a href="{{ route("objectif-specifique.index") }}" class="btn btn-primary">Retour</a>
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
                            <h3 class="h4">Détails des infos sur l'objectif spécifique :
                                <span class="badge-warning p-2 lien-intitule-obj-specifique" data-id-objectif-specifique="{{ $objectif_specifique->id }}">{{ $objectif_specifique ? $objectif_specifique->intitule :" Objectif inexistant"}} </span>

                                &nbsp;

                                @if (Auth::user()->isAuthorized('objectif_specifique', 'edit'))

                                    <a href="#" class="btn btn-outline-warning btn-sm btn-edit-objectif-intitule" data-id-objectif-specifique="{{ $objectif_specifique->id }}" data-intitule-objectif-specifique="{{ $objectif_specifique->intitule }}" data-toggle="tooltip" title="modifier l'intitulé de cet objectif">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                @endif
                                
                            </h3>
                        </div>

                        <div class="card-body">

                            <div class="row">

                                <div class="col-12 col-sm-6">
                                    Pourcentage d'exécution : <span class="badge badge-info p-2">{{ $objectif_specifique ? $objectif_specifique->pourcentage_execution:0.0 }}%</span>
                                </div>
                                <div class="col-12 col-sm-6">
                                    Etat actuel de cet objectif spécifique : <span class="badge badge-info p-2">{{ $objectif_specifique? $objectif_specifique->etat_execution : "Objectif inexistant"}}</span>
                                </div>

                                <div class="col-12 text-center mt-3">

                                    @if (Auth::user()->isAuthorized('tache', 'read'))

                                        <a href="{{ route("detailTachesActivitesActionsObjectifSpecifiqueProjetAccord",["id_obj_specifique"=>$objectif_specifique? $objectif_specifique->id:0]) }}" class="">
                                            Détails
                                        </a>
                                    @endif
                                    
                                </div>

                                <div class="progress w-100 mt-3" style="height: 35px">

                                    @php
                                        $class_bg = "bg-success";

                                        if($objectif_specifique){

                                        
                                            if($objectif_specifique->pourcentage_execution < 30){

                                                $class_bg="bg-danger";
                                            }
                                            elseif($objectif_specifique->pourcentage_execution < 60){

                                                $class_bg="bg-warning";
                                            }
                                            else
                                            {
                                                $class_bg="bg-success";
                                            }
                                        }
                                    @endphp
                                    <div class="progress-bar progress-bar-striped   {{ $class_bg }}" role="progressbar" style="width: {{  $objectif_specifique ? $objectif_specifique->pourcentage_execution:0.0  }}%" aria-valuenow="{{  $objectif_specifique ? $objectif_specifique->pourcentage_execution:0.0  }}" aria-valuemin="0" aria-valuemax="100"> {{  $objectif_specifique ? $objectif_specifique->pourcentage_execution:0.0  }}% d'exécution</div>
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
                            <h3 class="h4">Informations de l'objectif spécifique</h3>
                        </div>

                        <div class="card-body">

                            <div class="row">


                                @if ($objectif_specifique == null)
                                    

                                    <div class="col-12 alert alert-danger">
                                        L'objectif spécifique que vous voulez visualiser n'existe pas.
                                    </div>
                                @else
                                    
                                        <div class="col-12 col-sm-6 col-md-4 mt-3">
                                            <h4>Intitulé de l'objectif spécifique : </h4>  
                                            {{ $objectif_specifique->intitule }}

                                        </div>


                                        
                                        <div class="col-12 col-sm-6 col-md-4 mt-3">
                                            <h4>Projet concerné : </h4>  

                                            @if (Auth::user()->isAuthorized('projet', 'read'))
                                                <a href="{{ route("projet.show",$objectif_specifique->projetConcerne->id) }}">
                                                    {{ $objectif_specifique->projetConcerne->intitule_projet }}

                                                </a>

                                            @endif
                                        </div>
                                        <div class="col-12 col-sm-6 col-md-4 mt-3">
                                            <h4>Accord concerné : </h4>  

                                            @if (Auth::user()->isAuthorized('accord_cooperation', 'read'))

                                                <a href="{{ route("accord-cooperation.show",$objectif_specifique->projetConcerne->accordConcerne->id) }}">
                                                    {{ $objectif_specifique->projetConcerne->accordConcerne->intitule }}

                                                </a>
                                            @endif
                                            
                                        </div>

                                @endif
                                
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
                            <h3 class="h4">Liste des actions affiliées à cet objectif   </h3> &nbsp;
                            (<span class="badge-warning p-1">{{ $objectif_specifique->listeActionsObjectifSpecifique ? count($objectif_specifique->listeActionsObjectifSpecifique):0 }} au total</span>)
                        </div>

                        <div class="card-body">

                            <div class="row">

                                <div class="col-12">
                            
                                    <ul class="ma-liste row">

                                        @forelse ($objectif_specifique->listeActionsObjectifSpecifique as $action)
                                            
                                        @if (Auth::user()->isAuthorized('actions', 'read'))

                                            <li class="col-12 col-sm-6 col-md-4">
                                                <a href="{{ route("actions.show",$action->id) }}">{{ $action->intitule }}</a>
                                            </li>
                                        @endif
                                        @empty
                                            <li class="alert alert-warning">
                                                Aucune action affiliée à cet objectif spécifique
                                            </li>
                                        @endforelse                                
                                    </ul>


                                    @if (Auth::user()->isAuthorized('actions', 'create') || Auth::user()->isAuthorized('objectifi_specifique', 'edit'))

                                        <a href="#" id="add_nouvelle_action" data-id-objectif-specifique="{{ $objectif_specifique->id }}" data-intitule-objectif-specifique="{{ $objectif_specifique->intitule }}" class="btn btn-outline-primary">
                                        
                                            <i class="fa fa-plus-circle">&nbsp;</i> Ajouter une nouvelle action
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
                            <h3 class="h4">Autres objectifs spécifiques  du même projet : ({{ $objectif_specifique->projetConcerne->intitule_projet }})</h3>
                        </div>

                        <div class="card-body">

                            <div class="row">

                                <div class="col-12">
                            
                                    <ul class="ma-liste row">

                                        @forelse ($autres_objectif_specifiques_similaires as $autre_objectif_specifique)
                                            
                                            @if (Auth::user()->isAuthorized('objectif_specifique', 'read'))

                                                <li class="col-12 col-sm-6 col-md-4">
                                                    <a href="{{ route("objectif-specifique.show",$autre_objectif_specifique->id) }}">{{ $autre_objectif_specifique->intitule }}</a>
                                                </li>
                                            @endif
                                        @empty
                                            <li class="alert alert-warning">
                                                Aucun autre objectif spécifique
                                            </li>
                                        @endforelse                                
                                    </ul>

                                    @if (Auth::user()->isAuthorized('objectif_specifique', 'create'))
                                        <a href="#" class="btn btn-outline-primary" id="add_nouvel_objectif_specifique" data-id-projet="{{ $objectif_specifique->projetConcerne  ?$objectif_specifique->projetConcerne ->id:0 }}">
                                        
                                            <i class="fa fa-plus-circle">&nbsp;</i> Ajouter un nouvel objectif spécifique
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
                        <div class="icon bg-red"><i class="fa fa-university"></i></div>
                        <div class="title"><span>Nombre <br>d'actions au total</span>
                          <div class="progress">
                            <div role="progressbar" style="width: 70%; height: 4px;" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100" class="progress-bar bg-red"></div>
                          </div>
                        </div>
                        <div class="number">
                            <strong>{{ count($objectif_specifique->listeActionsObjectifSpecifique)}}</strong></div>
                            &nbsp;

                            @if (Auth::user()->isAuthorized('actions', 'read'))

                                <a href="{{ route("detailActionsObjectifSpecifiqueProjetAccord",["id_obj_specifique"=>$objectif_specifique->id]) }}" class="xx-small badge btn-link ">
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

                                <a href="{{ route("detailActivitesActionsObjectifSpecifiqueProjetAccord",["id_obj_specifique"=>$objectif_specifique->id]) }}" class="xx-small badge btn-link ">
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
                            <strong>{{ $count_taches ??0}}</strong>
                            &nbsp;

                            @if (Auth::user()->isAuthorized('tache', 'read'))
                                <a href="{{ route("detailTachesActivitesActionsObjectifSpecifiqueProjetAccord",["id_obj_specifique"=>$objectif_specifique->id]) }}" class="xx-small badge btn-link ">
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