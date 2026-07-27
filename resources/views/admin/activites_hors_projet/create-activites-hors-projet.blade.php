@extends('admin.index')


@php
    $action=route("activitehorsprojet.store");
    $method="POST";

    if($activiteHorsProjet->id){

        $action=route("activitehorsprojet.update",$activiteHorsProjet->id);
        $method="PUT";
    }

    $participantsExistants = old("participants") ?? ($activiteHorsProjet->id ? $activiteHorsProjet->participants->pluck('id')->all() : []);
@endphp

@section('header-title')
    Enregistrer ou modifier une activité hors projet
@endsection


@section('title')
    Enregistrer ou modifier une activité hors projet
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
                  <a href="{{ route("activitehorsprojet.index") }}" class="btn btn-primary">Retour</a>
                </div>
            </div>

            <div class="row">

                <div class="col-12">
                    <div class="card">
                      <div class="card-header d-flex align-items-center">
                        <h3 class="h4">Informations sur les activités hors projet</h3>
                      </div>
                      <div class="card-body">

                        <form action="{{ $action }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="_method" value="{{ $method }}"/>

                            <div class="row">

                                <div class="form-group col-12 col-sm-6 col-md-6">
                                    <label class="form-control-label">Accord <strong class="text-danger">(*)</strong></label>

                                    @php $accordActuel = old("accord_id") ?? $activiteHorsProjet->accord_id ?? ""; @endphp
                                    <select name="accord_id" class="form-control selectpicker @error('accord_id') is-invalid @enderror" data-live-search="true">
                                        <option value="">Sélectionner l'accord concerné</option>
                                        @foreach ($all_accords as $accord)
                                            <option value="{{ $accord->id }}" @selected($accordActuel == $accord->id)>{{ $accord->intitule }}</option>
                                        @endforeach
                                    </select>
                                    @error('accord_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>

                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label">Intitulé de l'activité <strong class="text-danger">(*)</strong></label>
                                    <input type="text" value="{{ old("intitule_activite")??$activiteHorsProjet->intitule_activite??"" }}" name="intitule_activite" class="form-control @error('intitule_activite') is-invalid @enderror">
                                    @error('intitule_activite')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>

                                <div class="form-group col-12 col-sm-6 col-md-6">
                                    <label class="form-control-label">Objectif</label>
                                    <input type="text" value="{{ old("objectif_activite")??$activiteHorsProjet->objectif_activite??"" }}" name="objectif_activite" class="form-control">
                                </div>

                                <div class="form-group col-12 col-sm-6 col-md-6">
                                    <label class="form-control-label">Lieu</label>
                                    <input type="text" value="{{ old("lieu_activite")??$activiteHorsProjet->lieu_activite??"" }}" name="lieu_activite" class="form-control">
                                </div>

                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label">Communication</label>
                                    <input type="text" value="{{ old("communication")??$activiteHorsProjet->communication??"" }}" name="communication" class="form-control">
                                </div>
                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label">Résultats</label>
                                    <input type="text" value="{{ old("resultats")??$activiteHorsProjet->resultats??"" }}" name="resultats" class="form-control">
                                </div>
                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label">Montant</label>
                                    <input type="number" step="any" value="{{ old("montant")??$activiteHorsProjet->montant??"" }}" name="montant" class="form-control">
                                </div>
                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label">Budget de financement</label>
                                    <input type="number" step="any" value="{{ old("budget_financement")??$activiteHorsProjet->budget_financement??"" }}" name="budget_financement" class="form-control">
                                </div>
                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label">Date de l'activité</label>
                                    <input type="date" value="{{ old("date_activite")??optional($activiteHorsProjet->date_activite)->format('Y-m-d') }}" name="date_activite" class="form-control">
                                </div>

                                <div class="form-group col-12 col-sm-6 col-md-6">
                                    <label class="form-control-label">Présidé(e) par</label>

                                    @php $presidePar = old("preside_par") ?? $activiteHorsProjet->preside_par ?? ""; @endphp
                                    <select name="preside_par" class="form-control selectpicker @error('preside_par') is-invalid @enderror" data-live-search="true">
                                        <option value="">Sélectionner le/la président(e)</option>
                                        @foreach ($all_participants as $participant)
                                            <option value="{{ $participant->id }}" @selected($presidePar == $participant->id)>{{ $participant->nom_complet }}</option>
                                        @endforeach
                                    </select>
                                    @error('preside_par')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>

                                <div class="form-group col-12 col-sm-6 col-md-6">
                                    <label class="form-control-label">Participants</label>

                                    <select name="participants[]" class="form-control selectpicker @error('participants') is-invalid @enderror" multiple data-live-search="true">
                                        @foreach ($all_participants as $participant)
                                            <option value="{{ $participant->id }}" @selected(in_array($participant->id, $participantsExistants))>{{ $participant->nom_complet }}</option>
                                        @endforeach
                                    </select>
                                    @error('participants')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>

                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label">Rapport (fichier)</label>
                                    <input type="file" name="fichier_rapport" class="form-control @error('fichier_rapport') is-invalid @enderror">
                                    @error('fichier_rapport')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                    @if ($activiteHorsProjet->fichier_rapport)
                                        <small class="form-text text-muted">Actuel : <a href="{{ asset($activiteHorsProjet->fichier_rapport) }}" target="_blank">télécharger</a></small>
                                    @endif
                                </div>

                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label">Image</label>
                                    <input type="file" name="images" accept="image/*" class="form-control @error('images') is-invalid @enderror">
                                    @error('images')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                    @if ($activiteHorsProjet->images)
                                        <small class="form-text text-muted">Actuelle : <a href="{{ asset($activiteHorsProjet->images) }}" target="_blank">voir</a></small>
                                    @endif
                                </div>

                            </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-plus-circle">&nbsp;</i> Enregistrer l'activité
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
