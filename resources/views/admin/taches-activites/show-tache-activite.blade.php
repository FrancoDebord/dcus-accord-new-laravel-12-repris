@extends('admin.index')

@section('header-title')
    Visualiser les infos d'une tâche
@endsection

@section('title')
    Visualiser les infos d'une tâche
@endsection

@section('js')
    
@endsection


@section('content')
    <section class="section-bg">
        <div class="container-fluid">

            <div class="row mb-2 mtop-20">
                <div class="col-12">

                  <a href="{{ route("taches-activites.index") }}" class="btn btn-primary">Retour</a>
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
                            <h3 class="h4">Détails des infos sur la tâche :
                                <span class="badge-warning p-2 lien-intitule-tache" data-id-tache="{{ $tache->id }}">{{ $tache? $tache->intitule : "Tâche inexistante"}} </span>
                                &nbsp;

                                @if (Auth::user()->isAuthorized('tache', 'edit'))


                                    <a href="#" class="btn btn-sm btn-outline-warning btn-edit-tache-intitule"
                                        data-id-tache="{{ $tache->id }}" data-intitule-tache="{{ $tache->intitule }}"
                                        data-toggle="tooltip" title="modifier l'intitulé de cette tâche">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                @endif
                                
                            </h3>
                        </div>

                        <div class="card-body">

                            <div class="row">

                                <div class="col-12 col-sm-6">
                                    Pourcentage d'exécution : <span class="badge badge-info p-2 pourcentage_execution_tache" data-id-tache="{{ $tache->id }}">{{ $tache ?$tache->pourcentage_execution : 0.0}}%</span>
                                </div>
                                <div class="col-12 col-sm-6">
                                    Etat actuel de la tâche : <span class="badge badge-info p-2 etat_execution_tache" data-id-tache="{{ $tache->id }}">{{ $tache ? ucfirst($tache->etat_execution) : "Tâche inexistante"}}</span>
                                </div>


                                @if (Auth::user()->isAuthorized('tache', 'edit'))


                                    <div class="col-12 col-sm-6 mt-3">

                                        <a href="#" class="modifier_niveau_execution_tache" 
                                            data-id-tache="{{ $tache->id }}" 
                                            data-pourcentage-execution-tache="{{ $tache->pourcentage_execution }}"
                                            data-etat-execution-tache="{{ $tache->etat_execution }}"
                                            >

                                            <i class="fa fa-superpowers">&nbsp</i>
                                            Modifier le pourcentage d'exécution
                                        </a>
                                    </div>
                                    <div class="col-12 col-sm-6 mt-3">
    
                                        <a href="{{ route("taches-activites.edit", $tache->id) }}">
                                            <i class="fa fa-edit">&nbsp</i>
                                            Editer cette tâche
                                        </a>
    
                                    </div>
                                @endif
                                


                                <div class="progress w-100 mt-3" style="height: 35px">

                                    @php
                                        $class_bg = "bg-success";

                                        if($tache){

                                            if($tache->pourcentage_execution < 30){

                                                $class_bg="bg-danger";
                                            }
                                            elseif($tache->pourcentage_execution < 60){

                                                $class_bg="bg-warning";
                                            }
                                            else
                                            {
                                                $class_bg="bg-success";
                                            }
                                        }
                                    @endphp
                                    <div class="progress-bar progress-bar-striped   {{ $class_bg }}" role="progressbar" style="width: {{  $tache ? $tache->pourcentage_execution:0.0  }}%" aria-valuenow="{{  $tache ? $tache->pourcentage_execution:0.0  }}" aria-valuemin="0" aria-valuemax="100"> {{  $tache ? $tache->pourcentage_execution:0.0  }}% d'exécution</div>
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
                            <h3 class="h4">Informations de la tâche</h3>
                        </div>

                        <div class="card-body">

                            <div class="row">


                                @if ($tache == null)
                                    

                                    <div class="col-12 alert alert-danger">
                                        La tâche que vous voulez visualiser n'existe pas.
                                    </div>
                                @else
                                    
                                        <div class="col-12 col-sm-6 col-md-4 mt-3">
                                            <h4>Intitulé de la tâche : </h4>  
                                            {{ $tache->intitule }}

                                        </div>

                                        <div class="col-12 col-sm-6 col-md-4 mt-3">
                                            <h4>Coût de la tâche : </h4>  
                                            {{ number_format($tache->cout) }} FCFA

                                        </div>
                                        <div class="col-12 col-sm-6 col-md-4 mt-3">
                                            <h4>Source de financement : </h4>  
                                            {{ $tache->source_financement }}

                                        </div>

                                        <div class="col-12 col-sm-6 col-md-4 mt-3">
                                            <h4>Date de début : </h4>  
                                            {{date("d/m/Y", strtotime( $tache->date_debut)) }}

                                        </div>
                                        <div class="col-12 col-sm-6 col-md-4 mt-3">
                                            <h4>Date de fin : </h4>  
                                            {{ date("d/m/Y", strtotime( $tache->date_fin))  }}

                                        </div>
                                        <div class="col-12 col-sm-6 col-md-4 mt-3">
                                            <h4>Activité concernée par cette tâche : </h4>  
                                            <a href="{{ route("activites.show",$tache->activiteConcernee->id) }}">
                                                {{ $tache->activiteConcernee->intitule }}
                                            </a>

                                        </div>
                                        <div class="col-12 col-sm-6 col-md-4 mt-3">
                                            <h4>Structure responsable : </h4>  
                                            <a href="#">
                                                {{ $tache->structureResponsable->intitule_organe }}
                                            </a>

                                        </div>
                                        <div class="col-12 col-sm-6 col-md-4 mt-3">
                                            <h4>Structure associée : </h4>  
                                            <a href="#">
                                                {{ $tache->structureAssociee->intitule_organe }}
                                            </a>

                                        </div>
                                        
                                        <div class="col-12 col-sm-6 col-md-4 mt-3">
                                            <h4>Mode de passation : </h4>  
                                            {{ $tache->mode_passation }}

                                        </div>
                                        <div class="col-12 col-sm-6 col-md-4 mt-3">
                                            <h4>Etat de la tâche : </h4>  
                                            {{ $tache->etat_execution }}

                                        </div>
                                        <div class="col-12 col-sm-6 col-md-4 mt-3">
                                            <h4>Taux d'exécution de la tâche : </h4>  
                                            {{ $tache->pourcentage_execution."%" }}

                                        </div>
                                        <div class="col-12  mt-3">
                                            <h4>Observations sur cette tâche : </h4>  
                                            {{ $tache->observation }}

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
                            <h3 class="h4">Autres tâches de la même catégorie</h3>
                        </div>

                        <div class="card-body">

                            <div class="row">

                                <div class="col-12">
                            
                                    <ul class="ma-liste row">

                                        @forelse ($autres_taches_similiaires as $tache)

                                            @if (Auth::user()->isAuthorized('tache', 'read'))

                                                <li class="col-12 col-sm-6 col-md-4">
                                                    <a href="{{ route("taches-activites.show",$tache->id) }}">{{ $tache->intitule }}</a>
                                                </li>
                                            @endif
                                        
                                        @empty
                                            <li class="alert alert-warning">
                                                Aucune autre tâche
                                            </li>
                                        @endforelse                                
                                    </ul>


                                    @if (Auth::user()->isAuthorized('tache', 'create'))

                                        <a href="{{ route("taches-activites.create",['id_activite'=> $tache->activiteConcernee ? $tache->activiteConcernee->id:0]) }}" class="btn btn-outline-primary">
                                        
                                            <i class="fa fa-plus-circle">&nbsp;</i> Ajouter une nouvelle tâche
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