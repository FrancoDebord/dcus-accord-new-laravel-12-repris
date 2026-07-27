@extends('admin.index')


@section('header-title')
Gestion des partenaires universités
@endsection

@section('content')


    <section class="dashboard-header">

        <div class="container-fluid">

            <div class="row mtop-40 mb-2 ">

                <div class="col-12 ">

                  @can('create', App\Models\Partenaire::class)

                    <a href="{{ route("partenaire.create") }}" class="btn btn-primary float-right">

                            <i class="fa fa-user-plus">&nbsp;</i> Ajouter nouveau
                    </a>
                  @endcan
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
                        <th>Sigle</th>
                        <th>Catégorie</th>
                        <th>Pays</th>
                        <th>Agrée</th>
                        <th>Actions</th>
                      </tr>
                    </thead>
                    <tbody>

                        @forelse ($list_partenaires as $partenaire)
                          <tr class="ligne-tableau-partenaire" data-id-partenaire="{{ $partenaire->id }}">
                              <th scope="row">{{ $partenaire->id }}</th>
                              <td>{{ $partenaire->intitule }}</td>
                              <td>{{ $partenaire->tel }}</td>
                              <td>{{ $partenaire->sigle }}</td>
                              <td>{{ $partenaire->categorie_institution?->label() }}</td>
                              <td>{{ $partenaire->pays?$partenaire->pays->nom_pays:'-'}}</td>
                              <td>{{ $partenaire->agree ? 'Oui' : 'Non' }}</td>
                              <td nowrap class="text-center">

                                @can('update', $partenaire)

                                    <a href="{{ route("partenaire.edit",$partenaire->id) }}" class="btn bg-orange btn-sm " data-toggle="tooltip" title="Modifier ce partenaire">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                @endcan

                                @can('delete', $partenaire)

                                  <a href="#" class="btn bg-red btn-supprimer-partenaire btn-sm" data-id-partenaire="{{ $partenaire->id }}" data-toggle="tooltip" title="Supprimer ce partenaire">
                                      <i class="fa fa-trash"></i>
                                  </a>
                                @endcan

                                @if (Auth::user()->hasPermission('partenaires', 'read'))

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
