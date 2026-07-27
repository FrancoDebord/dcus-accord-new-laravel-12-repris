@extends('admin.index')


@php
    $action=route("participant.store");
    $method="POST";

    if($participant->id){

        $action=route("participant.update",$participant->id);
        $method="PUT";
    }
@endphp

@section('header-title')
    Enregistrer ou modifier un participant
@endsection


@section('title')
    Enregistrer ou modifier un participant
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
                  <a href="{{ route("participant.index") }}" class="btn btn-primary">Retour</a>
                </div>
            </div>

            <div class="row">

                <div class="col-12">
                    <div class="card">
                      <div class="card-header d-flex align-items-center">
                        <h3 class="h4">Informations sur les participants</h3>
                      </div>
                      <div class="card-body">
                        <p>Veillez à fournir les informations relatives aux participants.</p>

                        <form action="{{ $action }}" method="POST">
                            @csrf

                            <input type="hidden" name="_method" value="{{ $method }}"/>

                            <div class="row">

                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label">Nom et Prénoms <strong class="text-danger">(*)</strong></label>
                                    <input type="text" value="{{ old("nom_complet")??$participant->nom_complet??"" }}" name="nom_complet" id="nom_complet" placeholder="Nom et prénoms du participant" class="form-control @error('nom_complet') is-invalid @enderror">

                                    @error('nom_complet')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>
                                <div class="form-group col-12 col-sm-6 col-md-6">
                                    <label class="form-control-label">Civilité <strong class="text-danger">(*)</strong></label>

                                    @php $civiliteActuelle = old("civilite")??$participant->civilite??""; @endphp
                                    <select name="civilite" id="civilite" class="form-control @error('civilite') is-invalid @enderror">
                                        <option value="">Sélectionner une civilité</option>
                                        <option value="M" @selected($civiliteActuelle == 'M')>M</option>
                                        <option value="F" @selected($civiliteActuelle == 'F')>F</option>
                                    </select>

                                    @error('civilite')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>

                            </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-plus-circle">&nbsp;</i> Enregistrer participant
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
