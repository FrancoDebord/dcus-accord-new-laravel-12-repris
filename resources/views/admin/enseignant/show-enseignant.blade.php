@extends('admin.index')

@section('header-title')
    Visualisation des informations sur les enseignants
@endsection


@section('content')

    <section class="section-bg">

        <div class="container-fluid">

            <div class="row mb-2 mtop-20">
                <div class="col-12">
                  <a href="{{ route("enseignant.index") }}" class="btn btn-primary">Retour</a>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">

                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Informations relatives à l'enseignant</h3>
                        </div>

                        <div class="card-body">

                            <div class="row">

                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Nom  : </h4>
                                    {{ $enseignantsInternationaux->nom }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Prénoms : </h4>
                                    {{ $enseignantsInternationaux->prenom }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Date de naissance : </h4>
                                    {{ optional($enseignantsInternationaux->date_naissance)->format('d/m/Y') }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Lieu de naissance : </h4>
                                    {{ $enseignantsInternationaux->lieu_naissance }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Sexe : </h4>
                                    {{ $enseignantsInternationaux->sexe }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Adresse électronique : </h4>
                                    {{ $enseignantsInternationaux->email }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Téléphone : </h4>
                                    {{ $enseignantsInternationaux->telephone }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Partenaire (école/labo/faculté) : </h4>
                                    {{ $enseignantsInternationaux->partenaire->intitule ?? '-' }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Pays d'origine : </h4>
                                    {{ $enseignantsInternationaux->pays->nom_pays ?? '-' }}
                                </div>

                                <div class="col-12 mt-3">

                                    @can('update', $enseignantsInternationaux)
                                        <a href="{{ route("enseignant.edit",$enseignantsInternationaux->id) }}" class="btn btn-primary">
                                            <i class="fa fa-edit">&nbsp;</i> Editer
                                        </a>
                                    @endcan

                                    @can('delete', $enseignantsInternationaux)
                                        <a href="#" class="btn btn-danger btn-supprimer-enseignant" data-id="{{ $enseignantsInternationaux->id }}"
                                            data-delete-url="{{ route('enseignant.destroy', $enseignantsInternationaux->id) }}"
                                            data-redirect="{{ route('enseignant.index') }}">
                                            <i class="fa fa-trash">&nbsp;</i> Supprimer cet enseignant
                                        </a>
                                    @endcan

                                </div>
                            </div>


                        </div>
                    </div>
                </div>


            </div>
        </div>
    </section>
@endsection
