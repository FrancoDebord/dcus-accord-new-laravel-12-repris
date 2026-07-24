@extends('admin.index')

@section('title')
    Les accords cadres
@endsection


@section('header-title')
    Les accords cadres
@endsection

@section('content')
    <section class="section-bg">

        <div class="container-fluid">

            <div class="row mtop-40 mb-2 ">

                <div class="col-12 ">

                    @if (Auth::user()->isAuthorized('accord_cadre', 'create'))

                        <a href="{{ route("accord-cadre.create") }}" class="btn btn-primary float-right">
                            
                                <i class="fa fa-user-plus">&nbsp;</i> Ajouter un nouvel accord cadre
                        </a>
                    @endif
                    
                </div>
            </div>


            <div class="card-header d-flex align-items-center has-shadow">
                <h3 class="h4">Liste des accords cadres</h3>
            </div>
              <div class="card-body bg-white has-shadow">
                <div class="table-responsive">   
                  <table class="table table-striped table-bordered table-sm  " id="table-accord" >
                    <thead>
                        <tr>
                            <th>#</th>
                            <th data-toggle="tooltip" content="Intitulé de l'accord">Intitulé</th>
                            <th data-toggle="tooltip" content="Partenaire Béninois">Institution/Pays</th>
                            <th nowrap class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>


                        @forelse ($list_accord_cadres as $accord)


                        <tr class="ligne-tableau-accord-cadre" data-id-accord-cadre="{{ $accord->id }}">
                            <th scope="row">{{ $accord->id }}</th>
                                <td>{{ $accord->intitule_accord_cadre }}</td>
                                <td>{{ $accord->partie->intitule ?? $accord->partie->nom_pays ?? "Partie supprumée" }}</td>
                                <td nowrap class="text-center">

                                    @if (Auth::user()->isAuthorized('accord_cadre', 'edit'))

                                        <a href="{{ route("accord-cadre.edit",$accord->id) }}" class="btn bg-orange btn-sm mt-1" data-toggle="tooltip" title="Modifier cet accord">
                                            <i class="fa fa-edit"></i>
                                        </a>

                                    @endif
                                    

                                    @if (Auth::user()->isAuthorized('accord_cadre', 'delete'))

                                        <a href="#" class="btn bg-red btn-supprimer-accord-cadre btn-sm mt-1" data-id-accord-cadre="{{ $accord->id }}" data-toggle="tooltip" title="Supprimer cet accord">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                    @endif
                                    
                                    @if (Auth::user()->isAuthorized('accord_cadre', 'read'))
                                    
                                        <a href="{{ route("accord-cadre.show",$accord->id) }}" class="btn bg-green btn-sm mt-1" data-toggle="tooltip" title="Visualiser cet accord">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                    @endif
                                </td>
                        </tr>
                        @empty
                            
                        
                        @endforelse
                    </tbody>

                    <tfoot>
                            <tr>
                                <th>#</th>
                            <th data-toggle="tooltip" content="Intitulé de l'accord">Intitulé</th>
                            <th data-toggle="tooltip" content="Document de l'accord">Institution / Pays</th>
                            <th nowrap class="text-center">Actions</th>
                            </tr>
                    </tfoot>
  
                  </table>
                </div>
              </div>

        </div>
    </section>
@endsection