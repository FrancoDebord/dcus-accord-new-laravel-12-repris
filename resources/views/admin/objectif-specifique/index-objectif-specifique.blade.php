@extends('admin.index')

@section('header-title')
    Objectifs spécifiques
@endsection
@section('title')
    Objectifs spécifiques
@endsection

@section('content')
    <section class="section-bg">
        <div class="container-fluid">

            <div class="card-header d-flex align-items-center has-shadow">
                <h3 class="h4">Liste des objectifs spécifiques</h3>
            </div>

            <div class="card-body bg-white has-shadow">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-sm">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Intitulé</th>
                                <th>Projet</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($list_objectifs as $objectif)
                                <tr>
                                    <th>{{ $objectif->id }}</th>
                                    <td>{{ $objectif->intitule }}</td>
                                    <td>{{ $objectif->projet->intitule_projet ?? '-' }}</td>
                                    <td class="text-center">
                                        @can('update', $objectif)
                                            <a href="{{ route('objectif-specifique.edit', $objectif->id) }}" class="btn bg-orange btn-sm"><i class="fa fa-edit"></i></a>
                                        @endcan
                                        @if (Auth::user()->hasPermission('objectif_specifique', 'read'))
                                            <a href="{{ route('objectif-specifique.show', $objectif->id) }}" class="btn bg-green btn-sm"><i class="fa fa-eye"></i></a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4">Aucun objectif spécifique</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
@endsection
