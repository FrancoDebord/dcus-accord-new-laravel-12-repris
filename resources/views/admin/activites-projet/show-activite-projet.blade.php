@extends('admin.index')

@section('header-title')
    Visualiser les infos d'une activité
@endsection
@section('title')
    Visualiser les infos d'une activité
@endsection

@section('content')
    <section class="section-bg">
        <div class="container-fluid">

            <div class="row mb-2 mtop-20">
                <div class="col-12">
                    <a href="{{ route('activites.index') }}" class="btn btn-primary">Retour</a>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Détails de l'activité :
                                <span class="badge-warning p-2">{{ $activite->intitule }}</span>
                            </h3>
                        </div>

                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 col-sm-6">
                                    <h4>Action : </h4>
                                    @if ($activite->action)
                                        <a href="{{ route('actions.show', $activite->action->id) }}">{{ $activite->action->intitule }}</a>
                                    @else
                                        Action supprimée
                                    @endif
                                </div>
                                <div class="col-12 col-sm-6">
                                    Pourcentage d'exécution : <span class="badge badge-info p-2">{{ $pourcentage_execution }}%</span>
                                    &nbsp; Etat : <span class="badge badge-info p-2">{{ $etat_execution }}</span>
                                </div>

                                <div class="col-12 mt-3">
                                    @can('update', $activite)
                                        <a href="{{ route('activites.edit', $activite->id) }}" class="btn btn-primary"><i class="fa fa-edit">&nbsp;</i> Editer</a>
                                    @endcan
                                    @can('delete', $activite)
                                        <a href="#" class="btn btn-danger btn-supprimer-activite" data-id="{{ $activite->id }}"
                                            data-delete-url="{{ route('activites.destroy', $activite->id) }}"
                                            data-redirect="{{ route('activites.index') }}"><i class="fa fa-trash">&nbsp;</i> Supprimer</a>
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
                            <h3 class="h4">Tâches liées à cette activité</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @forelse ($activite->taches as $tache)
                                    <div class="col-12 col-sm-6 mt-2">
                                        <a href="{{ route('taches-activites.show', $tache->id) }}">{{ $tache->intitule }}</a>
                                    </div>
                                @empty
                                    <div class="col-12">Aucune tâche pour le moment</div>
                                @endforelse

                                <div class="col-12 mt-3">
                                    @can('create', [App\Models\TacheActivite::class, App\Models\TacheActivite::class])
                                        <a href="{{ route('taches-activites.create', ['activite_relative_action_id' => $activite->id]) }}" class="btn btn-outline-info">
                                            <i class="fa fa-plus-circle">&nbsp;</i> Ajouter une tâche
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
                            <h3 class="h4">Autres activités de la même action</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @forelse ($autres_activites_similaires as $autre)
                                    <div class="col-12 col-sm-6 mt-2">
                                        <a href="{{ route('activites.show', $autre->id) }}">{{ $autre->intitule }}</a>
                                    </div>
                                @empty
                                    <div class="col-12">Aucune autre activité</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
@endsection
