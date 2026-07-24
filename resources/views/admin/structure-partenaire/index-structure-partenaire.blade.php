@extends('admin.index')

@section('title')
    Les structures affiliées aux partenaires
@endsection

@section('header-title')
    Gérer les structures affiliées aux partenaires
@endsection


@section('content')
    <section class="section-bg">

        <div class="container-fluid">

            <div class="row mtop-40 mb-2 ">

                <div class="col-12 ">

                    @if (Auth::user()->isAuthorized('structure_affiliee_partenaire', 'create'))


                        <a href="{{ route("structure-partenaire.create") }}" class="btn btn-primary float-right">
                            
                                <i class="fa fa-user-plus">&nbsp;</i> Ajouter une structure à un partenaire
                        </a>
                    @endif
                </div>
            </div>

            <div class="card-header d-flex align-items-center has-shadow">
                <h3 class="h4">Liste des structures</h3>
            </div>
              <div class="card-body bg-white has-shadow">
                <div class="table-responsive">   
                  <table class="table table-striped table-bordered table-sm " id="list-structures-affiliees">
                    <thead>
                      <tr>
                        <th>#</th>
                        <th>Nom</th>
                        <th>Tél</th>
                        {{-- <th>BP</th> --}}
                        <th>Sigle</th>
                        {{-- <th>Email</th> --}}
                        <th>Partenaire</th>
                        <th>Agrée</th>
                        <th>Actions</th>
                      </tr>
                    </thead>
                    <tbody>


                        @forelse ($all_structures_affiliees as $structure)
                        

                    
                            <tr class="ligne-tableau-structure-partenaire" data-id-structure="{{ $structure->id }}">
                                <th scope="row">{{ $structure->id }}</th>
                                <td>{{ $structure->nom_structure }}</td>
                                <td>{{ $structure->tel }}</td>
                                <td>{{ $structure->sigle }}</td>

                                @if ($structure->partenaireAffilie !=null)
                                    
                                    <td>
                                        @if (Auth::user()->isAuthorized('partenaires', 'read'))

                                        <a href="{{ route("partenaire.show",$structure->partenaireAffilie->id) }}">{{ $structure->partenaireAffilie->intitule }}</a>

                                        @endif
                                    </td>
                                @else
                                    <td> Aucune action</td>
                                @endif

                                <td>{{ $structure->agree }}</td>
                            
                               @if ($structure->partenaireAffilie != null)
                                <td nowrap class="text-center">

                                    @if (Auth::user()->isAuthorized('structure_affiliee_partenaire', 'edit'))

                                        <a href="{{ route("structure-partenaire.edit",$structure->id) }}" class="btn btn-sm bg-orange " data-toggle="tooltip" title="Modifier cette structure">
                                            <i class="fa fa-edit"></i>
                                        </a>

                                    @endif
                                    @if (Auth::user()->isAuthorized('structure_affiliee_partenaire', 'delete'))
                                        
                                        <a href="#" class="btn bg-red btn-sm btn-supprimer-structure " data-id-structure="{{ $structure->id }}" data-toggle="tooltip" title="Supprimer cette structure">
                                            <i class="fa fa-trash"></i>
                                        </a>

                                    @endif

                                    @if (Auth::user()->isAuthorized('structure_affiliee_partenaire', 'read'))

                                        <a href="{{ route("structure-partenaire.show",$structure->id) }}" class="btn btn-sm bg-green " data-toggle="tooltip" title="Visualiser cette structure">
                                            <i class="fa fa-eye"></i>
                                        </a>

                                    @endif
                                    </td>
                               @else
                                    <td>Aucune action</td>
                               @endif
                               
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