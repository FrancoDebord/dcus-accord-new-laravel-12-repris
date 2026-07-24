@extends('admin.index')


@php
    $action=route("participant.store");
    $method="POST";

    if($participant->id){

        $action=route("participant.update",$participant->id);
        $method="PUT";
    }
@endphp

@section('header-title')
    Enregistrer ou modifier un participant
@endsection


@section('title')
    Enregistrer ou modifier un participant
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


            <div class="row mb-2 mtop-20">
                <div class="col-12">

                  <a href="{{ route("participant.index") }}" class="btn btn-primary">Retour</a>
                </div>
            </div>

            <div class="row">

                <div class="col-12">
                    <div class="card">
                      <div class="card-close">
                        <div class="dropdown">
                          <button type="button" id="closeCard1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-ellipsis-v"></i></button>
                          <div aria-labelledby="closeCard1" class="dropdown-menu dropdown-menu-right has-shadow"><a href="#" class="dropdown-item remove"> <i class="fa fa-times"></i>Close</a><a href="#" class="dropdown-item edit"> <i class="fa fa-gear"></i>Edit</a></div>
                        </div>
                      </div>
                      <div class="card-header d-flex align-items-center">
                        <h3 class="h4">Informations sur les participants</h3>
                      </div>
                      <div class="card-body">
                        <p>Veillez à fournir les informations relatives aux participants.</p>

                        <form action="{{ $action }}" method="POST">
                            @csrf

                            <input type="hidden" name="_method" value="{{ $method }}"/>
                            {{--  <input type="hidden" name="id" value="{{ $partenaire->id??"" }}"/>  --}}
                            {{-- <input type="hidden" name="slug" value="{{ old("slug")??$activiteHorsProjet->slug??"" }}" class="slug-element"/> --}}


                            <div class="row">

                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label">Nom et Prénoms</label>
                                    <input type="text" value="{{ old("nom_complet")??$participant->nom_complet??"" }}" name="nom_complet" id="nom_complet" placeholder="Nom et prénoms du participant" class="form-control slugify @error('nom_complet') is-invalid @enderror">

                                    @error('nom_complet')
                                    <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                </div>
                                <div class="form-group col-12 col-sm-6 col-md-6">
                                    <label class="form-control-label">Civilité</label>

                                    <select name="civilite" id="civilite" class="form-control @error('civilite') is-invalid @enderror">
                                        <option value="">Sélectionner une civilité</option>

                                        @php
                                        $civilite = [
                                            "M"=>"M",
                                            "F"=>"F"
                                    ];

                                        $civilite_actuel = old("civilite")??$participant->civilite??"";
                                    @endphp

                                    @forelse ($civilite as $key=>$civ)

                                        @if ($civilite_actuel == $key)

                                            <option value="{{ $key }}" selected>{{ $civ }}</option>
                                        @else
                                            <option value="{{ $key }}">{{ $civ }}</option>

                                        @endif
                                    @empty

                                    @endforelse

                                    </select>

                                    @error('civilite')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>

                                  @enderror
                                </div>








                                {{-- <div class="form-group col-12 col-sm-6 col-md-6">
                                    <label class="form-control-label">Etat de l'agrément du partenaire</label>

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


                                {{-- <div class="form-group col-12 col-sm-6 col-md-6">
                                    <label class="form-control-label">Catégorie de partenaire</label>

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
                                </div> --}}




                                {{-- <div class="form-group col-12 col-sm-6 col-md-6">
                                    <label class="form-control-label">Pays du partenaire</label>

                                    @php
                                         $pays_actuel = old("pays_id")??$partenaire->pays_id??"";
                                    @endphp
                                    <select name="pays_id" id="pays_id" class="form-control  @error('pays_id') is-invalid @enderror">
                                        <option value="">Sélectionner un pays</option>


                                        @forelse ($all_pays as $pays)

                                            @if ($pays_actuel == $pays->id)
                                                <option value="{{ $pays->id }}" selected>{{ $pays->nom_pays." (".$pays->code_indicatif.")" }}</option>
                                            @else
                                                <option value="{{ $pays->id }}">{{ $pays->nom_pays." (".$pays->code_indicatif.")" }}</option>
                                            @endif
                                        @empty

                                        @endforelse

                                    </select>

                                    @error('pays_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>

                                  @enderror
                                </div> --}}

                            </div>
                        <div class="form-group">
                            <button type="submit" value="Signin" class="btn btn-primary">
                                <i class="fa fa-plus-circle">&nbsp;</i> Enregistrer participant
                            </button>
                            <button type="reset" value="Signin" class="btn btn-danger">
                                <i class="fa fa-eraser">&nbsp;</i> Annuler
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
