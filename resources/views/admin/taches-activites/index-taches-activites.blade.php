@extends('admin.index')

@section('header-title')
    Tâches relatives aux activités
@endsection
@section('title')
    Tâches relatives aux activités
@endsection

@section('content')
    <section class="section-bg">
        <div class="container-fluid">

            <div class="card-header d-flex align-items-center has-shadow">
                <h3 class="h4">Liste des tâches</h3>
            </div>

            <div class="card-body bg-white has-shadow">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-sm">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Intitulé</th>
                                <th>Activité</th>
                                <th>Etat</th>
                                <th>% exécution</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($list_taches as $tache)
                                <tr>
                                    <th>{{ $tache->id }}</th>
                                    <td>{{ $tache->intitule }}</td>
                                    <td>{{ $tache->activite->intitule ?? '-' }}</td>
                                    <td>{{ $tache->etat_execution?->label() }}</td>
                                    <td>{{ $tache->pourcentage_execution }}%</td>
                                    <td class="text-center">
                                        @can('update', $tache)
                                            <a href="{{ route('taches-activites.edit', $tache->id) }}" class="btn bg-orange btn-sm"><i class="fa fa-edit"></i></a>
                                        @endcan
                                        @can('delete', $tache)
                                            <a href="#" class="btn bg-red btn-supprimer-tache btn-sm" data-id="{{ $tache->id }}"
                                                data-delete-url="{{ route('taches-activites.destroy', $tache->id) }}"
                                                data-redirect="{{ route('taches-activites.index') }}"><i class="fa fa-trash"></i></a>
                                        @endcan
                                        @if (Auth::user()->hasPermission('tache', 'read'))
                                            <a href="{{ route('taches-activites.show', $tache->id) }}" class="btn bg-green btn-sm"><i class="fa fa-eye"></i></a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6">Aucune tâche</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
@endsection
