    @extends('admin.index')



    @php

        $action=route("structure-partenaire.store");
        $method="POST";

        if($structureAffilieePartenaire->id){

            $action=route("structure-partenaire.update",$structureAffilieePartenaire->id);
            $method="PUT";
        }
    @endphp


    @section('title')
        Ajouter ou modifier une structure à un partenaire
    @endsection

    @section('header-title')
        Ajouter ou modifier une structure à un partenaire
    @endsection

    @section('content')

        <section class="section-bg">

            <div class="container-fluid">

                @if (session("message"))

                <div class="row mb-2">

                    <div class="col-12 alert alert-success text-center">
                        {{ session("message") }}
                    </div>
                </div>
                @endif


                <div class="row mb-2 mtop-20">
                    <div class="col-12">

                        <a href="{{ route("structure-partenaire.index") }}" class="btn btn-primary">Retour</a>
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
                            <h3 class="h4">Informations de la structure</h3>
                        </div>
                        <div class="card-body">
                            <p>Veillez à fournir des informations bien correctes sur les structures affiliées.</p>

                            <form action="{{ $action }}" method="POST">
                                @csrf

                                <input type="hidden" name="_method" value="{{ $method }}"/>
                                <input type="hidden" name="slug" value="{{ old("slug")??$structureAffilieePartenaire->slug??"" }}" class="slug-element"/>

                                <div class="row">

                                    <div class="form-group col-12 col-sm-6 col-md-6 ">
                                        <label class="form-control-label">Nom de la structure</label>
                                        <input type="text" value="{{ old("nom_structure")??$structureAffilieePartenaire->nom_structure??"" }}" name="nom_structure" id="nom_structure" placeholder="Nom de la structure" class="form-control slugify @error('nom_structure') is-invalid @enderror">

                                        @error('nom_structure')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label">Sigle</label>
                                        <input type="text" value="{{ old("sigle")??$structureAffilieePartenaire->sigle??"" }}" placeholder="Le sigle de cette structure" id="sigle" name="sigle" class="form-control @error('sigle') is-invalid @enderror">

                                        @error('sigle')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>

                                    @enderror
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6 ">
                                        <label class="form-control-label">Téléphone</label>
                                        <input type="tel" name="tel" value="{{ old("tel")??$structureAffilieePartenaire->tel??"" }}"  id="tel" placeholder="Contact de la structure" class="form-control @error('tel') is-invalid @enderror">

                                        @error('tel')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label">Boîte postale</label>
                                        <input type="text" value="{{ old("bp")??$structureAffilieePartenaire->bp??"" }}"  placeholder="BP de cette structure" id="bp" name="bp" class="form-control @error('bp') is-invalid @enderror">

                                        @error('bp')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6 ">
                                        <label class="form-control-label">Adresse Electronique</label>
                                        <input type="email" value="{{ old("email")??$structureAffilieePartenaire->email??"" }}"  name="email" id="email" placeholder="Email de la structure" class="form-control @error('email') is-invalid @enderror">

                                        @error('email')
                                        <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                    </div>

                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label">Partenaire responsable de cette structure</label>

                                        <select name="partenaire_id" id="partenaire_id" data-live-search="true" class="selectpicker form-control @error('partenaire_id') is-invalid @enderror" >
                                            <option value="">Sélectionner le partenaire</option>

                                            @php

                                                $actuel = old("partenaire_id")??$structureAffilieePartenaire->partenaire_id??Request::get("id_partenaire")??"";
                                            @endphp

                                            @forelse ($list_partenaires as $key=>$partenaire)

                                                @if ($actuel == $partenaire->id)

                                                    <option value="{{ $partenaire->id }}" selected>{{ $partenaire->intitule }}</option>
                                                @else
                                                    <option value="{{ $partenaire->id }}">{{ $partenaire->intitule }}</option>

                                                @endif
                                            @empty

                                            @endforelse
                                        </select>
                                    </div>




                                    <div class="form-group col-12 col-sm-6 col-md-6">
                                        <label class="form-control-label">Etat de l'agrément de la structure</label>

                                        <select name="agree" id="agree" class="form-control @error('agree') is-invalid @enderror">
                                            <option value="">Est-elle agréée ?</option>

                                            @php
                                            $agrees = [
                                                "oui"=>"Oui",
                                                "non"=>"Non",
                                        ];

                                            $agree_actuel = old("agree")??$structureAffilieePartenaire->agree??"";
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
                                    </div>

                                    <div class="form-group col-12">
                                        <label class="form-control-label">Brève présentation de cette structure</label>

                                        @php
                                            $breve_presentation = old("breve_presentation")??$structureAffilieePartenaire->breve_presentation??"";
                                        @endphp


                                        <textarea name="breve_presentation" id="breve_presentation" class="form-control zone_texte @error('breve_presentation') is-invalid @enderror" cols="30" rows="10">{{ $breve_presentation }}</textarea>

                                        @error('breve_presentation')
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
