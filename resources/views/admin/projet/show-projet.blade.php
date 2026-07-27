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
                    <a href="{{ route('projet.index') }}" class="btn btn-primary">Retour</a>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Détails du projet :
                                <span class="badge-warning p-2">{{ $projet->intitule_projet }}</span>
                            </h3>
                        </div>

                        <div class="card-body">
                            <div class="row">

                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Référence : </h4>
                                    {{ $projet->reference_projet ?: '-' }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Nature : </h4>
                                    {{ $projet->nature_projet?->label() }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Accord concerné : </h4>
                                    @if ($projet->accord)
                                        <a href="{{ route('accord-cooperation.show', $projet->accord->id) }}">{{ $projet->accord->intitule }}</a>
                                    @else
                                        Accord supprimé
                                    @endif
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Pilier : </h4>
                                    {{ $projet->pilier->intitule_pilier ?? '-' }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Axe : </h4>
                                    {{ $projet->axe->intitule_axe ?? '-' }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Secteur d'activité : </h4>
                                    {{ $projet->secteurActiviteProjet->intitule_secteur ?? '-' }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Organe de tutelle : </h4>
                                    {{ $projet->organeTutelle->intitule_organe ?? '-' }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Arrimage ODD : </h4>
                                    {{ $projet->arrimageOdd->intitule_objectif ?? '-' }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Arrimage PND : </h4>
                                    {{ $projet->arrimagePnd->intitule_objectif ?? '-' }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Objectif du plan stratégique : </h4>
                                    {{ $projet->objectifPlanStrategiqueStructure->intitule_objectif ?? '-' }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Coût global : </h4>
                                    {{ number_format((float) $projet->cout_global, 2, ',', ' ') }}
                                </div>

                                <div class="col-12 mt-3">
                                    <h4>Objectif global : </h4>
                                    {{ $projet->objectif_global ?: '-' }}
                                </div>
                                <div class="col-12 mt-3">
                                    <h4>Description : </h4>
                                    {!! nl2br(e($projet->description_projet ?: '-')) !!}
                                </div>

                                <div class="col-12 mt-3">
                                    @can('update', $projet)
                                        <a href="{{ route('projet.edit', $projet->id) }}" class="btn btn-primary">
                                            <i class="fa fa-edit">&nbsp;</i> Editer
                                        </a>
                                    @endcan
                                    @can('delete', $projet)
                                        <a href="#" class="btn btn-danger btn-supprimer-projet" data-id-projet="{{ $projet->id }}">
                                            <i class="fa fa-trash">&nbsp;</i> Supprimer ce projet
                                        </a>
                                    @endcan
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <section class="row dashboard-counts no-padding-bottom mtop-40">
                <div class="container-fluid">
                    <div class="row bg-white has-shadow">
                        <div class="col-xl-4 col-sm-4">
                            <div class="item d-flex align-items-center">
                                <div class="icon bg-violet"><i class="fa fa-list"></i></div>
                                <div class="title"><span>Actions</span></div>
                                <div class="number"><strong>{{ $count_actions }}</strong></div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-sm-4">
                            <div class="item d-flex align-items-center">
                                <div class="icon bg-red"><i class="fa fa-tasks"></i></div>
                                <div class="title"><span>Activités</span></div>
                                <div class="number"><strong>{{ $count_activites }}</strong></div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-sm-4">
                            <div class="item d-flex align-items-center">
                                <div class="icon bg-green"><i class="fa fa-check-square"></i></div>
                                <div class="title"><span>Tâches</span></div>
                                <div class="number"><strong>{{ $count_taches }}</strong></div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <div class="row mt-4">
                <div class="col-12 col-md-6">
                    <div class="card">
                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Objectifs spécifiques</h3>
                        </div>
                        <div class="card-body">
                            <ul>
                                @forelse ($projet->objectifsSpecifiques as $objectif)
                                    <li>
                                        @if (Auth::user()->hasPermission('objectif_specifique', 'read'))
                                            <a href="{{ route('objectif-specifique.show', $objectif->id) }}">{{ $objectif->intitule }}</a>
                                        @else
                                            {{ $objectif->intitule }}
                                        @endif
                                    </li>
                                @empty
                                    <li>Aucun objectif spécifique</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="card">
                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Résultats attendus</h3>
                        </div>
                        <div class="card-body">
                            <ul>
                                @forelse ($projet->resultatsAttendus as $resultat)
                                    <li>{{ $resultat->intitule }}</li>
                                @empty
                                    <li>Aucun résultat attendu</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-12 col-md-6">
                    <div class="card">
                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Bénéficiaires</h3>
                        </div>
                        <div class="card-body">
                            <ul>
                                @forelse ($projet->beneficiaires as $beneficiaire)
                                    <li><a href="{{ route('partenaire.show', $beneficiaire->id) }}">{{ $beneficiaire->intitule }}</a></li>
                                @empty
                                    <li>Aucun bénéficiaire renseigné</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="card">
                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Répartition des coûts</h3>
                        </div>
                        <div class="card-body">
                            <ul>
                                @forelse ($projet->repartitionCouts as $repartition)
                                    <li>
                                        {{ $repartition->rubrique }} : {{ number_format((float) $repartition->valeur, 2, ',', ' ') }}
                                        @if ($repartition->partenaire)
                                            ({{ $repartition->partenaire->intitule }})
                                        @endif
                                    </li>
                                @empty
                                    <li>Aucune répartition renseignée</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
@endsection
