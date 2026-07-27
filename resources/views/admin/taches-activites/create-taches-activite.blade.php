@extends('admin.index')

@php
    $action_url = route('taches-activites.store');
    $method = 'POST';
    if ($tache->id) {
        $action_url = route('taches-activites.update', $tache->id);
        $method = 'PUT';
    }
@endphp

@section('header-title')
    Enregistrer ou modifier une tâche
@endsection
@section('title')
    Enregistrer ou modifier une tâche
@endsection

@section('css')
<style>.gras{font-weight: bold}</style>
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
                    <a href="{{ route('taches-activites.index') }}" class="btn btn-primary">Retour</a>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Informations de la tâche</h3>
                        </div>
                        <div class="card-body">
                            <form action="{{ $action_url }}" method="POST">
                                @csrf
                                <input type="hidden" name="_method" value="{{ $method }}">

                                <div class="row">
                                    <div class="form-group col-12">
                                        <label class="form-control-label gras">Activité <strong class="text-danger">(*)</strong></label>
                                        @php $activiteActuelle = old('activite_relative_action_id') ?? $activiteSelectionnee ?? $tache->activite_relative_action_id; @endphp
                                        <select name="activite_relative_action_id" class="form-control selectpicker @error('activite_relative_action_id') is-invalid @enderror" data-live-search="true">
                                            <option value="">Sélectionner une activité</option>
                                            @foreach ($list_activites as $activite)
                                                <option value="{{ $activite->id }}" @selected($activiteActuelle == $activite->id)>{{ $activite->intitule }} ({{ $activite->action->intitule ?? '-' }})</option>
                                            @endforeach
                                        </select>
                                        @error('activite_relative_action_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group col-12 col-sm-6">
                                        <label class="form-control-label gras">Intitulé <strong class="text-danger">(*)</strong></label>
                                        <input type="text" name="intitule" value="{{ old('intitule') ?? $tache->intitule }}" class="form-control @error('intitule') is-invalid @enderror">
                                        @error('intitule')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group col-12 col-sm-6">
                                        <label class="form-control-label gras">Coût</label>
                                        <input type="number" step="any" min="0" name="cout" value="{{ old('cout') ?? $tache->cout }}" class="form-control">
                                    </div>

                                    <div class="form-group col-12 col-sm-6">
                                        <label class="form-control-label gras">Source de financement</label>
                                        <input type="text" name="source_financement" value="{{ old('source_financement') ?? $tache->source_financement }}" class="form-control">
                                    </div>

                                    <div class="form-group col-12 col-sm-6">
                                        <label class="form-control-label gras">Chronogramme</label>
                                        <input type="text" name="chronogramme" value="{{ old('chronogramme') ?? $tache->chronogramme }}" class="form-control">
                                    </div>

                                    <div class="form-group col-12 col-sm-6">
                                        <label class="form-control-label gras">Date de début</label>
                                        <input type="date" name="date_debut" value="{{ old('date_debut') ?? optional($tache->date_debut)->format('Y-m-d') }}" class="form-control">
                                    </div>

                                    <div class="form-group col-12 col-sm-6">
                                        <label class="form-control-label gras">Date de fin</label>
                                        <input type="date" name="date_fin" value="{{ old('date_fin') ?? optional($tache->date_fin)->format('Y-m-d') }}" class="form-control">
                                    </div>

                                    <div class="form-group col-12 col-sm-6">
                                        <label class="form-control-label gras">Structure responsable</label>
                                        <input type="text" name="structure_responsable" value="{{ old('structure_responsable') ?? $tache->structure_responsable }}" class="form-control">
                                    </div>

                                    <div class="form-group col-12 col-sm-6">
                                        <label class="form-control-label gras">Structure associée</label>
                                        <input type="text" name="structure_associee" value="{{ old('structure_associee') ?? $tache->structure_associee }}" class="form-control">
                                    </div>

                                    <div class="form-group col-12 col-sm-6">
                                        <label class="form-control-label gras">Mode de passation</label>
                                        <input type="text" name="mode_passation" value="{{ old('mode_passation') ?? $tache->mode_passation }}" class="form-control">
                                    </div>

                                    <div class="form-group col-12 col-sm-6">
                                        <label class="form-control-label gras">Etat d'exécution <strong class="text-danger">(*)</strong></label>
                                        @php $etatActuel = old('etat_execution') ?? $tache->etat_execution?->value ?? 'en_cours'; @endphp
                                        <select name="etat_execution" class="form-control @error('etat_execution') is-invalid @enderror">
                                            @foreach (\App\Enums\EtatExecution::cases() as $etat)
                                                <option value="{{ $etat->value }}" @selected($etatActuel == $etat->value)>{{ $etat->label() }}</option>
                                            @endforeach
                                        </select>
                                        @error('etat_execution')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group col-12 col-sm-6">
                                        <label class="form-control-label gras">Pourcentage d'exécution</label>
                                        <input type="number" step="any" min="0" max="100" name="pourcentage_execution" value="{{ old('pourcentage_execution') ?? $tache->pourcentage_execution }}" class="form-control">
                                    </div>

                                    <div class="form-group col-12">
                                        <label class="form-control-label gras">Observation</label>
                                        <textarea name="observation" class="form-control" rows="3">{{ old('observation') ?? $tache->observation }}</textarea>
                                    </div>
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
