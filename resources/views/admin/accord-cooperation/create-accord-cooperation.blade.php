@extends('admin.index')


@php
    $action = route('accord-cooperation.store');
    $method = 'POST';

    if ($accordCooperation->id) {
        $action = route('accord-cooperation.update', $accordCooperation->id);
        $method = 'PUT';
    }

@endphp


@section('css')
<style>
    .gras{font-weight: bold}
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

                    <div class="col-12 alert  {{ session('code_erreur') == 0 ? 'alert-success' : 'alert-danger' }} text-center">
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
                        {{-- <div class="card-close">
                        <div class="dropdown">
                          <button type="button" id="closeCard1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-ellipsis-v"></i></button>
                          <div aria-labelledby="closeCard1" class="dropdown-menu dropdown-menu-right has-shadow"><a href="#" class="dropdown-item remove"> <i class="fa fa-times"></i>Close</a><a href="#" class="dropdown-item edit"> <i class="fa fa-gear"></i>Edit</a></div>
                        </div>
                      </div> --}}
                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Informations de l'accord</h3>
                        </div>
                        <div class="card-body">
                            <p>Veillez à fournir des informations bien correctes sur les accords de coopération.</p>

                            <form action="{{ $action }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <input type="hidden" name="_method" value="{{ $method }}" />
                                {{--  <input type="hidden" name="id" value="{{ $accordCooperation->id??"" }}"/>  --}}
                                <input type="hidden" name="slug" value="{{ old('slug') ?? ($accordCooperation->slug ?? '') }}"
                                    class="slug-element" />


                                <div class="row">

                                    <div class="form-group col-12 col-sm-6 col-md-6 ">
                                        <label class="form-control-label gras">Intitulé de l'accord <strong class="text-danger"> (*) </strong> </label>
                                        <input type="text"
                                            value="{{ old('intitule') ?? ($accordCooperation->intitule ?? '') }}" name="intitule"
                                            id="intitule" placeholder="Intitulé de l'accord de coopération"
                                            class="form-control slugify @error('intitule') is-invalid @enderror">

                                        @error('intitule')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label gras">Numéro de l'avis du ministère <strong class="text-danger"> (*) </strong></label>
                                        <input type="text"
                                            value="{{ old('reference_accord') ?? ($accordCooperation->reference_accord ?? '') }}"
                                            placeholder="La référence de l'accord" id="reference_accord"
                                            name="reference_accord"
                                            class="form-control @error('reference_accord') is-invalid @enderror">

                                        @error('reference_accord')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6 ">
                                        <label class="form-control-label gras">Les domaines de l'accord</label>
                                        <textarea name="resume_accord" id="resume_accord" class="form-control " cols="30" rows="10">{{ old('resume_accord') ?? ($accordCooperation->resume_accord ?? '') }}</textarea>
                                        @error('resume_accord')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>


                                    <div class="form-group col-12 col-sm-6 col-md-6 ">
                                        <label class="form-control-label gras">Résumé de l'accord</label>

                                        <textarea name="description_complete_accord" id="description_complete_accord" class="form-control " cols="30"
                                            rows="10">{{ old('description_complete_accord') ?? ($accordCooperation->description_complete_accord ?? '') }}</textarea>

                                        @error('description_complete_accord')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label gras">Initiateur (Partenaire béninois) <strong class="text-danger"> (*) </strong> </label>

                                        <select name="partenaire_beninois_id"
                                            id="partenaire_beninois_id_enregistrement_accord"
                                            class=" selectpicker show-tick form-control @error('partenaire_beninois_id') is-invalid @enderror"
                                            data-live-search="true">
                                            <option value="">Sélectionner le partenaire béninois</option>

                                            @php
                                                $universite_user = count(explode(',', Auth::user()->universite_id)) == 1 ? Auth::user()->universite_id : '';

                                                $actuel = old('partenaire_beninois_id') ?? ($accordCooperation->partenaire_beninois_id ?? $universite_user);
                                            @endphp

                                            @forelse ($list_partenaires as $key=>$partenaire_beninois)
                                                @if ($actuel == $partenaire_beninois->id)
                                                    <option value="{{ $partenaire_beninois->id }}" selected>
                                                        {{ $partenaire_beninois->nom_structure }}</option>
                                                @else
                                                    <option value="{{ $partenaire_beninois->id }}">
                                                        {{ $partenaire_beninois->nom_structure }}</option>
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
                                        <label class="form-control-label gras">Etablissement initiateur du projet
                                            d'accord</label>

                                        <select name="etablissement_partenaire_beninois"
                                            id="etablissement_partenaire_beninois"
                                            class=" selectpicker show-tick form-control @error('etablissement_partenaire_beninois') is-invalid @enderror"
                                            data-live-search="true">
                                            <option value="">Tous les établissements</option>

                                            @php

                                                $actuel = old('etablissement_partenaire_beninois') ?? ($accordCooperation->etablissement_partenaire_beninois ?? '');
                                            @endphp


                                            @if (session()->has('etablissement_partenaire_beninois'))
                                                @forelse (session()->get("etablissement_partenaire_beninois") as $key=>$etablissement_partenaire_beninois)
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


                                    {{--  <div class="form-group col-12 col-sm-6 col-md-6">
                                    <label class="form-control-label gras">Etablissement cible</label>

                                    <select name="etablissement_cible" id="etablissement_cible" class="form-control @error('etablissement_cible') is-invalid @enderror" >
                                        <option value="">Tous les établissements</option>

                                        @php


                                            $actuel = old("etablissement_cible")??$accordCooperation->etablissement_cible??"";
                                        @endphp

                                        @forelse ($list_etablissements as $key=>$etablissement)

                                            @if ($actuel == $etablissement->id)

                                                <option value="{{ $etablissement->id }}" selected>{{ $etablissement->nom_structure }}</option>
                                            @else
                                                <option value="{{ $etablissement->id }}">{{ $etablissement->nom_structure }}</option>

                                            @endif
                                        @empty

                                        @endforelse
                                    </select>

                                    @error('etablissement_cible')
                                    <span class="invalid-feedback" role="alert">
                                      <strong>{{ $message }}</strong>
                                    </span>
                                  @enderror
                                </div>  --}}


                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label gras">Nature de l'accord <strong class="text-danger"> (*) </strong> </label>

                                        <select name="nature_accord" id="nature_accord" data-live-search="true"
                                            data-selected-text-format="count > 2"
                                            class="form-control selectpicker show-tick  @error('nature_accord')
                                            is-invalid
                                            @enderror">
                                            <option value="">Sélectionner</option>

                                            @php

                                                $nature_actuelle = old('nature_accord') ?? ($accordCooperation->nature_accord ?? '');

                                            @endphp

                                            @forelse ($list_natures_accords??[] as $key=>$nature)
                                                @if ($nature->intitule_nature == $nature_actuelle)
                                                    <option value="{{ $nature->intitule_nature }}" selected>
                                                        {{ ucfirst($nature->intitule_nature) }}</option>
                                                @else
                                                    <option value="{{ $nature->intitule_nature }}">
                                                        {{ ucfirst($nature->intitule_nature) }}</option>
                                                @endif
                                            @empty
                                            @endforelse

                                          
                                        </select>

                                        @error('nature_accord')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>


                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label gras">Domaine de coopération <strong class="text-danger"> (*) </strong> </label>

                                        <select name="domaine[]" id="domaine" multiple data-live-search="true"
                                            data-selected-text-format="count > 4"
                                            class="form-control selectpicker show-tick  @error('domaine') is-invalid @enderror">

                                            @php
                                                $domaines_cooperation = ['Formation', 'Développement', 'Echanges', 'Diplômes'];

                                                $domaines_selected = [];

                                                if (old('domaine')) {
                                                    $domaines_selected = old('domaine');
                                                } elseif ($accordCooperation != null) {
                                                    $domaines_selected = explode(',', $accordCooperation->domaine);
                                                }

                                            @endphp

                                            @forelse ($domaines_cooperation as $key=>$domaine)
                                                @if (in_array($domaine, $domaines_selected))
                                                    <option value="{{ $domaine }}" selected>{{ ucfirst($domaine) }}
                                                    </option>
                                                @else
                                                    <option value="{{ $domaine }}">{{ ucfirst($domaine) }}</option>
                                                @endif
                                            @empty
                                            @endforelse
                                        </select>

                                        @error('domaine')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>


                                    @php

                                    @endphp
                                    <div class="form-group col-12 col-sm-6 col-md-6" id="div-accord-cadre">
                                        <label class="form-control-label gras">Accord cadre de référence (optionnel à
                                            l'enreigstrement mais obligatoire)</label>

                                        <select name="reference_accord_cadre" id="reference_accord_cadre"
                                            data-live-search="true"
                                            class=" selectpicker form-control @error('reference_accord_cadre') is-invalid @enderror">
                                            <option value="">Sélectionner l'accord cadre de référence</option>

                                            @php

                                                $actuel = old('reference_accord_cadre') ?? ($accordCooperation->reference_accord_cadre ?? '');
                                            @endphp

                                            @forelse ($list_accords_cadres as $key=>$accord_cadre)
                                                @if ($actuel == $accord_cadre->id)
                                                    <option value="{{ $accord_cadre->id }}" selected>
                                                        {{ $accord_cadre->intitule }}</option>
                                                @else
                                                    <option value="{{ $accord_cadre->id }}">
                                                        {{ $accord_cadre->intitule }}</option>
                                                @endif
                                            @empty
                                            @endforelse
                                        </select>

                                        @error('reference_accord_cadre')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>


                                    {{-- <div class="form-group col-12 col-sm-6 col-md-6">
                                    <label class="form-control-label gras">Type d'accord</label>

                                    <select name="type_accord" id="type_accord" class="form-control @error('type_accord') is-invalid @enderror" >
                                        <option value="">Sélectionner le type d'accord</option>

                                        @php
                                            $types_accord = [
                                                "publique","privée","étrangère"
                                            ];

                                            $type_accord_actuel = old("type_accord")??$accordCooperation->type_accord??"";
                                        @endphp

                                        @forelse ($types_accord as $key=>$type_accord)

                                            @if ($type_accord_actuel == $type_accord)

                                                <option value="{{ $type_accord }}" selected>{{ ucfirst($type_accord) }}</option>
                                            @else
                                                <option value="{{ $type_accord }}">{{ ucfirst($type_accord) }}</option>
                                            @endif
                                        @empty

                                        @endforelse
                                    </select>

                                    @error('type_accord')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>

                                @enderror
                                </div> --}}




                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label gras">Document de l'accord</label>
                                        <input type="file"
                                            value="{{ old('document') ?? ($accordCooperation->document ?? '') }}"
                                            accept="application/pdf" placeholder="Le document de l'accord" id="document"
                                            name="document" class="form-control @error('document') is-invalid @enderror">

                                        @error('document')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>



                                </div>


                                <div class="row mt-2">

                                    <div class=" w-100 card-header d-flex align-items-center">
                                        <h3 class="h4">Informations des partenaires à la coopération <strong class="text-danger"> (*) </strong></h3>
                                    </div>

                                    <div class="col-12 col-sm-5 col-md-4 mt-4">

                                        <a href="#" class="btn btn-outline-warning" id="select-partenaires">
                                            <i class="fa fa-user-plus">&nbsp;</i> Sélectionner les autres partenaires
                                        </a>
                                    </div>
                                    <div class="col-12 col-sm-7 col-md-8 mt-4" id="zone_listes_partenaires">

                                        @if (session()->has('list_partenaires_accord_objet'))
                                            @php
                                                $compteur = 0;

                                                $list_partenaires_accord_objet = session()->get('list_partenaires_accord_objet');

                                            @endphp


                                            <ul class="row ma-liste ">
                                                @forelse ($list_partenaires_accord_objet as $partenaire_accord)
                                                    <li class="col-12">

                                                        @php
                                                            $infos_partenaire_accord = $partenaire_accord->nom_structure . ' ( Signé le ' . date('d/m/Y', strtotime($partenaire_accord->date_signature)) . ' ), ' . $partenaire_accord->etape_accord->intitule ;

                                                            if( $partenaire_accord->information_additionnelle){

                                                                $infos_partenaire_accord .= ' ( ' . $partenaire_accord->information_additionnelle . ')';
                                                            }
                                                        @endphp
                                                        <a href="{{ route('partenaire.show', $partenaire_accord->id) }}">
                                                            {{-- {{ $partenaire_accord->nom_structure . ' ( Signé le ' . date('d/m/Y', strtotime($partenaire_accord->date_signature)) . ' ), ' . $partenaire_accord->etape_accord->intitule . ' ( ' . $partenaire_accord->information_additionnelle . ')' }} --}}
                                                            {{ $infos_partenaire_accord }}
                                                        </a>
                                                    </li>
                                                @empty
                                                @endforelse
                                            </ul>
                                        @endif
                                    </div>
                                </div>


                                <div class="row mt-2">

                                    <div class=" w-100 card-header d-flex align-items-center">
                                        <h3 class="h4">Informations relatives aux bénéficiaires <strong class="text-danger"> (*) </strong></h3>
                                    </div>

                                    <div class="col-12 col-sm-5 mt-4">

                                        <a href="#" class="btn btn-outline-warning"
                                            id="select-etablissements-cibles">
                                            <i class="fa fa-user-plus">&nbsp;</i> Sélectionner les bénéficiaires 
                                        </a>

                                        <p class="col-12 text-justify mt-3 ">
                                            Au moins, spécifier une ligne signifiant que tous les établissements affiliés aux partenaires ayant signé l'accord sont bénéficiaires.
                                        </p>
                                    </div>
                                    <div class="col-12 col-sm-7 mt-4" id="zone_liste_etablissements_cibles">

                                        @if (session()->has('list_etablissements_accord_objet'))
                                            @php
                                                $compteur = 0;

                                                $list_etablissements_accord_objet = session()->get('list_etablissements_accord_objet');

                                            @endphp


                                            <ul class="row ma-liste ">
                                                @forelse ($list_etablissements_accord_objet as $etablissement)
                                                    <li class="col-12">
                                                        <a href="#">
                                                            {{ $etablissement->nom_structure ?? $etablissement->appellation }}
                                                            ({{ $etablissement->partenaireAffilie->intitule ?? 'Tous les partenaires' }})
                                                        </a>
                                                    </li>
                                                @empty
                                                @endforelse
                                            </ul>
                                        @endif
                                    </div>

                                </div>

                                <hr>
                                <div class="row">

                                    <div class="form-group col-12 col-sm-6 col-md-6 mt-1">
                                        <label class="form-control-label gras">Date de signature du partenaire béninois à l'accord <strong class="text-danger"> (*) </strong> </label>
                                        <input type="date"
                                            value="{{ old('date_premiere_signature_accord') ?? ($accordCooperation->date_premiere_signature_accord ?? date('Y-m-d')) }}"
                                            placeholder="La date de signature de l'accord" id="date_premiere_signature_accord"
                                            name="date_premiere_signature_accord"
                                            class="form-control @error('date_premiere_signature_accord') is-invalid @enderror">
    
                                        @error('date_premiere_signature_accord')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
    
                                    {{-- <div class="form-group col-12 col-sm-6 col-md-6 mt-1">
                                        <label class="form-control-label gras">Statut de l'accord</label>
                                        @php
                                            $statut_accord = old('statut_accord') ?? $accordCooperation->statut_accord;
                                        @endphp
                                        <select name="statut_accord" id="statut_accord" class="form-control ">
                                            <option value="">Sélectionner le statut de l'accord</option>
                                            <option value="En élaboration"
                                                {{ $statut_accord == 'En élaboration' ? 'Selected' : '' }}>L'accord est en
                                                élaboration</option>
                                            <option value="Signé" {{ $statut_accord == 'Signé' ? 'Selected' : '' }}>L'accord est
                                                signé</option>
                                        </select>
                                        @error('statut_accord')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6 mt-1">
                                        <label class="form-control-label gras">Catégorie de l'accord</label>
                                        @php
                                            $categorie_accord = old('categorie_accord') ?? $accordCooperation->categorie_accord;
                                        @endphp
                                        <select name="categorie_accord" id="categorie_accord" class="form-control ">
                                            <option value="">Sélectionner la catégorie de l'accord</option>
                                            <option value="accord cadre"
                                                {{ $categorie_accord == 'accord cadre' ? 'Selected' : '' }}>Accord Cadre</option>
                                            <option value="accord spécifique" {{ $categorie_accord == 'accord spécifique' ? 'Selected' : '' }}>Accord Spécifique</option>
                                        </select>
                                        @error('categorie_accord')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div> --}}


                                    <div class="form-group col-12 col-sm-6 col-md-6 mt-1">
                                        <label class="form-control-label gras">Durée de l'accord de coopération (en années)</label>
                                        <input type="integer"
                                            value="{{ old('duree_accord_annee') ?? $accordCooperation->duree_accord_annee }}"
                                            placeholder="La durée de vie de l'accord" id="duree_accord_annee"
                                            name="duree_accord_annee"
                                            class="form-control @error('duree_accord_annee') is-invalid @enderror">
    
                                        @error('duree_accord_annee')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>

                                


                                <div class="form-group mt-3">
                                    <button type="submit" value="Signin" class="btn btn-primary">
                                        <i class="fa fa-plus-circle">&nbsp;</i> Enregistrer l'accord de cooperation
                                    </button>
                                    <a href="{{ route("effacerToutLeFormulaireAccordCooperation") }}" class="btn btn-danger">
                                        <i class="fa fa-eraser">&nbsp;</i> Effacer les champs
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            </div>


        </div>
    </section>
@endsection
