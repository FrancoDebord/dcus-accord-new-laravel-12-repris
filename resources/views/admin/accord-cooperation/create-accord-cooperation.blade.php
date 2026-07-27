@extends('admin.index')


@php
    $action = route('accord-cooperation.store');
    $method = 'POST';

    if ($accord->id) {
        $action = route('accord-cooperation.update', $accord->id);
        $method = 'PUT';
    }

    // Le partenaire principal a sa propre ligne de pivot (role=partie_beninoise,
    // cf. AccordService::syncPartenaires) mais n'est pas éditable ici comme un
    // partenaire additionnel : il est piloté par le champ partenaire_principal_id.
    $partenairesExistants = old('partenaires') ?? ($accord->id
        ? $accord->partenaires->where('pivot.role', '!=', 'partie_beninoise')->values()->map(fn ($p) => [
            'partenaire_id' => $p->id,
            'role' => $p->pivot->role->value,
            'appellation' => $p->pivot->appellation,
            'date_signature' => optional($p->pivot->date_signature)->format('Y-m-d'),
        ])->all()
        : []);

    $etapesExistantes = old('etapes') ?? ($accord->id
        ? $accord->etapes->map(fn ($e) => [
            'etape_accord_id' => $e->id,
            'info' => $e->pivot->info,
            'date_etape' => optional($e->pivot->date_etape)->format('Y-m-d'),
            'active' => (bool) $e->pivot->active,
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
    Enregistrer ou modifier un accord de coopération
@endsection
@section('header-title')
    Enregistrer ou modifier un accord de coopération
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
                    <a href="{{ route('accord-cooperation.index') }}" class="btn btn-primary">Retour</a>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Informations de l'accord</h3>
                        </div>
                        <div class="card-body">

                            <form action="{{ $action }}" method="POST" enctype="multipart/form-data" id="form-accord">
                                @csrf
                                <input type="hidden" name="_method" value="{{ $method }}" />

                                <div class="row">

                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label gras">Intitulé de l'accord <strong class="text-danger">(*)</strong></label>
                                        <input type="text" value="{{ old('intitule') ?? $accord->intitule }}" name="intitule" id="intitule"
                                            placeholder="Intitulé de l'accord" class="form-control @error('intitule') is-invalid @enderror">
                                        @error('intitule')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label gras">Référence de l'accord</label>
                                        <input type="text" value="{{ old('reference_accord') ?? $accord->reference_accord }}" name="reference_accord" id="reference_accord"
                                            class="form-control @error('reference_accord') is-invalid @enderror">
                                        @error('reference_accord')<span class="invalid-feedback">{{ $message }}</span>@enderror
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
                                        <label class="form-control-label gras">Date de première signature</label>
                                        <input type="date" value="{{ old('date_premiere_signature') ?? optional($accord->date_premiere_signature)->format('Y-m-d') }}"
                                            name="date_premiere_signature" id="date_premiere_signature" class="form-control">
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label gras">Durée (en années)</label>
                                        <input type="number" min="0" value="{{ old('duree_annee') ?? $accord->duree_annee }}"
                                            name="duree_annee" id="duree_annee" class="form-control">
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label gras">Partenaire béninois (initiateur) <strong class="text-danger">(*)</strong></label>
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
                                        <label class="form-control-label gras">Accord-cadre de rattachement</label>
                                        @php $parentActuel = old('accord_parent_id') ?? $accord->accord_parent_id; @endphp
                                        <select name="accord_parent_id" id="accord_parent_id" class="form-control selectpicker" data-live-search="true">
                                            <option value="">Aucun</option>
                                            @foreach ($list_accords_cadres as $cadre)
                                                <option value="{{ $cadre->id }}" @selected($parentActuel == $cadre->id)>{{ $cadre->intitule }}</option>
                                            @endforeach
                                        </select>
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
                                <h4>Autres partenaires et établissements cibles</h4>
                                <p class="text-muted">Ajoutez ici les autres parties signataires (étrangères ou autres) et les établissements bénéficiaires de cet accord.</p>

                                <div id="conteneur-partenaires">
                                    @foreach ($partenairesExistants as $i => $p)
                                        <div class="ligne-dynamique ligne-partenaire">
                                            <button type="button" class="btn btn-sm btn-outline-danger btn-retirer-ligne">&times;</button>
                                            <div class="row">
                                                <div class="form-group col-12 col-sm-6 col-md-4">
                                                    <label>Rôle</label>
                                                    <select name="partenaires[{{ $i }}][role]" class="form-control">
                                                        @foreach (\App\Enums\AccordPartenaireRole::cases() as $role)
                                                            @continue($role === \App\Enums\AccordPartenaireRole::PartieBeninoise)
                                                            <option value="{{ $role->value }}" @selected($p['role'] == $role->value)>{{ $role->label() }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-group col-12 col-sm-6 col-md-4">
                                                    <label>Partenaire (laisser vide si "Tous les établissements")</label>
                                                    <select name="partenaires[{{ $i }}][partenaire_id]" class="form-control selectpicker" data-live-search="true">
                                                        <option value="">--</option>
                                                        @foreach ($list_partenaires as $partenaire)
                                                            <option value="{{ $partenaire->id }}" @selected(($p['partenaire_id'] ?? null) == $partenaire->id)>{{ $partenaire->intitule }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-group col-12 col-sm-6 col-md-4">
                                                    <label>Appellation (si aucun partenaire précis)</label>
                                                    <input type="text" name="partenaires[{{ $i }}][appellation]" value="{{ $p['appellation'] ?? '' }}" class="form-control" placeholder="Ex: Tous les établissements">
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
                                    <i class="fa fa-plus-circle">&nbsp;</i> Ajouter un partenaire / établissement cible
                                </button>

                                <hr>
                                <h4>Étapes de suivi</h4>

                                <div id="conteneur-etapes">
                                    @foreach ($etapesExistantes as $i => $e)
                                        <div class="ligne-dynamique ligne-etape">
                                            <button type="button" class="btn btn-sm btn-outline-danger btn-retirer-ligne">&times;</button>
                                            <div class="row">
                                                <div class="form-group col-12 col-sm-6 col-md-4">
                                                    <label>Étape</label>
                                                    <select name="etapes[{{ $i }}][etape_accord_id]" class="form-control">
                                                        @foreach ($all_etapes_accords as $etape)
                                                            <option value="{{ $etape->id }}" @selected($e['etape_accord_id'] == $etape->id)>{{ $etape->intitule }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-group col-12 col-sm-6 col-md-4">
                                                    <label>Date</label>
                                                    <input type="date" name="etapes[{{ $i }}][date_etape]" value="{{ $e['date_etape'] ?? '' }}" class="form-control">
                                                </div>
                                                <div class="form-group col-12 col-sm-6 col-md-4">
                                                    <label>Information complémentaire</label>
                                                    <input type="text" name="etapes[{{ $i }}][info]" value="{{ $e['info'] ?? '' }}" class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <button type="button" class="btn btn-outline-info btn-sm" id="btn-ajouter-etape">
                                    <i class="fa fa-plus-circle">&nbsp;</i> Ajouter une étape
                                </button>

                                <div class="form-group mt-4">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa fa-plus-circle">&nbsp;</i> Enregistrer l'accord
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
    var rolesOptions = @json(collect(\App\Enums\AccordPartenaireRole::cases())->filter(fn($r) => $r !== \App\Enums\AccordPartenaireRole::PartieBeninoise)->map(fn($r) => ['value' => $r->value, 'label' => $r->label()])->values());
    var partenairesOptions = @json($list_partenaires->map(fn($p) => ['value' => $p->id, 'label' => $p->intitule])->values());
    var etapesOptions = @json($all_etapes_accords->map(fn($e) => ['value' => $e->id, 'label' => $e->intitule])->values());

    var indexPartenaire = {{ count($partenairesExistants) }};
    var indexEtape = {{ count($etapesExistantes) }};

    function optionsHtml(options, selected) {
        var html = '';
        options.forEach(function (o) {
            html += '<option value="' + o.value + '"' + (String(o.value) === String(selected) ? ' selected' : '') + '>' + o.label + '</option>';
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
            '<div class="form-group col-12 col-sm-6 col-md-4"><label>Partenaire (laisser vide si "Tous les établissements")</label><select name="partenaires[' + i + '][partenaire_id]" class="form-control"><option value="">--</option>' + optionsHtml(partenairesOptions) + '</select></div>' +
            '<div class="form-group col-12 col-sm-6 col-md-4"><label>Appellation (si aucun partenaire précis)</label><input type="text" name="partenaires[' + i + '][appellation]" class="form-control" placeholder="Ex: Tous les établissements"></div>' +
            '<div class="form-group col-12 col-sm-6 col-md-4"><label>Date de signature</label><input type="date" name="partenaires[' + i + '][date_signature]" class="form-control"></div>' +
            '</div>';
        document.getElementById('conteneur-partenaires').appendChild(div);
    });

    document.getElementById('btn-ajouter-etape').addEventListener('click', function () {
        var i = indexEtape++;
        var div = document.createElement('div');
        div.className = 'ligne-dynamique ligne-etape';
        div.innerHTML = '<button type="button" class="btn btn-sm btn-outline-danger btn-retirer-ligne">&times;</button>' +
            '<div class="row">' +
            '<div class="form-group col-12 col-sm-6 col-md-4"><label>Étape</label><select name="etapes[' + i + '][etape_accord_id]" class="form-control">' + optionsHtml(etapesOptions) + '</select></div>' +
            '<div class="form-group col-12 col-sm-6 col-md-4"><label>Date</label><input type="date" name="etapes[' + i + '][date_etape]" class="form-control"></div>' +
            '<div class="form-group col-12 col-sm-6 col-md-4"><label>Information complémentaire</label><input type="text" name="etapes[' + i + '][info]" class="form-control"></div>' +
            '</div>';
        document.getElementById('conteneur-etapes').appendChild(div);
    });

    document.addEventListener('click', function (ev) {
        if (ev.target.closest('.btn-retirer-ligne')) {
            ev.target.closest('.ligne-dynamique').remove();
        }
    });
})();
</script>
@endsection
