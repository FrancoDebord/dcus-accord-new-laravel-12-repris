<form action="{{ route($route_name) }}" method="POST" id="search-accord-form" class="row">
{{-- <form action="{{ route('rechercherAccordByCriteria') }}" method="POST" id="search-accord-form" class="row"> --}}

    @csrf
    <div class="col-12">
        <div class="card">

            {{-- <div class="card-close">
                <div class="dropdown">
                    <button type="button" id="closeCard1" data-toggle="dropdown" aria-haspopup="true"
                        aria-expanded="false" class="dropdown-toggle"><i class="fa fa-ellipsis-v"></i></button>
                    <div aria-labelledby="closeCard1" class="dropdown-menu dropdown-menu-right has-shadow"><a
                            href="#" class="dropdown-item remove"> <i class="fa fa-times"></i>Close</a><a
                            href="#" class="dropdown-item edit"> <i class="fa fa-gear"></i>Edit</a></div>
                </div>
            </div> --}}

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
                                    $type_accord = old('type_accord') ?? 'tout';
                                @endphp
                                <div class="btn-group btn-group-toggle mx-auto" data-toggle="buttons">
                                    <label class="btn btn-default {{ $type_accord == 'tout' ? 'active' : '' }} ">
                                        <input type="radio" name="type_accord" id="tout"
                                            class="radio_type_accord" autocomplete="off" value="tout"> Tout
                                    </label>

                                    <label
                                        class="btn btn-default {{ $type_accord == 'accord_cadre' ? 'active' : '' }} ">
                                        <input type="radio" name="type_accord" id="accord_cadre"
                                            class="radio_type_accord" autocomplete="off" value="accord_cadre"> Accord
                                        cadre
                                    </label>

                                    <label
                                        class="btn btn-default {{ $type_accord == 'accord_cooperation' ? ' active' : '' }} ">
                                        <input type="radio" name="type_accord" id="accord_cooperation"
                                            class="radio_type_accord" autocomplete="off" value="accord_cooperation">
                                        Accord de coopération
                                    </label>
                                </div>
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
                                                    @forelse ($pays->listPartenaires as $partenaire_beninois)
                                                        @if ($actuel == $partenaire_beninois->id)
                                                            <option value="{{ $partenaire_beninois->id }}" selected>
                                                                {{ $partenaire_beninois->intitule }}</option>
                                                        @else
                                                            <option value="{{ $partenaire_beninois->id }}">
                                                                {{ $partenaire_beninois->intitule }}</option>
                                                        @endif

                                                    @empty
                                                    @endforelse
                                                </optgroup>
                                            @endif
                                        @empty

                                        @endforelse --}}


                                        @forelse ($all_partenaires_beninois as $key=>$partenaire_beninois)


                                            @if ($actuel == $partenaire_beninois->id)
                                                <option value="{{ $partenaire_beninois->id }}" selected>
                                                    {{ $partenaire_beninois->intitule }}</option>
                                            @else
                                                <option value="{{ $partenaire_beninois->id }}">
                                                    {{ $partenaire_beninois->intitule }}</option>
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

                                        @forelse ($list_partenaires as $key=>$pays)


                                            @if ($pays->listPartenaires != null)
                                                <optgroup label="{{ $pays->nom_pays }}">
                                                    @forelse ($pays->listPartenaires as $partenaire_beninois)
                                                        @if ($actuel == $partenaire_beninois->id)
                                                            <option value="{{ $partenaire_beninois->id }}" selected>
                                                                {{ $partenaire_beninois->intitule }}</option>
                                                        @else
                                                            <option value="{{ $partenaire_beninois->id }}">
                                                                {{ $partenaire_beninois->intitule }}</option>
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

                                    <select name="etablissement_partenaire_beneficiaire"
                                        id="etablissement_partenaire_beneficiaire" data-count-format=">2" multiple
                                        data-live-search="true"
                                        class=" selectpicker form-control @error('etablissement_partenaire_beneficiaire')
is-invalid
@enderror">
                                        <option value="">Tous les établissements</option>

                                        @php
                                            
                                            $actuel = old('etablissement_partenaire_beneficiaire') ?? ($accordCooperation->etablissement_partenaire_beninois ?? '');
                                        @endphp


                                        @if (session()->has('etablissement_partenaire_beneficiaire'))

                                            @forelse (session()->get("etablissement_partenaire_beneficiaire") as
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
                            <div class="row ">

                                <div class="col-12 ">
                                    <label class="radio-inline"><input type="radio"
                                            class="radio_partenaire_ou_region" value="partenaire"
                                            name="radio_partenaire_ou_region" checked>&nbsp; Partenaires</label> &nbsp;
                                    <label class="radio-inline"><input type="radio"
                                            class="radio_partenaire_ou_region" value="pays"
                                            name="radio_partenaire_ou_region">&nbsp; Pays</label> &nbsp;
                                    <label class="radio-inline"><input type="radio"
                                            name="radio_partenaire_ou_region" class="radio_partenaire_ou_region"
                                            value="region_monde">&nbsp;
                                        Régions du monde</label> &nbsp;
                                </div>

                                <div class="form-group col-12 ">
                                    <label class="form-control-label"> Choisir </label>

                                    <select name="partenaire_ou_region" id="partenaire_ou_region"
                                        data-live-search="true"
                                        class=" selectpicker form-control @error('partenaire_ou_region') is-invalid @enderror">
                                        <option value="">Sélectionner </option>

                                        @php
                                            
                                            $actuel = old('partenaire_ou_region') ?? '';
                                        @endphp

                                        @forelse ($list_partenaires as $key=>$pays)

                                            @if (count($pays->listPartenaires ?? []) > 0)
                                                <optgroup label="{{ $pays->nom_pays }}">
                                                    @forelse ($pays->listPartenaires as $partenaire)
                                                        @if ($actuel == $partenaire->id)
                                                            <option value="{{ $partenaire->id }}" selected>
                                                                {{ $partenaire->intitule }}</option>
                                                        @else
                                                            <option value="{{ $partenaire->id }}">
                                                                {{ $partenaire->intitule }}</option>
                                                        @endif

                                                    @empty
                                                    @endforelse
                                                </optgroup>
                                            @endif
                                        @empty

                                        @endforelse
                                    </select>

                                    @error('partenaire_ou_region')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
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
