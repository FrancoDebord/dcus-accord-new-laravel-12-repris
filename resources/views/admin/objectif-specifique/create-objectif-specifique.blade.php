@extends('admin.index')

@php
    $action = route('objectif-specifique.store');
    $method = 'POST';
    if ($objectifSpecifique->id) {
        $action = route('objectif-specifique.update', $objectifSpecifique->id);
        $method = 'PUT';
    }
@endphp

@section('header-title')
    Enregistrer ou modifier un objectif spécifique
@endsection
@section('title')
    Enregistrer ou modifier un objectif spécifique
@endsection

@section('content')
    <section class="section-bg">
        <div class="container-fluid">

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
                    <a href="{{ route('objectif-specifique.index') }}" class="btn btn-primary">Retour</a>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Informations de l'objectif spécifique</h3>
                        </div>
                        <div class="card-body">
                            <form action="{{ $action }}" method="POST">
                                @csrf
                                <input type="hidden" name="_method" value="{{ $method }}">

                                <div class="form-group">
                                    <label class="form-control-label">Projet <strong class="text-danger">(*)</strong></label>
                                    @php $projetActuel = old('projet_id') ?? $projetSelectionne ?? $objectifSpecifique->projet_id; @endphp
                                    <select name="projet_id" class="form-control selectpicker @error('projet_id') is-invalid @enderror" data-live-search="true">
                                        <option value="">Sélectionner un projet</option>
                                        @foreach ($list_projets as $projet)
                                            <option value="{{ $projet->id }}" @selected($projetActuel == $projet->id)>{{ $projet->intitule_projet }}</option>
                                        @endforeach
                                    </select>
                                    @error('projet_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>

                                <div class="form-group">
                                    <label class="form-control-label">Intitulé <strong class="text-danger">(*)</strong></label>
                                    <input type="text" name="intitule" value="{{ old('intitule') ?? $objectifSpecifique->intitule }}" class="form-control @error('intitule') is-invalid @enderror">
                                    @error('intitule')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>

                                <div class="form-group mt-3">
                                    <button type="submit" class="btn btn-primary"><i class="fa fa-plus-circle">&nbsp;</i> Enregistrer</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
