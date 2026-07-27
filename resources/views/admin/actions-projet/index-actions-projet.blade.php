@extends('admin.index')

@section('header-title')
    Actions relatives aux objectifs spécifiques
@endsection
@section('title')
    Actions relatives aux objectifs spécifiques
@endsection

@section('content')
    <section class="section-bg">
        <div class="container-fluid">

            <div class="card-header d-flex align-items-center has-shadow">
                <h3 class="h4">Liste des actions</h3>
            </div>

            <div class="card-body bg-white has-shadow">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-sm" id="table-actions">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Intitulé</th>
                                <th>Objectif spécifique</th>
                                <th>Projet</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($list_actions as $action)
                                <tr>
                                    <th>{{ $action->id }}</th>
                                    <td>{{ $action->intitule }}</td>
                                    <td>{{ $action->objectifSpecifique->intitule ?? '-' }}</td>
                                    <td>{{ $action->objectifSpecifique->projet->intitule_projet ?? '-' }}</td>
                                    <td class="text-center">
                                        @can('update', $action)
                                            <a href="{{ route('actions.edit', $action->id) }}" class="btn bg-orange btn-sm"><i class="fa fa-edit"></i></a>
                                        @endcan
                                        @if (Auth::user()->hasPermission('actions', 'read'))
                                            <a href="{{ route('actions.show', $action->id) }}" class="btn bg-green btn-sm"><i class="fa fa-eye"></i></a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5">Aucune action</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
@endsection
