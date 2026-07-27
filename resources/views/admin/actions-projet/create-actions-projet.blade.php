@extends('admin.index')

@php
    $action_url = route('actions.store');
    $method = 'POST';
    if ($action->id) {
        $action_url = route('actions.update', $action->id);
        $method = 'PUT';
    }
@endphp

@section('header-title')
    Enregistrer ou modifier une action
@endsection
@section('title')
    Enregistrer ou modifier une action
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
                    <a href="{{ route('actions.index') }}" class="btn btn-primary">Retour</a>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Informations de l'action</h3>
                        </div>
                        <div class="card-body">
                            <form action="{{ $action_url }}" method="POST">
                                @csrf
                                <input type="hidden" name="_method" value="{{ $method }}">

                                <div class="form-group">
                                    <label class="form-control-label">Objectif spécifique <strong class="text-danger">(*)</strong></label>
                                    @php $objectifActuel = old('objectif_specifique_id') ?? $objectifSelectionne ?? $action->objectif_specifique_id; @endphp
                                    <select name="objectif_specifique_id" class="form-control selectpicker @error('objectif_specifique_id') is-invalid @enderror" data-live-search="true">
                                        <option value="">Sélectionner un objectif spécifique</option>
                                        @foreach ($list_objectifs as $objectif)
                                            <option value="{{ $objectif->id }}" @selected($objectifActuel == $objectif->id)>{{ $objectif->intitule }} ({{ $objectif->projet->intitule_projet ?? '-' }})</option>
                                        @endforeach
                                    </select>
                                    @error('objectif_specifique_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>

                                <div class="form-group">
                                    <label class="form-control-label">Intitulé <strong class="text-danger">(*)</strong></label>
                                    <input type="text" name="intitule" value="{{ old('intitule') ?? $action->intitule }}" class="form-control @error('intitule') is-invalid @enderror">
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
