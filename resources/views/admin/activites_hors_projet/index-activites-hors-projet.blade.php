@extends('admin.index')

@section('header-title')
Gestion des activités hors projet
@endsection

@section('content')


    <section class="dashboard-header">

        <div class="container-fluid">

            <div class="row mtop-40 mb-2 ">

                <div class="col-12 ">

                  @can('create', [App\Models\ActiviteHorsProjet::class, App\Models\ActiviteHorsProjet::class])

                    <a href="{{ route("activitehorsprojet.create") }}" class="btn btn-primary float-right">

                            <i class="fa fa-user-plus">&nbsp;</i> Ajouter une activité
                    </a>

                  @endcan

                </div>
            </div>

            <div class="card-header d-flex align-items-center has-shadow">
                <h3 class="h4">Liste des activités hors projets</h3>
            </div>
              <div class="card-body bg-white has-shadow">
                <div class="table-responsive">
                  <table class="table table-striped table-sm  table-bordered" id="list-activites-hors-projet">
                    <thead>
                      <tr>
                        <th>#</th>
                        <th>Intitulé</th>
                        <th>Accord</th>
                        <th>Objectif</th>
                        <th>Date</th>
                        <th>Lieu</th>
                        <th class="text-center">Actions</th>
                      </tr>
                    </thead>
                    <tbody>

                        @forelse ($list_activite_hors_projet as $activiteHP)
                        <tr class="ligne-tableau-activite-hp" data-id-activitehp="{{ $activiteHP->id }}">
                            <th scope="row">{{ $activiteHP->id }}</th>
                            <td>{{ $activiteHP->intitule_activite }}</td>
                            <td>{{ $activiteHP->accord->intitule ?? '-' }}</td>
                             <td>{{ $activiteHP->objectif_activite }}</td>
                             <td>{{ optional($activiteHP->date_activite)->format('d/m/Y') }}</td>
                             <td>{{ $activiteHP->lieu_activite }}</td>
                             <td nowrap class="text-center">

                              @can('update', $activiteHP)
                                <a href="{{ route("activitehorsprojet.edit",$activiteHP->id) }}" class="btn btn-sm bg-orange " data-toggle="tooltip" title="Modifier activité Hors projet">
                                    <i class="fa fa-edit"></i>
                                </a>
                              @endcan

                              @can('delete', $activiteHP)
                                <a href="#" class="btn btn-sm bg-red btn-supprimer-activitehp" data-id="{{ $activiteHP->id }}"
                                    data-delete-url="{{ route('activitehorsprojet.destroy', $activiteHP->id) }}"
                                    data-redirect="{{ route('activitehorsprojet.index') }}"
                                    data-toggle="tooltip" title="Supprimer cette activité Hors projet">
                                    <i class="fa fa-trash"></i>
                                </a>
                              @endcan

                              @if (Auth::user()->hasPermission('activite_hors_projet', 'read'))
                                <a href="{{ route("activitehorsprojet.show",$activiteHP->id) }}" class="btn btn-sm bg-green " data-toggle="tooltip" title="Visualiser cette activité Hors projet">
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
