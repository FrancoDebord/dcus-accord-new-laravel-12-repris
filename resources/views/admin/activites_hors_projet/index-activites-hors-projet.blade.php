@extends('admin.index')

{{-- @php
dd($list_activite_hors_projet);

@endphp --}}
@section('header-title')
Gestion des activités hors projet
@endsection

@section('content')


    <section class="dashboard-header">

        <div class="container-fluid">

            <div class="row mtop-40 mb-2 ">

                <div class="col-12 ">

                  @if (Auth::user()->isAuthorized('activite_hors_projet', 'create'))

                    <a href="{{ route("activitehorsprojet.create") }}" class="btn btn-primary float-right">

                            <i class="fa fa-user-plus">&nbsp;</i> Ajouter une activité
                    </a>

                  @endif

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
                        <th>Intitulé Accord</th>
                        {{-- <th>BP</th> --}}
                        <th>Objectifs</th>
                        <th>Date </th>
                        <th>Lieu </th>
                        <th>Présidé(e) par </th>
                        {{-- <th>Email</th> --}}
                        {{-- <th>Communication</th>
                        <th>Montant</th> --}}
                      </tr>
                    </thead>
                    <tbody>


                        @forelse ($list_activite_hors_projet as $activiteHP)
                        <tr class="ligne-tableau-activite-hp" data-id-activitehp="{{ $activiteHP->id }}">
                            <th scope="row">{{ $activiteHP->id }}</th>
                            <td>{{ $activiteHP->intitule_activite }}</td>
                            <td>{{ $activiteHP->accordscooperation->intitule }}</td>
                             {{-- <td>{{ $activiteHP->bp }}</td> --}}
                             <td>{{ $activiteHP->objectif_activite }}</td>
                             <td>{{ $activiteHP->date_activite }}</td>
                             {{-- <td>{{ $activiteHP->email }}</td> --}}
                             {{-- <td>{{ $activiteHP->pays->nom_pays }}</td> --}}
                             <td>{{ $activiteHP->lieu_activite }}</td>
                             {{-- <td>{{ $activiteHP->communication }}</td>
                             <td>{{ $activiteHP->montant }}</td> --}}
                             <td nowrap class="text-center">

                              @if (Auth::user()->isAuthorized('activite_hors_projet', 'edit'))

                                <a href="{{ route("activitehorsprojet.edit",$activiteHP->id) }}" class="btn btn-sm bg-orange " data-toggle="tooltip" title="Modifier activité Hors projet">
                                    <i class="fa fa-edit"></i>
                                </a>

                              @endif

                              @if (Auth::user()->isAuthorized('activite_hors_projet', 'delete'))

                                <a href="#" class="btn btn-sm bg-red btn-supprimer-activitehp" data-id-activitehp="{{ $activiteHP->id }}" data-toggle="tooltip" title="Supprimer cette activité Hors projet">
                                    <i class="fa fa-trash"></i>
                                </a>

                              @endif

                              @if (Auth::user()->isAuthorized('activite_hors_projet', 'read'))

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

