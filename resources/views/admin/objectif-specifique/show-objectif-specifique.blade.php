@extends('admin.index')

@section('header-title')
    Visualiser les infos d'un objectif spécifique
@endsection
@section('title')
    Visualiser les infos d'un objectif spécifique
@endsection

@section('content')
    <section class="section-bg">
        <div class="container-fluid">

            <div class="row mb-2 mtop-20">
                <div class="col-12">
                    <a href="{{ route('objectif-specifique.index') }}" class="btn btn-primary">Retour</a>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Détails de l'objectif spécifique :
                                <span class="badge-warning p-2">{{ $objectif_specifique->intitule }}</span>
                            </h3>
                        </div>

                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 col-sm-6">
                                    <h4>Projet : </h4>
                                    @if ($objectif_specifique->projet)
                                        <a href="{{ route('projet.show', $objectif_specifique->projet->id) }}">{{ $objectif_specifique->projet->intitule_projet }}</a>
                                    @else
                                        Projet supprimé
                                    @endif
                                </div>
                                <div class="col-12 col-sm-6">
                                    Nombre d'activités : <span class="badge badge-info p-2">{{ $count_activites }}</span>
                                    &nbsp; Nombre de tâches : <span class="badge badge-info p-2">{{ $count_taches }}</span>
                                </div>

                                <div class="col-12 mt-3">
                                    @can('update', $objectif_specifique)
                                        <a href="{{ route('objectif-specifique.edit', $objectif_specifique->id) }}" class="btn btn-primary"><i class="fa fa-edit">&nbsp;</i> Editer</a>
                                    @endcan
                                    @can('delete', $objectif_specifique)
                                        <a href="#" class="btn btn-danger btn-supprimer-objectif-specifique" data-id="{{ $objectif_specifique->id }}"
                                            data-delete-url="{{ route('objectif-specifique.destroy', $objectif_specifique->id) }}"
                                            data-redirect="{{ route('objectif-specifique.index') }}"><i class="fa fa-trash">&nbsp;</i> Supprimer</a>
                                    @endcan
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Actions liées à cet objectif</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @forelse ($objectif_specifique->actions as $action)
                                    <div class="col-12 col-sm-6 mt-2">
                                        <a href="{{ route('actions.show', $action->id) }}">{{ $action->intitule }}</a>
                                    </div>
                                @empty
                                    <div class="col-12">Aucune action pour le moment</div>
                                @endforelse

                                <div class="col-12 mt-3">
                                    @can('create', [App\Models\ActionProjet::class, App\Models\ActionProjet::class])
                                        <a href="{{ route('actions.create', ['objectif_specifique_id' => $objectif_specifique->id]) }}" class="btn btn-outline-info">
                                            <i class="fa fa-plus-circle">&nbsp;</i> Ajouter une action
                                        </a>
                                    @endcan
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Autres objectifs du même projet</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @forelse ($autres_objectif_specifiques_similaires as $autre)
                                    <div class="col-12 col-sm-6 mt-2">
                                        <a href="{{ route('objectif-specifique.show', $autre->id) }}">{{ $autre->intitule }}</a>
                                    </div>
                                @empty
                                    <div class="col-12">Aucun autre objectif</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
@endsection
