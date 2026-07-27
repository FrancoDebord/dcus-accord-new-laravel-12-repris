@extends('admin.index')

@section('header-title')
    Enregistrer ou modifier un projet
@endsection
@section('title')
    Enregistrer ou modifier un projet
@endsection

@php
    $action = route('projet.store');
    $method = 'POST';

    if ($projet->id) {
        $action = route('projet.update', $projet->id);
        $method = 'PUT';
    }

    $objectifsExistants = old('objectifs') ?? ($projet->id
        ? $projet->objectifsSpecifiques->map(fn ($o) => ['id' => $o->id, 'intitule' => $o->intitule])->all()
        : []);

    $resultatsExistants = old('resultats') ?? ($projet->id
        ? $projet->resultatsAttendus->map(fn ($r) => ['id' => $r->id, 'intitule' => $r->intitule])->all()
        : []);

    $zonesExistantes = old('zones') ?? ($projet->id
        ? $projet->zones->map(fn ($z) => ['zone_type' => $z->zone_type, 'zone_id' => $z->zone_id])->all()
        : []);

    $beneficiairesExistants = old('beneficiaires') ?? ($projet->id ? $projet->beneficiaires->pluck('id')->all() : []);

    $repartitionExistante = old('repartition_couts') ?? ($projet->id
        ? $projet->repartitionCouts->map(fn ($r) => ['rubrique' => $r->rubrique, 'valeur' => $r->valeur, 'partenaire_id' => $r->partenaire_id])->all()
        : []);
@endphp

