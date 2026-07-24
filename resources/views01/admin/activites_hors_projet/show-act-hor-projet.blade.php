@extends('admin.index')

@section('header-title')
    Visualisation des informations sur les activités hors projet
@endsection


@section('content')

    <section class="section-bg">

        <div class="container-fluid">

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
                            <h3 class="h4">Informations relatives à l'activité hors projet</h3>
                        </div>

                        <div class="card-body">

                            <div class="row">


                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Nom de lactivité hors projet : </h4>
                                    {{ $activiteHorsProjet->intitule_activite }}

                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Objectif : </h4>
                                    {{ $activiteHorsProjet->objectif_activite }}

                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Date activité : </h4>
                                    {{ $activiteHorsProjet->date_activite }}

                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Lieu : </h4>
                                    {{ $activiteHorsProjet->lieu_activite }}

                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Communication : </h4>
                                    {{ $activiteHorsProjet->communication }}

                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Resultats : </h4>
                                    {{ ($activiteHorsProjet->resultats) }}

                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Montant : </h4>
                                    {{ ucfirst($activiteHorsProjet->montant) }}

                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Budget financement: </h4>
                                    {{ ucfirst($activiteHorsProjet->budget_financement) }}

                                </div>
                                <div class="col-12 col-sm-6 col-md-4 mt-3">
                                    <h4>Présidé par: </h4>
                                    @forelse ($president as $key=>$value)
                                        {{ $value->nom_complet }}
                                    @empty

                                    @endforelse
                                    {{-- {{ ($activiteHorsProjet->preside_par) }} --}}
                                    {{-- {{ ($president) }} --}}

                                </div>


                                <div class="col-12 mt-3">


                                    @if (Auth::user()->isAuthorized('activite_hors_projet', 'edit'))
                                        <a href="{{ route("activitehorsprojet.edit",$activiteHorsProjet->id) }}" class="btn btn-primary">
                                            <i class="fa fa-edit">&nbsp;</i> Editer
                                        </a>
                                        
                                    @endif


                                    @if (Auth::user()->isAuthorized('activite_hors_projet', 'delete'))
                                     
                                        <a href="#" class="btn btn-danger btn-supprimer-partenaire" data-id-partenaire="{{ $activiteHorsProjet->id }}">
                                            <i class="fa fa-trash">&nbsp;</i> Supprimer cette activité
                                        </a>

                                    @endif


                                    {{-- <a href="{{ route("structure-partenaire.create") }}" class="btn btn-outline-info" data-id-partenaire="{{ $partenaire->id }}">
                                        <i class="fa fa-plus-circle">&nbsp;</i> Ajouter une structure à ce partenaire</a> --}}

                                </div>
                            </div>


                        </div>
                    </div>
                </div>


            </div>

            {{--debut participants
                <div class="col-12 col-sm-12 col-md-6">
                <div class="card">

                    <div class="card-close">
                        <div class="dropdown">
                            <button type="button" id="closeCard1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-ellipsis-v"></i></button>
                            <div aria-labelledby="closeCard1" class="dropdown-menu dropdown-menu-right has-shadow"><a href="#" class="dropdown-item remove"> <i class="fa fa-times"></i>Close</a><a href="#" class="dropdown-item edit"> <i class="fa fa-gear"></i>Edit</a></div>
                        </div>
                    </div>

                    <div class="card-header d-flex align-items-center">
                        <h3 class="h4">Liste des participants</h3>
                      </div>

                      <div class="card-body">

                        <div class="row">

                            @forelse ($list_partcipants as $participant)

                            <div class="col-12 col-sm-12 col-md-6 mt-2">

                                <a href="#" >{{ $participant->nom_complet }}</a>
                                {{-- <a href="{{ route("structure-partenaire.show",$structure->id) }}" >{{ $structure->nom_structure }}</a> --}}
                            {{--</div>
                            @empty
                                <div class="col-6 offset-3">
                                    <p class="alert alert-info text-center">
                                        Aucun partficipant
                                    </p>
                                </div>
                            @endforelse
                            <div class="col-12 mt-3">

                                <a href="{{ route("structure-partenaire.create") }}" class="btn btn-outline-info" data-id-partenaire="{{ $partenaire->id }}">
                                <a href="#" class="btn btn-outline-info" data-id-partenaire="{{ $nom_complet->id }}">
                                    <i class="fa fa-plus-circle">&nbsp;</i> Ajouter un nouveau participant</a>

                            </div>
                        </div>

                    </div>
                </div>
            </div> fin participants --}}

            {{-- <section class="row dashboard-counts no-padding-bottom mtop-40">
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
                        <div class="number"><strong>{{ $nb_structures_partenaires }}</strong></div>
                      </div>
                    </div>

                  </div>
                </div>
              </section> --}}



            {{-- <div class="row mt-4">


                <div class="col-12 col-sm-12 col-md-6">
                    <div class="card">

                        <div class="card-close">
                            <div class="dropdown">
                                <button type="button" id="closeCard1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-ellipsis-v"></i></button>
                                <div aria-labelledby="closeCard1" class="dropdown-menu dropdown-menu-right has-shadow"><a href="#" class="dropdown-item remove"> <i class="fa fa-times"></i>Close</a><a href="#" class="dropdown-item edit"> <i class="fa fa-gear"></i>Edit</a></div>
                            </div>
                        </div>

                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Liste des structures affiliées</h3>
                          </div>

                          <div class="card-body">

                            <div class="row">

                                @forelse ($list_structures_affiliees as $structure)

                                <div class="col-12 col-sm-12 col-md-6 mt-2">

                                    <a href="{{ route("structure-partenaire.show",$structure->id) }}" >{{ $structure->nom_structure }}</a>
                                </div>
                                @empty
                                    <div class="col-6 offset-3">
                                        <p class="alert alert-info text-center">
                                            Aucune structure n'est affiliée à ce partenaire
                                        </p>
                                    </div>
                                @endforelse
                                <div class="col-12 mt-3">

                                    <a href="{{ route("structure-partenaire.create") }}" class="btn btn-outline-info" data-id-partenaire="{{ $partenaire->id }}">
                                        <i class="fa fa-plus-circle">&nbsp;</i> Ajouter une nouvelle structure</a>

                                </div>
                            </div>

                        </div>
                    </div>
                </div>



                    {{--  les accords de cooperation impliqués  --}}

                   {{-- <div class="col-12 col-sm-12 col-md-6" id="list-accord">
                        <div class="card">

                            <div class="card-close">
                                <div class="dropdown">
                                    <button type="button" id="closeCard1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-ellipsis-v"></i></button>
                                    <div aria-labelledby="closeCard1" class="dropdown-menu dropdown-menu-right has-shadow"><a href="#" class="dropdown-item remove"> <i class="fa fa-times"></i>Close</a><a href="#" class="dropdown-item edit"> <i class="fa fa-gear"></i>Edit</a></div>
                                </div>
                            </div>

                            <div class="card-header d-flex align-items-center">
                                <h3 class="h4">Liste des accords concernant ce partenaire</h3>
                              </div>

                              <div class="card-body">

                                <div class="row">

                                    @forelse ($accords_cooperation_impliques as $accord_cooperation)

                                    <div class="col-12 col-sm-12 col-md-6 mt-2">

                                        <a href="#" >{{ $accord_cooperation->intitule }}</a>
                                    </div>
                                    @empty
                                        <div class="col-6 offset-3">
                                            <p class="alert alert-info text-center">
                                                Aucun accord pour le moment avec ce partenaire
                                            </p>
                                        </div>
                                    @endforelse
                                    <div class="col-12 mt-3">

                                         {{ $accords_cooperation_impliques->fragment("list-accord")->links() }}
                                    </div>
                                </div>

                              </div>
                        </div>
                    </div>

                    <div class="col-12 mt-3">

                        <a href="{{ route("activitehorsprojet.create") }}" class="btn btn-outline-primary">
                            <i class="fa fa-user-plus">&nbsp;</i> Ajouter une nouvelle activité
                        </a>
                    </div>


            </div> --}}
        </div>
    </section>
@endsection
