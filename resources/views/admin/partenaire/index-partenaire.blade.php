@extends('admin.index')


@section('header-title')
Gestion des partenaires universités
@endsection

@section('content')
    
    
    <section class="dashboard-header">

        <div class="container-fluid">

            <div class="row mtop-40 mb-2 ">

                <div class="col-12 ">

                  @if (Auth::user()->isAuthorized('partenaires', 'create'))

                    <a href="{{ route("partenaire.create") }}" class="btn btn-primary float-right">
                        
                            <i class="fa fa-user-plus">&nbsp;</i> Ajouter nouveau
                    </a>
                  @endif
                </div>
            </div>

            <div class="card-header d-flex align-items-center has-shadow">
                <h3 class="h4">Liste des universités, des structures partenaires et des organismes indépendants</h3>
            </div>
              <div class="card-body bg-white has-shadow">
                <div class="table-responsive">   
                  <table class="table table-striped  table-bordered table-sm " id="table-list-partenaires">
                    <thead>
                      <tr>
                        <th>#</th>
                        <th>Nom</th>
                        <th>Tél</th>
                        {{-- <th>BP</th> --}}
                        <th>Sigle</th>
                        <th>Statut</th>
                        {{-- <th>Email</th> --}}
                        <th>Pays</th>
                        <th>Agrée</th>
                        <th>Actions</th>
                      </tr>
                    </thead>
                    <tbody>
					  
					  @php 
					  		$id_universites_couvertes_array = Auth::user()->id_universites_couvertes_array();
					  
					  @endphp


                        @forelse ($list_partenaires as $partenaire)
                          <tr class="ligne-tableau-partenaire" data-id-partenaire="{{ $partenaire->id }}">
                              <th scope="row">{{ $partenaire->id }}</th>
                              <td>{{ $partenaire->nom_structure }}</td>
                              <td>{{ $partenaire->tel }}</td>
                              {{-- <td>{{ $partenaire->bp }}</td> --}}
                              <td>{{ $partenaire->sigle }}</td>
                              <td>{{ $partenaire->statut }}</td>
                              {{-- <td>{{ $partenaire->email }}</td> --}}
                              <td>{{ $partenaire->pays?$partenaire->pays->nom_pays:'-'}}</td>
                              <td>{{ $partenaire->agree }}</td>
                              <td nowrap class="text-center">

                                @if (Auth::user()->isAuthorized('partenaires', 'edit') && (Auth::user()->user_creator==Auth::user()->id || Auth::user()->user_type != "simple" || in_array($partenaire->id, $id_universites_couvertes_array) ) )

                                    <a href="{{ route("partenaire.edit",$partenaire->id) }}" class="btn bg-orange btn-sm " data-toggle="tooltip" title="Modifier ce partenaire">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                @endif

                                @if (Auth::user()->isAuthorized('partenaires', 'delete') && (Auth::user()->user_creator==Auth::user()->id || Auth::user()->user_type != "simple" || in_array($partenaire->id, $id_universites_couvertes_array) ))

                                  <a href="#" class="btn bg-red btn-supprimer-partenaire btn-sm" data-id-partenaire="{{ $partenaire->id }}" data-toggle="tooltip" title="Supprimer ce partenaire">
                                      <i class="fa fa-trash"></i>
                                  </a>
                                @endif
                  
                                @if (Auth::user()->isAuthorized('partenaires', 'read'))

                                    <a href="{{ route("partenaire.show",$partenaire->id) }}" class="btn bg-green btn-sm " data-toggle="tooltip" title="Visualiser ce partenaire">
                                        <i class="fa fa-eye"></i>
                                    </a>

                                @endif


                              </td>
                            </tr>
                        @empty
                            
                          
                        @endforelse
                    </tbody>
                  </table>
                </div>
              </div>

        </div>
    </section>
@endsection

