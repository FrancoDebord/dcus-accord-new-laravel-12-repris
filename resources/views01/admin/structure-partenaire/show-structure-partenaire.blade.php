@extends('admin.index')

@section('title')
    Informations sur les structures affiliées
@endsection


@section('header-title')
    Informations sur les structures affiliées
@endsection

@section('content')
    <section class="section-bg">

        <div class="container-fluid">

                <div class="row mb-2 mtop-20">
                    <div class="col-12">
    
                        <a href="{{ route("structure-partenaire.index") }}" class="btn btn-primary">
                        <i class="fa fa-hand-o-left">&nbsp;</i> Retour
                        </a>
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
    
                                <div class="row">
    
    
                                    <div class="col-12 col-sm-6 col-md-4 mt-3">
                                        <h4>Nom de la structure : </h4>  
                                        {{ $structureAffilieePartenaire->nom_structure }}
    
                                    </div>
                                    <div class="col-12 col-sm-6 col-md-4 mt-3">
                                        <h4>Sigle : </h4>  
                                        {{ $structureAffilieePartenaire->sigle }}
    
                                    </div>
                                    <div class="col-12 col-sm-6 col-md-4 mt-3">
                                        <h4>Téléphone : </h4>  
                                        {{ $structureAffilieePartenaire->tel }}
    
                                    </div>
                                    <div class="col-12 col-sm-6 col-md-4 mt-3">
                                        <h4>Email : </h4>  
                                        {{ $structureAffilieePartenaire->email }}
    
                                    </div>
                                    <div class="col-12 col-sm-6 col-md-4 mt-3">
                                        <h4>Partenaire responsable : </h4>  
                                        {{ $structureAffilieePartenaire->partenaireAffilie->intitule??"Partenaire supprimé" }}

                                        @if ($structureAffilieePartenaire->partenaireAffilie != null)
                                            <a href="{{ route("partenaire.show",$structureAffilieePartenaire->partenaireAffilie->id) }}">Plus de Détails</a>
                                        @endif
    
                                    </div>
                                
                                    <div class="col-12 col-sm-6 col-md-4 mt-3">
                                        <h4>Etat de l'agrément : </h4>  
                                        {{ ucfirst($structureAffilieePartenaire->agree) }}
    
                                    </div>
    
    
                                    @if (Auth::user()->isAuthorized('structure_affiliee_partenaire', 'edit'))
                                        <div class="col mt-3">
    
                                            <a href="{{ route("structure-partenaire.edit",$structureAffilieePartenaire->id) }}" class="btn btn-primary">
                                                <i class="fa fa-edit">&nbsp;</i> Editer les infos de cette structure
                                            </a>

                                        </div>
                                    @endif
    
                                    @if (Auth::user()->isAuthorized('structure_affiliee_partenaire', 'delete'))

                                        <div class="col mt-3">
                                            <a href="#" class="btn btn-danger btn-supprimer-structure" data-id-structure="{{ $structureAffilieePartenaire->id }}">
                                                <i class="fa fa-trash">&nbsp;</i> Supprimer cette structure
                                            </a>
        
                                        </div>
                                    @endif
                                    
                                </div>
    
    
                            </div>
                    </div>
    
                        
                </div>

            </div>



            {{-- Les accords dont cette structure a bénéficié --}}

            <div class="row">
                <div class="col-12">
                    <div class="card">

<<<<<<< HEAD
                        <div class="card-close">
=======
                        {{-- <div class="card-close">
>>>>>>> 5d1233862e2351a40f01d0a4e556af8c4fb8fc1c
                            <div class="dropdown">
                                <button type="button" id="closeCard1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-ellipsis-v"></i></button>
                                <div aria-labelledby="closeCard1" class="dropdown-menu dropdown-menu-right has-shadow"><a href="#" class="dropdown-item remove"> <i class="fa fa-times"></i>Close</a><a href="#" class="dropdown-item edit"> <i class="fa fa-gear"></i>Edit</a></div>
                            </div>
<<<<<<< HEAD
                        </div>
=======
                        </div> --}}
>>>>>>> 5d1233862e2351a40f01d0a4e556af8c4fb8fc1c

                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Les accords dont cette structure a bénéficié</h3>
                        </div>

                        <div class="card-body">

                            <div class="row" id="list-accords">

                                    @forelse ($list_accords_beneficies as $accord)
                                        
                                        @if (Auth::user()->isAuthorized('accord_cooperation', 'read'))

                                            <div class="col-12 col-sm-6 col-md-6 mb-3">

                                                <a href="{{ route("accord-cooperation.show",$accord->id) }}">{{ $accord->intitule }}</a>
                                            </div>
                                        @endif
                                    
                                    @empty
                                        <div class="col-12">
                                            <p class="alert alert-info text-center">
                                                Aucun accord pour le moment...
                                            </p>
                                        </div>
                                    @endforelse


                                    <div class="col-12 text-center">
                                        {{  $list_accords_beneficies->fragment("list-accords")->links()}}
                                    </div>
                            </div>


                        </div>
                </div>

                    
            </div>


        </div>
        
    </section>
@endsection