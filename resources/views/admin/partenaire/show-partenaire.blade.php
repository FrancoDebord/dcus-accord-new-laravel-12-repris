@extends('admin.index')

@section('header-title')
    Visualisation des infos sur les universités, structures partenaires et organismes indépendants
@endsection
@section('title')
    Visualisation des infos sur les universités, structures partenaires et organismes indépendants
@endsection


@section('content')
    
    <section class="section-bg">

        <div class="container-fluid">

            <div class="row mb-2 mtop-20">
                <div class="col-12">

                  <a href="{{ route("partenaire.index") }}" class="btn btn-primary">Retour</a>
                </div>
            </div>

		  @php 
		  			$id_universites_couvertes_array = Auth::user()->id_universites_couvertes_array();
					
		  @endphp
		  
            <div class="row">
                <div class="col-12">
                    <div class="card">

                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Informations d la structure</h3>
                        </div>

                        <div class="card-body">

                            <div class="row">


                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Nom de la structure : </h4>  
                                    {{ $partenaire->nom_structure }}

                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Sigle : </h4>  
                                    {{ $partenaire->sigle }}

                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Téléphone : </h4>  
                                    {{ $partenaire->tel }}

                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Email : </h4>  
                                    {{ $partenaire->email }}

                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Pays : </h4>  
                                    {{ $partenaire->pays->nom_pays }}

                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Statut : </h4>  
                                    {{ ucfirst($partenaire->statut) }}

                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Type partenaire : </h4>  
                                    {{ ucfirst($partenaire->type_partenaire) }}

                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Etat de l'agrément : </h4>  
                                    {{ ucfirst($partenaire->agree) }}

                                </div>


                                <div class="col-12 mt-3">


                                    @if (Auth::user()->isAuthorized('partenaires', 'edit') && (Auth::user()->user_creator==Auth::user()->id || Auth::user()->user_type != "simple"   || in_array($partenaire->id, $id_universites_couvertes_array) ))

                                        <a href="{{ route("partenaire.edit",$partenaire->id) }}" class="btn btn-primary">
                                            <i class="fa fa-edit">&nbsp;</i> Editer
                                        </a>

                                    @endif


                                    @if (Auth::user()->isAuthorized('partenaires', 'delete') && (Auth::user()->user_creator==Auth::user()->id || Auth::user()->user_type != "simple"   || in_array($partenaire->id, $id_universites_couvertes_array) ))

                                        <a href="#" class="btn btn-danger btn-supprimer-partenaire" data-id-partenaire="{{ $partenaire->id }}">
                                            <i class="fa fa-trash">&nbsp;</i> Supprimer cette structure
                                        </a>

                                    @endif


                                    @if (Auth::user()->isAuthorized('structure_affiliee_partenaire', 'create') && (Auth::user()->user_creator==Auth::user()->id || Auth::user()->user_type != "simple"   || in_array($partenaire->id, $id_universites_couvertes_array) ))

                                    <a href="{{ route("partenaire.create", ["partenaire_parent"=>$partenaire->id]) }}" class="btn btn-outline-info" data-id-partenaire="{{ $partenaire->id }}">
                                        <i class="fa fa-plus-circle">&nbsp;</i> Ajouter un établissement à cette structure</a>

                                        {{-- <a href="{{ route("structure-partenaire.create",["id_partenaire"=>$partenaire->id4]) }}" class="btn btn-outline-info" data-id-partenaire="{{ $partenaire->id }}">
                                            <i class="fa fa-plus-circle">&nbsp;</i> Ajouter un établissement à cette structure
                                        </a> --}}
                                    @endif


                                </div>
                            </div>


                        </div>
                    </div>
                </div>

                    
            </div>

            <section class="row dashboard-counts no-padding-bottom mtop-40">
                <div class="container-fluid">
                  <div class="row bg-white has-shadow">
                    <!-- Item -->
                    <div class="col-xl-6 col-sm-6">
                      <div class="item d-flex align-items-center">
                        <div class="icon bg-violet"><i class="fa fa-university"></i></div>
                        <div class="title"><span>Nombre de <br>structures affiliées</span>
                          <div class="progress">
                            <div role="progressbar" style="width: 25%; height: 4px;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100" class="progress-bar bg-violet"></div>
                          </div>
                        </div>
                        <div class="number"><strong>{{ count($list_structures_affiliees) }}</strong></div>
                      </div>
                    </div>
                    <!-- Item -->
                    <div class="col-xl-6 col-sm-6">
                      <div class="item d-flex align-items-center">
                        <div class="icon bg-red"><i class="fa fa-university"></i></div>
                        <div class="title"><span>Nombre <br>d'accords avec ce partenaire</span>
                          <div class="progress">
                            <div role="progressbar" style="width: 70%; height: 4px;" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100" class="progress-bar bg-red"></div>
                          </div>
                        </div>
                        
                        <div class="number"><strong>{{ $accords_cooperation_impliques->count() }}</strong></div>
                      </div>
                    </div>
                    
                  </div>
                </div>
              </section>



              <div class="row mt-4">
                
                
                <div class="col-12 col-sm-12 col-md-12 ">
                    <div class="card">

                        {{-- <div class="card-close">
                            <div class="dropdown">
                                <button type="button" id="closeCard1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-ellipsis-v"></i></button>
                                <div aria-labelledby="closeCard1" class="dropdown-menu dropdown-menu-right has-shadow"><a href="#" class="dropdown-item remove"> <i class="fa fa-times"></i>Close</a><a href="#" class="dropdown-item edit"> <i class="fa fa-gear"></i>Edit</a></div>
                            </div>
                        </div> --}}

                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Liste des structures affiliées</h3>
                          </div>

                          <div class="card-body">

                            <div class="row">

                                @forelse ($list_structures_affiliees as $structure)
                                    
                                <div class="col-12 col-sm-12 col-md-6 mt-2">

                                    @if (Auth::user()->isAuthorized('structure_affiliee_partenaire', 'read'))

                                    <a href="{{ route("structure-partenaire.show",$structure->id) }}" >{{ $structure->nom_structure }}</a>
                                    {{-- <a href="{{ route("structure-partenaire.show",$structure->id) }}" >{{ $structure->nom_structure }}</a> --}}
                                    @endif
                                </div>
                                @empty
                                    <div class="col-6 offset-3">
                                        <p class="alert alert-info text-center">
                                            Aucune structure n'est affiliée à ce partenaire
                                        </p>
                                    </div>
                                @endforelse
                                <div class="col-12 mt-3">

                                    @if (Auth::user()->isAuthorized('structure_affiliee_partenaire', 'create') && (Auth::user()->user_creator==Auth::user()->id || Auth::user()->user_type != "simple"   || in_array($partenaire->id, $id_universites_couvertes_array) ))

                                        {{-- <a href="{{ route("structure-partenaire.create", ["id_partenaire"=>$partenaire->id]) }}" class="btn btn-outline-info" data-id-partenaire="{{ $partenaire->id }}">
                                            <i class="fa fa-plus-circle">&nbsp;</i> Ajouter une nouvelle structure</a> --}}
                                        <a href="{{ route("partenaire.create", ["partenaire_parent"=>$partenaire->id]) }}" class="btn btn-outline-info" data-id-partenaire="{{ $partenaire->id }}">
                                            <i class="fa fa-plus-circle">&nbsp;</i> Ajouter une nouvelle structure</a>
                                    @endif
                                    

                                </div>
                            </div>

                        </div>
                    </div>
                </div>



                    {{--  les accords de cooperation impliqués  --}}

                    <div class="col-12 col-sm-12 col-md-12" id="list-accord">
                        <div class="card">
    
                            {{-- <div class="card-close">
                                <div class="dropdown">
                                    <button type="button" id="closeCard1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-ellipsis-v"></i></button>
                                    <div aria-labelledby="closeCard1" class="dropdown-menu dropdown-menu-right has-shadow"><a href="#" class="dropdown-item remove"> <i class="fa fa-times"></i>Close</a><a href="#" class="dropdown-item edit"> <i class="fa fa-gear"></i>Edit</a></div>
                                </div>
                            </div> --}}
    
                            <div class="card-header d-flex align-items-center">
                                <h3 class="h4">Liste des accords concernant ce partenaire</h3>
                              </div>
    
                              <div class="card-body">
    
                                <div class="row">
    
                                    @forelse ($accords_cooperation_impliques as $accord_cooperation)
                                        
                                    <div class="col-12 col-sm-12 col-md-6 mt-2">
    
                                        @if (Auth::user()->isAuthorized('accord_cooperation', 'read'))

                                            <a href="{{ route("accord-cooperation.show", $accord_cooperation->id) }}" >{{ $accord_cooperation->intitule }}</a>
                                        @endif
                                    </div>
                                    @empty
                                        <div class="col-6 offset-3">
                                            <p class="alert alert-info text-center">
                                                Aucun accord pour le moment avec ce partenaire
                                            </p>
                                        </div>
                                    @endforelse
                                    <div class="col-12 mt-3 text-center">
    
                                            {{ $accords_cooperation_impliques->fragment("list-accord")->links() }}
                                    </div>
                                </div>
    
                              </div>
                        </div>
                    </div>

                    <div class="col-12 mt-3">

                        @if (Auth::user()->isAuthorized('partenaires', 'create'))

                            <a href="{{ route("partenaire.create") }}" class="btn btn-outline-primary">
                                <i class="fa fa-user-plus">&nbsp;</i> Ajouter un nouveau partenaire
                            </a>

                        @endif
                    </div>


            </div>
        </div>
    </section>
@endsection