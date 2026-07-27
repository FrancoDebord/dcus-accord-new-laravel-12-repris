@extends('admin.index')


@php
    $action=route("etudiant.store");
    $method="POST";

    if($etudiantsInternationaux->id){

        $action=route("etudiant.update",$etudiantsInternationaux->id);
        $method="PUT";
    }
@endphp

@section('header-title')
    Enregistrer ou modifier un étudiant international
@endsection


@section('title')
    Enregistrer ou modifier un étudiant international
@endsection



@section('content')
    <section class="dashboard-header">

        <div class="container-fluid">

            @if (session("message"))
            <div class="row mb-2">
                <div class="col-12 alert alert-success text-center">
                    {{ session("message") }}
                </div>
            </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger row mb-2">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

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

                        <form action="{{ $action }}" method="POST">
                            @csrf

                            <input type="hidden" name="_method" value="{{ $method }}"/>

                            <div class="row">

                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label">Nom <strong class="text-danger">(*)</strong></label>
                                    <input type="text" value="{{ old("nom")??$etudiantsInternationaux->nom??"" }}" name="nom" class="form-control @error('nom') is-invalid @enderror">
                                    @error('nom')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>

                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label">Prénoms <strong class="text-danger">(*)</strong></label>
                                    <input type="text" value="{{ old("prenom")??$etudiantsInternationaux->prenom??"" }}" name="prenom" class="form-control @error('prenom') is-invalid @enderror">
                                    @error('prenom')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>
                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label">Date de naissance <strong class="text-danger">(*)</strong></label>
                                    <input type="date" value="{{ old("date_naissance")??optional($etudiantsInternationaux->date_naissance)->format('Y-m-d') }}" name="date_naissance" class="form-control @error('date_naissance') is-invalid @enderror">
                                    @error('date_naissance')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>
                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label">Lieu de naissance</label>
                                    <input type="text" value="{{ old("lieu_naissance")??$etudiantsInternationaux->lieu_naissance??"" }}" name="lieu_naissance" class="form-control">
                                </div>
                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label">Adresse Electronique</label>
                                    <input type="email" value="{{ old("email")??$etudiantsInternationaux->email??"" }}" name="email" class="form-control @error('email') is-invalid @enderror">
                                    @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>
                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label">Téléphone</label>
                                    <input type="text" value="{{ old("telephone")??$etudiantsInternationaux->telephone??"" }}" name="telephone" class="form-control">
                                </div>

                                <div class="form-group col-12 col-sm-6 col-md-6">
                                    <label class="form-control-label">Sexe <strong class="text-danger">(*)</strong></label>

                                    @php $sexeActuel = old("sexe")??$etudiantsInternationaux->sexe??""; @endphp
                                    <select name="sexe" class="form-control @error('sexe') is-invalid @enderror" >
                                        <option value="">Sélectionner le sexe</option>
                                        <option value="M" @selected($sexeActuel == 'M')>M</option>
                                        <option value="F" @selected($sexeActuel == 'F')>F</option>
                                    </select>
                                    @error('sexe')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>

                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label">Partenaire (école/labo/faculté) <strong class="text-danger">(*)</strong></label>

                                    @php $partenaireActuel = old("partenaire_id")??$etudiantsInternationaux->partenaire_id??""; @endphp
                                    <select name="partenaire_id" data-live-search="true" class="form-control selectpicker  @error('partenaire_id') is-invalid @enderror">
                                        <option value="">Sélectionner un partenaire</option>
                                        @foreach ($list_partenaires as $partenaire)
                                            <option value="{{ $partenaire->id }}" @selected($partenaireActuel == $partenaire->id)>{{ $partenaire->intitule }}</option>
                                        @endforeach
                                    </select>
                                    @error('partenaire_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>

                                <div class="form-group col-12 col-sm-6 col-md-6">
                                    <label class="form-control-label">Pays de provenance <strong class="text-danger">(*)</strong></label>

                                    @php $paysActuel = old("pays_id")??$etudiantsInternationaux->pays_id??""; @endphp
                                    <select name="pays_id" data-live-search="true" class="form-control selectpicker  @error('pays_id') is-invalid @enderror">
                                        <option value="">Sélectionner un pays</option>
                                        @foreach ($all_pays as $pays)
                                            <option value="{{ $pays->id }}" @selected($paysActuel == $pays->id)>{{ $pays->nom_pays }}</option>
                                        @endforeach
                                    </select>
                                    @error('pays_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>

                            </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-plus-circle">&nbsp;</i> Enregistrer l'étudiant
                            </button>
                          </div>
                        </form>
                      </div>
                    </div>
                  </div>

            </div>
        </div>
    </section>
@endsection
