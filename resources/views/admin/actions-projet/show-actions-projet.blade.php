@extends('admin.index')

@section('header-title')
    Visualiser les infos d'une action
@endsection

@section('title')
    Visualiser les infos d'une action
@endsection

@section('js')
    
@endsection


@section('content')
    <section class="section-bg">
        <div class="container-fluid">

            <div class="row mb-2 mtop-20">
                <div class="col-12">

                    <a href="{{ route("actions.index") }}" class="btn btn-primary">Retour</a>
                </div>
            </div>


            <div class="row">
                <div class="col-12">
                    <div class="card">

                        {{-- <div class="card-close">
                            <div class="dropdown">
                                <button type="button" id="closeCard1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-ellipsis-v"></i></button>
                                <div aria-labelledby="closeCard1" class="dropdown-menu dropdown-menu-right has-shadow"><a href="#" class="dropdown-item remove"> <i class="fa fa-times"></i>Close</a><a href="#" class="dropdown-item edit"> <i class="fa fa-gear"></i>Edit</a></div>
                            </div>
                        </div> --}}

                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Détails des infos sur l'action :
                                <span class="badge-warning p-2 lien-intitule-action" data-id-action="{{ $action->id }}">{{ $action ? $action->intitule :" Action inexistante"}} </span>
                                &nbsp;

                                @if (Auth::user()->isAuthorized('actions', 'edit'))

                                    <a href="#" class="btn btn-outline-warning btn-sm btn-edit-action-intitule"
                                        data-id-action="{{ $action->id }}"
                                        data-intitule-action="{{ $action->intitule }}" data-toggle="tooltip"
                                        title="modifier l'intitulé de cette action">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                @endif
                                
                            </h3>
                        </div>

                        <div class="card-body">

                            <div class="row">

                                <div class="col-12 col-sm-6">
                                    Pourcentage d'exécution : <span class="badge badge-info p-2">{{ $action ? $action->pourcentage_execution:0.0 }}%</span>
                                </div>
                                <div class="col-12 col-sm-6">
                                    Etat actuel de cette action : <span class="badge badge-info p-2">{{ $action? $action->etat_execution : "Action inexistante"}}</span>
                                </div>

                                <div class="col-12 text-center mt-3">

                                    @if (Auth::user()->isAuthorized('tache', 'edit'))

                                        <a href="{{ route("detailTachesActivitesActionsObjectifSpecifiqueProjetAccord",["id_action"=>$action? $action->id:0]) }}" class="">
                                            Détails
                                        </a>
                                    @endif
                                    
                                </div>

                                <div class="progress w-100 mt-3" style="height: 35px">

                                    @php
                                        $class_bg = "bg-success";

                                        if($action){

                                            if($action->pourcentage_execution < 30){

                                                $class_bg="bg-danger";
                                            }
                                            elseif($action->pourcentage_execution < 60){

                                                $class_bg="bg-warning";
                                            }
                                            else
                                            {
                                                $class_bg="bg-success";
                                            }
                                        }
                                    @endphp
                                    <div class="progress-bar progress-bar-striped   {{ $class_bg }}" role="progressbar" style="width: {{  $action ? $action->pourcentage_execution:0.0  }}%" aria-valuenow="{{  $action ? $action->pourcentage_execution:0.0  }}" aria-valuemin="0" aria-valuemax="100"> {{  $action ? $action->pourcentage_execution:0.0  }}% d'exécution</div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="row">
                <div class="col-12">
                    <div class="card">

                        {{-- <div class="card-close">
                            <div class="dropdown">
                                <button type="button" id="closeCard1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-ellipsis-v"></i></button>
                                <div aria-labelledby="closeCard1" class="dropdown-menu dropdown-menu-right has-shadow"><a href="#" class="dropdown-item remove"> <i class="fa fa-times"></i>Close</a><a href="#" class="dropdown-item edit"> <i class="fa fa-gear"></i>Edit</a></div>
                            </div>
                        </div> --}}

                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Informations de l'action</h3>
                        </div>

                        <div class="card-body">

                            <div class="row">


                                @if ($action == null)
                                    

                                    <div class="col-12 alert alert-danger">
                                        L'action que vous voulez visualiser n'existe pas.
                                    </div>
                                @else
                                    
                                        <div class="col-12 col-sm-6 col-md-4 mt-3">
                                            <h4>Intitulé de l'action : </h4>  
                                            {{ $action->intitule }}

                                        </div>


                                        <div class="col-12 col-sm-6 col-md-4 mt-3">
                                            <h4>Objectif spécifique concerné : </h4>  

                                            @if (Auth::user()->isAuthorized('objectif_specifique', 'read'))

                                                <a href="{{ route("objectif-specifique.show",$action->objectifSpecifiqueConcerne->id) }}">
                                                    {{ $action->objectifSpecifiqueConcerne->intitule }}
                                                </a>
                                            @endif
                                            

                                        </div>
                                        <div class="col-12 col-sm-6 col-md-4 mt-3">
                                            <h4>Projet concerné : </h4> 
                                            
                                            @if (Auth::user()->isAuthorized('projet', 'read'))

                                                <a href="{{ route("projet.show",$action->objectifSpecifiqueConcerne->projetConcerne->id) }}">
                                                    {{ $action->objectifSpecifiqueConcerne->projetConcerne->intitule_projet }}

                                                </a>

                                            @endif
                                        </div>
                                        <div class="col-12 col-sm-6 col-md-4 mt-3">
                                            <h4>Accord concerné : </h4>  

                                            @if (Auth::user()->isAuthorized('accord_cooperation', 'read'))

                                                <a href="{{ route("accord-cooperation.show",$action->objectifSpecifiqueConcerne->projetConcerne->accordConcerne->id) }}">
                                                    {{ $action->objectifSpecifiqueConcerne->projetConcerne->accordConcerne->intitule }}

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

                        {{-- <div class="card-close">
                            <div class="dropdown">
                                <button type="button" id="closeCard1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-ellipsis-v"></i></button>
                                <div aria-labelledby="closeCard1" class="dropdown-menu dropdown-menu-right has-shadow"><a href="#" class="dropdown-item remove"> <i class="fa fa-times"></i>Close</a><a href="#" class="dropdown-item edit"> <i class="fa fa-gear"></i>Edit</a></div>
                            </div>
                        </div> --}}

                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Liste des activités liées à cette action</h3>
                        </div>

                        <div class="card-body">

                            <div class="row">

                                <div class="col-12">
                            
                                    <ul class="ma-liste row">

                                        @forelse ($action->listeActivites as $activite)
                                            
                                            @if (Auth::user()->isAuthorized('activites', 'read'))

                                                <li class="col-12 col-sm-6 col-md-4">
                                                    <a href="{{ route("activites.show",$activite->id) }}">{{ $activite->intitule }}</a>
                                                </li>

                                            @endif
                                        @empty
                                            <li class="alert alert-warning">
                                                Aucune autre activité
                                            </li>
                                        @endforelse                                
                                    </ul>

                                    @if (Auth::user()->isAuthorized('activites', 'create') || Auth::user()->isAuthorized('actions', 'edit'))

                                        <a href="#" id="add_nouvelle_activite" data-intitule-action="{{ $action->intitule }}" data-id-action="{{ $action->id }}"  class="btn btn-outline-primary">
                                        
                                            <i class="fa fa-plus-circle">&nbsp;</i> Ajouter une nouvelle activité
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

                        {{-- <div class="card-close">
                            <div class="dropdown">
                                <button type="button" id="closeCard1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-ellipsis-v"></i></button>
                                <div aria-labelledby="closeCard1" class="dropdown-menu dropdown-menu-right has-shadow"><a href="#" class="dropdown-item remove"> <i class="fa fa-times"></i>Close</a><a href="#" class="dropdown-item edit"> <i class="fa fa-gear"></i>Edit</a></div>
                            </div>
                        </div> --}}

                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Autres actions de la même catégorie (Obj spécifique : {{ $action->objectifSpecifiqueConcerne->intitule }})</h3>
                        </div>

                        <div class="card-body">

                            <div class="row">

                                <div class="col-12">
                            
                                    <ul class="ma-liste row">

                                        @forelse ($autres_actions_similaires as $action)

                                            @if (Auth::user()->isAuthorized('actions', 'read'))
                                                
                                                <li class="col-12 col-sm-6 col-md-4">
                                                    <a href="{{ route("actions.show",$action->id) }}">{{ $action->intitule }}</a>
                                                </li>
                                            @endif
                                        @empty
                                            <li class="alert alert-warning">
                                                Aucune autre action
                                            </li>
                                        @endforelse                                
                                    </ul>


                                    @if (Auth::user()->isAuthorized('actions', 'create'))
                                        
                                        <a href="#" id="add_nouvelle_action" data-id-objectif-specifique="{{ $action->objectifSpecifiqueConcerne ?$action->objectifSpecifiqueConcerne->id:0 }}" data-intitule-objectif-specifique="{{ $action->objectifSpecifiqueConcerne ?$action->objectifSpecifiqueConcerne->intitule:"" }}" class="btn btn-outline-primary">
                                        
                                            <i class="fa fa-plus-circle">&nbsp;</i> Ajouter une nouvelle action
                                        </a>
                                    @endif


                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        

        </div>
    </section>
@endsection