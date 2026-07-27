@extends('admin.index')

@section('header-title')
    Visualiser les infos d'une action
@endsection
@section('title')
    Visualiser les infos d'une action
@endsection

@section('content')
    <section class="section-bg">
        <div class="container-fluid">

            <div class="row mb-2 mtop-20">
                <div class="col-12">
                    <a href="{{ route('actions.index') }}" class="btn btn-primary">Retour</a>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Détails de l'action :
                                <span class="badge-warning p-2">{{ $action->intitule }}</span>
                            </h3>
                        </div>

                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 col-sm-6">
                                    <h4>Objectif spécifique : </h4>
                                    @if ($action->objectifSpecifique)
                                        <a href="{{ route('objectif-specifique.show', $action->objectifSpecifique->id) }}">{{ $action->objectifSpecifique->intitule }}</a>
                                    @else
                                        Objectif supprimé
                                    @endif
                                </div>
                                <div class="col-12 col-sm-6">
                                    Pourcentage d'exécution : <span class="badge badge-info p-2">{{ $pourcentage_execution }}%</span>
                                    &nbsp; Etat : <span class="badge badge-info p-2">{{ $etat_execution }}</span>
                                </div>

                                <div class="col-12 mt-3">
                                    @can('update', $action)
                                        <a href="{{ route('actions.edit', $action->id) }}" class="btn btn-primary"><i class="fa fa-edit">&nbsp;</i> Editer</a>
                                    @endcan
                                    @can('delete', $action)
                                        <a href="#" class="btn btn-danger btn-supprimer-action" data-id="{{ $action->id }}"
                                            data-delete-url="{{ route('actions.destroy', $action->id) }}"
                                            data-redirect="{{ route('actions.index') }}"><i class="fa fa-trash">&nbsp;</i> Supprimer</a>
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
                            <h3 class="h4">Activités liées à cette action</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @forelse ($action->activites as $activite)
                                    <div class="col-12 col-sm-6 mt-2">
                                        <a href="{{ route('activites.show', $activite->id) }}">{{ $activite->intitule }}</a>
                                    </div>
                                @empty
                                    <div class="col-12">Aucune activité pour le moment</div>
                                @endforelse

                                <div class="col-12 mt-3">
                                    @can('create', [App\Models\ActiviteActionProjet::class, App\Models\ActiviteActionProjet::class])
                                        <a href="{{ route('activites.create', ['action_obj_specifique_id' => $action->id]) }}" class="btn btn-outline-info">
                                            <i class="fa fa-plus-circle">&nbsp;</i> Ajouter une activité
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
                            <h3 class="h4">Autres actions du même objectif</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @forelse ($autres_actions_similaires as $autre)
                                    <div class="col-12 col-sm-6 mt-2">
                                        <a href="{{ route('actions.show', $autre->id) }}">{{ $autre->intitule }}</a>
                                    </div>
                                @empty
                                    <div class="col-12">Aucune autre action</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
@endsection