@section('css')
<style>
    .gras{font-weight: bold}
    .ligne-dynamique{border:1px solid #e0e0e0;border-radius:4px;padding:10px;margin-bottom:10px;position:relative}
    .btn-retirer-ligne{position:absolute;top:5px;right:5px}
</style>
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

            <div class="row mb-2 mt-4">
                <div class="col-12">
                    <a href="{{ route('projet.index') }}" class="btn btn-primary">Retour</a>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Informations du projet</h3>
                        </div>
                        <div class="card-body">

                            <form action="{{ $action }}" method="POST" id="form-projet">
                                @csrf
                                <input type="hidden" name="_method" value="{{ $method }}" />

                                <div class="row">

                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label gras">Intitulé du projet <strong class="text-danger">(*)</strong></label>
                                        <input type="text" value="{{ old('intitule_projet') ?? $projet->intitule_projet }}" name="intitule_projet" class="form-control @error('intitule_projet') is-invalid @enderror">
                                        @error('intitule_projet')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label gras">Référence du projet</label>
                                        <input type="text" value="{{ old('reference_projet') ?? $projet->reference_projet }}" name="reference_projet" class="form-control">
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label gras">Nature du projet <strong class="text-danger">(*)</strong></label>
                                        @php $natureActuelle = old('nature_projet') ?? $projet->nature_projet?->value ?? 'academique'; @endphp
                                        <select name="nature_projet" class="form-control @error('nature_projet') is-invalid @enderror">
                                            @foreach (\App\Enums\NatureProjet::cases() as $nature)
                                                <option value="{{ $nature->value }}" @selected($natureActuelle == $nature->value)>{{ $nature->label() }}</option>
                                            @endforeach
                                        </select>
                                        @error('nature_projet')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label gras">Accord de coopération concerné <strong class="text-danger">(*)</strong></label>
                                        @php $accordActuel = old('accord_id') ?? $projet->accord_id; @endphp
                                        <select name="accord_id" class="form-control selectpicker @error('accord_id') is-invalid @enderror" data-live-search="true">
                                            <option value="">Sélectionner un accord</option>
                                            @foreach ($list_accords as $accord)
                                                <option value="{{ $accord->id }}" @selected($accordActuel == $accord->id)>{{ $accord->intitule }}</option>
                                            @endforeach
                                        </select>
                                        @error('accord_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label gras">Pilier</label>
                                        @php $pilierActuel = old('pilier_id') ?? $projet->pilier_id; @endphp
                                        <select name="pilier_id" class="form-control">
                                            <option value="">--</option>
                                            @foreach ($list_piliers as $p)
                                                <option value="{{ $p->id }}" @selected($pilierActuel == $p->id)>{{ $p->intitule_pilier }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label gras">Axe</label>
                                        @php $axeActuel = old('axe_id') ?? $projet->axe_id; @endphp
                                        <select name="axe_id" class="form-control">
                                            <option value="">--</option>
                                            @foreach ($list_axes as $a)
                                                <option value="{{ $a->id }}" @selected($axeActuel == $a->id)>{{ $a->intitule_axe }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label gras">Secteur d'activité</label>
                                        @php $secteurActuel = old('secteur_activite_projet_id') ?? $projet->secteur_activite_projet_id; @endphp
                                        <select name="secteur_activite_projet_id" class="form-control">
                                            <option value="">--</option>
                                            @foreach ($list_secteurs as $s)
                                                <option value="{{ $s->id }}" @selected($secteurActuel == $s->id)>{{ $s->intitule_secteur }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label gras">Organe de tutelle</label>
                                        @php $organeActuel = old('organe_tutelle_id') ?? $projet->organe_tutelle_id; @endphp
                                        <select name="organe_tutelle_id" class="form-control">
                                            <option value="">--</option>
                                            @foreach ($list_organes as $o)
                                                <option value="{{ $o->id }}" @selected($organeActuel == $o->id)>{{ $o->intitule_organe }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label gras">Arrimage ODD</label>
                                        @php $oddActuel = old('arrimage_odd_id') ?? $projet->arrimage_odd_id; @endphp
                                        <select name="arrimage_odd_id" class="form-control">
                                            <option value="">--</option>
                                            @foreach ($list_odd as $o)
                                                <option value="{{ $o->id }}" @selected($oddActuel == $o->id)>{{ $o->intitule_objectif }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label gras">Arrimage PND</label>
                                        @php $pndActuel = old('arrimage_pnd_id') ?? $projet->arrimage_pnd_id; @endphp
                                        <select name="arrimage_pnd_id" class="form-control">
                                            <option value="">--</option>
                                            @foreach ($list_pnd as $o)
                                                <option value="{{ $o->id }}" @selected($pndActuel == $o->id)>{{ $o->intitule_objectif }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label gras">Objectif du plan stratégique</label>
                                        @php $objStratActuel = old('objectif_plan_strategique_structure_id') ?? $projet->objectif_plan_strategique_structure_id; @endphp
                                        <select name="objectif_plan_strategique_structure_id" class="form-control">
                                            <option value="">--</option>
                                            @foreach ($list_objectifs_strategiques as $o)
                                                <option value="{{ $o->id }}" @selected($objStratActuel == $o->id)>{{ $o->intitule_objectif }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label gras">Coût global</label>
                                        <input type="number" step="any" min="0" value="{{ old('cout_global') ?? $projet->cout_global }}" name="cout_global" class="form-control">
                                    </div>

                                    <div class="form-group col-12">
                                        <label class="form-control-label gras">Objectif global</label>
                                        <input type="text" value="{{ old('objectif_global') ?? $projet->objectif_global }}" name="objectif_global" class="form-control">
                                    </div>

                                    <div class="form-group col-12">
                                        <label class="form-control-label gras">Description du projet</label>
                                        <textarea name="description_projet" class="form-control" rows="5">{{ old('description_projet') ?? $projet->description_projet }}</textarea>
                                    </div>

                                    <div class="form-group col-12">
                                        <label class="form-control-label gras">Carte du potentiel de financement</label>
                                        <textarea name="carte_potentiel_financement" class="form-control" rows="3">{{ old('carte_potentiel_financement') ?? $projet->carte_potentiel_financement }}</textarea>
                                    </div>

                                </div>

                                <hr>
                                <h4>Objectifs spécifiques</h4>
                                <div id="conteneur-objectifs">
                                    @foreach ($objectifsExistants as $i => $o)
                                        <div class="ligne-dynamique">
                                            <button type="button" class="btn btn-sm btn-outline-danger btn-retirer-ligne">&times;</button>
                                            <input type="hidden" name="objectifs[{{ $i }}][id]" value="{{ $o['id'] ?? '' }}">
                                            <div class="form-group">
                                                <label>Intitulé</label>
                                                <input type="text" name="objectifs[{{ $i }}][intitule]" value="{{ $o['intitule'] }}" class="form-control">
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <button type="button" class="btn btn-outline-info btn-sm" id="btn-ajouter-objectif">
                                    <i class="fa fa-plus-circle">&nbsp;</i> Ajouter un objectif spécifique
                                </button>

                                <hr>
                                <h4>Résultats attendus</h4>
                                <div id="conteneur-resultats">
                                    @foreach ($resultatsExistants as $i => $r)
                                        <div class="ligne-dynamique">
                                            <button type="button" class="btn btn-sm btn-outline-danger btn-retirer-ligne">&times;</button>
                                            <input type="hidden" name="resultats[{{ $i }}][id]" value="{{ $r['id'] ?? '' }}">
                                            <div class="form-group">
                                                <label>Intitulé</label>
                                                <input type="text" name="resultats[{{ $i }}][intitule]" value="{{ $r['intitule'] }}" class="form-control">
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <button type="button" class="btn btn-outline-info btn-sm" id="btn-ajouter-resultat">
                                    <i class="fa fa-plus-circle">&nbsp;</i> Ajouter un résultat attendu
                                </button>

                                <hr>
                                <h4>Zones d'intervention</h4>
                                <div id="conteneur-zones">
                                    @foreach ($zonesExistantes as $i => $z)
                                        <div class="ligne-dynamique">
                                            <button type="button" class="btn btn-sm btn-outline-danger btn-retirer-ligne">&times;</button>
                                            <div class="row">
                                                <div class="form-group col-6">
                                                    <label>Type de zone</label>
                                                    <select name="zones[{{ $i }}][zone_type]" class="form-control zone-type-select">
                                                        <option value="departement" @selected($z['zone_type'] == 'departement')>Département</option>
                                                        <option value="commune" @selected($z['zone_type'] == 'commune')>Commune</option>
                                                        <option value="arrondissement" @selected($z['zone_type'] == 'arrondissement')>Arrondissement</option>
                                                    </select>
                                                </div>
                                                <div class="form-group col-6">
                                                    <label>Zone</label>
                                                    <select name="zones[{{ $i }}][zone_id]" class="form-control zone-id-select" data-selected="{{ $z['zone_id'] }}"></select>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <button type="button" class="btn btn-outline-info btn-sm" id="btn-ajouter-zone">
                                    <i class="fa fa-plus-circle">&nbsp;</i> Ajouter une zone
                                </button>

                                <hr>
                                <h4>Bénéficiaires (partenaires)</h4>
                                <div class="form-group">
                                    <select name="beneficiaires[]" multiple class="form-control selectpicker" data-live-search="true">
                                        @foreach ($list_partenaires as $partenaire)
                                            <option value="{{ $partenaire->id }}" @selected(in_array($partenaire->id, $beneficiairesExistants))>{{ $partenaire->intitule }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <hr>
                                <h4>Répartition des coûts</h4>
                                <div id="conteneur-repartition">
                                    @foreach ($repartitionExistante as $i => $r)
                                        <div class="ligne-dynamique">
                                            <button type="button" class="btn btn-sm btn-outline-danger btn-retirer-ligne">&times;</button>
                                            <div class="row">
                                                <div class="form-group col-12 col-sm-4">
                                                    <label>Rubrique</label>
                                                    <input type="text" name="repartition_couts[{{ $i }}][rubrique]" value="{{ $r['rubrique'] }}" class="form-control">
                                                </div>
                                                <div class="form-group col-12 col-sm-4">
                                                    <label>Valeur</label>
                                                    <input type="number" step="any" name="repartition_couts[{{ $i }}][valeur]" value="{{ $r['valeur'] }}" class="form-control">
                                                </div>
                                                <div class="form-group col-12 col-sm-4">
                                                    <label>Partenaire</label>
                                                    <select name="repartition_couts[{{ $i }}][partenaire_id]" class="form-control selectpicker" data-live-search="true">
                                                        <option value="">--</option>
                                                        @foreach ($list_partenaires as $partenaire)
                                                            <option value="{{ $partenaire->id }}" @selected(($r['partenaire_id'] ?? null) == $partenaire->id)>{{ $partenaire->intitule }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <button type="button" class="btn btn-outline-info btn-sm" id="btn-ajouter-repartition">
                                    <i class="fa fa-plus-circle">&nbsp;</i> Ajouter une répartition de coût
                                </button>

                                <div class="form-group mt-4">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa fa-plus-circle">&nbsp;</i> Enregistrer le projet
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
    var zonesParType = {
        departement: @json($list_departements->map(fn($d) => ['value' => $d->id, 'label' => $d->nom_departement])->values()),
        commune: @json($list_communes->map(fn($c) => ['value' => $c->id, 'label' => $c->nom_commune])->values()),
        arrondissement: @json($list_arrondissements->map(fn($a) => ['value' => $a->id, 'label' => $a->nom_arrondissement])->values()),
    };
    var partenairesOptions = @json($list_partenaires->map(fn($p) => ['value' => $p->id, 'label' => $p->intitule])->values());

    var indexObjectif = {{ count($objectifsExistants) }};
    var indexResultat = {{ count($resultatsExistants) }};
    var indexZone = {{ count($zonesExistantes) }};
    var indexRepartition = {{ count($repartitionExistante) }};

    function remplirZoneSelect(select) {
        var type = select.closest('.ligne-dynamique').querySelector('.zone-type-select').value;
        var selected = select.getAttribute('data-selected');
        var html = '';
        (zonesParType[type] || []).forEach(function (o) {
            html += '<option value="' + o.value + '"' + (String(o.value) === String(selected) ? ' selected' : '') + '>' + o.label + '</option>';
        });
        select.innerHTML = html;
    }

    document.querySelectorAll('.zone-id-select').forEach(remplirZoneSelect);

    document.addEventListener('change', function (ev) {
        if (ev.target.classList.contains('zone-type-select')) {
            remplirZoneSelect(ev.target.closest('.ligne-dynamique').querySelector('.zone-id-select'));
        }
    });

    document.getElementById('btn-ajouter-objectif').addEventListener('click', function () {
        var i = indexObjectif++;
        var div = document.createElement('div');
        div.className = 'ligne-dynamique';
        div.innerHTML = '<button type="button" class="btn btn-sm btn-outline-danger btn-retirer-ligne">&times;</button>' +
            '<input type="hidden" name="objectifs[' + i + '][id]" value="">' +
            '<div class="form-group"><label>Intitulé</label><input type="text" name="objectifs[' + i + '][intitule]" class="form-control"></div>';
        document.getElementById('conteneur-objectifs').appendChild(div);
    });

    document.getElementById('btn-ajouter-resultat').addEventListener('click', function () {
        var i = indexResultat++;
        var div = document.createElement('div');
        div.className = 'ligne-dynamique';
        div.innerHTML = '<button type="button" class="btn btn-sm btn-outline-danger btn-retirer-ligne">&times;</button>' +
            '<input type="hidden" name="resultats[' + i + '][id]" value="">' +
            '<div class="form-group"><label>Intitulé</label><input type="text" name="resultats[' + i + '][intitule]" class="form-control"></div>';
        document.getElementById('conteneur-resultats').appendChild(div);
    });

    document.getElementById('btn-ajouter-zone').addEventListener('click', function () {
        var i = indexZone++;
        var div = document.createElement('div');
        div.className = 'ligne-dynamique';
        div.innerHTML = '<button type="button" class="btn btn-sm btn-outline-danger btn-retirer-ligne">&times;</button>' +
            '<div class="row">' +
            '<div class="form-group col-6"><label>Type de zone</label><select name="zones[' + i + '][zone_type]" class="form-control zone-type-select">' +
            '<option value="departement">Département</option><option value="commune">Commune</option><option value="arrondissement">Arrondissement</option></select></div>' +
            '<div class="form-group col-6"><label>Zone</label><select name="zones[' + i + '][zone_id]" class="form-control zone-id-select"></select></div>' +
            '</div>';
        document.getElementById('conteneur-zones').appendChild(div);
        remplirZoneSelect(div.querySelector('.zone-id-select'));
    });

    document.getElementById('btn-ajouter-repartition').addEventListener('click', function () {
        var i = indexRepartition++;
        var partenaireOptionsHtml = '<option value="">--</option>';
        partenairesOptions.forEach(function (o) { partenaireOptionsHtml += '<option value="' + o.value + '">' + o.label + '</option>'; });
        var div = document.createElement('div');
        div.className = 'ligne-dynamique';
        div.innerHTML = '<button type="button" class="btn btn-sm btn-outline-danger btn-retirer-ligne">&times;</button>' +
            '<div class="row">' +
            '<div class="form-group col-12 col-sm-4"><label>Rubrique</label><input type="text" name="repartition_couts[' + i + '][rubrique]" class="form-control"></div>' +
            '<div class="form-group col-12 col-sm-4"><label>Valeur</label><input type="number" step="any" name="repartition_couts[' + i + '][valeur]" class="form-control"></div>' +
            '<div class="form-group col-12 col-sm-4"><label>Partenaire</label><select name="repartition_couts[' + i + '][partenaire_id]" class="form-control">' + partenaireOptionsHtml + '</select></div>' +
            '</div>';
        document.getElementById('conteneur-repartition').appendChild(div);
    });

    document.addEventListener('click', function (ev) {
        if (ev.target.closest('.btn-retirer-ligne')) {
            ev.target.closest('.ligne-dynamique').remove();
        }
    });
})();
</script>
@endsection
