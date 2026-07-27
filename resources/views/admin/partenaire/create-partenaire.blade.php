    @extends('admin.index')


    @php
        $action=route("partenaire.store");
        $method="POST";

        if($partenaire->id){

            $action=route("partenaire.update",$partenaire->id);
            $method="PUT";
        }
    @endphp

    @section('header-title')
        Enregistrer ou modifier un partenaire
    @endsection


    @section('title')
        Enregistrer ou modifier un partenaire
    @endsection


    @section('css')
        <style>
            .gras{font-weight: bold}
        </style>
    @endsection


    @section('content')
        <section class="dashboard-header">

            <div class="container-fluid">


                @if (session("message"))

                <div class="row mb-2">

                    <div class="col-12 alert alert-success text-center">
                        {{ session("message") }}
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



                <div class="row mb-2 mtop-20">
                    <div class="col-12">

                    <a href="{{ route("partenaire.index") }}" class="btn btn-primary">Retour</a>
                    </div>
                </div>

                <div class="row">

                    <div class="col-12">
                        <div class="card">
                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Informations de l'université ou de la structure partenaire ou de l'organisme indépendant</h3>
                        </div>
                        <div class="card-body">
                            <p>Veillez à fournir des informations bien correctes sur ces structures.</p>

                            <form action="{{ $action }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <input type="hidden" name="_method" value="{{ $method }}"/>
                                <input type="hidden" name="slug" value="{{ old("slug")??$partenaire->slug??"" }}" class="slug-element"/>
                                <input type="hidden" name="agree" value="1">

                                <div class="row">

                                    <div class="form-group col-12 col-sm-6 col-md-6 ">
                                        <label class="form-control-label gras">Nom  <strong class="text-danger"> (*) </strong></label>
                                        <input type="text" value="{{ old("intitule")??$partenaire->intitule??"" }}" name="intitule" id="intitule" placeholder="Nom du partenaire" class="form-control slugify @error('intitule') is-invalid @enderror">

                                        @error('intitule')
                                        <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label gras">Sigle </label>
                                        <input type="text" value="{{ old("sigle")??$partenaire->sigle??"" }}" placeholder="Le sigle de ce partenaire" id="sigle" name="sigle" class="form-control @error('sigle') is-invalid @enderror">

                                        @error('sigle')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>

                                    @enderror
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6 ">
                                        <label class="form-control-label gras">Téléphone</label>
                                        <input type="tel" name="tel" value="{{ old("tel")??$partenaire->tel??"" }}"  id="tel" placeholder="Contact du partenaire" class="form-control @error('tel') is-invalid @enderror">

                                        @error('tel')
                                        <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label gras">Boîte postale</label>
                                        <input type="text" value="{{ old("bp")??$partenaire->bp??"" }}"  placeholder="BP de ce partenaire" id="bp" name="bp" class="form-control @error('bp') is-invalid @enderror">

                                        @error('bp')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6 ">
                                        <label class="form-control-label gras">Adresse Electronique</label>
                                        <input type="email" value="{{ old("email")??$partenaire->email??"" }}"  name="email" id="email" placeholder="Email du partenaire" class="form-control @error('email') is-invalid @enderror">

                                        @error('email')
                                        <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label gras">Catégorie de la structure <strong class="text-danger"> (*) </strong></label>

                                        <select name="categorie_institution" id="categorie_institution" class="form-control @error('categorie_institution') is-invalid @enderror" >

                                            @php
                                                $categories_institution = \App\Enums\CategorieInstitution::cases();
                                                $actuel = old("categorie_institution")??$partenaire->categorie_institution?->value??"";
                                            @endphp

                                            @foreach ($categories_institution as $categorie)

                                                <option value="{{ $categorie->value }}" @selected($actuel == $categorie->value)>{{ $categorie->label() }}</option>
                                            @endforeach
                                        </select>

                                        <small class="form-text text-muted">Les établissements privés d'enseignement supérieur (EPES) sont une catégorie à part entière.</small>

                                        @error('categorie_institution')
                                        <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                    </div>


                                    <div class="form-group col-12 col-sm-6 col-md-6 hides ">
                                        <label class="form-control-label gras">Si cette institution est sous-tutelle, renseigner l'institution parente</label>

                                        <select name="partenaire_parent_id" id="partenaire_parent_id" class="form-control  selectpicker show-tick @error('partenaire_parent_id') is-invalid @enderror" data-live-search="true">
                                            <option value="">Sélectionner une institution parente</option>

                                        @php

                                            $partenaire_parent_id = old("partenaire_parent_id")??$partenaire->partenaire_parent_id??request("partenaire_parent_id");
                                        @endphp

                                        @forelse ($all_partenaires as $key=>$un_partenaire)

                                            <option value="{{ $un_partenaire->id }}" @selected($partenaire_parent_id == $un_partenaire->id)>{{ $un_partenaire->intitule }}</option>
                                        @empty

                                        @endforelse

                                        </select>

                                        @error('partenaire_parent_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>

                                    @enderror
                                    </div>



                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label gras">Catégorie de partenariat</label>

                                        <select name="categorie_partenariat" id="categorie_partenariat" class="form-control @error('categorie_partenariat') is-invalid @enderror">
                                            <option value="">Sélectionner une catégorie</option>

                                            @php
                                                $categories_partenariat = \App\Enums\CategoriePartenariat::cases();
                                                $categorie_partenariat_actuelle = old("categorie_partenariat")??$partenaire->categorie_partenariat?->value??"";
                                            @endphp

                                        @foreach ($categories_partenariat as $categorie)

                                            <option value="{{ $categorie->value }}" @selected($categorie_partenariat_actuelle == $categorie->value)>{{ $categorie->label() }}</option>
                                        @endforeach

                                        </select>

                                        @error('categorie_partenariat')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>

                                    @enderror
                                    </div>




                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label gras">Pays où se trouve cette structure <strong class="text-danger"> (*) </strong></label>

                                        @php
                                            $pays_actuel = old("pays_id")??$partenaire->pays_id??"";
                                        @endphp
                                        <select name="pays_id" id="pays_id" data-live-search="true" class="selectpicker form-control  @error('pays_id') is-invalid @enderror">
                                            <option value="">Sélectionner un pays</option>


                                            @forelse ($all_pays as $pays)

                                                <option value="{{ $pays->id }}" @selected($pays_actuel == $pays->id)>{{ $pays->nom_pays }}</option>
                                            @empty

                                            @endforelse

                                        </select>

                                        @error('pays_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>

                                    @enderror
                                    </div>


                                    <div class="form-group col-12 col-sm-6 col-md-6 ">
                                        <label class="form-control-label gras">Coordonnées GPS (Longitude )</label>
                                        <input type="number" step="any" value="{{ old("longitude")??$partenaire->longitude??"" }}"  name="longitude" id="longitude" placeholder="" class="form-control @error('longitude') is-invalid @enderror">

                                        @error('longitude')
                                            <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6 ">
                                        <label class="form-control-label gras ">Coordonnées GPS (Latitude )</label>
                                        <input type="number" step="any" value="{{ old("latitude")??$partenaire->latitude??"" }}"  name="latitude" id="latitude" placeholder="" class="form-control @error('latitude') is-invalid @enderror">

                                        @error('latitude')
                                            <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>


                                    <div class="form-group col-12">
                                        <label class="form-control-label gras">Brève présentation de cette structure</label>

                                        @php
                                            $breve_presentation = old("breve_presentation")??$partenaire->breve_presentation??"";
                                        @endphp


                                        <textarea name="breve_presentation" id="breve_presentation" class="form-control zone_texte @error('breve_presentation') is-invalid @enderror" cols="30" rows="10">{{ $breve_presentation }}</textarea>

                                        @error('breve_presentation')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>

                                    @enderror
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label gras">Logo de ce partenaire</label>
                                        <input type="file" accept="image/*"  placeholder="Le logo du partenaire" id="logo_image" name="logo_image" class="form-control @error('logo_image') is-invalid @enderror">

                                        @error('logo_image')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>

                                        @enderror
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label gras">Mettre le logo de ce partenaire à la une</label>

                                        @php
                                            $a_la_une_actuel = old("a_la_une")??($partenaire->a_la_une?"1":"0");
                                        @endphp

                                        <select name="a_la_une" id="a_la_une" class="form-control @error('a_la_une') is-invalid @enderror">
                                            <option value="0" @selected($a_la_une_actuel == "0")>Non, ne pas afficher ce logo</option>
                                            <option value="1" @selected($a_la_une_actuel == "1")>Oui, afficher ce logo</option>
                                        </select>

                                        @error('a_la_une')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>

                                        @enderror
                                    </div>


                                </div>
                            <div class="form-group">
                                <button type="submit" value="Signin" class="btn btn-primary">
                                    <i class="fa fa-plus-circle">&nbsp;</i> Enregistrer la structure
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
