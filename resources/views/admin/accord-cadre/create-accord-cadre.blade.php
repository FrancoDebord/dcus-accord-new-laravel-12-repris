@extends('admin.index')


@php
    $action = route('accord-cadre.store');
    $method = 'POST';

    if ($accord->id) {
        $action = route('accord-cadre.update', $accord->id);
        $method = 'PUT';
    }

    $partenairesExistants = old('partenaires') ?? ($accord->id
        ? $accord->partenaires->where('pivot.role', '!=', 'partie_beninoise')->values()->map(fn ($p) => [
            'partenaire_id' => $p->id,
            'role' => $p->pivot->role->value,
            'appellation' => $p->pivot->appellation,
            'date_signature' => optional($p->pivot->date_signature)->format('Y-m-d'),
        ])->all()
        : []);

    $naturesExistantes = old('natures') ?? ($accord->id ? $accord->natures->pluck('id')->all() : []);
@endphp


@section('css')
<style>
    .gras{font-weight: bold}
    .ligne-dynamique{border:1px solid #e0e0e0;border-radius:4px;padding:10px;margin-bottom:10px;position:relative}
    .btn-retirer-ligne{position:absolute;top:5px;right:5px}
</style>
@endsection


@section('title')
    Enregistrer ou modifier un accord cadre
@endsection
@section('header-title')
    Enregistrer ou modifier un accord cadre
@endsection


@section('content')
    <section class="section-bg">
        <div class="container-fluid">

            @if (session('message'))
                <div class="row mb-2">
                    <div class="col-12 alert alert-success text-center">
                        {{ session('message') }}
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

            <div class="row mb-2 ">
                <div class="col-12">
                    <a href="{{ route('accord-cadre.index') }}" class="btn btn-primary">Retour</a>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Informations de l'accord-cadre</h3>
                        </div>
                        <div class="card-body">

                            <form action="{{ $action }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="_method" value="{{ $method }}" />

                                <div class="row">

                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label gras">Intitulé de l'accord-cadre <strong class="text-danger">(*)</strong></label>
                                        <input type="text" value="{{ old('intitule') ?? $accord->intitule }}" name="intitule" id="intitule"
                                            class="form-control @error('intitule') is-invalid @enderror">
                                        @error('intitule')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label gras">Référence de l'accord</label>
                                        <input type="text" value="{{ old('reference_accord') ?? $accord->reference_accord }}" name="reference_accord" id="reference_accord" class="form-control">
                                    </div>

                                    <div class="form-group col-12">
                                        <label class="form-control-label gras">Résumé</label>
                                        <textarea name="resume" id="resume" class="form-control" rows="4">{{ old('resume') ?? $accord->resume }}</textarea>
                                    </div>

                                    <div class="form-group col-12">
                                        <label class="form-control-label gras">Description complète</label>
                                        <textarea name="description_complete" id="description_complete" class="form-control" rows="6">{{ old('description_complete') ?? $accord->description_complete }}</textarea>
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label gras">Domaine</label>
                                        <input type="text" value="{{ old('domaine') ?? $accord->domaine }}" name="domaine" id="domaine" class="form-control">
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label gras">Statut <strong class="text-danger">(*)</strong></label>
                                        @php $statutActuel = old('statut') ?? $accord->statut?->value ?? 'brouillon'; @endphp
                                        <select name="statut" id="statut" class="form-control @error('statut') is-invalid @enderror">
                                            @foreach (\App\Enums\AccordStatut::cases() as $statut)
                                                <option value="{{ $statut->value }}" @selected($statutActuel == $statut->value)>{{ $statut->label() }}</option>
                                            @endforeach
                                        </select>
                                        @error('statut')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label gras">Date de signature <strong class="text-danger">(*)</strong></label>
                                        <input type="date" value="{{ old('date_signature') ?? optional($accord->date_signature)->format('Y-m-d') }}"
                                            name="date_signature" id="date_signature" class="form-control @error('date_signature') is-invalid @enderror">
                                        @error('date_signature')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label gras">Durée (en années)</label>
                                        <input type="number" min="0" value="{{ old('duree_annee') ?? $accord->duree_annee }}" name="duree_annee" id="duree_annee" class="form-control">
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label gras">Institution ou pays partenaire <strong class="text-danger">(*)</strong></label>
                                        @php $principalActuel = old('partenaire_principal_id') ?? $accord->partenaire_principal_id; @endphp
                                        <select name="partenaire_principal_id" id="partenaire_principal_id"
                                            class="form-control selectpicker @error('partenaire_principal_id') is-invalid @enderror" data-live-search="true">
                                            <option value="">Sélectionner un partenaire</option>
                                            @foreach ($list_partenaires as $partenaire)
                                                <option value="{{ $partenaire->id }}" @selected($principalActuel == $partenaire->id)>{{ $partenaire->intitule }}</option>
                                            @endforeach
                                        </select>
                                        @error('partenaire_principal_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label gras">Document de l'accord</label>
                                        <input type="file" name="document" id="document" class="form-control @error('document') is-invalid @enderror">
                                        @error('document')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                        @if ($accord->document_url)
                                            <small class="form-text text-muted">Document actuel : <a href="{{ asset($accord->document_url) }}" target="_blank">télécharger</a></small>
                                        @endif
                                    </div>

                                    <div class="form-group col-12">
                                        <label class="form-control-label gras">Nature(s) de l'accord</label>
                                        <div class="row">
                                            @foreach ($list_natures_accords as $nature)
                                                <div class="col-12 col-sm-6 col-md-4">
                                                    <div class="form-check">
                                                        <input type="checkbox" class="form-check-input" name="natures[]" value="{{ $nature->id }}"
                                                            id="nature_{{ $nature->id }}" @checked(in_array($nature->id, $naturesExistantes))>
                                                        <label class="form-check-label" for="nature_{{ $nature->id }}">{{ $nature->intitule_nature }}</label>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                </div>

                                <hr>
                                <h4>Autres signataires</h4>

                                <div id="conteneur-partenaires">
                                    @foreach ($partenairesExistants as $i => $p)
                                        <div class="ligne-dynamique ligne-partenaire">
                                            <button type="button" class="btn btn-sm btn-outline-danger btn-retirer-ligne">&times;</button>
                                            <div class="row">
                                                <div class="form-group col-12 col-sm-6 col-md-4">
                                                    <label>Rôle</label>
                                                    <select name="partenaires[{{ $i }}][role]" class="form-control">
                                                        @foreach (\App\Enums\AccordPartenaireRole::cases() as $role)
                                                            @continue($role === \App\Enums\AccordPartenaireRole::PartieBeninoise || $role === \App\Enums\AccordPartenaireRole::EtablissementCible)
                                                            <option value="{{ $role->value }}" @selected($p['role'] == $role->value)>{{ $role->label() }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-group col-12 col-sm-6 col-md-4">
                                                    <label>Partenaire</label>
                                                    <select name="partenaires[{{ $i }}][partenaire_id]" class="form-control selectpicker" data-live-search="true">
                                                        <option value="">--</option>
                                                        @foreach ($list_partenaires as $partenaire)
                                                            <option value="{{ $partenaire->id }}" @selected(($p['partenaire_id'] ?? null) == $partenaire->id)>{{ $partenaire->intitule }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-group col-12 col-sm-6 col-md-4">
                                                    <label>Date de signature</label>
                                                    <input type="date" name="partenaires[{{ $i }}][date_signature]" value="{{ $p['date_signature'] ?? '' }}" class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <button type="button" class="btn btn-outline-info btn-sm" id="btn-ajouter-partenaire">
                                    <i class="fa fa-plus-circle">&nbsp;</i> Ajouter un signataire
                                </button>

                                <div class="form-group mt-4">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa fa-plus-circle">&nbsp;</i> Enregistrer l'accord-cadre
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

@section('js')
<script>
(function () {
    var rolesOptions = @json(collect(\App\Enums\AccordPartenaireRole::cases())->filter(fn($r) => $r !== \App\Enums\AccordPartenaireRole::PartieBeninoise && $r !== \App\Enums\AccordPartenaireRole::EtablissementCible)->map(fn($r) => ['value' => $r->value, 'label' => $r->label()])->values());
    var partenairesOptions = @json($list_partenaires->map(fn($p) => ['value' => $p->id, 'label' => $p->intitule])->values());
    var indexPartenaire = {{ count($partenairesExistants) }};

    function optionsHtml(options) {
        var html = '';
        options.forEach(function (o) {
            html += '<option value="' + o.value + '">' + o.label + '</option>';
        });
        return html;
    }

    document.getElementById('btn-ajouter-partenaire').addEventListener('click', function () {
        var i = indexPartenaire++;
        var div = document.createElement('div');
        div.className = 'ligne-dynamique ligne-partenaire';
        div.innerHTML = '<button type="button" class="btn btn-sm btn-outline-danger btn-retirer-ligne">&times;</button>' +
            '<div class="row">' +
            '<div class="form-group col-12 col-sm-6 col-md-4"><label>Rôle</label><select name="partenaires[' + i + '][role]" class="form-control">' + optionsHtml(rolesOptions) + '</select></div>' +
            '<div class="form-group col-12 col-sm-6 col-md-4"><label>Partenaire</label><select name="partenaires[' + i + '][partenaire_id]" class="form-control"><option value="">--</option>' + optionsHtml(partenairesOptions) + '</select></div>' +
            '<div class="form-group col-12 col-sm-6 col-md-4"><label>Date de signature</label><input type="date" name="partenaires[' + i + '][date_signature]" class="form-control"></div>' +
            '</div>';
        document.getElementById('conteneur-partenaires').appendChild(div);
    });

    document.addEventListener('click', function (ev) {
        if (ev.target.closest('.btn-retirer-ligne')) {
            ev.target.closest('.ligne-dynamique').remove();
        }
    });
})();
</script>
@endsection
