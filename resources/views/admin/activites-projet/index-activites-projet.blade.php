@extends('admin.index')

@section('header-title')
    Activités relatives aux actions
@endsection
@section('title')
    Activités relatives aux actions
@endsection

@section('content')
    <section class="section-bg">
        <div class="container-fluid">

            <div class="card-header d-flex align-items-center has-shadow">
                <h3 class="h4">Liste des activités</h3>
            </div>

            <div class="card-body bg-white has-shadow">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-sm">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Intitulé</th>
                                <th>Action</th>
                                <th>Objectif spécifique</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($list_activites as $activite)
                                <tr>
                                    <th>{{ $activite->id }}</th>
                                    <td>{{ $activite->intitule }}</td>
                                    <td>{{ $activite->action->intitule ?? '-' }}</td>
                                    <td>{{ $activite->action->objectifSpecifique->intitule ?? '-' }}</td>
                                    <td class="text-center">
                                        @can('update', $activite)
                                            <a href="{{ route('activites.edit', $activite->id) }}" class="btn bg-orange btn-sm"><i class="fa fa-edit"></i></a>
                                        @endcan
                                        @if (Auth::user()->hasPermission('activites', 'read'))
                                            <a href="{{ route('activites.show', $activite->id) }}" class="btn bg-green btn-sm"><i class="fa fa-eye"></i></a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5">Aucune activité</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
@endsection
