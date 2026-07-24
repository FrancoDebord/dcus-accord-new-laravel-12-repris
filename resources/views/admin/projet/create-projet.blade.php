@extends('admin.index')

@section('header-title')
    Enregistrer ou modifier un projet
@endsection
@section('title')
    Enregistrer ou modifier un projet
@endsection

@php
    $action=route("projet.store");
    $method="POST";

    if($projet->id){

        $action=route("projet.update",$projet->id);
        $method="PUT";
    }
@endphp

@section('css')
<style>
    .gras{font-weight: bold}
</style>
@endsection

@section('content')
    
    <section class="section-bg">

        <div class="container-fluid">

            @if (session("message"))
                
            <div class="row mb-2">

                <div class="col-12 alert alert-success text-center">
                    {!! session("message") !!}. 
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
    
        

            <div class="row mb-2 mt-4">
                <div class="col-12">

                  <a href="{{ route("projet.index") }}" class="btn btn-primary">Retour</a>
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
                        <h3 class="h4">Informations du projet</h3>
                      </div>
                      <div class="card-body">
                        <p>Veillez à fournir des informations bien correctes sur les projets.</p>
                    
                        <form action="{{ $action }}" method="POST">
                            @csrf

                            <input type="hidden" name="_method" value="{{ $method }}"/>
                            {{--  <input type="hidden" name="id" value="{{ $projet->id??"" }}"/>  --}}
                            {{-- <input type="hidden" name="slug" value="{{ old("slug")??$projet->slug??"" }}" class="slug-element"/> --}}
                            <input type="hidden" name="created_by" value="{{ Auth::user()->id }}"/>
                            <input type="hidden" name="partenaire_ayant_cree_projet" value="{{ Auth::user()->universite_id }}"/>


                            <div class="row">
    
                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label gras">Intitulé du projet <strong class="text-danger"> (*) </strong>  </label>
                                    <input type="text" value="{{ old("intitule_projet")??$projet->intitule_projet??"" }}" name="intitule_projet" id="intitule_projet" placeholder="Intitulé du projet" class="form-control @error('intitule_projet') is-invalid @enderror">
                                
                                    @error('intitule_projet')
                                    <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                </div>

                                <div class="form-group col-12 col-sm-6 col-md-6">       
                                    <label class="form-control-label gras">Référence du projet</label>
                                    <input type="text" value="{{ old("reference_projet")??$projet->reference_projet??"" }}" placeholder="La référence de ce projet" id="reference_projet" name="reference_projet" class="form-control @error('reference_projet') is-invalid @enderror">
                                
                                    @error('reference_projet')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>

                                  @enderror
                                </div>

                                <div class="form-group col-12 col-sm-6 col-md-6">       
                                    <label class="form-control-label gras">Nature du projet</label>

                                    <select name="nature_projet" id="nature_projet" class="form-control @error('nature_projet') is-invalid @enderror" >
                                        <option value="">Sélectionner la nature du projet</option>

                                        @php
                                            $natures_projet = [
                                                "Académique"=>"Académique",
                                                "Recherche"=>"Recherche",
                                    ];

                                            $nature_actuelle = old("nature_projet")??$projet->nature_projet??"";
                                        @endphp

                                        @forelse ($natures_projet as $key=>$nature_projet)
                                            
                                            @if ($nature_actuelle == $key)
                                                
                                                <option value="{{ $key }}" selected>{{ $nature_projet }}</option>
                                            @else
                                                <option value="{{ $key }}">{{ $nature_projet }}</option>
                                                
                                            @endif
                                        @empty
                                            
                                        @endforelse
                                    </select>

                                    @error('nature_projet')
                                    <span class="invalid-feedback" role="alert">
                                      <strong>{{ $message }}</strong>
                                    </span>
                                  @enderror
                                </div>



                                <div class="form-group col-12 col-sm-6 col-md-6">       
                                    <label class="form-control-label gras">Pilier concerné</label>

                                    <select name="pilier_id" id="pilier_id" data-live-search="true"  class=" selectpicker show-tick form-control @error('pilier_id') is-invalid @enderror" >
                                        <option value="">Sélectionner le pilier</option>

                                        @php


                                            $pilier_id = old("pilier_id")??$projet->pilier_id??"";
                                        @endphp

                                        @forelse ($list_piliers as $key=>$pilier)
                                            
                                            @if ($pilier_id == $pilier->id)
                                                
                                                <option value="{{ $pilier->id }}" selected>{{ $pilier->intitule_pilier }}</option>
                                            @else
                                                <option value="{{ $pilier->id }}">{{ $pilier->intitule_pilier }}</option>
                                                
                                            @endif
                                        @empty
                                            
                                        @endforelse
                                    </select>

                                    @error('pilier_id')
                                    <span class="invalid-feedback" role="alert">
                                      <strong>{{ $message }}</strong>
                                    </span>
                                  @enderror
                                </div>



                                <div class="form-group col-12 col-sm-6 col-md-6">       
                                    <label class="form-control-label gras">Axe concerné</label>

                                    <select name="axe_id" id="axe_id"  data-live-search="true"  class=" selectpicker show-tick form-control @error('axe_id') is-invalid @enderror" >
                                        <option value="">Sélectionner l'axe concerné</option>

                                        @php


                                            $axe_id = old("axe_id")??$projet->axe_id??"";
                                        @endphp

                                        @forelse ($list_axes as $key=>$axe)
                                            
                                            @if ($axe_id == $axe->id)
                                                
                                                <option value="{{ $axe->id }}" selected>{{ $axe->intitule_axe }}</option>
                                            @else
                                                <option value="{{ $axe->id }}">{{ $axe->intitule_axe }}</option>
                                                
                                            @endif
                                        @empty
                                            
                                        @endforelse
                                    </select>

                                    @error('axe_id')
                                    <span class="invalid-feedback" role="alert">
                                      <strong>{{ $message }}</strong>
                                    </span>
                                  @enderror
                                </div>


                                <div class="form-group col-12 col-sm-6 col-md-6">       
                                    <label class="form-control-label gras">Secteur d'activité</label>

                                    <select name="secteur_activite_projet_id" id="secteur_activite_projet_id" data-live-search="true"  class="selectpicker show-tick form-control @error('secteur_activite_projet_id') is-invalid @enderror" >
                                        <option value="">Sélectionner le secteur</option>

                                        @php
                                            $secteur_activite_projet_id = old("secteur_activite_projet_id")??$projet->secteur_activite_projet_id??"";
                                        @endphp

                                        @forelse ($list_secteurs_activite as $key=>$secteur)
                                            
                                            @if ($secteur_activite_projet_id == $secteur->id)
                                                
                                                <option value="{{ $secteur->id }}" selected>{{ $secteur->intitule_secteur }}</option>
                                            @else
                                                <option value="{{ $secteur->id }}">{{ $secteur->intitule_secteur }}</option>
                                                
                                            @endif
                                        @empty
                                            
                                        @endforelse
                                    </select>

                                    @error('secteur_activite_projet_id')
                                    <span class="invalid-feedback" role="alert">
                                      <strong>{{ $message }}</strong>
                                    </span>
                                  @enderror
                                </div>



                                <div class="form-group col-12 col-sm-6 col-md-6">       
                                    <label class="form-control-label gras">Organe de tutelle</label>

                                    <select name="organe_tutelle_id" id="organe_tutelle_id" data-live-search="true"  class=" selectpicker show-tick form-control @error('organe_tutelle_id') is-invalid @enderror" >
                                        <option value="">Sélectionner l'organe de tutelle</option>

                                        @php


                                            $organe_tutelle_id = old("organe_tutelle_id")??$projet->organe_tutelle_id??"";
                                        @endphp

                                        @forelse ($list_organes as $key=>$organe)
                                            
                                            @if ($organe_tutelle_id == $organe->id)
                                                
                                                <option value="{{ $organe->id }}" selected>{{ $organe->intitule_organe }}</option>
                                            @else
                                                <option value="{{ $organe->id }}">{{ $organe->intitule_organe }}</option>
                                                
                                            @endif
                                        @empty
                                            
                                        @endforelse
                                    </select>

                                    @error('organe_tutelle_id')
                                    <span class="invalid-feedback" role="alert">
                                      <strong>{{ $message }}</strong>
                                    </span>
                                  @enderror
                                </div>




                                <div class="form-group col-12 col-sm-6 col-md-6">       
                                    <label class="form-control-label gras">Accord de coopération concerné <strong class="text-danger"> (*) </strong>  </label>

                                    <select name="accord_cooperation_id" id="accord_cooperation_id_projet" data-live-search="true"  class=" selectpicker show-tick form-control @error('accord_cooperation_id') is-invalid @enderror" >
                                        <option value="">Sélectionner l'accord concerné</option>

                                        @php


                                            $accord_cooperation_id = old("accord_cooperation_id")??$projet->accord_cooperation_id??session()->get("accord_cooperation_id")??"";
                                        @endphp

                                        @forelse ($list_accords_cooperation as $key=>$accord)
                                            
                                            @if ($accord_cooperation_id == $accord->id)
                                                
                                                <option value="{{ $accord->id }}" selected>{{ $accord->intitule }}</option>
                                            @else
                                                <option value="{{ $accord->id }}">{{ $accord->intitule }}</option>
                                                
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


                                <div class="form-group col-12 col-sm-6 col-md-6">       
                                    <label class="form-control-label gras">Arrimage ODD</label>

                                    <select name="arrimage_odd_id" id="arrimage_odd_id" data-live-search="true"  class=" selectpicker show-tick form-control @error('arrimage_odd_id') is-invalid @enderror" >
                                        <option value="">Arrimage ODD</option>

                                        @php


                                            $arrimage_odd_id = old("arrimage_odd_id")??$projet->arrimage_odd_id??"";
                                        @endphp

                                        @forelse ($list_objectifs_odd as $key=>$odd)
                                            
                                            @if ($arrimage_odd_id == $odd->id)
                                                
                                                <option value="{{ $odd->id }}" selected>{{ $odd->intitule_objectif }}</option>
                                            @else
                                                <option value="{{ $odd->id }}">{{ $odd->intitule_objectif }}</option>
                                                
                                            @endif
                                        @empty
                                            
                                        @endforelse
                                    </select>

                                    @error('arrimage_odd_id')
                                    <span class="invalid-feedback" role="alert">
                                      <strong>{{ $message }}</strong>
                                    </span>
                                  @enderror
                                </div>


                                <div class="form-group col-12 col-sm-6 col-md-6">       
                                    <label class="form-control-label gras">Arrimage PND</label>

                                    <select name="arrimage_pnd_id" id="arrimage_pnd_id" data-live-search="true"  class=" selectpicker show-tick form-control @error('arrimage_pnd_id') is-invalid @enderror" >
                                        <option value="">Arrimage PND</option>

                                        @php


                                            $arrimage_pnd_id = old("arrimage_pnd_id")??$projet->arrimage_pnd_id??"";
                                        @endphp

                                        @forelse ($list_arrimages_pnd as $key=>$pnd)
                                            
                                            @if ($arrimage_pnd_id == $pnd->id)
                                                
                                                <option value="{{ $pnd->id }}" selected>{{ $pnd->intitule_pnd }}</option>
                                            @else
                                                <option value="{{ $pnd->id }}">{{ $pnd->intitule_pnd }}</option>
                                                
                                            @endif
                                        @empty
                                            
                                        @endforelse
                                    </select>

                                    @error('arrimage_pnd_id')
                                    <span class="invalid-feedback" role="alert">
                                      <strong>{{ $message }}</strong>
                                    </span>
                                  @enderror
                                </div>


                                <div class="form-group col-12 col-sm-6 col-md-6">       
                                    <label class="form-control-label gras">Objectif du plan stratégique de la structure</label>

                                    <select name="objectif_plan_strategique_structure_id" id="objectif_plan_strategique_structure_id" data-live-search="true"  class=" selectpicker show-tick form-control @error('objectif_plan_strategique_structure_id') is-invalid @enderror" >
                                        <option value="">sélectionner un objectif</option>

                                        @php


                                            $objectif_plan_strategique_structure_id = old("objectif_plan_strategique_structure_id")??$projet->objectif_plan_strategique_structure_id??"";
                                        @endphp

                                        @forelse ($list_objectifs_plan_strategique as $key=>$obj_plan_strategique)
                                            
                                            @if ($objectif_plan_strategique_structure_id == $obj_plan_strategique->id)
                                                
                                                <option value="{{ $obj_plan_strategique->id }}" selected>{{ $obj_plan_strategique->intitule }}</option>
                                            @else
                                                <option value="{{ $obj_plan_strategique->id }}">{{ $obj_plan_strategique->intitule }}</option>
                                                
                                            @endif
                                        @empty
                                            
                                        @endforelse
                                    </select>

                                    @error('objectif_plan_strategique_structure_id')
                                    <span class="invalid-feedback" role="alert">
                                      <strong>{{ $message }}</strong>
                                    </span>
                                  @enderror
                                </div>


                                <div class="form-group col-12 col-sm-6 col-md-6">       
                                    <label class="form-control-label gras" for="partenaires_impliques">Sélectionner les partenaires impliqués de ce projet</label>

                                    <select name="partenaires_impliques[]" id="partenaires_impliques" data-live-search="true" multiple  class=" selectpicker show-tick form-control @error('partenaires_impliques') is-invalid @enderror" >
                                        {{-- <option value="">sélectionner le ou les partenaires</option> --}}

                                        @php
                                            $list_partenaires_accord = (session()->has("partenaires_accord_projet")?session()->get("partenaires_accord_projet"):[]);
                                            $partenaires_impliques = old("partenaires_impliques")??explode(",",$projet->partenaires_impliques)??[];


                                        @endphp

                                        @forelse ($list_partenaires_accord as $key=>$partenaire)
                                            
                                            @if (in_array($partenaire->id,$partenaires_impliques??[]))
                                                <option value="{{ $partenaire->id }}" selected>{{ $partenaire->nom_structure }}</option>
                                            @else
                                                <option value="{{ $partenaire->id }}">{{ $partenaire->nom_structure }}</option>
                                            @endif
                                        @empty
                                            
                                        @endforelse
                                    </select>

                                    @error('partenaires_impliques')
                                    <span class="invalid-feedback" role="alert">
                                      <strong>{{ $message }}</strong>
                                    </span>
                                  @enderror
                                </div>

                            <fieldset class="col-12">

                                <legend>Autres informations</legend>

                                <div class="row">

                                
                                    <div class="form-group col-12 ">       
                                        <label class="form-control-label gras">Objectif global du projet</label>

                                        @php
                                            $objectif_global = old("objectif_global")??$projet->objectif_global??"";
                                        @endphp
                                        
                                        <textarea name="objectif_global" id="objectif_global" class="form-control zone_texte" cols="30" rows="10" maxlength="500" placeholder="500 caractères aux maximum">{{ $objectif_global }}</textarea>

                                        @error('objectif_global')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group col-12 ">       
                                        <label class="form-control-label gras">Description du projet</label>

                                        @php
                                            $description_projet = old("description_projet")??$projet->description_projet??"";
                                        @endphp
                                        <textarea name="description_projet" id="description_projet" class=" summernote form-control zone_texte" cols="30" rows="10" placeholder="">{{ $description_projet }}</textarea>

                                        @error('description_projet')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>


                                    {{-- <div class="form-group col-12 col-sm-6 ">       
                                        <label class="form-control-label gras">La carte potentielle de financement ce projet</label>

                                        @php
                                            $carte_potentiel_financement = old("carte_potentiel_financement")??$projet->carte_potentiel_financement??"";
                                        @endphp
                                    <input type="text" value="{{ $carte_potentiel_financement }}" placeholder="La carte potentielle de financement ce projet" id="carte_potentiel_financement" name="carte_potentiel_financement" class="form-control @error('carte_potentiel_financement') is-invalid @enderror">
                                    
                                        @error('carte_potentiel_financement')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div> --}}


                                    <div class="form-group col-12 col-sm-12 ">       
                                        <label class="form-control-label gras">Coût global du projet</label>

                                        @php
                                            $cout_global = old("cout_global")??$projet->cout_global??0.00;
                                        @endphp

                                        <div class="input-group">

                                            <input type="number" value="{{ $cout_global }}"  step="1000"   aria-label="Montant CFA" placeholder="Le coût global du projet" id="cout_global" name="cout_global" class="form-control @error('cout_global') is-invalid @enderror">
                                            
                                            <div class="input-group-append">
                                                <span class="input-group-text">F CFA</span>
                                            </div>
                                        </div>

                                        @error('cout_global')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>

                            </fieldset>


                            <fieldset class="col-12">

                                <legend>Les objectifs spécifiques du projet</legend>

                                <div class="row mt-3">

                                    <div class="col-12 col-sm-6">

                                        <a href="#" class="btn btn-outline-warning" id="specifier-objectif-specifique">
                                            <i class="fa fa-plus-circle">&nbsp;</i> Renseigner la liste des objectifs spécifiques
                                        </a>
                                    </div>


                                    <div class="col-12 mt-4" id="zone_objectifs_specifiques">

                                        @if (session()->has("list_objectifs_specifiques"))
                                    
                                        @php
                                            $compteur=1;
                                        @endphp

                                        <ul class=" ma-liste">
                                                @forelse (session()->get("list_objectifs_specifiques") as $objectif)
                                                    
                                                        <li>
                                                            <a href="#">{{ $objectif }}</a>
                                                        </li>
                                                @empty
                                                    
                                                @endforelse

                                            </ul>
        
                                        @endif
                                    </div>
                                </div>
                            </fieldset>


                            <fieldset class="col-12">

                                <legend>Les résultats attendus du projet</legend>

                                <div class="row mt-3">

                                    <div class="col-12 col-sm-6">

                                        <a href="#" class="btn btn-outline-warning" id="specifier-resultats-attendus">
                                            <i class="fa fa-plus-circle">&nbsp;</i> Renseigner la liste des résultats attendus
                                        </a>
                                    </div>


                                    <div class="col-12 mt-4" id="zone_resultats_attendus">

                                        @if (session()->has("list_resultats_attendus"))
                                    
                                        @php
                                            $compteur=1;
                                        @endphp

                                        <ul class=" ma-liste">
                                                @forelse (session()->get("list_resultats_attendus") as $resultat)
                                                    
                                                        <li>
                                                            <a href="#">{{ $resultat }}</a>
                                                        </li>
                                                @empty
                                                    
                                                @endforelse

                                            </ul>
        
                                        @endif
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset class="col-12 mt-3">

                                <legend>Zones d'intervention du projet</legend>

                                <div class="row">

                                    <div class="form-group col-12 col-sm-6 col-md-6">       
                                        <label class="form-control-label gras">Pays d'Intervention</label>

                                        <select name="pays[]" id="pays" data-live-search="true"  multiple class=" selectpicker show-tick form-control @error('pays') is-invalid @enderror" >

                                            @php
                                                $pays_projet = [];

                                                if(old("pays")){

                                                    $pays_projet = old("pays");
                                                }elseif ($projet->zone_pays) {

                                                    $pays_projet = $projet->zone_pays;
                                                }
                                                
                                            @endphp

                                            @forelse ($list_pays_all as $key=>$pays)
                                                
                                                @if (in_array($pays->id, $pays_projet) )
                                                    
                                                    <option value="{{ $pays->id }}" selected>{{ $pays->nom_pays }}</option>
                                                @else
                                                    <option value="{{ $pays->id }}">{{ $pays->nom_pays }}</option>
                                                @endif
                                            @empty
                                                
                                            @endforelse
                                        </select>

                                        @error('pays')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>


                                    <div class="form-group col-12 col-sm-6 col-md-6">       
                                        <label class="form-control-label gras">Départements</label>

                                        <select name="departements[]" id="departements" data-live-search="true"  multiple class=" selectpicker show-tick form-control @error('departements') is-invalid @enderror" >

                                            @php
                                                $departements = old("departements")??$projet->zone_departements??[];
                                            @endphp

                                            @forelse ($list_departements as $key=>$departement)
                                                
                                                @if (in_array($departement->id, $departements) )
                                                    
                                                    <option value="{{ $departement->id }}" selected>{{ $departement->nom_departement }}</option>
                                                @else
                                                    <option value="{{ $departement->id }}">{{ $departement->nom_departement }}</option>
                                                @endif
                                            @empty
                                                
                                            @endforelse
                                        </select>

                                        @error('departements')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>


                                    <div class="form-group col-12 col-sm-6 col-md-6">       
                                        <label class="form-control-label gras">Communes</label>

                                        <select name="communes[]" id="communes" data-live-search="true"  multiple class=" selectpicker show-tick form-control @error('communes') is-invalid @enderror" >
                                            {{-- <option value="">Sélectionner la ou les commune(s)</option> --}}

                                            @php
                                                $communes = old("communes")??$projet->zone_communes??[];
                                            @endphp

                                            @forelse ($list_communes_departements as $key=>$communes_departement)
                                                
                                                <optgroup label="Département  : {{ $communes_departement->nom_departement }}">
                                                    @forelse ($communes_departement->communes()->get() as $commune)
                                                        

                                                        @if (in_array($commune->id, $communes) )
                                                            
                                                        <option value="{{ $commune->id }}" selected>{{ $commune->nom_commune }}</option>
                                                        @else
                                                            <option value="{{ $commune->id }}">{{ $commune->nom_commune }}</option>
                                                            
                                                        @endif

                                                    @empty
                                                        
                                                    @endforelse
                                            </optgroup>
                                                
                                            @empty
                                                
                                            @endforelse
                                        </select>

                                        @error('communes')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                    


                                    <div class="form-group col-12 col-sm-6 col-md-6">       
                                        <label class="form-control-label gras">Arrondissements</label>

                                        <select name="arrondissements[]" id="arrondissements" data-live-search="true"  multiple class=" selectpicker show-tick form-control @error('arrondissements') is-invalid @enderror" >
                                        
                                            @php
                                                $arrondissements = old("arrondissements")??$projet->zone_arrondissements??[];
                                            @endphp

                                            @forelse ($list_arrondissements_commune as $key=>$commune_arrondissement)
                                                

                                                <optgroup label=" Commune : {{ $commune_arrondissement->nom_commune }}">

                                              
                                                @forelse ($commune_arrondissement->arrondissements()->get() as $arrondissement)
                                                    
                                                    @if (in_array($arrondissement->id, $arrondissements) )
                                                        
                                                    <option value="{{ $arrondissement->id }}" selected>{{ $arrondissement->nom_arrondissement }}</option>
                                                    @else
                                                        <option value="{{ $arrondissement->id }}">{{ $arrondissement->nom_arrondissement }}</option>
                                                        
                                                    @endif
                                                @empty
                                                    
                                                @endforelse

                                            </optgroup>

                                                
                                            @empty
                                                
                                            @endforelse
                                        </select>

                                        @error('arrondissements')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>



                                    <div class="form-group col-12 col-sm-6 col-md-6">       
                                        <label class="form-control-label gras">Villages</label>

                                        <select name="villages[]" id="villages" data-live-search="true"  multiple class=" selectpicker show-tick form-control @error('villages') is-invalid @enderror" >
                                        
                                            @php
                                                $villages = old("villages")??$projet->zone_villages??[];
                                            @endphp

                                            @forelse ($list_villages_arrondissement as $key=>$arrondissement_village)
                                                

                                                <optgroup label="Arrondissement : {{ $arrondissement_village->nom_arrondissement }}">

                                                @forelse ($arrondissement_village->villages()->get() as $village)
                                                    
                                                    @if (in_array($village->id, $villages) )
                                                        
                                                    <option value="{{ $village->id }}" selected>{{ $village->nom_village }}</option>
                                                    @else
                                                        <option value="{{ $village->id }}">{{ $village->nom_village }}</option>
                                                    @endif

                                                @empty
                                                    
                                                @endforelse
                                            </optgroup>

                                                
                                            @empty
                                                
                                            @endforelse
                                        </select>

                                        @error('villages')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>

                                </fieldset>




                                <fieldset class="col-12 mt-3">

                                    <legend>Répartition du coût global du projet</legend>
    
                                 
                                    <div class="row" id="zone_repartition_cout">

                                        @if (session()->has("partenaire_beninois_accord"))
                                            
                                            <div class="col-12 col-sm-6 form-group ">
                                            <label for="partenaire_beninois">Partenaire béninois</label> 
                                            <input type="text" readonly value="{{ session()->get("partenaire_beninois_accord")->nom_structure }}" class="form-control"/>
                                                <input type='hidden' name='partenaire_beninois_accord' value="{{ session()->get("partenaire_beninois_accord")->id }}"/>
                                            </div>

                                            <div class='col-12 col-sm-6 form-group '>
                                                <label for='partenaire_beninois'>Part de l'institution (Pays)</label>
                                                <div class='input-group'>
                                                    <input type='number' name='part_partenaire_beninois' value='{{ session()->get("part_partenaire_beninois")??0 }}' class='form-control'/>
                                                    <div class='input-group-append'>
                                                        <span class='input-group-text'>F CFA</span>
                                                    </div>
                                                </div>
                                            </div>

                                        @endif


                                        @if (session()->has("list_partenaires_accord_repartition_couts"))

                                            @php
                                                $compteur = 0;

                                                $parts_partenaires = old("parts")?? session()->get('parts_partenaires')??[];
                                            @endphp

                                            @forelse (session()->get("list_partenaires_accord_repartition_couts") as $partenaire)
                                                
                                            <div class="col-12 col-sm-6 form-group ">
                                                <label for="">Partenaire {{ $compteur+1 }}</label> 
                                                <input type="text" readonly value="{{ $partenaire->nom_structure }}" class="form-control"/>
                                                    <input type='hidden' name='partenaires[]' value="{{ $partenaire->id }}"/>
                                                </div>
    
                                                <div class='col-12 col-sm-6 form-group '>
                                                    <label for=''>Part du partenaire {{ $compteur+1 }}</label>
                                                    <div class='input-group'>
                                                        <input type='number' name='parts[]' value='{{ $parts_partenaires[$compteur] ?? 0}}' class='form-control'/>
                                                        <div class='input-group-append'>
                                                            <span class='input-group-text'>F CFA</span>
                                                        </div>
                                                    </div>
                                                </div>


                                                @php
                                                    $compteur++;
                                                @endphp
                                            @empty
                                                
                                            @endforelse
                                            
                                        @endif


                                        <div class="col-12 col-sm-6 form-group ">
                                            <label for="">Besoin de financement </label> 
                                            <input type="text" readonly value="Part du besoin en financement" class="form-control"/>
                                                <input type='hidden' name='besoin_financement' value="Besoin en financement"/>
                                            </div>

                                            <div class='col-12 col-sm-6 form-group '>
                                                <label for=''>Montant</label>
                                                <div class='input-group'>
                                                    <input type='number' name='part_besoin_en_financement' value='{{ session()->get("part_besoin_en_financement")??0 }}' class='form-control'/>
                                                    <div class='input-group-append'>
                                                        <span class='input-group-text'>F CFA</span>
                                                    </div>
                                                </div>
                                            </div>



                                    </div>
                                </fieldset>





                            </div>

                            <div class="form-group">       
                                <button type="submit" value="Signin" class="btn btn-primary">
                                    <i class="fa fa-plus-circle">&nbsp;</i> Enregistrer le projet
                                </button>
                                <a  href="{{ route("effacerToutLeFormulaire") }}" class="btn btn-danger">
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