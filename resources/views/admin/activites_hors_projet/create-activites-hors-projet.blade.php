@extends('admin.index')


@php
    $action=route("activitehorsprojet.store");
    $method="POST";

    if($activiteHorsProjet->id){

        $action=route("activitehorsprojet.update",$activiteHorsProjet->id);
        $method="PUT";
    }
@endphp

@section('header-title')
    Enregistrer ou modifier une activité hors projet
@endsection


@section('title')
    Enregistrer ou modifier une activité hors projet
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

                  <a href="{{ route("activitehorsprojet.index") }}" class="btn btn-primary">Retour</a>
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
                        <h3 class="h4">Informations sur les activités hors projet</h3>
                      </div>
                      <div class="card-body">
                        <p>Veillez à fournir les informations relatives aux activités hors projet.</p>

                        <form action="{{ $action }}" method="POST">
                            @csrf

                            <input type="hidden" name="_method" value="{{ $method }}"/>
                            {{--  <input type="hidden" name="id" value="{{ $partenaire->id??"" }}"/>  --}}
                            {{-- <input type="hidden" name="slug" value="{{ old("slug")??$activiteHorsProjet->slug??"" }}" class="slug-element"/> --}}


                            <div class="row">

                                <div class="form-group col-12 col-sm-6 col-md-6">
                                    <label class="form-control-label">Accords</label>

                                    @php
                                         $accordCoop_actuel = old("accord_cooperation_id")??$activiteHorsProjet->accord_cooperation_id??"";
                                    @endphp
                                    <select name="accord_cooperation_id" id="accord_cooperation_id" class="form-control  @error('accord_cooperation_id') is-invalid @enderror">
                                        <option value="">Sélectionner l'accord concerné</option>


                                        @forelse ($all_accord_cooperation as $accordCoop)

                                            @if ($accordCoop_actuel == $accordCoop->id)
                                                <option value="{{ $accordCoop->id }}" selected>{{ $accordCoop->intitule }}</option>
                                            @else
                                                <option value="{{ $accordCoop->id }}">{{ $accordCoop->intitule}}</option>
                                            @endif
                                        @empty

                                        @endforelse

                                    </select>

                                    @error('accord_cooperation_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>

                                  @enderror
                                </div>

                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label">Intitulé de l'activité</label>
                                    <input type="text" value="{{ old("intitule_activite")??$activiteHorsProjet->intitule_activite??"" }}" name="intitule_activite" id="intitule_activite" placeholder="intitulé activité hors projet" class="form-control slugify @error('intitule_activite') is-invalid @enderror">

                                    @error('intitule_activite')
                                    <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                </div>

                                <div class="form-group col-12 col-sm-6 col-md-6">
                                    <label class="form-control-label">Objectifs</label>
                                    <input type="text" value="{{ old("objectif_activite")??$activiteHorsProjet->objectif_activite??"" }}" placeholder="objectifs de l'activité" id="objectif_activite" name="objectif_activite" class="form-control @error('objectif_activite') is-invalid @enderror">

                                    @error('objectif_activite')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>

                                  @enderror
                                </div>


                                <div class="form-group col-12 col-sm-6 col-md-6">
                                    <label class="form-control-label">Lieu</label>
                                    <input type="text" value="{{ old("lieu_activite")??$activiteHorsProjet->lieu_activite??"" }}"  placeholder="lieu activité" id="lieu_activite" name="lieu_activite" class="form-control @error('lieu_activite') is-invalid @enderror">

                                    @error('lieu_activite')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                  @enderror
                                </div>

                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label">Communication</label>
                                    <input type="text" value="{{ old("communication")??$activiteHorsProjet->communication??"" }}"  name="communication" id="communication" placeholder="communication" class="form-control @error('communication') is-invalid @enderror">

                                    @error('communication')
                                    <span class="invalid-feedback" role="alert">
                                      <strong>{{ $message }}</strong>
                                    </span>
                                  @enderror
                                </div>
                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label">Résultats</label>
                                    <input type="text" value="{{ old("resultats")??$activiteHorsProjet->resultats??"" }}"  name="resultats" id="resultats" placeholder="resultats" class="form-control @error('resultats') is-invalid @enderror">

                                    @error('resultats')
                                    <span class="invalid-feedback" role="alert">
                                      <strong>{{ $message }}</strong>
                                    </span>
                                  @enderror
                                </div>
                                {{-- <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label">Résultats</label>
                                    <input type="text" value="{{ old("resultats")??$activiteHorsProjet->resultatss??"" }}"  name="communication" id="communication" placeholder="communication" class="form-control @error('communication') is-invalid @enderror">

                                    @error('resultats')
                                    <span class="invalid-feedback" role="alert">
                                      <strong>{{ $message }}</strong>
                                    </span>
                                  @enderror
                                </div> --}}
                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label">Montant</label>
                                    <input type="number" value="{{ old("montant")??$activiteHorsProjet->montant??"" }}"  name="montant" id="montant" placeholder="montant de l'activité" class="form-control @error('montant') is-invalid @enderror">

                                    @error('montant')
                                    <span class="invalid-feedback" role="alert">
                                      <strong>{{ $message }}</strong>
                                    </span>
                                  @enderror
                                </div>
                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label">Budget</label>
                                    <input type="number" value="{{ old("budget_financement")??$activiteHorsProjet->budget_financement??"" }}"  name="budget_financement" id="budget_financement" placeholder="financement de l'activité" class="form-control @error('budget_financement') is-invalid @enderror">

                                    @error('budget_financement')
                                    <span class="invalid-feedback" role="alert">
                                      <strong>{{ $message }}</strong>
                                    </span>
                                  @enderror
                                </div>
                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label">Date activité</label>
                                    <input type="date" value="{{ old("date_activite")??$activiteHorsProjet->date_activite??"" }}"  name="date_activite" id="date_activite" placeholder="date de l'activité" class="form-control @error('date_activite') is-invalid @enderror">

                                    @error('date_activite')
                                    <span class="invalid-feedback" role="alert">
                                      <strong>{{ $message }}</strong>
                                    </span>
                                  @enderror
                                </div>


                                <div class="form-group col-12 col-sm-6 col-md-6">
                                    <label class="form-control-label">Présidé par</label>

                                    @php
                                         $preside_par_actuel = old("preside_par")??$activiteHorsProjet->preside_par??"";
                                    @endphp
                                    <select name="preside_par" id="preside_par" class="form-control  @error('preside_par') is-invalid @enderror">
                                        <option value="">Sélectionner le Président</option>


                                        @forelse ($all_participants as $preside_parParticipant)

                                            @if ($preside_par_actuel == $preside_parParticipant->id)
                                                <option value="{{ $preside_parParticipant->id }}" selected>{{ $preside_parParticipant->nom_complet }}</option>
                                            @else
                                                <option value="{{ $preside_parParticipant->id }}">{{ $preside_parParticipant->nom_complet}}</option>
                                            @endif
                                        @empty

                                        @endforelse

                                    </select>

                                    @error('preside_par')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>

                                  @enderror
                                </div>



                                <div class="form-group col-12 col-sm-6 col-md-6">
                                    <label class="form-control-label">Participants</label>

                                    @php
                                         $participants_actuel = old("participants")??$activiteHorsProjet->accord_cooperation_id??"";
                                    @endphp
                                    <select name="participants[]" id="participants" class="form-control selectpicker  @error('participants') is-invalid @enderror" multiple data-live-search="true">
                                        <option value="">Sélectionner les participants</option>


                                        @forelse ($all_participants as $participant)

                                            @if ($participants_actuel == $participant->id)
                                                <option value="{{ $participant->id }}" selected>{{ $participant->nom_complet }}</option>
                                            @else
                                                <option value="{{ $participant->id }}">{{ $participant->nom_complet}}</option>
                                            @endif
                                        @empty

                                        @endforelse

                                    </select>

                                    @error('participants')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>

                                  @enderror
                                </div>
                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label">Rapport</label>
                                    <input type="text" value="{{ old("fichier_rapport")??$activiteHorsProjet->fichier_rapport??"" }}"  name="fichier_rapport" id="fichier_rapport" placeholder="" class="form-control @error('fichier_rapport') is-invalid @enderror">

                                    @error('fichier_rapport')
                                    <span class="invalid-feedback" role="alert">
                                      <strong>{{ $message }}</strong>
                                    </span>
                                  @enderror
                                </div>
{{--
                                <div class="form-group col-12 col-sm-6 col-md-6">
                                    <label class="form-control-label">Statut du partenaire</label>

                                    <select name="statut" id="statut" class="form-control @error('statut') is-invalid @enderror" >
                                        <option value="">Sélectionner le statut du partenaire</option>

                                        @php
                                            $statuts = [
                                                "publique"=>"Publique",
                                                "privée"=>"Privée",
                                                "étrangère"=>"Etrangère"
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
                                </div> --}}



                                {{-- <div class="form-group col-12 col-sm-6 col-md-6">
                                    <label class="form-control-label">Type de partenaire</label>

                                    <select name="type_partenaire" id="type_partenaire" class="form-control @error('type_partenaire') is-invalid @enderror" >
                                        <option value="">Sélectionner le statut du partenaire</option>

                                        @php
                                            $types_partenaires = [
                                                "universite"=>"Université",
                                                "structure de recherche"=>"Structure de recherche",
                                    ];

                                            $actuel_type = old("type_partenaire")??$partenaire->type_partenaire??"";
                                        @endphp

                                        @forelse ($types_partenaires as $key=>$type_partenaire)

                                            @if ($actuel_type == $key)

                                                <option value="{{ $key }}" selected>{{ $type_partenaire }}</option>
                                            @else
                                                <option value="{{ $key }}">{{ $type_partenaire }}</option>

                                            @endif
                                        @empty

                                        @endforelse
                                    </select>

                                    @error('type_partenaire')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>

                                  @enderror
                                </div> --}}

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
                                <i class="fa fa-plus-circle">&nbsp;</i> Enregistrer activité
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
