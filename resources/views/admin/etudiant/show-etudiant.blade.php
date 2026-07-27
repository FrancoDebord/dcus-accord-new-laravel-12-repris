@extends('admin.index')

@section('header-title')
    Visualisation des informations sur les étudiants
@endsection


@section('content')

    <section class="section-bg">

        <div class="container-fluid">

            <div class="row mb-2 mtop-20">
                <div class="col-12">
                  <a href="{{ route("etudiant.index") }}" class="btn btn-primary">Retour</a>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">

                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Informations relatives à l'étudiant</h3>
                        </div>

                        <div class="card-body">

                            <div class="row">

                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Nom  : </h4>
                                    {{ $etudiantsInternationaux->nom }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Prénoms : </h4>
                                    {{ $etudiantsInternationaux->prenom }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Date de naissance : </h4>
                                    {{ optional($etudiantsInternationaux->date_naissance)->format('d/m/Y') }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Lieu de naissance : </h4>
                                    {{ $etudiantsInternationaux->lieu_naissance }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Sexe : </h4>
                                    {{ $etudiantsInternationaux->sexe }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Adresse électronique : </h4>
                                    {{ $etudiantsInternationaux->email }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Téléphone : </h4>
                                    {{ $etudiantsInternationaux->telephone }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Partenaire (école/labo/faculté) : </h4>
                                    {{ $etudiantsInternationaux->partenaire->intitule ?? '-' }}
                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Pays d'origine : </h4>
                                    {{ $etudiantsInternationaux->pays->nom_pays ?? '-' }}
                                </div>

                                <div class="col-12 mt-3">

                                    @can('update', $etudiantsInternationaux)
                                        <a href="{{ route("etudiant.edit",$etudiantsInternationaux->id) }}" class="btn btn-primary">
                                            <i class="fa fa-edit">&nbsp;</i> Editer
                                        </a>
                                    @endcan

                                    @can('delete', $etudiantsInternationaux)
                                        <a href="#" class="btn btn-danger btn-supprimer-etudiant" data-id="{{ $etudiantsInternationaux->id }}"
                                            data-delete-url="{{ route('etudiant.destroy', $etudiantsInternationaux->id) }}"
                                            data-redirect="{{ route('etudiant.index') }}">
                                            <i class="fa fa-trash">&nbsp;</i> Supprimer cet étudiant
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
