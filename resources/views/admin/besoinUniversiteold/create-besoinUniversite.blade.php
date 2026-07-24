@extends('admin.index')


@php
    $action=route("besoinUniv.store");
    $method="POST";

    if($besoinuniv->id){

        $action=route("besoinUniv.update",$besoinuniv->id);
        $method="PUT";
    }
@endphp

@section('header-title')
    Enregistrer ou modifier un besoin université
@endsection


@section('title')
    Enregistrer ou modifier un besoin université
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

                  <a href="{{ route("besoinUniv.index") }}" class="btn btn-primary">Retour</a>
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
                        <p>Veillez à fournir des informations bien correctes sur les besoins des universités.</p>

                        <form action="{{ $action }}" method="POST">
                            @csrf

                            <input type="hidden" name="_method" value="{{ $method }}"/>
                            {{--  <input type="hidden" name="id" value="{{ $partenaire->id??"" }}"/>  --}}
                            {{-- <input type="hidden" name="slug" value="{{ old("slug")??$partenaire->slug??"" }}" class="slug-element"/> --}}


                            <div class="row">
                                <div class="form-group col-12 col-sm-6 col-md-6">
                                    <label class="form-control-label">Université</label>

                                    @php
                                         $partenaire_actuel = old("partenaire_id")??$besoinuniv->partenaire_id??"";
                                    @endphp
                                    <select name="partenaire_id" id="partenaire_id" class="form-control  @error('partenaire_id') is-invalid @enderror">
                                        <option value="">Sélectionner une université</option>


                                        @forelse ($all_partenaires as $partn)

                                            @if ($partenaire_actuel == $partn->id)
                                                <option value="{{ $partn->id }}" selected>{{ $partn->sigle }}</option>
                                            @else
                                                <option value="{{ $partn->id }}">{{ $partn->sigle}}</option>
                                            @endif
                                        @empty

                                        @endforelse

                                    </select>

                                    @error('partenaire_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>

                                  @enderror
                                </div>

                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label">Domaine de formations</label>
                                    {{-- <input type="text" value="{{ old("domaine_formation")??$besoinuniv->domaine_formation??"" }}" name="domaine_formation" id="domaine_formation" placeholder="" class="form-control  @error('domaine_formation') is-invalid @enderror"> --}}
                                    <textarea  name="domaine_formation" id="domaine_formation" id="domaine_formation" class="form-control  @error('domaine_formation') is-invalid @enderror">{{ old("domaine_formation")??$besoinuniv->domaine_formation??"" }}</textarea>
                                    @error('domaine_formation')
                                    <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                </div>
                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label">Domaine recherche</label>
                                    {{-- <input type="text" value="{{ old("domaine_formation")??$besoinuniv->domaine_formation??"" }}" name="domaine_formation" id="domaine_formation" placeholder="" class="form-control  @error('domaine_formation') is-invalid @enderror"> --}}
                                    <textarea  name="domaine_recherche" id="domaine_recherche" id="domaine_recherche" class="form-control  @error('domaine_recherche') is-invalid @enderror">{{ old("domaine_recherche")??$besoinuniv->domaine_recherche??"" }}</textarea>
                                    @error('domaine_recherche')
                                    <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                </div>
                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label">Domaine NTIC</label>
                                    {{-- <input type="text" value="{{ old("domaine_formation")??$besoinuniv->domaine_formation??"" }}" name="domaine_formation" id="domaine_formation" placeholder="" class="form-control  @error('domaine_formation') is-invalid @enderror"> --}}
                                    <textarea  name="domaine_ntic" id="domaine_ntic" id="domaine_ntic" class="form-control  @error('domaine_ntic') is-invalid @enderror">{{ old("domaine_formation")??$besoinuniv->domaine_ntic??"" }}</textarea>
                                    @error('domaine_ntic')
                                    <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                </div>
                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label">Universités Béninoises</label>
                                    {{-- <input type="text" value="{{ old("domaine_formation")??$besoinuniv->domaine_formation??"" }}" name="domaine_formation" id="domaine_formation" placeholder="" class="form-control  @error('domaine_formation') is-invalid @enderror"> --}}
                                    <textarea  name="universites_beninoises" id="universites_beninoises" id="universites_beninoises" class="form-control  @error('universites_beninoises') is-invalid @enderror">{{ old("universites_beninoises")??$besoinuniv->universites_beninoises??"" }}</textarea>
                                    @error('universites_beninoises')
                                    <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                </div>
                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label">Autres Universités Béninoises</label>
                                    {{-- <input type="text" value="{{ old("domaine_formation")??$besoinuniv->domaine_formation??"" }}" name="domaine_formation" id="domaine_formation" placeholder="" class="form-control  @error('domaine_formation') is-invalid @enderror"> --}}
                                    <textarea  name="autres_universites_beninoises" id="autres_universites_beninoises" placeholder="autres universités béninoises" id="autres_universites_beninoises" class="form-control  @error('autres_universites_beninoises') is-invalid @enderror">{{ old("autres_universites_beninoises")??$besoinuniv->autres_universites_beninoises??"" }}</textarea>
                                    @error('autres_universites_beninoises')
                                    <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                </div>
                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label"> Universités Africaines</label>
                                    {{-- <input type="text" value="{{ old("domaine_formation")??$besoinuniv->domaine_formation??"" }}" name="domaine_formation" id="domaine_formation" placeholder="" class="form-control  @error('domaine_formation') is-invalid @enderror"> --}}
                                    <textarea  name="universites_africaines" id="universites_africaines" placeholder="" id="universites_africaines" class="form-control  @error('universites_africaines') is-invalid @enderror">{{ old("universites_africaines")??$besoinuniv->universites_africaines??"" }}</textarea>
                                    @error('universites_africaines')
                                    <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                </div>
                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label"> Universités Américaines </label>
                                    {{-- <input type="text" value="{{ old("domaine_formation")??$besoinuniv->domaine_formation??"" }}" name="domaine_formation" id="domaine_formation" placeholder="" class="form-control  @error('domaine_formation') is-invalid @enderror"> --}}
                                    <textarea  name="universites_americaines" id="universites_americaines" placeholder="autres " id="universites_americaines" class="form-control  @error('universites_americaines') is-invalid @enderror">{{ old("universites_americaines")??$besoinuniv->universites_americaines??"" }}</textarea>
                                    @error('universites_americaines')
                                    <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                </div>
                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label"> Universités Européennes </label>
                                    {{-- <input type="text" value="{{ old("domaine_formation")??$besoinuniv->domaine_formation??"" }}" name="domaine_formation" id="domaine_formation" placeholder="" class="form-control  @error('domaine_formation') is-invalid @enderror"> --}}
                                    <textarea  name="universites_europennes" id="universites_europennes" placeholder="autres " id="universites_europennes" class="form-control  @error('universites_europennes') is-invalid @enderror">{{ old("universites_europennes")??$besoinuniv->universites_europennes??"" }}</textarea>
                                    @error('universites_europennes')
                                    <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                </div>
                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label"> Universités japonaises</label>
                                    {{-- <input type="text" value="{{ old("domaine_formation")??$besoinuniv->domaine_formation??"" }}" name="domaine_formation" id="domaine_formation" placeholder="" class="form-control  @error('domaine_formation') is-invalid @enderror"> --}}
                                    <textarea  name="universites_japonaises" id="universites_japonaises" placeholder="autres " id="universites_japonaises" class="form-control  @error('universites_japonaises') is-invalid @enderror">{{ old("")??$besoinuniv->universites_japonaises??"" }}</textarea>
                                    @error('universites_japonaises')
                                    <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                </div>
                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label"> Universités chinoises </label>
                                    {{-- <input type="text" value="{{ old("domaine_formation")??$besoinuniv->domaine_formation??"" }}" name="domaine_formation" id="domaine_formation" placeholder="" class="form-control  @error('domaine_formation') is-invalid @enderror"> --}}
                                    <textarea  name="universites_chinoises" id="universites_chinoises" placeholder="autres " id="universites_chinoises" class="form-control  @error('universites_chinoises') is-invalid @enderror">{{ old("universites_chinoises")??$besoinuniv->universites_chinoises??"" }}</textarea>
                                    @error('universites_chinoises')
                                    <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                </div>
                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label">Autres Universités asitiques </label>
                                    {{-- <input type="text" value="{{ old("domaine_formation")??$besoinuniv->domaine_formation??"" }}" name="domaine_formation" id="domaine_formation" placeholder="" class="form-control  @error('domaine_formation') is-invalid @enderror"> --}}
                                    <textarea  name="autres_universites_asiatiques" id="autres_universites_asiatiques" placeholder="autres universités Béninoises " id="autres_universites_asiatiques" class="form-control  @error('autres_universites_asiatiques') is-invalid @enderror">{{ old("autres_universites_asiatiques")??$besoinuniv->autres_universites_asiatiques??"" }}</textarea>
                                    @error('autres_universites_asiatiques')
                                    <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                </div>
                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label">Institutions non universitaires</label>
                                    {{-- <input type="text" value="{{ old("domaine_formation")??$besoinuniv->domaine_formation??"" }}" name="domaine_formation" id="domaine_formation" placeholder="" class="form-control  @error('domaine_formation') is-invalid @enderror"> --}}
                                    <textarea  name="institutions_non_universitaires" id="institutions_non_universitaires" placeholder="Institutions non universitaires" id="institutions_non_universitaires" class="form-control  @error('institutions_non_universitaires') is-invalid @enderror">{{ old("institutions_non_universitaires")??$besoinuniv->institutions_non_universitaires??"" }}</textarea>
                                    @error('institutions_non_universitaires')
                                    <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                </div>
                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label">Institutions non universitaires</label>
                                    {{-- <input type="text" value="{{ old("domaine_formation")??$besoinuniv->domaine_formation??"" }}" name="domaine_formation" id="domaine_formation" placeholder="" class="form-control  @error('domaine_formation') is-invalid @enderror"> --}}
                                    <textarea  name="institutions_non_universitaires" id="institutions_non_universitaires" placeholder="Institutions non universitaires" id="institutions_non_universitaires" class="form-control  @error('institutions_non_universitaires') is-invalid @enderror">{{ old("institutions_non_universitaires")??$besoinuniv->institutions_non_universitaires??"" }}</textarea>
                                    @error('institutions_non_universitaires')
                                    <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                </div>
                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label">Avis domaines prioritaires cooperation</label>
                                    {{-- <input type="text" value="{{ old("domaine_formation")??$besoinuniv->domaine_formation??"" }}" name="domaine_formation" id="domaine_formation" placeholder="" class="form-control  @error('domaine_formation') is-invalid @enderror"> --}}
                                    <textarea  name="avis_domaines_prioritaires_cooperation" id="avis_domaines_prioritaires_cooperation" placeholder="avis domaines prioritaires cooperation" id="avis_domaines_prioritaires_cooperation" class="form-control  @error('avis_domaines_prioritaires_cooperation') is-invalid @enderror">{{ old("avis_domaines_prioritaires_cooperation")??$besoinuniv->avis_domaines_prioritaires_cooperation??"" }}</textarea>
                                    @error('avis_domaines_prioritaires_cooperation')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="form-group col-12 col-sm-6 col-md-6 ">
                                    <label class="form-control-label">Actions majeures à entreprendre</label>
                                    {{-- <input type="text" value="{{ old("domaine_formation")??$besoinuniv->domaine_formation??"" }}" name="domaine_formation" id="domaine_formation" placeholder="" class="form-control  @error('domaine_formation') is-invalid @enderror"> --}}
                                    <textarea  name="actions_majeures_entreprendre" id="actions_majeures_entreprendre" placeholder="Actions majeures à entreprendre" id="actions_majeures_entreprendre" class="form-control  @error('actions_majeures_entreprendre') is-invalid @enderror">{{ old("actions_majeures_entreprendre")??$besoinuniv->actions_majeures_entreprendre??"" }}</textarea>
                                    @error('actions_majeures_entreprendre')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>






                            </div>
                        <div class="form-group">
                            <button type="submit" value="Signin" class="btn btn-primary">
                                <i class="fa fa-plus-circle">&nbsp;</i> Enregistrer le partenaire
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
