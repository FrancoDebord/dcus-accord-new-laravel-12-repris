@extends('admin.index')

@php
    $action_url = route('activites.store');
    $method = 'POST';
    if ($activite->id) {
        $action_url = route('activites.update', $activite->id);
        $method = 'PUT';
    }
@endphp

@section('header-title')
    Enregistrer ou modifier une activité
@endsection
@section('title')
    Enregistrer ou modifier une activité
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
                    <a href="{{ route('activites.index') }}" class="btn btn-primary">Retour</a>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Informations de l'activité</h3>
                        </div>
                        <div class="card-body">
                            <form action="{{ $action_url }}" method="POST">
                                @csrf
                                <input type="hidden" name="_method" value="{{ $method }}">

                                <div class="form-group">
                                    <label class="form-control-label">Action <strong class="text-danger">(*)</strong></label>
                                    @php $actionActuelle = old('action_obj_specifique_id') ?? $actionSelectionnee ?? $activite->action_obj_specifique_id; @endphp
                                    <select name="action_obj_specifique_id" class="form-control selectpicker @error('action_obj_specifique_id') is-invalid @enderror" data-live-search="true">
                                        <option value="">Sélectionner une action</option>
                                        @foreach ($list_actions as $action)
                                            <option value="{{ $action->id }}" @selected($actionActuelle == $action->id)>{{ $action->intitule }} ({{ $action->objectifSpecifique->intitule ?? '-' }})</option>
                                        @endforeach
                                    </select>
                                    @error('action_obj_specifique_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>

                                <div class="form-group">
                                    <label class="form-control-label">Intitulé <strong class="text-danger">(*)</strong></label>
                                    <input type="text" name="intitule" value="{{ old('intitule') ?? $activite->intitule }}" class="form-control @error('intitule') is-invalid @enderror">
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
