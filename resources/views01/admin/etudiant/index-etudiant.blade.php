@extends('admin.index')


@section('header-title')
Gestion des étudiants internationaux
@endsection

@section('content')


    <section class="dashboard-header">

        <div class="container-fluid">

            <div class="row mtop-40 mb-2 ">

                <div class="col-12 ">

                  @if (Auth::user()->isAuthorized('etudiant_inter', 'create'))

                    <a href="{{ route("etudiant.create") }}" class="btn btn-primary float-right">

                            <i class="fa fa-user-plus">&nbsp;</i> Ajouter un étudiant
                    </a>

                  @endif
                </div>
            </div>

            <div class="card-header d-flex__ align-items-center has-shadow">
                <h3 class="h4">Liste des étudiants internationaux</h3>
            </div>
              <div class="card-body bg-white has-shadow">
                <div class="table-responsive">
                  <table class="table table-striped  table-bordered table-sm ">
                    <thead>
                      <tr>
                        <th>#</th>
                        <th>Nom</th>
                        <th>Prénoms</th>
                        <th>Ecole</th>
                        <th>Pays d'origine</th>
                        <th nowrap class="text-center">Actions</th>
                      </tr>
                    </thead>
                    <tbody>


                        @forelse ($list_etudiants as $etudiant)
                          <tr class="ligne-tableau-etudiant" data-id-etudiant="{{ $etudiant->id }}">
                              <th scope="row">{{ $etudiant->id }}</th>
                              <td>{{ $etudiant->nom }}</td>
                              <td>{{ $etudiant->prenom }}</td>
                              {{-- <td>{{ $partenaire->bp }}</td> --}}
                              <td>{{ $etudiant->structureaffilieetu->sigle }}</td>
                            <td>
                                {{ $etudiant->paysetu->nom_pays  }}
                            </td>

                              <td nowrap class="text-center">

                                @if (Auth::user()->isAuthorized('etudiant_inter', 'edit'))


                                <a href="{{ route("etudiant.edit",$etudiant->id) }}" class="btn bg-orange btn-sm " data-toggle="tooltipd" title="Modifier cet étudiant">
                                  <i class="fa fa-edit"></i>
                                </a>

                                @endif

                                @if (Auth::user()->isAuthorized('etudiant_inter', 'delete'))
                                  <a href="#" class="btn bg-red btn-supprimer-etudiant btn-sm" data-id-etudiant="{{ $etudiant->id }}" data-toggle="tooltipd" title="Supprimer cet étudiant">
                                      <i class="fa fa-trash"></i>
                                  </a>
                                @endif

                                @if (Auth::user()->isAuthorized('etudiant_inter', 'read'))

                                    <a href="{{ route("etudiant.show",$etudiant->id) }}" class="btn bg-green btn-sm " data-toggle="tooltipd" title="Visualiser ce étudiant">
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
                          <th>Nom</th>
                          <th>Prénoms</th>
                          <th>Ecole</th>
                          <th>Pays d'origine</th>
                          <th nowrap class="text-center">Actions</th>
                        </tr>
                    </tfoot>
                  </table>
                </div>
              </div>

        </div>
    </section>
@endsection

