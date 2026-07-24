@extends('admin.index')


@section('header-title')
    Déclinez le projet en plusieurs actions à mener
@endsection

@section('title')
    Déclinez le projet en plusieurs actions à mener
@endsection

@section('js')
    <script>
        $(function(e) {

            var table_actions_obj = $("#table-actions").DataTable();
        });
    </script>
@endsection

@section('content')

    <section class="section-bg">

        <div class="container-fluid">




            <div class="row card-header d-flex align-items-center has-shadow">
                <h3 class="h4">Choisir un projet pour voir ses actions</h3>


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

                        <div class="col-12 col-sm-6 form-group">


                            <label for="projet_id_action">Sélectionner un projet </label>
                            <select name="projet_id" id="projet_id_action" data-live-search="true"
                                class="form-control selectpicker show-tick">

                                <option value="">Sélectionner un projet</option>


                                @if (session()->has('all_projets'))
                                    @forelse (session()->get("all_projets") as $projet)
                                        @if (session()->has('id_projet') && session()->get('id_projet') == $projet->id)
                                            <option value="{{ $projet->id }}" selected>{{ $projet->intitule_projet }}
                                            </option>
                                        @else
                                            <option value="{{ $projet->id }}">{{ $projet->intitule_projet }}</option>
                                        @endif
                                    @empty
                                    @endforelse
                                @endif

                                {{-- @forelse ($all_projets as $projet)
                                        
                                
                                        @if (session()->has('id_projet') && session()->get('id_projet') == $projet->id)
                                            
                                        <option value="{{ $projet->id }}" selected>{{ $projet->intitule_projet }}</option>
                                        @else
                                            
                                        <option value="{{ $projet->id }}">{{ $projet->intitule_projet }}</option>
                                        @endif
                                    @empty
                                        
                                    @endforelse --}}

                            </select>
                        </div>
                    </form>
                </div>
            </div>

            <div class="row mt-3 mb-2 ">

                <div class="col-12 col-sm-6 ">

                    @if (Auth::user()->isAuthorized('objectif_specifique', 'create'))
                        <a href="#" class="btn btn-primary float-right" id="ajouter_objectif_specifique">

                            <i class="fa fa-user-plus">&nbsp;</i> Ajoutez des objectifs spécifiques
                        </a>
                    @endif
                </div>
                <div class="col-12 col-sm-6 ">

                    @if (Auth::user()->isAuthorized('resultat_attendu', 'create'))
                        <a href="#" class="btn btn-outline-warning " id="add_nouveau_resultat_attendu_index">

                            <i class="fa fa-user-md">&nbsp;</i> Ajoutez de nouveaux résultats attendus
                        </a>
                    @endif
                </div>

            </div>

            <div class=" row mt-4 card-header d-flex align-items-center has-shadow">
                <h3 class="h4">Liste des actions du projet sélectionné</h3>
            </div>
            <div class=" row mt-3 card-body bg-white has-shadow">
                <div class="table-responsive w-100">
                    <table class=" w-100 table table-striped  table-bordered table-sm " id="table-actions">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Objectif spécifique</th>
                                <th>Intitulés des Actions</th>
                                <th nowrap class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>


                            @if (session()->has('list_objectifs_specifiques_actions'))
                                @php
                                    $compteur = 1;
                                @endphp
                                @forelse (session()->get("list_objectifs_specifiques_actions") as $objectif_specifique)
                                    <tr class="ligne-tableau-action"
                                        data-id-objectif-specifique="{{ $objectif_specifique->id }}">
                                        <th scope="row">{{ $compteur++ }}</th>
                                        <td>

                                            @if (Auth::user()->isAuthorized('objectif_specifique', 'read'))
                                                <a href="{{ route('objectif-specifique.show', $objectif_specifique->id) }}"
                                                    class="mt-2 lien-intitule-obj-specifique"
                                                    data-id-objectif-specifique="{{ $objectif_specifique->id }}">
                                                    {{ $objectif_specifique->intitule }}
                                                </a>
                                            @endif
                                            &nbsp;

                                            @if (Auth::user()->isAuthorized('objectif_specifique', 'edit'))
                                                <a href="#"
                                                    class="mt-2  btn-outline-warning btn-sm btn-edit-objectif-intitule"
                                                    data-id-objectif-specifique="{{ $objectif_specifique->id }}"
                                                    data-intitule-objectif-specifique="{{ $objectif_specifique->intitule }}"
                                                    data-toggle="tooltip" title="modifier l'intitulé de cet objectif">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                            @endif

                                            <br />

                                            <span class="col mt-2">

                                                @if (Auth::user()->isAuthorized('actions', 'create'))
                                                    <a href="#" class="btn bg-orange btn-sm btn-gerer-action "
                                                        data-toggle="tooltip" title="Gérer les actions"
                                                        data-id-objectif-specifique="{{ $objectif_specifique->id }}"
                                                        data-intitule-objectif-specifique="{{ $objectif_specifique->intitule }}">
                                                        <i class="fa fa-plus-circle"></i>
                                                        Ajouter des actions
                                                    </a>
                                                @endif

                                                @if (Auth::user()->isAuthorized('objectif_specifique', 'delete'))
                                                    <a href="#"
                                                        class="btn btn-outline-secondary btn-sm btn-supprimer-objectif-specifique "
                                                        data-toggle="tooltip" title="Supprimer cet objectif spécifique"
                                                        data-id-objectif-specifique="{{ $objectif_specifique->id }}"
                                                        data-intitule-objectif-specifique="{{ $objectif_specifique->intitule }}">
                                                        <i class="fa fa-trash">Supprimer cet objectif</i>
                                                    </a>
                                                @endif

                                            </span>
                                        </td>
                                        <td nowrap class="text-center">
                                            <ul class="ma-liste">

                                                @forelse ($objectif_specifique->listeActionsObjectifSpecifique as $action)
                                                    <li data-id-action="{{ $action->id }}">
                                                        <span class="col ">

                                                            @if (Auth::user()->isAuthorized('actions', 'read'))
                                                                <a href="{{ route('actions.show', $action->id) }}"
                                                                    class="lien-intitule-action"
                                                                    data-id-action="{{ $action->id }}">
                                                                    {{ $action->intitule }}
                                                                </a>
                                                            @endif
                                                            &nbsp;

                                                            @if (Auth::user()->isAuthorized('actions', 'edit'))
                                                                <a href="#"
                                                                    class=" btn-outline-warning btn-sm btn-edit-action-intitule"
                                                                    data-id-action="{{ $action->id }}"
                                                                    data-intitule-action="{{ $action->intitule }}"
                                                                    data-toggle="tooltip"
                                                                    title="modifier l'intitulé de cette action">
                                                                    <i class="fa fa-edit"></i>
                                                                </a>
                                                            @endif

                                                            @if (Auth::user()->isAuthorized('actions', 'delete'))
                                                            <a href="#"
                                                                class="btn btn-outline-danger pull-right btn-supprimer-action-bdd btn-sm"
                                                                data-toggle="tooltip" title="Supprimer cette action"
                                                                data-id-action="{{ $action->id }}">
                                                                <i class="fa fa-trash"></i>
                                                            </a>
                                                        @endif

                                                        </span>

                                                      
                                                        {{-- <span class="col ">
                                                            @if (Auth::user()->isAuthorized('actions', 'delete'))
                                                                <a href="#"
                                                                    class="btn btn-outline-danger pull-right btn-supprimer-action-bdd btn-sm"
                                                                    data-toggle="tooltip" title="Supprimer cette action"
                                                                    data-id-action="{{ $action->id }}">
                                                                    <i class="fa fa-trash"></i>
                                                                </a>
                                                            @endif
                                                        </span> --}}

                                                        


                                                    </li>
                                                @empty
                                                @endforelse
                                            </ul>
                                        </td>
                                        <td>

                                            @if (Auth::user()->isAuthorized('objectif_specifique', 'read'))
                                                <a href="{{ route('objectif-specifique.show', $objectif_specifique->id) }}"
                                                    class="btn bg-green btn-sm " data-toggle="tooltip"
                                                    title="Visualiser cette action">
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
