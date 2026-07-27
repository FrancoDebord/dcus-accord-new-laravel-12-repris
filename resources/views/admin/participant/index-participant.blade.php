@extends('admin.index')


@section('header-title')
Gestion des participants
@endsection

@section('content')

<section class="dashboard-header">

    <div class="container-fluid">

        <div class="row mtop-40 mb-2 ">

            <div class="col-12 ">

              @can('create', [App\Models\Participants::class, App\Models\Participants::class])

                  <a href="{{ route("participant.create") }}" class="btn btn-primary float-right">

                          <i class="fa fa-user-plus">&nbsp;</i> Ajouter un participant
                  </a>
              @endcan
            </div>
        </div>

        <div class="card-header d-flex align-items-center has-shadow">
            <h3 class="h4">Liste des participants</h3>
        </div>
          <div class="card-body bg-white has-shadow">
            <div class="table-responsive">
              <table class="table table-striped table-sm  table-bordered" id="table-list-participant">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Nom et Prénoms</th>
                    <th>Civilité</th>
                    <th nowrap class="text-center">Actions</th>

                  </tr>
                </thead>
                <tbody>

                    @forelse ($list_participant as $unparticipant)
                    <tr class="ligne-tableau-participant" data-id-participant="{{ $unparticipant->id }}">
                        <th scope="row">{{ $unparticipant->id }}</th>
                        <td>{{ $unparticipant->nom_complet }}</td>
                        <td>{{ $unparticipant->civilite}}</td>

                         <td nowrap class="text-center" >

                              @can('update', $unparticipant)
                                  <a href="{{ route("participant.edit",$unparticipant->id) }}" class="btn btn-sm bg-orange " data-toggle="tooltip" title="Modifier cet participant">
                                      <i class="fa fa-edit"></i>
                                  </a>
                              @endcan

                              @can('delete', $unparticipant)
                                <a href="#" class="btn btn-sm bg-red btn-supprimer-participant" data-id="{{ $unparticipant->id }}"
                                    data-delete-url="{{ route('participant.destroy', $unparticipant->id) }}"
                                    data-redirect="{{ route('participant.index') }}"
                                    data-toggle="tooltip" title="Supprimer cet participant">
                                    <i class="fa fa-trash"></i>
                                </a>
                              @endcan

                              @if (Auth::user()->hasPermission('participant', 'read'))
                                  <a href="{{ route("participant.show",$unparticipant->id) }}" class="btn btn-sm bg-green " data-toggle="tooltip" title="Visualiser le participant">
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
                    <th>Nom et Prénoms</th>
                    <th>Civilité</th>
                    <th nowrap class="text-center">Actions</th>

                  </tr>
                </tfoot>
              </table>
            </div>
          </div>

    </div>
</section>

@endsection
