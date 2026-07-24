@extends('admin.index')


@php
    $action=route("besoin.store");
    $method="POST";

    // if($etudiantsInternationaux->id){

    //     $action=route("besoin.update",$etudiantsInternationaux->id);
    //     $method="PUT";
    // }
@endphp

@section('header-title')
    Enregistrer ou modifier les besoins
@endsection


@section('title')
    Enregistrer ou modifier les besoins
@endsection



@section('content')
    <section class="dashboard-header">

        <div class="container-fluid">


            @if (session("message"))

            <div class="row mb-2">

                <div class="col-12 alert {{ session("code_erreur")==0?"alert-success":"alert-danger" }}  text-center">
                    {{ session("message") }}
                </div>
            </div>
            @endif


            <div class="row mb-2 mtop-20">
                <div class="col-12">

                  <a href="{{ route("besoin.index") }}" class="btn btn-primary">Retour</a>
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
                        <h3 class="h4">Informations relatives aux besoins</h3>
                      </div>
                      <div class="card-body">
                        <p>Veillez  fournir les informations bien correctes sur les  besoins.</p>

                        <form action="{{ $action }}" method="POST">
                            @csrf

                            <input type="hidden" name="_method" value="{{ $method }}"/>

                            <div class="row">

                                <div class="form-group col-12 col-sm-6 col-md-6">
                                    <label class="form-control-label">Demandeur</label>

                                    @php
                                        //  $pays_actuel = old("pays_id")??$etudiantsInternationaux->pays_id??"";
                                    @endphp
                                    <select name="demandeur_besoin" id="demandeur_besoin" data-live-search="true"  class="form-control selectpicker  @error('demandeur_besoin') is-invalid @enderror">
                                        <option value="">Sélectionner un demandeur</option>


                                        @forelse ($all_partenaire_binois as $partenaire_beninois)
                                            <option value="{{ $partenaire_beninois->id }}" >{{ $partenaire_beninois->intitule }}</option>

                                            {{-- @if ($pays_actuel == $pays->id)
                                                <option value="{{ $pays->id }}" selected>{{ $pays->nom_pays." (".$pays->code_indicatif.")" }}</option>
                                            @else
                                                <option value="{{ $pays->id }}">{{ $pays->nom_pays." (".$pays->code_indicatif.")" }}</option>
                                            @endif --}}
                                        @empty

                                        @endforelse

                                    </select>

                                    @error('demandeur_besoin')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>

                                  @enderror
                                </div>
                                <div class="form-group col-12 col-sm-6 col-md-6">
                                    <label class="form-control-label">Structures Affiliées</label>

                                    @php
                                        //  $pays_actuel = old("pays_id")??$etudiantsInternationaux->pays_id??"";
                                    @endphp
                                    <select name="struct_aff_ben" id="struct_aff_ben" data-live-search="true" class="  form-control  @error('struct_aff_ben') is-invalid @enderror">
                                        <option value="">Sélectionner une structure affiliée</option>


                                        @forelse ($all_struct_aff_part_beninois as $stuct_aff_beninois)
                                            <option value="{{ $stuct_aff_beninois->id }}" >{{ $stuct_aff_beninois->nom_structure }}</option>

                                            {{-- @if ($pays_actuel == $pays->id)
                                                <option value="{{ $pays->id }}" selected>{{ $pays->nom_pays." (".$pays->code_indicatif.")" }}</option>
                                            @else
                                                <option value="{{ $pays->id }}">{{ $pays->nom_pays." (".$pays->code_indicatif.")" }}</option>
                                            @endif --}}
                                        @empty

                                        @endforelse

                                    </select>

                                    @error('struct_aff_ben')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>

                                  @enderror
                                </div>

                                <div class="form-group  col-12 ">
                                    <label class="form-control-label">Description</label>
                                    <textarea  value="" name="description_besoin" id="description_besoin" placeholder="Ajouter une description"  class="form-control  zone_texte  @error('description_besoin') is-invalid @enderror"></textarea>
                                    @error('description_besoin')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>

                                  @enderror
                                </div>

                                <div class="col-12 col-sm-6 col-md-6">

                                    <a href="#" class="btn btn-primary float-left" id="ajouter_partenaire_potentiel">

                                        <i class="fa fa-user-plus">&nbsp;</i> Ajouter un partenaire
                                    </a>
                                </div>
                                <div class="col-12 col-sm-6 col-md-6">

                                    <a href="#" class="btn btn-primary float-right" id="ajouter_list_besoins">

                                        <i class="fa fa-user-plus">&nbsp;</i> Ajouter liste besoins
                                    </a>
                                </div>

                                <div class="col-12" id="zone_listes_partenaires_potentiels">

                                    <h5>Liste des universités choisies</h5>

                                    @if(session()->has("list_partenaires_potentiels_objet"))

                                        <ol class="">


                                            @forelse (session()->get("list_partenaires_potentiels_objet") as $partenaire)

                                                <li>
                                                   <a href="#"> {{ $partenaire->intitule }}</a>
                                                </li>
                                            @empty

                                            @endforelse

                                        </ol>
                                    @endif
                                </div>
                                <div class="col-12" id="zone_listes_besoins">

                                    <h5>Liste des types de besoins choisies</h5>

                                    @if(session()->has("besoin_description"))

                                        <ol class="">


                                            @forelse (session()->get("besoin_description") as $typebes)

                                                <li>
                                                   <a href="#"> {{ $typebes["besoin"] }}</a>
                                                </li>
                                            @empty

                                            @endforelse

                                        </ol>
                                    @endif
                                </div>




{{--

                                <div class="form-group col-12 col-sm-6 col-md-6">
                                    <label class="form-control-label">Ecole/Laboratoire/Facculté<label>

                                    @php
                                         $ecolelf_actuel = old("ecole_id")??$etudiantsInternationaux->ecole_id??"";
                                    @endphp
                                    <select name="ecole_id" id="ecole_id" class="form-control  @error('ecole_id') is-invalid @enderror">
                                        <option value="">Sélectionner Ecole/Labo/Faculté</option>


                                        @forelse ($list_structureaff as $strctaf)

                                            @if ($ecolelf_actuel == $strctaf->id)
                                                <option value="{{ $strctaf->id }}" selected>{{ $strctaf->sigle }}</option>
                                            @else
                                                <option value="{{ $strctaf->id }}">{{ $strctaf->sigle }}</option>
                                            @endif
                                        @empty

                                        @endforelse

                                    </select>

                                    @error('ecole_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>

                                  @enderror
                                </div> --}}
                                {{-- <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label">Nom Etudiant</label>
                                    <input type="text" value="{{ old("nom")??$etudiantsInternationaux->nom??"" }}" name="nom" id="nom" placeholder="Nom étudiant" class="form-control slugify @error('nom') is-invalid @enderror">

                                    @error('nom')
                                    <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div> --}}

                            </div>
                        <div class="form-group">
                            <button type="submit" value="Signin" class="btn btn-primary">
                                <i class="fa fa-plus-circle">&nbsp;</i> Enregistrer les demandes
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
