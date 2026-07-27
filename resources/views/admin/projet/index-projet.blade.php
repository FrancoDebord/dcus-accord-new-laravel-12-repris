@extends('admin.index')

@section('header-title')
    Gestion des projets relatifs aux accords de coopération
@endsection
@section('title')
    Gestion des projets relatifs aux accords de coopération
@endsection

@section('js')
    <script>
        $(function (e) {
            $("#table-projets").DataTable();
        })
    </script>
@endsection

@section('content')
    <section class="section-bg">

        <div class="container-fluid">

            <div class="row mtop-40 mb-2 ">

                <div class="col-12 ">

                    @can('create', App\Models\Projet::class)
                        <a href="{{ route('projet.create') }}" class="btn btn-primary float-right">

                                <i class="fa fa-book">&nbsp;</i> Ajouter un nouveau projet
                        </a>
                    @endcan

                </div>
            </div>

            <div class="card-header d-flex align-items-center has-shadow">
                <h3 class="h4">Liste des projets relatifs aux accords de coopération</h3>
            </div>
              <div class="card-body bg-white has-shadow">
                <div class="table-responsive">
                  <table class="table table-striped table-bordered table-sm  " id="table-projets" >
                    <thead>
                        <tr>
                            <th>#</th>
                            <th data-toggle="tooltip" content="Intitulé du projet">Intitulé</th>
                            <th data-toggle="tooltip" content="Nature du projet">Nature du projet</th>
                            <th data-toggle="tooltip" content="Pilier concerné">Pilier</th>
                            <th data-toggle="tooltip" content="Axe concerné">Axe</th>
                            <th data-toggle="tooltip" content="Accord concerné">Accord concerné</th>
                            <th nowrap class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>

                        @forelse ($list_projets as $projet)

                        <tr class="ligne-tableau-projet" data-id-projet="{{ $projet->id }}">
                            <th scope="row">{{ $projet->id }}</th>
                                <td>{{ $projet->intitule_projet }}</td>
                                <td>{{ $projet->nature_projet?->label() }}</td>
                                <td>{{ $projet->pilier->intitule_pilier ?? '-' }}</td>
                                <td>{{ $projet->axe->intitule_axe ?? '-' }}</td>
                                <td>
                                    @if ($projet->accord)
                                        <a href="{{ route('accord-cooperation.show', $projet->accord->id) }}">{{ $projet->accord->intitule }}</a>
                                    @else
                                        Accord supprimé
                                    @endif
                                </td>

                            <td nowrap class="text-center">

                                @can('update', $projet)
                                    <a href="{{ route('projet.edit', $projet->id) }}" class="btn bg-orange btn-sm mt-1" data-toggle="tooltip" title="Modifier ce projet">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                @endcan

                                @can('delete', $projet)
                                    <a href="#" class="btn bg-red btn-supprimer-projet btn-sm mt-1" data-id-projet="{{ $projet->id }}" data-toggle="tooltip" title="Supprimer ce projet">
                                        <i class="fa fa-trash"></i>
                                    </a>
                                @endcan

                                @if (Auth::user()->hasPermission('projet', 'read'))
                                    <a href="{{ route('projet.show', $projet->id) }}" class="btn bg-green btn-sm mt-1" data-toggle="tooltip" title="Visualiser ce projet">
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
                            <th data-toggle="tooltip" content="Intitulé du projet">Intitulé</th>
                            <th data-toggle="tooltip" content="Nature du projet">Nature du projet</th>
                            <th data-toggle="tooltip" content="Pilier concerné">Pilier</th>
                            <th data-toggle="tooltip" content="Axe concerné">Axe</th>
                            <th data-toggle="tooltip" content="Accord concerné">Accord concerné</th>
                            <th nowrap class="text-center">Actions</th>
                            </tr>
                    </tfoot>

                  </table>
                </div>
              </div>

        </div>
    </section>
@endsection
