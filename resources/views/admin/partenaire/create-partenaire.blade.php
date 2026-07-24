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
                        {{-- <div class="card-close">
                            <div class="dropdown">
                            <button type="button" id="closeCard1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-ellipsis-v"></i></button>
                            <div aria-labelledby="closeCard1" class="dropdown-menu dropdown-menu-right has-shadow"><a href="#" class="dropdown-item remove"> <i class="fa fa-times"></i>Close</a><a href="#" class="dropdown-item edit"> <i class="fa fa-gear"></i>Edit</a></div>
                            </div>
                        </div> --}}
                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Informations de l'université ou de la structure partenaire ou de l'organisme indépendant</h3>
                        </div>
                        <div class="card-body">
                            <p>Veillez à fournir des informations bien correctes sur ces structures.</p>

                            <form action="{{ $action }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <input type="hidden" name="_method" value="{{ $method }}"/>
                                {{--  <input type="hidden" name="id" value="{{ $partenaire->id??"" }}"/>  --}}
                                <input type="hidden" name="slug" value="{{ old("slug")??$partenaire->slug??"" }}" class="slug-element"/>


                                <div class="row">

                                    {{-- <div class="form-group col-12 col-sm-6 col-md-6 ">
                                        <label class="form-control-label gras">Nom </label>
                                        <input type="text" value="{{ old("intitule")??$partenaire->intitule??"" }}" name="intitule" id="intitule" placeholder="Nom du partenaire" class="form-control slugify @error('intitule') is-invalid @enderror">

                                        @error('intitule')
                                        <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                    </div> --}}
                                    <div class="form-group col-12 col-sm-6 col-md-6 ">
                                        <label class="form-control-label gras">Nom  <strong class="text-danger"> (*) </strong></label>
                                        <input type="text" value="{{ old("nom_structure")??$partenaire->nom_structure??"" }}" name="nom_structure" id="nom_structure" placeholder="Nom du partenaire" class="form-control slugify @error('nom_structure') is-invalid @enderror">

                                        @error('nom_structure')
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
                                        <label class="form-control-label gras">Statut de cette structure <strong class="text-danger"> (*) </strong></label>

                                        <select name="statut" id="statut" class="form-control @error('statut') is-invalid @enderror" >
                                            {{-- <option value="">Sélectionner le statut de la structure</option> --}}

                                            @php
                                        //         $statuts = [
                                        //             "publique"=>"Publique",
                                        //             "privée"=>"Privée",
                                        //             "étrangère"=>"Etrangère"
                                        // ];
                                                $statuts = [
                                                    "publique national"=>"Publique National",
                                                    "privé national"=>"Privé National",
                                                    "étrangère publique"=>"Etrangère Publique",
                                                    "étrangère privé"=>"Etrangère Privé",
                                                    "autre"=>"Autre",
                                        ];

                                                $actuel = old("statut")??$partenaire->statut??"";
                                            @endphp

                                            @forelse ($statuts as $key=>$statut)

                                                @if ($actuel == $key)

                                                    <option value="{{ $key }}" selected>{{ $statut }}</option>
                                                @else
                                                    <option value="{{ $key }}">{{ $statut }}</option>

                                                @endif
                                            @empty

                                            @endforelse
                                        </select>

                                        @error('statut')
                                        <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                    </div>



                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label gras">Type de structure <strong class="text-danger"> (*) </strong></label>

                                        <select name="type_partenaire" id="type_partenaire" class="form-control @error('type_partenaire') is-invalid @enderror" >
                                            {{-- <option value="">Sélectionner le type de structure</option> --}}

                                            @php

                                                $actuel_type = old("type_partenaire")??$partenaire->type_partenaire??"";
                                            @endphp

                                            @forelse ($all_types_partenaires as $key=>$type_partenaire)

                                                @if ($actuel_type == $type_partenaire->intitule)

                                                    <option value="{{ $type_partenaire->intitule }}" selected>{{ $type_partenaire->intitule }}</option>
                                                @else
                                                    <option value="{{ $type_partenaire->intitule }}">{{ $type_partenaire->intitule }}</option>

                                                @endif
                                            @empty

                                            @endforelse
                                        </select>

                                        @error('type_partenaire')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>

                                    @enderror
                                    </div>

                                    {{-- <div class="form-group col-12 col-sm-6 col-md-6 hides ">
                                        <label class="form-control-label gras">Etat de l'agrément du partenaire</label>

                                        <select name="agree" id="agree" class="form-control @error('agree') is-invalid @enderror">
                                            <option value="">Est-elle agréée ?</option>

                                            @php
                                            $agrees = [
                                                "oui"=>"Oui",
                                                "non"=>"Non",
                                        ];

                                            $agree_actuel = old("agree")??$partenaire->agree??"";
                                        @endphp

                                        @forelse ($agrees as $key=>$agree)

                                            @if ($agree_actuel == $key)

                                                <option value="{{ $key }}" selected>{{ $agree }}</option>
                                            @else
                                                <option value="{{ $key }}">{{ $agree }}</option>

                                            @endif
                                        @empty

                                        @endforelse

                                        </select>

                                        @error('agree')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>

                                    @enderror
                                    </div> --}}

                                    <div class="form-group col-12 col-sm-6 col-md-6 hides ">
                                        <label class="form-control-label gras">Si cette institution est sous-tutelle, renseigner l'institution parente</label>

                                        <select name="partenaire_parent" id="partenaire_parent" class="form-control  selectpicker show-tick @error('partenaire_parent') is-invalid @enderror" data-live-search="true">
                                            <option value="">Sélectionner une institution parente</option>

                                        @php

                                            $partenaire_parent = old("partenaire_parent")??$partenaire->partenaire_parent??request("partenaire_parent");
                                        @endphp

                                        @forelse ($all_partenaires as $key=>$un_partenaire)

                                            @if ($partenaire_parent == $un_partenaire->id)

                                                <option value="{{ $un_partenaire->id }}" selected>{{ $un_partenaire->nom_structure }}</option>
                                            @else
                                                <option value="{{ $un_partenaire->id }}">{{ $un_partenaire->nom_structure }}</option>

                                            @endif
                                        @empty

                                        @endforelse

                                        </select>

                                        @error('partenaire_parent')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>

                                    @enderror
                                    </div>



                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label gras">Catégorie de la structure <strong class="text-danger"> (*) </strong></label>

                                        <select name="categorie_partenaire" id="categorie_partenaire" class="form-control @error('categorie_partenaire') is-invalid @enderror">
                                            <option value="">Sélectionner une catégorie</option>

                                            @php
                                            $categorie_partenaires = [
                                                "bilatéral"=>"Bilatéral",
                                                "multi-latéral"=>"Multi-latéral"
                                        ];

                                            $categorie_partenaire = old("categorie_partenaire")??$partenaire->categorie_partenaire??"";
                                        @endphp

                                        @forelse ($categorie_partenaires as $key=>$categorie)

                                            @if ($categorie_partenaire == $key)

                                                <option value="{{ $key }}" selected>{{ $categorie }}</option>
                                            @else
                                                <option value="{{ $key }}">{{ $categorie }}</option>

                                            @endif
                                        @empty

                                        @endforelse

                                        </select>

                                        @error('categorie_partenaire')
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

                                                @if ($pays_actuel == $pays->id)
                                                    <option value="{{ $pays->id }}" selected>{{ $pays->nom_pays }}</option>
                                                @else
                                                    <option value="{{ $pays->id }}">{{ $pays->nom_pays }}</option>
                                                @endif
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
                                        <input type="number" value="{{ old("longitude_partenaire")??$partenaire->longitude_partenaire??"" }}"  name="longitude_partenaire" id="longitude_partenaire" placeholder="" class="form-control @error('longitude_partenaire') is-invalid @enderror">

                                        @error('longitude_partenaire')
                                            <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6 ">
                                        <label class="form-control-label gras ">Coordonnées GPS (Latitude )</label>
                                        <input type="number" value="{{ old("latitude_partenaire")??$partenaire->latitude_partenaire??"" }}"  name="latitude_partenaire" id="latitude_partenaire" placeholder="" class="form-control @error('latitude_partenaire') is-invalid @enderror">

                                        @error('latitude_partenaire')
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
                                        <input type="file" value="{{ old("logo_image")??$partenaire->logo??"" }}" accept="image/*"  placeholder="Le logo du partenaire" id="logo_image" name="logo_image" class="form-control @error('logo_image') is-invalid @enderror">
    
                                        @error('logo_image')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
    
                                        @enderror
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label gras">Mettre le logo de ce partenaire à la une</label>

                                        <select name="a_la_une" id="a_la_une" class="form-control @error('a_la_une') is-invalid @enderror">
                                            <option value="0">Non, ne pas afficher ce logo</option>
                                            <option value="1">Oui, afficher ce logo</option>
                                        </select>
    
                                        @error('a_la_une')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
    
                                        @enderror
                                    </div>


                                    {{-- //juste pour envoyer sa valeur, je ne veux pas supprimer l'attribut --}}
                                    <input type="hidden" name="agree" value="oui">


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
