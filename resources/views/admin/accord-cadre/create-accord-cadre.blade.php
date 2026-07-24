@extends('admin.index')


@php
    $action = route('accord-cadre.store');
    $method = 'POST';

    if ($accord_cadre->id) {
        $action = route('accord-cadre.update', $accord_cadre->id);
        $method = 'PUT';
    }

@endphp


@section('css')
<style>
    .gras{font-weight: bold}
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

                    <div
                        class="col-12 alert  {{ session('code_erreur') == 0 ? 'alert-success' : 'alert-danger' }} text-center">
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
                            <h3 class="h4">Informations de l'accord</h3>
                        </div>
                        <div class="card-body">
                            <p>Veillez à fournir des informations bien correctes sur les accords cadres.</p>

                            <form action="{{ $action }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <input type="hidden" name="_method" value="{{ $method }}" />


                                <div class="row">

                                    <div class="form-group col-12 col-sm-6 col-md-6 ">
                                        <label class="form-control-label gras">Intitulé de l'accord cadre</label>
                                        <input type="text"
                                            value="{{ old('intitule') ?? ($accord_cadre->intitule_accord_cadre ?? '') }}"
                                            name="intitule" id="intitule" placeholder="Intitulé de l'accord de coopération"
                                            class="form-control slugify @error('intitule') is-invalid @enderror">

                                        @error('intitule')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label gras">Date de signature de l'accord</label>
                                        <input type="date"
                                            value="{{ old('date_signature') ?? ($accord_cadre->date_signature ?? '') }}"
                                            placeholder="La date de signature de l'accord" id="date_signature"
                                            name="date_signature"
                                            class="form-control @error('date_signature') is-invalid @enderror">

                                        @error('date_signature')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>



                                    <div class="form-group col-12 col-sm-6 col-md-6 ">
                                        <label class="form-control-label gras">Objet de l'accord</label>
                                        <textarea name="objectif_accord_cadre" id="objectif_accord_cadre" class="form-control " cols="30" rows="10">{{ old('objectif_accord_cadre') ?? ($accord_cadre->objectif_accord_cadre ?? '') }}</textarea>
                                        @error('objectif_accord_cadre')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>


                                    <div class="form-group col-12 col-sm-6 col-md-6 ">
                                        <label class="form-control-label gras">Résumé de l'accord</label>

                                        <textarea name="resume_accord_cadre" id="resume_accord_cadre" class="form-control " cols="30" rows="10">{{ old('resume_accord_cadre') ?? ($accord_cadre->resume_accord_cadre ?? '') }}</textarea>

                                        @error('resume_accord_cadre')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-6"> 

                                        <div class="col-12 form-group">
                                            <label for="type_partie_beninois">Le type de partenaire béninois signant l'accord cadre</label>

                                            @php
                                                $type_partie_beninois = old('type_partie_beninois') ?? $accord_cadre->type_partie_beninois;
    
                                            @endphp
                                            <div class="form-check">
                                                <label class="form-check-label">
                                                    <input type="radio" class=" radio_type_partie_beninois form-check-input"
                                                        {{ empty($type_partie_beninois) || (!empty($type_partie_beninois) && $type_partie_beninois == 'pays') ? 'checked' : '' }}
                                                        name="type_partie_beninois" value="pays">Etat Béninois
                                                </label>
                                            </div>
    
                                            <div class="form-check">
                                                <label class="form-check-label">
                                                    <input type="radio" class=" radio_type_partie_beninois form-check-input"
                                                        {{ !empty($type_partie_beninois) && $type_partie_beninois == 'institution' ? 'checked' : '' }}
                                                        {{-- name="type_partie_beninois" value="institution">Institution multi-latérale --}} name="type_partie_beninois"
                                                        value="institution">Institution (Université, centre de recherche, ...)
                                                </label>
                                            </div>
                                        </div>
                                        <div class="form-group col-12 ">
                                            <label class="form-control-label gras">L'Institution Béninoise concernée</label>
    
                                            <select name="initiateur_beninois" id="initiateur_beninois_enregistrement_accord"
                                                class="form-control selectpicker show-tick @error('initiateur_beninois') is-invalid @enderror"
                                                data-live-search="true">
                                                <option value="">Sélectionner l'institution béninoise concernée</option>
    
                                                @php
    
                                                    $actuel = old('initiateur_beninois') ?? ($accord_cadre->initiateur_beninois ?? '');
                                                @endphp
    
    
    
                                                @forelse ($all_partenaires_beninois as $key=>$partenaire)
                                                    @if ($actuel == $partenaire->id)
                                                        <option value="{{ $partenaire->id }}" selected>
                                                            {{ $partenaire->intitule }}</option>
                                                    @else
                                                        <option value="{{ $partenaire->id }}">
                                                            {{ $partenaire->intitule }}</option>
                                                    @endif
                                                @empty
                                                @endforelse
    
                                            </select>
    
                                            @error('initiateur_beninois')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                        
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-6">
                                        <div class="form-group col-12">
                                            <label for="">Le type de partenaire étranger pour l'accord cadre</label>
    
                                            @php
                                                $type_partie = old('type_partie') ?? $accord_cadre->type_partie;
    
                                            @endphp
                                            <div class="form-check">
                                                <label class="form-check-label">
                                                    <input type="radio" class=" radio_type_partie form-check-input"
                                                        {{ empty($type_partie) || (!empty($type_partie) && $type_partie == 'pays') ? 'checked' : '' }}
                                                        name="type_partie" value="pays">Pays
                                                </label>
                                            </div>
    
                                            <div class="form-check">
                                                <label class="form-check-label">
                                                    <input type="radio" class=" radio_type_partie form-check-input"
                                                        {{ !empty($type_partie) && $type_partie == 'institution' ? 'checked' : '' }}
                                                        {{-- name="type_partie" value="institution">Institution multi-latérale --}} name="type_partie" value="institution">Institution
                                                    (Université, centre de recherche, ...)
                                                </label>
                                            </div>
                                        </div>
    
                                        <div class="form-group col-12">
                                            <label class="form-control-label gras">Institution ou Pays</label>
    
                                            <select name="identifiant_partie" id="identifiant_partie_enregistrement_accord"
                                                class="form-control selectpicker show-tick @error('identifiant_partie') is-invalid @enderror"
                                                data-live-search="true">
                                                <option value="">Sélectionner le pays ou l'institution</option>
    
                                                @php
    
                                                    $actuel = old('identifiant_partie') ?? ($accord_cadre->identifiant_partie ?? '');
                                                @endphp
    
    
                                                @if (empty($type_partie) || (!empty($type_partie) && $type_partie == 'pays'))
    
                                                    @forelse ($list_pays as $key=>$pays)
                                                        @if ($actuel == $pays->id)
                                                            <option value="{{ $pays->id }}" selected>
                                                                {{ $pays->nom_pays }}
                                                            </option>
                                                        @else
                                                            <option value="{{ $pays->id }}">{{ $pays->nom_pays }}
                                                            </option>
                                                        @endif
                                                    @empty
                                                    @endforelse
                                                @else
                                                    @if (!empty($type_partie) && $type_partie == 'institution')
                                                        @forelse ($institutions_multilaterales as $key=>$partenaire)
                                                            @if ($actuel == $partenaire->id)
                                                                <option value="{{ $partenaire->id }}" selected>
                                                                    {{ $partenaire->intitule }}</option>
                                                            @else
                                                                <option value="{{ $partenaire->id }}">
                                                                    {{ $partenaire->intitule }}</option>
                                                            @endif
                                                        @empty
                                                        @endforelse
                                                    @endif
    
                                                @endif
    
                                            </select>
    
                                            @error('identifiant_partie')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
    
                                    </div>
                                  
                               

                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label gras">Document de l'accord</label>
                                        <input type="file"
                                            value="{{ old('document') ?? ($accord_cadre->document ?? '') }}"
                                            accept="*.pdf" placeholder="Le document de l'accord" id="document"
                                            name="document" class="form-control @error('document') is-invalid @enderror">

                                        @error('document')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="form-group col-12 col-sm-6 col-md-6 mt-1">
                                        <label class="form-control-label gras">Durée de l'accord cadre</label>
                                        <input type="integer"
                                            value="{{ old('duree_accord_cadre_annee') ?? $accord_cadre->duree_accord_cadre_annee }}"
                                            placeholder="La durée de vie de l'accord" id="duree_accord_cadre_annee"
                                            name="duree_accord_cadre_annee"
                                            class="form-control @error('duree_accord_cadre_annee') is-invalid @enderror">

                                        @error('duree_accord_cadre_annee')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label gras">Domaines de coopération concernés par cet
                                            accord</label>

                                        <select name="domaine_accord_cadre[]" id="domaine_accord_cadre" multiple
                                            data-live-search="true" data-selected-text-format="count > 4"
                                            class="form-control selectpicker show-tick  @error('domaine_accord_cadre')
