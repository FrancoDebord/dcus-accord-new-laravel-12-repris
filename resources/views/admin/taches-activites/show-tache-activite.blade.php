@extends('admin.index')

@section('header-title')
    Visualiser les infos d'une tâche
@endsection
@section('title')
    Visualiser les infos d'une tâche
@endsection

@section('content')
    <section class="section-bg">
        <div class="container-fluid">

            <div class="row mb-2 mtop-20">
                <div class="col-12">
                    <a href="{{ route('taches-activites.index') }}" class="btn btn-primary">Retour</a>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Détails de la tâche :
                                <span class="badge-warning p-2">{{ $tache->intitule }}</span>
                            </h3>
                        </div>

                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Activité : </h4>
                                    @if ($tache->activite)
                                        <a href="{{ route('activites.show', $tache->activite->id) }}">{{ $tache->activite->intitule }}</a>
                                    @else
                                        Activité supprimée
                                    @endif
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Coût : </h4>
                                    {{ number_format((float) $tache->cout, 2, ',', ' ') }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Source de financement : </h4>
                                    {{ $tache->source_financement ?: '-' }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Chronogramme : </h4>
                                    {{ $tache->chronogramme ?: '-' }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Date de début : </h4>
                                    {{ optional($tache->date_debut)->format('d/m/Y') ?: '-' }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Date de fin : </h4>
                                    {{ optional($tache->date_fin)->format('d/m/Y') ?: '-' }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Structure responsable : </h4>
                                    {{ $tache->structure_responsable ?: '-' }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Structure associée : </h4>
                                    {{ $tache->structure_associee ?: '-' }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Mode de passation : </h4>
                                    {{ $tache->mode_passation ?: '-' }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Etat d'exécution : </h4>
                                    {{ $tache->etat_execution?->label() }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Pourcentage d'exécution : </h4>
                                    {{ $tache->pourcentage_execution }}%
                                </div>
                                <div class="col-12 mt-3">
                                    <h4>Observation : </h4>
                                    {{ $tache->observation ?: '-' }}
                                </div>

                                <div class="col-12 mt-3">
                                    @can('update', $tache)
                                        <a href="{{ route('taches-activites.edit', $tache->id) }}" class="btn btn-primary"><i class="fa fa-edit">&nbsp;</i> Editer</a>
                                    @endcan
                                    @can('delete', $tache)
                                        <a href="#" class="btn btn-danger btn-supprimer-tache" data-id="{{ $tache->id }}"
                                            data-delete-url="{{ route('taches-activites.destroy', $tache->id) }}"
                                            data-redirect="{{ route('taches-activites.index') }}"><i class="fa fa-trash">&nbsp;</i> Supprimer</a>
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
                            <h3 class="h4">Autres tâches de la même activité</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @forelse ($autres_taches_similaires as $autre)
                                    <div class="col-12 col-sm-6 mt-2">
                                        <a href="{{ route('taches-activites.show', $autre->id) }}">{{ $autre->intitule }}</a>
                                    </div>
                                @empty
                                    <div class="col-12">Aucune autre tâche</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
@endsection
