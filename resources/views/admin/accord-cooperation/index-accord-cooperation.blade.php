@extends('admin.index')

@section('title')
    Les accords de coopération
@endsection


@section('header-title')
    Les accords de coopération
@endsection

@section('content')
    <section class="section-bg">

        <div class="container-fluid">

            <div class="row mtop-40 mb-2 ">

                <div class="col-12 ">

                    @can('create', [App\Models\Accord::class, App\Enums\AccordType::Cooperation])
                        <a href="{{ route('accord-cooperation.create') }}" class="btn btn-primary float-right">

                            <i class="fa fa-user-plus">&nbsp;</i> Ajouter un nouvel accord
                        </a>
                    @endcan
                </div>
            </div>

            <div class="card-header d-flex align-items-center has-shadow">
                <h3 class="h4">Liste des accords de coopération </h3>
            </div>

            <div class="card-body bg-white has-shadow">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-sm  " id="table-accord">
                        <thead>
                            <tr>
                                <th data-toggle="tooltip" content="Date de signature">Date signature</th>
                                <th data-toggle="tooltip" content="Intitulé de l'accord">Intitulé</th>
                                <th data-toggle="tooltip" content="Nature de l'accord">Nature de l'accord</th>
                                <th data-toggle="tooltip" content="Partenaire Béninois">Part. Bénin</th>
                                <th data-toggle="tooltip" content="Partenaires de l'accord">Autres Partenaires</th>
                                <th data-toggle="tooltip" content="Etablissement cible">Bénéficiaires</th>
                                <th nowrap class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>

                            @forelse ($list_accord_cooperation as $accord)
                                <tr class="ligne-tableau-accord" data-id-accord-cooperation="{{ $accord->id }}">
                                    <td scope="row">{{ $accord->date_signature->format('d/m/Y') }}</td>
                                    <td>{{ $accord->intitule }}</td>
                                    <td scope="row">{{ $accord->natures->pluck('intitule_nature')->implode(', ') ?: '-' }}</td>

                                    <td>{{ $accord->partenairePrincipal->intitule ?? 'Partenaire béninois supprimé' }}</td>

                                    <td>
                                        <ul class="list-unstyled">
                                            @forelse ($accord->partenaires->where('pivot.role', '!=', 'partie_beninoise')->where('pivot.role', '!=', 'etablissement_cible') as $partenaire)
                                                <li class="mt-2">
                                                    @if (Auth::user()->hasPermission('partenaires', 'read'))
                                                        <a href="{{ route('partenaire.show', $partenaire->id) }}">{{ $partenaire->intitule }}</a>
                                                    @else
                                                        {{ $partenaire->intitule }}
                                                    @endif
                                                </li>
                                            @empty
                                                <li>Aucun</li>
                                            @endforelse
                                        </ul>
                                    </td>
                                    <td nowrap class="text-center">
                                        <ul class="list-unstyled">
                                            @forelse ($accord->partenaires->where('pivot.role', 'etablissement_cible') as $etablissement)
                                                <li class="mt-2">
                                                    @if ($etablissement->id)
                                                        <a href="{{ route('structure-partenaire.show', $etablissement->id) }}">
                                                            {{ $etablissement->pivot->appellation ?: $etablissement->intitule }}
                                                        </a>
                                                    @else
                                                        {{ $etablissement->pivot->appellation ?: 'Tous les établissements' }}
                                                    @endif
                                                </li>
                                            @empty
                                                <li>Aucun établissement cible...</li>
                                            @endforelse
                                        </ul>
                                    </td>
                                    <td nowrap class="text-center">

                                        @can('update', $accord)
                                            <a href="{{ route('accord-cooperation.edit', $accord->id) }}"
                                                class="btn bg-orange btn-sm mt-1" data-toggle="tooltip"
                                                title="Modifier cet accord">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                        @endcan

                                        @can('delete', $accord)
                                            <a href="#" class="btn bg-red btn-supprimer-accord btn-sm mt-1"
                                                data-id-accord-cooperation="{{ $accord->id }}" data-toggle="tooltip"
                                                title="Supprimer cet accord">
                                                <i class="fa fa-trash"></i>
                                            </a>
                                        @endcan

                                        @if (Auth::user()->hasPermission('accord_cooperation', 'read'))
                                            <a href="{{ route('accord-cooperation.show', $accord->id) }}"
                                                class="btn bg-green btn-sm mt-1" data-toggle="tooltip"
                                                title="Visualiser cet accord">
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
                                <th data-toggle="tooltip" content="Date de signature">Date signature</th>
                                <th data-toggle="tooltip" content="Intitulé de l'accord">Intitulé</th>
                                <th data-toggle="tooltip" content="Nature de l'accord">Nature de l'accord</th>
                                <th data-toggle="tooltip" content="Partenaire Béninois">Part. Bénin</th>
                                <th data-toggle="tooltip" content="Partenaires de l'accord">Autres Partenaires</th>
                                <th data-toggle="tooltip" content="Etablissement cible">Bénéficiaires</th>
                                <th nowrap class="text-center">Actions</th>
                            </tr>
                        </tfoot>

                    </table>
                </div>
            </div>

        </div>
    </section>
@endsection
