@extends('admin.index')

@section('header-title')
    Visualisation des informations sur les activités hors projet
@endsection


@section('content')

    <section class="section-bg">

        <div class="container-fluid">

            <div class="row mb-2 mtop-20">
                <div class="col-12">
                  <a href="{{ route("activitehorsprojet.index") }}" class="btn btn-primary">Retour</a>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">

                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Informations relatives à l'activité hors projet</h3>
                        </div>

                        <div class="card-body">

                            <div class="row">

                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Nom de l'activité hors projet : </h4>
                                    {{ $activiteHorsProjet->intitule_activite }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Accord : </h4>
                                    {{ $activiteHorsProjet->accord->intitule ?? '-' }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Objectif : </h4>
                                    {{ $activiteHorsProjet->objectif_activite }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Date activité : </h4>
                                    {{ optional($activiteHorsProjet->date_activite)->format('d/m/Y') }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Lieu : </h4>
                                    {{ $activiteHorsProjet->lieu_activite }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Communication : </h4>
                                    {{ $activiteHorsProjet->communication }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Résultats : </h4>
                                    {{ $activiteHorsProjet->resultats }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Montant : </h4>
                                    {{ number_format((float) $activiteHorsProjet->montant, 2, ',', ' ') }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Budget financement : </h4>
                                    {{ number_format((float) $activiteHorsProjet->budget_financement, 2, ',', ' ') }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Présidé(e) par : </h4>
                                    {{ $president->nom_complet ?? '-' }}
                                </div>
                                @if ($activiteHorsProjet->fichier_rapport)
                                    <div class="col-12 col-sm-6 col-md-4 mt-3">
                                        <h4>Rapport : </h4>
                                        <a href="{{ asset($activiteHorsProjet->fichier_rapport) }}" target="_blank">Télécharger</a>
                                    </div>
                                @endif
                                @if ($activiteHorsProjet->images)
                                    <div class="col-12 col-sm-6 col-md-4 mt-3">
                                        <h4>Image : </h4>
                                        <a href="{{ asset($activiteHorsProjet->images) }}" target="_blank">Voir</a>
                                    </div>
                                @endif

                                <div class="col-12 mt-3">
                                    @can('update', $activiteHorsProjet)
                                        <a href="{{ route("activitehorsprojet.edit",$activiteHorsProjet->id) }}" class="btn btn-primary">
                                            <i class="fa fa-edit">&nbsp;</i> Editer
                                        </a>
                                    @endcan
                                    @can('delete', $activiteHorsProjet)
                                        <a href="#" class="btn btn-danger btn-supprimer-activitehp" data-id="{{ $activiteHorsProjet->id }}"
                                            data-delete-url="{{ route('activitehorsprojet.destroy', $activiteHorsProjet->id) }}"
                                            data-redirect="{{ route('activitehorsprojet.index') }}">
                                            <i class="fa fa-trash">&nbsp;</i> Supprimer cette activité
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
                            <h3 class="h4">Liste des participants</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @forelse ($list_partcipants as $participant)
                                    <div class="col-12 col-sm-12 col-md-6 mt-2">
                                        {{ $participant->nom_complet }}
                                    </div>
                                @empty
                                    <div class="col-12">
                                        <p class="alert alert-info text-center">Aucun participant</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
@endsection
