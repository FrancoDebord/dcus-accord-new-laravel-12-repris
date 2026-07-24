<form action="{{ route($route_name) }}" method="get" id="search-accord-form" class="row">
    {{-- <form action="{{ route('rechercherAccordByCriteria') }}" method="POST" id="search-accord-form" class="row"> --}}

    @csrf
    <div class="col-12">
        <div class="card">



            <div class="card-header d-flex align-items-center">
                <h3 class="h4">Définissez vos critères</h3>
            </div>

            <div class="card-body">

                <div class="row">

                    <div class="col-lg-6  col-md-6 col-12">

                        <fieldset>
                            <legend>Période de signature</legend>
                            <div class="row">

                                <div class="col-12 col-sm-6 form-group">

                                    <input type="date" name="date_debut" id="date_debut"
                                        value="{{ old('date_debut') ?? '' }}" class="form-control" />
                                </div>
                                <div class="col-12 col-sm-6 form-group">

                                    <input type="date" name="date_fin" id="date_fin"
                                        value="{{ old('date_fin') ?? '' }}" class="form-control" />
                                </div>
                            </div>
                        </fieldset>
                    </div>


                    <div class="col-lg-6  col-md-6 col-12">

                        <fieldset>
                            <legend>Type d'accord</legend>
                            <div class="row ">

                                @php
                                    $radio_type_accord = old('radio_type_accord') ?? 'tout';
                                @endphp

                                <div class="col-12 p-3">

                                    <select name="radio_type_accord" id="radio_type_accord"
                                        class="form-control selectpicker show-tick" data-live-search="true">
                                        <option value="tout" {{ $radio_type_accord == 'tout' ? 'selected' : '' }}>Tout
                                        </option>

                                        @forelse ($all_types_accord as $nature_accord)
                                            <option value="{{ $nature_accord->intitule_nature }}"
                                            {{ $radio_type_accord == $nature_accord->intitule_nature ? 'selected' : '' }}>{{ $nature_accord->intitule_nature }}</option>
                                        @empty
                                            
                                        @endforelse
                                        {{-- <option value="accord_cadre"
                                            {{ $radio_type_accord == 'accord_cadre' ? 'selected' : '' }}>Accord Cadre</option>
                                        <option value="accord_cooperation"
                                            {{ $radio_type_accord == 'accord_cooperation' ? 'selected' : '' }}>Accord de
                                            Coopération</option> --}}
                                    </select>
                                </div>

                                {{-- <div class="btn-group btn-group-toggle mx-auto" data-toggle="buttons">
                                    <label class="btn btn-default {{ $radio_type_accord == 'tout' ? 'active' : '' }} ">
                                        <input type="radio" name="radio_type_accord" id="tout"
                                            class="radio_type_accord" autocomplete="off" value="tout"> Tout
                                    </label>

                                    <label
                                        class="btn btn-default {{ $radio_type_accord == 'accord_cadre' ? 'active' : '' }} ">
                                        <input type="radio" name="radio_type_accord" id="accord_cadre"
                                            class="radio_type_accord" autocomplete="off" value="accord_cadre"> Accord
                                        cadre
                                    </label>

                                    <label
                                        class="btn btn-default {{ $radio_type_accord == 'accord_cooperation' ? ' active' : '' }} ">
                                        <input type="radio" name="radio_type_accord" id="accord_cooperation"
                                            class="radio_type_accord" autocomplete="off" value="accord_cooperation">
                                        Accord de coopération
                                    </label>
                                </div> --}}
                            </div>
                        </fieldset>
                    </div>


                    <div class=" col-12 mt-2" id="div_initiateur_accord">

                        <fieldset>
                            <legend>Initiateur de l'accord</legend>
                            <div class="row ">

                                <div class="form-group col-12 col-sm-6 col-md-6">
                                    <label class="form-control-label">Initiateur (Partenaire béninois)</label>

                                    <select name="partenaire_beninois_id"
                                        id="partenaire_beninois_id_interrogation_accord" data-live-search="true"
                                        class="form-control selectpicker @error('partenaire_beninois_id') is-invalid @enderror">
                                        <option value="">Sélectionner le partenaire béninois</option>

                                        @php

                                            $actuel = old('partenaire_beninois_id') ?? '';
                                        @endphp

                                        {{-- @forelse ($list_partenaires as $key=>$pays)


                                            @if ($pays->listPartenaires != null)
                                                <optgroup label="{{ $pays->nom_pays }}">
                                                    @forelse ($pays->listPartenaires as $partenaire_beninois_search)
                                                        @if ($actuel == $partenaire_beninois_search->id)
                                                            <option value="{{ $partenaire_beninois_search->id }}" selected>
                                                                {{ $partenaire_beninois_search->intitule }}</option>
                                                        @else
                                                            <option value="{{ $partenaire_beninois_search->id }}">
                                                                {{ $partenaire_beninois_search->intitule }}</option>
                                                        @endif

                                                    @empty
                                                    @endforelse
                                                </optgroup>
                                            @endif
                                        @empty

                                        @endforelse --}}


                                        @forelse ($all_partenaires_beninois as $key=>$partenaire_beninois_search2)
                                            @if ($actuel == $partenaire_beninois_search2->id)
                                                <option value="{{ $partenaire_beninois_search2->id }}" selected>
                                                    {{ $partenaire_beninois_search2->nom_structure }}</option>
                                            @else
                                                <option value="{{ $partenaire_beninois_search2->id }}">
                                                    {{ $partenaire_beninois_search2->nom_structure }}</option>
                                            @endif

                                        @empty
                                        @endforelse

                                    </select>

                                    @error('partenaire_beninois_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group col-12 col-sm-6 col-md-6">
                                    <label class="form-control-label">Etablissement initiateur du projet
                                        d'accord</label>

                                    <select name="etablissement_partenaire_beninois" data-live-search="true"
                                        id="etablissement_partenaire_beninois"
                                        class="selectpicker form-control @error('etablissement_partenaire_beninois') is-invalid @enderror">
                                        <option value="">Tous les établissements</option>

                                        @php

                                            $actuel = old('etablissement_partenaire_beninois') ?? ($accordCooperation->etablissement_partenaire_beninois ?? '');
                                        @endphp


                                        @if (session()->has('etablissement_partenaire_beninois'))

                                            @forelse (session()->get("etablissement_partenaire_beninois") as
                                                    $key=>$etablissement_partenaire_beninois)
                                                @if ($actuel == $etablissement_partenaire_beninois->id)
                                                    <option value="{{ $etablissement_partenaire_beninois->id }}"
                                                        selected>
                                                        {{ $etablissement_partenaire_beninois->nom_structure }}
                                                    </option>
                                                @else
                                                    <option value="{{ $etablissement_partenaire_beninois->id }}">
                                                        {{ $etablissement_partenaire_beninois->nom_structure }}
                                                    </option>
                                                @endif
                                            @empty
                                            @endforelse
                                        @endif
                                    </select>

                                    @error('etablissement_partenaire_beninois')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </fieldset>
                    </div>

                    <div class=" col-12 col-sm-6  mt-2" id="div_beneficiaires_accord">

                        <fieldset>
                            <legend>Critères basés sur les bénéficiaires de l'accord</legend>
                            <div class="row ">

                                <div class="form-group col-12 ">
                                    <label class="form-control-label">Partenaire bénéficiaire</label>

                                    <select name="partenaire_beneficiaire" id="partenaire_beneficiaire"
                                        data-live-search="true"
                                        class="form-control selectpicker @error('partenaire_beneficiaire') is-invalid @enderror">
                                        <option value="">Sélectionner le partenaire bénéficiaire</option>

                                        @php

                                            $actuel = old('partenaire_beneficiaire') ?? '';
                                        @endphp

                                        @forelse ($list_partenaires_par_pays as $key=>$pays)


                                            @if ($pays->listPartenaires != null)
                                                <optgroup label="{{ $pays->nom_pays }}">
                                                    @forelse ($pays->listPartenaires as $partenaire_beninois)
                                                        @if ($actuel == $partenaire_beninois->id)
                                                            <option value="{{ $partenaire_beninois->id }}" selected>
                                                                {{ $partenaire_beninois->nom_structure }}</option>
                                                        @else
                                                            <option value="{{ $partenaire_beninois->id }}">
                                                                {{ $partenaire_beninois->nom_structure }}</option>
                                                        @endif

                                                    @empty
                                                    @endforelse
                                                </optgroup>
                                            @endif
                                        @empty

                                        @endforelse
                                    </select>

                                    @error('partenaire_beneficiaire')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group col-12">
                                    <label class="form-control-label">Etablissements bénéficiaires</label>

                                    {{-- <select name="etablissement_partenaire_beneficiaire[]"
                                        id="etablissement_partenaire_beneficiaire" data-count-format=">2" multiple
                                        data-live-search="true"
                                        class=" selectpicker form-control @error('etablissement_partenaire_beneficiaire')
is-invalid
@enderror"> --}}
                                    <select name="etablissement_partenaire_beneficiaire"
                                        id="etablissement_partenaire_beneficiaire" 
                                        data-live-search="true"
                                        class=" selectpicker form-control show-tick @error('etablissement_partenaire_beneficiaire')
                                        is-invalid
                                        @enderror">
                                        <option value="">Tous les établissements</option>

                                        @php

                                            $actuel = old('etablissement_partenaire_beneficiaire') ?? ($accordCooperation->etablissement_partenaire_beninois ?? '');
                                        @endphp


                                        @if (session()->has('etablissement_partenaire_beneficiaire_choisi'))

                                            @forelse (session()->get("etablissement_partenaire_beneficiaire_choisi") as
                                                    $key=>$etablissement_partenaire_beninois)
                                                @if ($actuel == $etablissement_partenaire_beninois->id)
                                                    <option value="{{ $etablissement_partenaire_beninois->id }}"
                                                        selected>
                                                        {{ $etablissement_partenaire_beninois->nom_structure }}
                                                    </option>
                                                @else
                                                    <option value="{{ $etablissement_partenaire_beninois->id }}">
                                                        {{ $etablissement_partenaire_beninois->nom_structure }}
                                                    </option>
                                                @endif
                                            @empty
                                            @endforelse
                                        @endif
                                    </select>

                                    @error('etablissement_partenaire_beneficiaire')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </fieldset>
                    </div>

                    <div class=" col-12 col-sm-6  mt-2">

                        <fieldset>
                            <legend>Partenaires impliqués ou régions de partenariat</legend>

                            @php
                                $radio_partenaire_ou_region = old("radio_partenaire_ou_region")??"partenaire";
                            @endphp
                            <div class="row ">

                                <div class="col-12 ">
                                    <label class="radio-inline"><input type="radio" class="radio_partenaire_ou_region"
                                            value="partenaire" name="radio_partenaire_ou_region" {{ $radio_partenaire_ou_region=='partenaire'?"checked":"" }}>&nbsp;
                                        Partenaires</label> &nbsp;
                                    <label class="radio-inline"><input type="radio" class="radio_partenaire_ou_region"
                                            value="pays" name="radio_partenaire_ou_region" {{ $radio_partenaire_ou_region=='pays'?"checked":"" }}>&nbsp; Pays</label> &nbsp;
                                    <label class="radio-inline"><input type="radio"
                                            name="radio_partenaire_ou_region" class="radio_partenaire_ou_region"
                                            value="region_monde" {{ $radio_partenaire_ou_region=='region_monde'?"checked":"" }}>&nbsp;
                                        Régions du monde</label> &nbsp;
                                </div>

                                @php
                                    $afficher_div_accord_cooperation = 0;

                                    if($radio_type_accord != "accord_cadre" && $radio_partenaire_ou_region == "partenaire"){

                                        $afficher_div_accord_cooperation=1;
                                    }

                                @endphp
                                <div class="form-group col-12 {{ $afficher_div_accord_cooperation != 1?"d-none":"" }} " id="div_partenaire_accord_cooperation">
                                    <label class="form-control-label"> Choisir </label>

                                    <select name="partenaire_accord_cooperation" id="partenaire_accord_cooperation"
                                        data-live-search="true"
                                        class=" selectpicker form-control @error('partenaire_accord_cooperation') is-invalid @enderror">
                                        <option value="">Sélectionner </option>

                                        @php

                                            $actuel = old('partenaire_accord_cooperation') ?? '';
                                        @endphp

                                        @forelse ($list_partenaires_par_pays as $key=>$pays)

                                            @if (count($pays->listPartenaires ?? []) > 0)
                                                <optgroup label="{{ $pays->nom_pays }}">
                                                    @forelse ($pays->listPartenaires as $partenaire)
                                                        @if ($actuel == $partenaire->id)
                                                            <option value="{{ $partenaire->id }}" selected>
                                                                {{ $partenaire->nom_structure }}</option>
                                                        @else
                                                            <option value="{{ $partenaire->id }}">
                                                                {{ $partenaire->nom_structure }}</option>
                                                        @endif

                                                    @empty
                                                    @endforelse
                                                </optgroup>
                                            @endif
                                        @empty

                                        @endforelse
                                    </select>

                                    @error('partenaire_accord_cooperation')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                @php
                                    $afficher_div_accord_cadre = 0;

                                    if($radio_type_accord == "accord_cadre" && $radio_partenaire_ou_region == "partenaire"){

                                        $afficher_div_accord_cadre=1;
                                    }

                                @endphp
                                <div class="form-group col-12 {{ $afficher_div_accord_cadre != 1?"d-none":"" }} " id="div_partenaire_accord_cadre">
                                    <label class="form-control-label"> Choisir </label>

                                    <select name="partenaire_accord_cadre" id="partenaire_accord_cadre"
                                        data-live-search="true"
                                        class=" selectpicker form-control @error('partenaire_accord_cadre') is-invalid @enderror">
                                        <option value="">Sélectionner </option>

                                        @php

                                            $actuel = old('partenaire_accord_cadre') ?? '';
                                        @endphp

                                        @forelse ($list_partenaires_multi_lateral as $key=>$partenaire)

                                            @if ($actuel == $partenaire->id)
                                                <option value="{{ $partenaire->id }}" selected>
                                                    {{ $partenaire->nom_structure }}</option>
                                            @else
                                                <option value="{{ $partenaire->id }}">
                                                    {{ $partenaire->nom_structure }}</option>
                                            @endif

                                        @empty

                                        @endforelse
                                    </select>

                                    @error('partenaire_accord_cadre')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>


                                <div class="form-group col-12 {{ $radio_partenaire_ou_region != "pays" ?"d-none":"" }} " id="div_pays">
                                    <label class="form-control-label"> Choisir </label>

                                    <select name="partenaire_pays" id="partenaire_pays"
                                        data-live-search="true"
                                        class=" selectpicker form-control @error('partenaire_pays') is-invalid @enderror">
                                        <option value="">Sélectionner </option>

                                        @php

                                            $actuel = old('partenaire_pays') ?? '';
                                        @endphp

                                        @forelse ($list_pays as $key=>$pays)

                                            @if ($actuel == $pays->id)
                                                <option value="{{ $pays->id }}" selected>
                                                    {{ $pays->nom_pays }}</option>
                                            @else
                                                <option value="{{ $pays->id }}">
                                                    {{ $pays->nom_pays }}</option>
                                            @endif

                                        @empty

                                        @endforelse
                                    </select>

                                    @error('partenaire_pays')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group col-12 {{ $radio_partenaire_ou_region != "region_monde" ?"d-none":"" }} " id="div_partenaire_region">
                                    <label class="form-control-label"> Choisir </label>

                                    
                                    <select name="partenaire_region" id="partenaire_region"
                                        data-live-search="true"
                                        class=" selectpicker form-control @error('partenaire_region') is-invalid @enderror">
                                        <option value="">Sélectionner </option>

                                        @php

                                            $actuel = old('partenaire_region') ?? '';

                                          
                                        @endphp

                                        @forelse ($all_regions as $key=>$region)

                                            @if ($actuel == $region)
                                                <option value="{{ $region }}" selected>
                                                    {{ $region }}</option>
                                            @else
                                                <option value="{{ $region }}">
                                                    {{ $region }}</option>
                                            @endif

                                        @empty

                                        @endforelse
                                    </select>

                                    @error('partenaire_region')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                            </div>
                        </fieldset>
                    </div>

                    <div class="col-lg-6  col-md-6 col-12 mt-2" id='div_etat_accord_cooperation'>

                        <fieldset>
                            <legend>Etat de l'accord de coopération </legend>
                            <div class="row ">

                                @php
                                    $etat_accord_cooperation = old('etat_accord_cooperation') ?? 'tout';
                                @endphp

                                <div class="col-12 p-3">

                                    <select name="etat_accord_cooperation" id="etat_accord_cooperation"
                                        class="form-control selectpicker show-tick" data-live-search="true">
                                        <option value="tout" {{ $etat_accord_cooperation == 'tout' ? 'selected' : '' }}>Tout
                                        </option>
                                        <option value="operationnel"
                                            {{ $etat_accord_cooperation == 'operationnel' ? 'selected' : '' }}>Accord Opérationnalisé</option>
                                        <option value="non operationnel"
                                            {{ $etat_accord_cooperation == 'non operationnel' ? 'selected' : '' }}>Accord Non Opérationnalisé</option>
                                    </select>
                                </div>

                               
                            </div>
                        </fieldset>
                    </div>
                    <div class="col-12 mt-2">

                        <button type="submit" class="btn btn-outline-primary pull-right"> <i class="fa fa-search">
                                &nbsp;</i> Lancer la recherche</button>
                    </div>


                </div>
            </div>
        </div>
</form>
