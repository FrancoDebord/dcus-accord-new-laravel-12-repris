@extends('admin.index')

@section('header-title')
    Visualiser les infos d'une activité
@endsection

@section('title')
    Visualiser les infos d'une activité
@endsection

@section('js')
    
@endsection


@section('content')
    <section class="section-bg">
        <div class="container-fluid">

            <div class="row mb-2 mtop-20">
                <div class="col-12">

                  <a href="{{ route("activites.index") }}" class="btn btn-primary">Retour</a>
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
                            <h3 class="h4">Détails des infos sur l'activité : 
                                <span class="badge-warning p-2 lien-intitule-activite"  data-id-activite="{{ $activite->id }}">{{ $activite ? $activite->intitule :" Activité inexistante"}} </span></h3>
                                &nbsp;

                                @if (Auth::user()->isAuthorized('activites', 'edit'))
                                     

                                    <a href="#" class="btn btn-outline-warning btn-sm btn-edit-activite-intitule"
                                        data-id-activite="{{ $activite->id }}"
                                        data-intitule-activite="{{ $activite->intitule }}" data-toggle="tooltip"
                                        title="modifier l'intitulé de cette activité">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                @endif
                        </div>

                        <div class="card-body">

                            <div class="row">

                                <div class="col-12 col-sm-6">
                                    Pourcentage d'exécution : <span class="badge badge-info p-2">{{ $activite ? $activite->pourcentage_execution:0.0 }}%</span>
                                </div>
                                <div class="col-12 col-sm-6">
                                    Etat actuel de l'activité : <span class="badge badge-info p-2">{{ $activite? $activite->etat_execution : "Activité inexistante"}}</span>
                                </div>

                                <div class="col-12 text-center mt-3">

                                    @if (Auth::user()->isAuthorized('tache', 'read'))
                                     
                                        <a href="{{ route("detailTachesActivitesActionsObjectifSpecifiqueProjetAccord",["id_activite"=>$activite? $activite->id:0]) }}" class="">
                                            Détails
                                        </a>

                                    @endif
                                </div>

                                <div class="progress w-100 mt-3" style="height: 35px">

                                    @php
                                        $class_bg = "bg-success";

                                        if($activite){

                                            if($activite->pourcentage_execution < 30){

                                                $class_bg="bg-danger";
                                            }
                                            elseif($activite->pourcentage_execution < 60){

                                                $class_bg="bg-warning";
                                            }
                                            else
                                            {
                                                $class_bg="bg-success";
                                            }
                                        }
                                    @endphp
                                    <div class="progress-bar progress-bar-striped   {{ $class_bg }}" role="progressbar" style="width: {{  $activite ? $activite->pourcentage_execution:0.0  }}%" aria-valuenow="{{  $activite ? $activite->pourcentage_execution:0.0  }}" aria-valuemin="0" aria-valuemax="100"> {{  $activite ? $activite->pourcentage_execution:0.0  }}% d'exécution</div>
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
                            <h3 class="h4">Informations de l'activité</h3>
                        </div>

                        <div class="card-body">

                            <div class="row">


                                @if ($activite == null)
                                    

                                    <div class="col-12 alert alert-danger">
                                        L'activité que vous voulez visualiser n'existe pas.
                                    </div>
                                @else
                                    
                                        <div class="col-12 col-sm-6 col-md-4 mt-3">
                                            <h4>Intitulé de l'activité : </h4>  
                                            {{ $activite->intitule }}

                                        </div>


                                        <div class="col-12 col-sm-6 col-md-4 mt-3">
                                            <h4>Action concernée : </h4>  

                                            @if (Auth::user()->isAuthorized('actions', 'read'))
                                    
                                                <a href="{{ route("actions.show",$activite->actionConcernee->id) }}">{{ $activite->actionConcernee->intitule }}</a>
                                            @endif

                                        </div>

                                        <div class="col-12 col-sm-6 col-md-4 mt-3">
                                            <h4>Objectif spécifique concerné : </h4>  

                                            @if (Auth::user()->isAuthorized('objectif_specifique', 'read'))
                                            
                                                <a href="{{ route("objectif-specifique.show",$activite->actionConcernee->objectifSpecifiqueConcerne->id) }}">
                                                    {{ $activite->actionConcernee->objectifSpecifiqueConcerne->intitule }}
                                                </a>

                                            @endif

                                        </div>
                                        <div class="col-12 col-sm-6 col-md-4 mt-3">
                                            <h4>Projet concerné : </h4>
                                            @if (Auth::user()->isAuthorized('projet', 'read'))
                                            
                                                <a href="{{ route("projet.show",$activite->actionConcernee->objectifSpecifiqueConcerne->projetConcerne->id) }}">
                                                    {{ $activite->actionConcernee->objectifSpecifiqueConcerne->projetConcerne->intitule_projet }}

                                                </a>

                                            @endif
                                        </div>
                                        <div class="col-12 col-sm-6 col-md-4 mt-3">
                                            <h4>Accord concerné : </h4>  

                                            @if (Auth::user()->isAuthorized('accord_cooperation', 'read'))
                                    
                                                <a href="{{ route("accord-cooperation.show",$activite->actionConcernee->objectifSpecifiqueConcerne->projetConcerne->accordConcerne->id) }}">
                                                    {{ $activite->actionConcernee->objectifSpecifiqueConcerne->projetConcerne->accordConcerne->intitule }}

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
                            <h3 class="h4">Liste des tâches affiliées à cette tâche</h3>
                        </div>

                        <div class="card-body">

                            <div class="row">

                                <div class="col-12">
                            
                                    <ul class="ma-liste row">

                                        @forelse ($list_taches_activites as $tache)

                                        @if (Auth::user()->isAuthorized('tache', 'read'))
                                     
                                            <li class="col-12 col-sm-6 col-md-4">
                                                <a href="{{ route("taches-activites.show",$tache->id) }}">{{ $tache->intitule }}</a>
                                            </li>

                                        @endif
                                        @empty
                                            <li class="alert alert-warning">
                                                Aucune tâche affiliée à cette activité
                                            </li>
                                        @endforelse                                
                                    </ul>


                                    @if (Auth::user()->isAuthorized('tache', 'read'))
                                     
                                        <a href="{{ route("taches-activites.create",['id_activite'=>$activite->id]) }}" class="btn btn-outline-primary">
                                        
                                            <i class="fa fa-plus-circle">&nbsp;</i> Ajouter une nouvelle tâche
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
                            <h3 class="h4">Autres activités de la même catégorie</h3>
                        </div>

                        <div class="card-body">

                            <div class="row">

                                <div class="col-12">
                            
                                    <ul class="ma-liste row">

                                        @forelse ($autres_activites_similaires as $activite)
                                            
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


                                    @if (Auth::user()->isAuthorized('activites', 'create'))
                                     
                                        <a href="#" id="add_nouvelle_activite" data-intitule-action="{{ $activite->actionConcernee ? $activite->actionConcernee->intitule :""}}" data-id-action="{{ $activite->actionConcernee ?$activite->actionConcernee ->id:0 }}"  class="btn btn-outline-primary">
                                        
                                            <i class="fa fa-plus-circle">&nbsp;</i> Ajouter une nouvelle activité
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