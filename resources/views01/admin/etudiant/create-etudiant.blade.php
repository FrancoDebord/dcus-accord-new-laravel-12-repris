@extends('admin.index')


@php
    $action=route("etudiant.store");
    $method="POST";

    if($etudiantsInternationaux->id){

        $action=route("etudiant.update",$etudiantsInternationaux->id);
        $method="PUT";
    }
@endphp

@section('header-title')
    Enregistrer ou modifier un partenaire
@endsection


@section('title')
    Enregistrer ou modifier un partenaire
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

                  <a href="{{ route("etudiant.index") }}" class="btn btn-primary">Retour</a>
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
                        <h3 class="h4">Informations relatives à l'étudiant</h3>
                      </div>
                      <div class="card-body">
                        <p>Veillez  fournir des informations bien correctes.</p>

                        <form action="{{ $action }}" method="POST">
                            @csrf

                            <input type="hidden" name="_method" value="{{ $method }}"/>
                            {{--  <input type="hidden" name="id" value="{{ $partenaire->id??"" }}"/>  --}}
                            {{-- <input type="hidden" name="slug" value="{{ old("slug")??$partenaire->slug??"" }}" class="slug-element"/> --}}


                            <div class="row">

                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label">Nom Etudiant</label>
                                    <input type="text" value="{{ old("nom")??$etudiantsInternationaux->nom??"" }}" name="nom" id="nom" placeholder="Nom étudiant" class="form-control slugify @error('nom') is-invalid @enderror">

                                    @error('nom')
                                    <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>

                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label">Prenoms Etudiant</label>
                                    <input type="text" value="{{ old("prenom")??$etudiantsInternationaux->prenom??"" }}" name="prenom" id="prenom" placeholder="Prénoms étudiant" class="form-control slugify @error('prenom') is-invalid @enderror">

                                    @error('prenom')
                                    <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label">Date de naissance</label>
                                    <input type="date" value="{{ old("date_naissance")??$etudiantsInternationaux->date_naissance??"" }}" name="date_naissance" id="date_naissance" placeholder="Date de naissance" class="form-control slugify @error('date_naissance') is-invalid @enderror">

                                    @error('date_naissance')
                                    <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label">Lieu de naissance</label>
                                    <input type="text" value="{{ old("lieu_naissance")??$etudiantsInternationaux->lieu_naissance??"" }}" name="lieu_naissance" id="lieu_naissance" placeholder="Lieu de naissance" class="form-control slugify @error('lieu_naissance') is-invalid @enderror">

                                    @error('lieu_naissance')
                                    <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label">Adresse Electronique</label>
                                    <input type="email" value="{{ old("email")??$etudiantsInternationaux->email??"" }}" name="email" id="email" placeholder="Adresse Electronique" class="form-control  @error('email') is-invalid @enderror">

                                    @error('email')
                                    <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label">Téléphone</label>
                                    <input type="text" value="{{ old("telephone")??$etudiantsInternationaux->telephone??"" }}" name="telephone" id="telephone" placeholder="Numéro de téléphone " class="form-control slugify @error('telephone') is-invalid @enderror">

                                    @error('telephone')
                                    <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>

                                <div class="form-group col-12 col-sm-6 col-md-6">
                                    <label class="form-control-label">Sexe</label>

                                    <select name="sexe" id="sexe" class="form-control @error('sexe') is-invalid @enderror" >
                                        <option value="">Sélectionner le sexe</option>

                                        @php
                                            $sexes = [
                                                "M"=>"M",
                                                "F"=>"F"
                                    ];

                                            $actuel = old("sexe")??$etudiantsInternationaux->sexe??"";
                                        @endphp

                                        @forelse ($sexes as $key=>$sexe)

                                            @if ($actuel == $key)

                                                <option value="{{ $key }}" selected>{{ $sexe }}</option>
                                            @else
                                                <option value="{{ $key }}">{{ $sexe }}</option>

                                            @endif
                                        @empty

                                        @endforelse
                                    </select>

                                    @error('sexe')
                                    <span class="invalid-feedback" role="alert">
                                      <strong>{{ $message }}</strong>
                                    </span>
                                  @enderror
                                </div>

                                {{-- <div class="form-group col-12 col-sm-6 col-md-6">
                                    <label class="form-control-label">Ecole/Laboratoire/Facculté<label>

                                    @php
                                         $ecolelf_actuel = old("ecole_id")??$etudiantsInternationaux->ecole_id??"";
                                    @endphp
                                    <input type="text" class="form-control">

                                    @error('ecole_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>

                                  @enderror
                                </div> --}}

                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label">Ecole/Laboratoire/Facculté</label>

                                    @php
                                         $ecolelf_actuel = old("ecole_id")??$etudiantsInternationaux->ecole_id??"";
                                    @endphp
                                    <select name="ecole_id" id="ecole_id" data-live-search="true" class="form-control selectpicker  @error('ecole_id') is-invalid @enderror">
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




                                </div>

                                <div class="form-group col-12 col-sm-6 col-md-6">
                                    <label class="form-control-label">Pays de provenance</label>

                                    @php
                                         $pays_actuel = old("pays_id")??$etudiantsInternationaux->pays_id??"";
                                    @endphp
                                    <select name="pays_id" id="pays_id" data-live-search="true" class="form-control selectpicker  @error('pays_id') is-invalid @enderror">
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
                                </div>

                            </div>
                        <div class="form-group">
                            <button type="submit" value="Signin" class="btn btn-primary">
                                <i class="fa fa-plus-circle">&nbsp;</i> Enregistrer l'étudiant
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
