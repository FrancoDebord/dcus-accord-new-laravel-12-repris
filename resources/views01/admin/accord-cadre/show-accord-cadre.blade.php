@extends('admin.index')

@section('header-title')
    Visualisation des infos sur les accords cadres
@endsection
@section('title')
    Visualisation des infos sur les accords cadres
@endsection


@section('content')
    
    <section class="section-bg">

        <div class="container-fluid">

            <div class="row mb-2 mtop-20">
                <div class="col-12">

                <a href="{{ route("accord-cadre.index") }}" class="btn btn-primary">Retour</a>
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
                            <h3 class="h4">Détails des infos sur l'accord cadre :
                                <span class="badge-warning p-2 lien-intitule-accord">{{ $accordCadre ? $accordCadre->intitule_accord_cadre :" Accord inexistant"}} </span>
                                &nbsp;
                                @if (Auth::user()->isAuthorized('accord_cadre', 'edit'))

                                    <a href="{{ route("accord-cadre.edit",$accordCadre->id) }}" class="btn btn-outline-warning btn-sm btn-edit-intitule-accord "
                                        data-id-accord="{{ $accordCadre->id }}"
                                        data-intitule-accord="{{ $accordCadre->intitule }}" data-toggle="tooltip"
                                        title="modifier l'intitulé de cet accord">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                @endif
                            </h3>
                        </div>

                    
                    </div>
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
                            <h3 class="h4">Informations de l'accord cadre</h3>
                        </div>

                        <div class="card-body">

                            <div class="row">


                                <div class="col-12 col-sm-6 mt-3">
                                    <h4>Intitulé de l'accord : </h4>  
                                    {{ $accordCadre->intitule_accord_cadre }}

                                </div>
                            
                                <div class="col-12 col-sm-6  mt-3">
                                    <h4>Objet de l'accord cadre : </h4> 
                                    <p class="text-justify">
                                        {{ $accordCadre->objectif_accord_cadre }}
                                    </p> 

                                </div>
                                <div class="col-12 col-sm-6  mt-3">
                                    <h4>Résumé de l'accord : </h4>  

                                    <p class="text-justify">
                                    {{ $accordCadre->resume_accord_cadre }}
                                    </p>

                                </div>
                            
                                <div class="col-12 col-sm-6  mt-3">
                                    <h4>Pays/Institution partenaire : </h4>  
                                    {{ ucfirst($accordCadre->partie->intitule??$accordCadre->partie->nom_pays) }}

                                </div>
                            
                            
                            
                                <div class="col-12 col-sm-6  mt-3">
                                    <h4>Document de l'accord  : </h4>  
                                    <a href="{{ asset('files/accord_cadre/'.$accordCadre->document) }}" target="_blank">
                                        {{ asset('files/accord_cadre/'.$accordCadre->document)}}
                                    </a>

                                </div>


                                <div class="col-12 mt-3">

                                    @if (Auth::user()->isAuthorized('accord_cadre', 'edit'))

                                        <a href="{{ route("accord-cadre.edit",$accordCadre->id) }}" class="btn btn-primary">
                                            <i class="fa fa-edit">&nbsp;</i> Editer
                                        </a>
                                    @endif


                                    @if (Auth::user()->isAuthorized('accord_cadre', 'delete'))

                                        <a href="#" class="btn btn-danger btn-supprimer-accord-cadre" data-id-accord-cadre="{{ $accordCadre->id }}">
                                            <i class="fa fa-trash">&nbsp;</i> Supprimer cet accord cadre
                                        </a>

                                    @endif



                                </div>
                            </div>


                        </div>
                    </div>
                </div>

                    
            </div>

        


            <section class="row dashboard-counts no-padding-bottom mtop-40 w-100">
                <div class="container-fluid">
                  <div class="row bg-white has-shadow">
                    <!-- Item -->
                    <div class="col-sm-6 col-lg-12">
                      <div class="item d-flex align-items-center">
                        <div class="icon bg-warning"><i class="fa fa-bus"></i></div>
                        <div class="title"><span>Nombre d'accords <br>de coopération</span>
                          <div class="progress">
                            <div role="progressbar" style="width: 25%; height: 4px;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100" class="progress-bar bg-warning"></div>
                          </div>
                        </div>
                        <div class="number">
                            <strong>{{ $accordCadre->nb_accord_cooperations }} </strong>

                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </section>



              <div class="row mt-3">
                <div class="col-12">
                    <div class="card">

                        <div class="card-close">
                            <div class="dropdown">
                                <button type="button" id="closeCard1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-ellipsis-v"></i></button>
                                <div aria-labelledby="closeCard1" class="dropdown-menu dropdown-menu-right has-shadow"><a href="#" class="dropdown-item remove"> <i class="fa fa-times"></i>Close</a><a href="#" class="dropdown-item edit"> <i class="fa fa-gear"></i>Edit</a></div>
                            </div>
                        </div>

                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4"> Liste des accords de coopérations concernés </h3>
                        </div>

                        <div class="card-body">

                            <div class="row">

                                <div class="col-12">
                            
                                    <ul class="ma-liste row">

                                        @forelse ( $accordCadre->list_accords_cooperation  as $accord_cooperation)
                                            
                                            @if (Auth::user()->isAuthorized('accord_cooperation', 'read'))

                                                <li class="col-12 ">
                                                    <a href="{{ route("accord-cooperation.show",$accord_cooperation->id) }}">{{ $accord_cooperation->intitule }}</a>
                                                </li>

                                            @endif
                                        @empty
                                            <li class="alert alert-warning col-12 text-center">
                                                Aucun accord de coopération sur cet accord cadre
                                            </li>
                                        @endforelse                                
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>



        
        </div>
    </section>
@endsection