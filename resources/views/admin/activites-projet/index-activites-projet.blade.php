@extends('admin.index')

@section('header-title')
    Gérer les activités liées des projets.
@endsection
@section('title')
    Gérer les activités liées des projets.
@endsection

@section('js')

@endsection


@section('content')
    <section class="section-bg">

        <div class="container-fluid">

            <div class="row card-header d-flex align-items-center has-shadow">
                <h3 class="h4">Choisir un projet et un objectif spécifique</h3>


                <div class="col-12 mt-5">

                    <form action="#" method="POST" class="row">

                        @csrf

                        <div class="col-12  col-sm-6 form-group">

                            <label for="accord_id_action_index">Sélectionner un accord pour filtrer les projets</label>

                            <select name="accord_id_action_index" id="accord_id_action_index" data-live-search="true"
                                class="form-control selectpicker show-tick">

                                <option value="">Sélectionner un accord</option>

                                @forelse ($all_accords as $accord)


                                    @if (session()->has('id_accord') && session()->get('id_accord') == $accord->id)

                                        <option value="{{ $accord->id }}" selected>{{ $accord->intitule }}</option>
                                    @else

                                        <option value="{{ $accord->id }}">{{ $accord->intitule }}</option>
                                    @endif
                                @empty

                                @endforelse

                            </select>
                        </div>

                        <div class="col-12  col-sm-6 form-group">

                            <label for="projet_id_activite">Sélectionner un projet</label>


                            <select name="projet_id_activite" id="projet_id_activite" data-live-search="true"
                                class="form-control selectpicker show-tick">

                                <option value="">Sélectionner un projet</option>

                                @if (session()->has("all_projets"))
                                    
                                    @forelse (session()->get("all_projets") as $projet)


                                        @if (session()->has('id_projet') && session()->get('id_projet') == $projet->id)

                                            <option value="{{ $projet->id }}" selected>{{ $projet->intitule_projet }}</option>
                                        @else

                                            <option value="{{ $projet->id }}">{{ $projet->intitule_projet }}</option>
                                        @endif
                                    @empty

                                    @endforelse
                                @endif

                            </select>
                        </div>

                        <div class="col-12  col-sm-6 form-group">

                            <label for="objectif_specifique_id_action">Sélectionner un objectif</label>

                            <select name="objectif_specifique_id_action" id="objectif_specifique_id_action"
                                data-live-search="true" class="form-control selectpicker show-tick">

                                <option value="">Sélectionner un objectif spécifique</option>

                                @if (session()->has('objectifs_specifiques_projet_session'))
                                    @forelse (session()->get("objectifs_specifiques_projet_session") as
                                        $objectif_specifique)


                                        @if (session()->has('objectif_specifique_selectionne') && session()->get('objectif_specifique_selectionne') == $objectif_specifique->id)

                                            <option value="{{ $objectif_specifique->id }}" selected>
                                                {{ $objectif_specifique->intitule }}</option>
                                        @else

                                            <option value="{{ $objectif_specifique->id }}">{{ $objectif_specifique->intitule }}
                                            </option>
                                        @endif
                                    @empty

                                @endforelse
                                @endif

                            </select>
                        </div>
                    </form>
                </div>
            </div>

            <div class="row mt-3 mb-2 ">

                <div class="col-12 ">

                    @if (Auth::user()->isAuthorized('actions', 'create'))

                        <a href="#" class="btn btn-primary float-right" id="ajouter_action"
                            data-id-objectif-specifique="{{ session()->get('objectif_specifique_selectionne') ?? '' }}">

                            <i class="fa fa-user-plus">&nbsp;</i> Ajouter une action
                        </a>

                    @endif
                </div>
            </div>

            <div class=" row mt-4 card-header d-flex align-items-center has-shadow">
                <h3 class="h4">Liste des actions et des activités l'objectif sélectionné</h3>
            </div>

            <div class=" row mt-3 card-body bg-white has-shadow">
                <div class="table-responsive w-100">
                    <table class=" w-100 table table-striped  table-bordered table-sm " id="table-activites">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Intitulé de l'action</th>
                                <th>Activités affiliées</th>
                                <th nowrap class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>


                            @if (session()->has('list_actions_activites'))

                                @php
                                $compteur = 1;
                                @endphp

                                @forelse (session()->get("list_actions_activites") as $action)
                                    <tr class="ligne-tableau-action" data-id-action="{{ $action->id }}">
                                        <th scope="row">{{ $compteur++ }}</th>
                                        <td>

                                            @if (Auth::user()->isAuthorized('actions', 'read'))

                                                <a href="{{ route("actions.show",$action->id) }}" class="mt-2 lien-intitule-action" data-id-action="{{ $action->id }}">
                                                    {{ $action->intitule }}
                                                </a>

                                            @endif
                                            &nbsp;

                                            @if (Auth::user()->isAuthorized('actions', 'edit'))

                                                <a href="#" class="mt-2  btn-outline-warning btn-sm btn-edit-action-intitule"
                                                    data-id-action="{{ $action->id }}"
                                                    data-intitule-action="{{ $action->intitule }}" data-toggle="tooltip"
                                                    title="modifier l'intitulé de cette action">
                                                    <i class="fa fa-edit"></i>
                                                </a>

                                            @endif

                                            <br />

                                            <span class="col mt-2">

                                                @if (Auth::user()->isAuthorized('activites', 'create'))


                                                <a href="#" class="btn bg-orange btn-sm btn-gerer-activite "
                                                    data-toggle="tooltip" title="Gérer les activites"
                                                    data-id-action="{{ $action->id }}"
                                                    data-intitule-action="{{ $action->intitule }}">
                                                    <i class="fa fa-plus-circle"></i>
                                                    Ajouter des activités
                                                </a>

                                                @endif

                                                @if (Auth::user()->isAuthorized('actions', 'delete'))


                                                    <a href="#" class="btn btn-outline-secondary btn-sm btn-supprimer-action "
                                                        data-toggle="tooltip" title="Supprimer cette action"
                                                        data-id-action="{{ $action->id }}"
                                                        data-intitule-action="{{ $action->intitule }}">
                                                        <i class="fa fa-trash">Supprimer cette action</i>
                                                    </a>
                                                @endif
                                                

                                            </span>
                                        </td>
                                        <td nowrap class="text-center">
                                            <ul class="ma-liste">

                                                @forelse ($action->listeActivites as $activite)

                                                    <li data-id-activite="{{ $activite->id }}">
                                                        <span class="col ">

                                                            @if (Auth::user()->isAuthorized('activites', 'read'))


                                                                <a href="{{ route("activites.show",$activite->id) }}" class="lien-intitule-activite"
                                                                    data-id-activite="{{ $activite->id }}">
                                                                    {{ $activite->intitule }}
                                                                </a>
                                                            @endif
                                                            
                                                            &nbsp;

                                                            @if (Auth::user()->isAuthorized('activites', 'edit'))

                                                                <a href="#"
                                                                    class=" btn-outline-warning btn-sm btn-edit-activite-intitule"
                                                                    data-id-activite="{{ $activite->id }}"
                                                                    data-intitule-activite="{{ $activite->intitule }}"
                                                                    data-toggle="tooltip" title="modifier l'intitulé de cette activité">
                                                                    <i class="fa fa-edit"></i>
                                                                </a>

                                                            @endif

                                                            @if (Auth::user()->isAuthorized('activites', 'delete'))

                                                                <a href="#"
                                                                    class="btn btn-outline-danger pull-right btn-supprimer-activite-bdd btn-sm"
                                                                    data-toggle="tooltip" title="Supprimer cette activité"
                                                                    data-id-activite="{{ $activite->id }}">
                                                                    <i class="fa fa-trash"></i>
                                                                </a>

                                                        @endif


                                                        </span>


                                                        {{-- @if (Auth::user()->isAuthorized('activites', 'delete'))

                                                            <span class="col mtop-60">
                                                                <a href="#"
                                                                    class="btn btn-outline-danger pull-right btn-supprimer-activite-bdd btn-sm"
                                                                    data-toggle="tooltip" title="Supprimer cette activité"
                                                                    data-id-activite="{{ $activite->id }}">
                                                                    <i class="fa fa-trash"></i>
                                                                </a>
                                                            </span>

                                                        @endif --}}


                                                    </li>
                                                @empty

                                @endforelse
                                </ul>
                                </td>
                                <td nowrap class="text-center">

                                    @if (Auth::user()->isAuthorized('activites', 'read'))


                                        <a href="#" class="btn bg-green btn-sm " data-toggle="tooltip"
                                            title="Visualiser cette activité">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                    @endif
                                    
                                </td>
                                </tr>
                            @empty


                            @endforelse
                            @endif

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
@endsection