is-invalid
@enderror">

                                            @php
                                                $domaines_cooperation = ['formation', 'développement', 'échanges', 'diplômes', 'Coopération bilatérale/multilatérale'];

                                                $domaines_selected = [];

                                                if (old('domaine_accord_cadre')) {
                                                    $domaines_selected = old('domaine_accord_cadre');
                                                } elseif ($accord_cadre != null) {
                                                    $domaines_selected = explode(',', $accord_cadre->domaine_accord_cadre);
                                                }

                                            @endphp

                                            @forelse ($domaines_cooperation as $key=>$domaine_accord_cadre)
                                                @if (in_array($domaine_accord_cadre, $domaines_selected))
                                                    <option value="{{ $domaine_accord_cadre }}" selected>
                                                        {{ ucfirst($domaine_accord_cadre) }}</option>
                                                @else
                                                    <option value="{{ $domaine_accord_cadre }}">
                                                        {{ ucfirst($domaine_accord_cadre) }}</option>
                                                @endif
                                            @empty
                                            @endforelse
                                        </select>

                                        @error('domaine_accord_cadre')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>




                                </div>
                                <div class="form-group mt-3">
                                    <button type="submit" value="Signin" class="btn btn-primary">
                                        <i class="fa fa-plus-circle">&nbsp;</i> Enregistrer l'accord cadre
                                    </button>
                                    <button type="reset" value="Signin" class="btn btn-danger">
                                        <i class="fa fa-eraser">&nbsp;</i> Effacer les champs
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
