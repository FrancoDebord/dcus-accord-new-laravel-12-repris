@extends('admin.index')

@section('header-title')
    Visualisation des infos sur les accords de coopération
@endsection
@section('title')
    Visualisation des infos sur les accords de coopération
@endsection


@section('content')

    <section class="section-bg">

        <div class="container-fluid">

            <div class="row mb-2 mtop-20">
                <div class="col-12">

                    <a href="{{ route('accord-cooperation.index') }}" class="btn btn-primary">Retour</a>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">

                        @php

                            $id_universites_admin = Auth::user()->id_universites_couvertes_array(); //Ici dans un tableau, le ou les Ids des universités que cet administrateur connecté couvre

                            $partenaire_ayant_cree_accord = $accordCooperation ? explode(',', $accordCooperation->partenaire_ayant_cree_accord) : []; //Ceci contient l'id ou les IDs des universités que l'administrateur ayant créé cet accord courvrait.

                            //Dans cette variable, nous essayons de voir s'il y a au moins un partenaire en commun entre l'administrateur ayant créé l'accord et l'administrateur
                            // présentement connecté. Si c'est oui, alors on permet à celui qui est connecté de pouvoir apporter quelques modifications mineures à l'accord comme
                            // par exemple, ajout de partenaire, d'établissement cible. Mais il ne pourra pas supprimer l'accord ni un partenaire ni un établissement cible
                            $droit_de_modifier_accord = count(array_intersect($partenaire_ayant_cree_accord, $id_universites_admin)) > 0 || empty($partenaire_ayant_cree_accord) || $id_universites_admin == [0] || in_array($accordCooperation->partenaire_beninois_id,$id_universites_admin);
                        @endphp

                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Détails des infos sur l'accord de coopération :
                                <span
                                    class="badge-warning p-2 lien-intitule-accord">{{ $accordCooperation ? $accordCooperation->intitule : ' Accord inexistant' }}
                                </span>
                                &nbsp;

                                @if (Auth::user()->isAuthorized('accord_cooperation', 'edit') &&
                                        (Auth::user()->id == $accordCooperation->user_created || empty($accordCooperation->user_created) || $droit_de_modifier_accord))
                                    <a href="{{ route('accord-cooperation.edit', $accordCooperation->id) }}"
                                        class=" mt-3 btn btn-outline-warning btn-sm btn-edit-intitule-accord "
                                        data-id-accord="{{ $accordCooperation->id }}"
                                        data-intitule-accord="{{ $accordCooperation->intitule }}" data-toggle="tooltip"
                                        title="modifier l'intitulé de cet accord">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <br>
                                    {{-- <a href="{{ route("genererPDFAccord",["id_accord"=>$accordCooperation->id]) }}" target="_blank" class="btn btn-outline-warning btn-sm "
                                        data-id-accord="{{ $accordCooperation->id }}"
                                        data-intitule-accord="{{ $accordCooperation->intitule }}" data-toggle="tooltip"
                                        title="Imprimer le PDF généré de cet accord">
                                        <i class="fas fa-print"> &nbsp;</i> Imprimer
                                    </a> --}}
                                @endif
                            </h3>
                        </div>

                        <div class="card-body">

                            <div class="row">

                                <div class="col-12 col-sm-6">
                                    Pourcentage d'exécution : <span
                                        class="badge badge-info p-2">{{ $accordCooperation ? $accordCooperation->pourcentage_execution : 0.0 }}%</span>
                                </div>
                                <div class="col-12 col-sm-6">
                                    Etat d'exécution des projets liés à cet accord : <span
                                        class="badge badge-info p-2">{{ $accordCooperation ? $accordCooperation->etat_execution : 'Action inexistante' }}</span>
                                </div>

                                <div class="col-12 text-center mt-3">

                                    @if (Auth::user()->isAuthorized('tache', 'read'))
                                        <a href="{{ route('detailTachesActivitesActionsObjectifSpecifiqueProjetAccord', ['id_accord' => $accordCooperation->id]) }}"
                                            class="">
                                            Détails
                                        </a>
                                    @endif
                                </div>

                                <div class="progress w-100 mt-3" style="height: 35px">

                                    @php
                                        $class_bg = 'bg-success';

                                        if ($accordCooperation) {
                                            if ($accordCooperation->pourcentage_execution < 30) {
                                                $class_bg = 'bg-danger';
                                            } elseif ($accordCooperation->pourcentage_execution < 60) {
                                                $class_bg = 'bg-warning';
                                            } else {
                                                $class_bg = 'bg-success';
                                            }
                                        }
                                    @endphp
                                    <div class="progress-bar progress-bar-striped   {{ $class_bg }}" role="progressbar"
                                        style="width: {{ $accordCooperation ? $accordCooperation->pourcentage_execution : 0.0 }}%"
                                        aria-valuenow="{{ $accordCooperation ? $accordCooperation->pourcentage_execution : 0.0 }}"
                                        aria-valuemin="0" aria-valuemax="100">
                                        {{ $accordCooperation ? $accordCooperation->pourcentage_execution : 0.0 }}%
                                        d'exécution</div>
                                </div>


                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="row">
                <div class="col-12">
                    <div class="card">



                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Informations de l'accord de coopération</h3>
                        </div>

                        <div class="card-body">

                            <div class="row">


                                <div class="col-12 col-sm-6 mt-3">
                                    <h4>Intitulé de l'accord : </h4>
                                    {{ $accordCooperation->intitule }}

                                </div>
                                <div class="col-12 col-sm-6 mt-3">
                                    <h4>Référence de l'accord : </h4>
                                    <p class="text-justify">
                                        {{ $accordCooperation->reference_accord }}
                                    </p>

                                </div>
                                <div class="col-12 col-sm-6  mt-3">
                                    <h4>Résumé de l'accord : </h4>
                                    <p class="text-justify">
                                        {{ $accordCooperation->resume_accord }}
                                    </p>

                                </div>
                                <div class="col-12 col-sm-6  mt-3">
                                    <h4>Description complète de l'accord : </h4>

                                    <p class="text-justify">
                                        {{ $accordCooperation->description_complete_accord }}
                                    </p>

                                </div>

                                <div class="col-12 col-sm-6  mt-3">
                                    <h4>Initiateur du projet (Partenaire béninois) : </h4>
                                    {{ ucfirst($accordCooperation->partenaire_beninois()->get()[0]->nom_structure) }}

                                </div>
                                <div class="col-12 col-sm-6  mt-3">
                                    <h4>Etablissement initiateur : </h4>
                                    {{ $accordCooperation->etablissement_partenaire_beninois ? $accordCooperation->etablissement_partenaire_beninois->nom_structure : 'Tous les établissements' }}

                                </div>

                                <div class="col-12 col-sm-6  mt-3">
                                    <h4>Domaine(s) de l'accord : </h4>

                                    <ul class="ma-liste">

                                        @forelse (explode(",", $accordCooperation->domaine) as $key => $domaine)
                                            <li>
                                                {{ ucfirst($domaine) }}
                                            </li>

                                        @empty
                                        @endforelse


                                    </ul>

                                </div>

                                <div class="col-12 col-sm-6  mt-3">
                                    <h4>Nature de l'accord : </h4>
                                    @php
                                        // $natures_accord = $accordCooperation->nature_accord()->get();
                                    @endphp
                                    {{-- <ul class="ma-liste">

                                            @forelse ($natures_accord as $key => $nature)

                                                <li>
                                                    {{ ucfirst($nature->intitule_nature) }}
                                                </li>

                                                @empty

                                            @endforelse


                                            </ul> --}}

                                    {{ ucfirst($accordCooperation->nature_accord) }}

                                </div>
                                <div class="col-12 col-sm-6  mt-3">
                                    <h4>Type de l'accord : </h4>
                                    {{ ucfirst($accordCooperation->type_accord) }}

                                </div>
                                <div class="col-12 col-sm-6  mt-3">
                                    <h4>Document de l'accord : </h4>
                                    @if ($accordCooperation->document)
                                        <a href="{{ asset($accordCooperation->document) }}"
                                            target="_blank">{{ ucfirst($accordCooperation->document) }}</a>
                                    @else
                                        Aucun document n'a été téléversé pour cet accord
                                    @endif

                                </div>
                                <div class="col-12 col-sm-6  mt-3">
                                    <h4>Date de première signature de l'accord : </h4>
                                    {{ ucfirst($accordCooperation->date_signature) }}

                                </div>


                                <div class="col-12 mt-3">

                                    @if (Auth::user()->isAuthorized('accord_cooperation', 'edit') &&
                                            (Auth::user()->id == $accordCooperation->user_created || empty($accordCooperation->user_created)))
                                        <a href="{{ route('accord-cooperation.edit', $accordCooperation->id) }}"
                                            class="btn btn-primary">
                                            <i class="fa fa-edit">&nbsp;</i> Editer
                                        </a>
                                    @endif

                                    @if (Auth::user()->isAuthorized('accord_cooperation', 'delete') &&
                                            (Auth::user()->id == $accordCooperation->user_created || empty($accordCooperation->user_created)))
                                        <a href="#" class="btn btn-danger btn-supprimer-accord"
                                            data-id-accord-cooperation="{{ $accordCooperation->id }}">
                                            <i class="fa fa-trash">&nbsp;</i> Supprimer cet accord de coopération
                                        </a>
                                    @endif



                                </div>
                            </div>


                        </div>
                    </div>
                </div>


            </div>

            <section class="row dashboard-counts no-padding-bottom mtop-40">
                <div class="container-fluid">
                    <div class="row bg-white has-shadow">
                        <!-- Item -->
                        <div class="col-sm-6">
                            <div class="item d-flex align-items-center">
                                <div class="icon bg-violet"><i class="fa fa-university"></i></div>
                                <div class="title"><span>Nombre de <br>partenaires signataires</span>
                                    <div class="progress">
                                        <div role="progressbar" style="width: 25%; height: 4px;" aria-valuenow="25"
                                            aria-valuemin="0" aria-valuemax="100" class="progress-bar bg-violet"></div>
                                    </div>
                                </div>
                                <div class="number"><strong>{{ count($list_partenaires_signataires) + 1 }} </strong>

                                </div>
                            </div>
                        </div>
                        <!-- Item -->
                        <div class="col-sm-6">
                            <div class="item d-flex align-items-center">
                                <div class="icon bg-red"><i class="fa fa-university"></i></div>
                                <div class="title"><span>Nombre <br>d'établissements cibles</span>
                                    <div class="progress">
                                        <div role="progressbar" style="width: 70%; height: 4px;" aria-valuenow="70"
                                            aria-valuemin="0" aria-valuemax="100" class="progress-bar bg-red"></div>
                                    </div>
                                </div>
                                <div class="number"><strong>{{ count($list_etablissements_cibles) }}</strong></div>
                            </div>
                        </div>

                    </div>
                </div>
            </section>



            <div class="row mt-4">


                <div class="col-12 col-sm-12 col-md-6">
                    <div class="card">



                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Liste des partenaires signataires</h3>
                        </div>

                        <div class="card-body">

                            <div class="row">

                                @forelse ($list_partenaires_signataires as $partenaire)
                                    <div class="col-12 col-sm-12 mt-2  mb-2 li-partenaire-accord"
                                        data-id-accord-cooperation="{{ $accordCooperation->id }}"
                                        data-id-partenaire="{{ $partenaire->id }}">

                                        @if (Auth::user()->isAuthorized('partenaires', 'read'))
                                            <a
                                                href="{{ route('partenaire.show', $partenaire->id) }}">{{ $partenaire->nom_structure }}</a>
                                        @endif

                                        @if (Auth::user()->isAuthorized('accord_cooperation', 'edit') &&
                                                (Auth::user()->id == $accordCooperation->user_created || empty($accordCooperation->user_created)))
                                            <a href="#"
                                                class=" btn-supprimer-partenaire-accord  btn-outline-danger d-inline-flex btn-sm pull-right"
                                                data-toggle="tooltip"
                                                title="Supprimer le partenaire {{ $partenaire->nom_structure }}"
                                                data-id-accord-cooperation="{{ $accordCooperation->id }}"
                                                data-id-partenaire="{{ $partenaire->id }}">
                                                <i class="fa fa-trash"></i>
                                            </a>
                                        @endif

                                    </div>
                                @empty
                                    <div class="col-12 col-md-6 offset-3">
                                        <p class="alert alert-info text-center">
                                            Aucun partenaire signataire
                                        </p>
                                    </div>
                                @endforelse
                                <div class="col-12 col-sm-12 mt-2">

                                    @if (Auth::user()->isAuthorized('partenaires', 'read'))
                                        <a href="{{ route('partenaire.show', $partenaire_beninois->id) }}">{{ $partenaire_beninois->nom_structure }}
                                            (Partenaire béninois)</a>
                                    @endif
                                </div>
                                <div class="col-12 mt-3">

                                    @if (Auth::user()->isAuthorized('accord_cooperation', 'edit') && $droit_de_modifier_accord)
                                        <a href="#" class="btn btn-outline-info btn-add-partenaires-accord"
                                            data-id-accord-cooperation="{{ $accordCooperation->id }}">
                                            <i class="fa fa-plus-circle">&nbsp;</i> Ajouter un nouveau partenaire</a>
                                    @endif

                                </div>
                            </div>

                        </div>
                    </div>
                </div>



                {{--  les accords de cooperation impliqués  --}}

                <div class="col-12 col-sm-12 col-md-6" id="list-accord">
                    <div class="card">


                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4">Liste des établissements cibles</h3>
                        </div>

                        <div class="card-body">

                            <div class="row">

                                @forelse ($list_etablissements_cibles as $etablissement)
                                    <div class="col-12 col-sm-12 mt-2 li-etablissement-cible"
                                        data-id-accord-cooperation="{{ $accordCooperation->id }}"
                                        data-id-partenaire="{{ $etablissement->pivot->partenaire_id }}"
                                        data-id-etablissement-cible="{{ $etablissement->id }}">

                                        @if ($etablissement->id == 0)
                                            @if ($etablissement->partenaire_id != 0)
                                                <a href="#">
                                                    {{ $etablissement->appellation ?? 'Tous établissements' }}
                                                    ({{ $etablissement->PartenaireAffilie->nom_structure ?? '' }})</a>
                                            @else
                                                <a href="#">
                                                    {{ $etablissement->appellation ?? 'Tous établissements' }} (Tous les
                                                    partenaires)</a>
                                            @endif
                                        @else
                                            <a
                                                href="{{ $etablissement->id ? route('structure-partenaire.show', $etablissement->id) : '#' }}">
                                                {{ $etablissement->nom_structure ?? 'Etablissement supprimé' }}
                                            </a>
                                        @endif


                                        &nbsp;

                                        @if (Auth::user()->isAuthorized('accord_cooperation', 'edit') &&
                                                (Auth::user()->id == $accordCooperation->user_created || empty($accordCooperation->user_created)))
                                            <a href="#"
                                                class=" btn-supprimer-etablissement-cible  btn-outline-danger d-inline-flex btn-sm pull-right"
                                                data-toggle="tooltip" title="Supprimer cet établissement cible "
                                                data-id-accord-cooperation="{{ $accordCooperation->id }}"
                                                data-id-partenaire="{{ $etablissement->pivot->partenaire_id }}"
                                                data-id-etablissement-cible="{{ $etablissement->id }}">
                                                <i class="fa fa-trash"></i>
                                            </a>
                                        @endif

                                    </div>
                                @empty
                                    <div class="col-6 offset-3">
                                        <p class="alert alert-info text-center">
                                            Aucun établissement cible pour cet accord.
                                        </p>
                                    </div>
                                @endforelse

                                <div class="col-12 mt-3">

                                    @if (Auth::user()->isAuthorized('accord_cooperation', 'edit') && $droit_de_modifier_accord)
                                        <a href="#"
                                            class="btn btn-outline-info  btn-add-etablissements-cibles-accord"
                                            data-id-accord-cooperation="{{ $accordCooperation->id }}">
                                            <i class="fa fa-plus-circle">&nbsp;</i> Ajouter un nouvel établissement
                                            cible</a>
                                    @endif

                                </div>

                            </div>

                        </div>
                    </div>
                </div>

                <div class="col-12 mt-3">

                    @if (Auth::user()->isAuthorized('accord_cooperation', 'create'))
                        <a href="{{ route('accord-cooperation.create') }}" class="btn btn-outline-primary">
                            <i class="fa fa-user-plus">&nbsp;</i> Ajouter un nouvel accord
                        </a>
                    @endif
                </div>


            </div>


            <section class="row dashboard-counts no-padding-bottom mtop-40 w-100">
                <div class="container-fluid">
                    <div class="row bg-white has-shadow">
                        <!-- Item -->
                        <div class="col-sm-6 col-lg-4">
                            <div class="item d-flex align-items-center">
                                <div class="icon bg-warning"><i class="fa fa-bus"></i></div>
                                <div class="title"><span>Nombre de <br> projets</span>
                                    <div class="progress">
                                        <div role="progressbar" style="width: 25%; height: 4px;" aria-valuenow="25"
                                            aria-valuemin="0" aria-valuemax="100" class="progress-bar bg-warning"></div>
                                    </div>
                                </div>
                                <div class="number">
                                    <strong>{{ count($list_projets_concernes) }} </strong>

                                    &nbsp;
                                    @if (Auth::user()->isAuthorized('projet', 'read'))
                                        <a href="{{ route('detailListProjetsAccords', ['id_accord' => $accordCooperation->id]) }}"
                                            class="xx-small badge btn-link ">
                                            <i class="fa fa-more">&nbsp;</i> Détails
                                        </a>
                                    @endif

                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-lg-4">
                            <div class="item d-flex align-items-center">
                                <div class="icon bg-success"><i class="fa fa-cc-visa"></i></div>
                                <div class="title"><span>Nombre d'<br> activités hors projets</span>
                                    <div class="progress">
                                        <div role="progressbar" style="width: 25%; height: 4px;" aria-valuenow="25"
                                            aria-valuemin="0" aria-valuemax="100" class="progress-bar bg-success"></div>
                                    </div>
                                </div>
                                <div class="number">
                                    <strong>{{ count($activites_hors_projet_concernes) }} </strong>
                                    &nbsp;
                                    <a href="#" class="xx-small badge btn-link ">
                                        <i class="fa fa-more">&nbsp;</i> Détails
                                    </a>

                                </div>
                            </div>
                        </div>

                        <!-- Item -->
                        <div class="col-sm-6 col-lg-4">
                            <div class="item d-flex align-items-center">
                                <div class="icon bg-yellow"><i class="fa fa-university"></i></div>
                                <div class="title"><span>Nombre <br>d'objectifs spécifiques</span>
                                    <div class="progress">
                                        <div role="progressbar" style="width: 70%; height: 4px;" aria-valuenow="70"
                                            aria-valuemin="0" aria-valuemax="100" class="progress-bar bg-yellow"></div>
                                    </div>
                                </div>
                                <div class="number">
                                    <strong>{{ $count_objectifs_specifiques }}</strong>
                                    &nbsp;

                                    @if (Auth::user()->isAuthorized('objectif_specifique', 'read'))
                                        <a href="{{ route('detailObjectifsSpecifiquesProjetAccord', ['id_accord' => $accordCooperation->id]) }}"
                                            class="xx-small badge btn-link ">
                                            <i class="fa fa-more">&nbsp;</i> Détails
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>


                        <!-- Item -->
                        <div class="col-sm-6 col-lg-4">
                            <div class="item d-flex align-items-center">
                                <div class="icon bg-red"><i class="fa fa-university"></i></div>
                                <div class="title"><span>Nombre <br>d'actions</span>
                                    <div class="progress">
                                        <div role="progressbar" style="width: 70%; height: 4px;" aria-valuenow="70"
                                            aria-valuemin="0" aria-valuemax="100" class="progress-bar bg-red"></div>
                                    </div>
                                </div>
                                <div class="number">
                                    <strong>{{ $count_actions }}</strong>
                                    &nbsp;

                                    @if (Auth::user()->isAuthorized('actions', 'read'))
                                        <a href="{{ route('detailActionsObjectifSpecifiqueProjetAccord', ['id_accord' => $accordCooperation->id]) }}"
                                            class="xx-small badge btn-link ">
                                            <i class="fa fa-more">&nbsp;</i> Détails
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>


                        <!-- Item -->
                        <div class="col-sm-6 col-lg-4">
                            <div class="item d-flex align-items-center">
                                <div class="icon bg-secondary"><i class="fa fa-university"></i></div>
                                <div class="title"><span>Nombre <br>d'activités</span>
                                    <div class="progress">
                                        <div role="progressbar" style="width: 70%; height: 4px;" aria-valuenow="70"
                                            aria-valuemin="0" aria-valuemax="100" class="progress-bar bg-secondary">
                                        </div>
                                    </div>
                                </div>
                                <div class="number">
                                    <strong>{{ $count_activites }}</strong>
                                    &nbsp;

                                    @if (Auth::user()->isAuthorized('activites', 'read'))
                                        <a href="{{ route('detailActivitesActionsObjectifSpecifiqueProjetAccord', ['id_accord' => $accordCooperation->id]) }}"
                                            class="xx-small badge btn-link ">
                                            <i class="fa fa-more">&nbsp;</i> Détails
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>


                        <!-- Item -->
                        <div class="col-sm-6 col-lg-4">
                            <div class="item d-flex align-items-center">
                                <div class="icon bg-primary"><i class="fa fa-cc-amex"></i></div>
                                <div class="title"><span>Nombre <br>de tâches</span>
                                    <div class="progress">
                                        <div role="progressbar" style="width: 70%; height: 4px;" aria-valuenow="70"
                                            aria-valuemin="0" aria-valuemax="100" class="progress-bar bg-primary"></div>
                                    </div>
                                </div>
                                <div class="number">
                                    <strong>{{ $count_taches }}</strong>
                                    &nbsp;

                                    @if (Auth::user()->isAuthorized('tache', 'read'))
                                        <a href="{{ route('detailTachesActivitesActionsObjectifSpecifiqueProjetAccord', ['id_accord' => $accordCooperation->id]) }}"
                                            class="xx-small badge btn-link ">
                                            <i class="fa fa-more">&nbsp;</i> Détails
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </section>



            <div class="row mt-3">
                <div class="col-12">
                    <div class="card">



                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4"> Liste des projets </h3>
                        </div>

                        <div class="card-body">

                            <div class="row">

                                <div class="col-12">

                                    <ul class="ma-liste row">

                                        @forelse ($list_projets_concernes  as $projet)
                                            @if (Auth::user()->isAuthorized('projet', 'read'))
                                                <li class="col-12 ">
                                                    <a
                                                        href="{{ route('projet.show', $projet->id) }}">{{ $projet->intitule_projet }}</a>
                                                </li>
                                            @endif
                                        @empty
                                            <li class="alert alert-warning col-12 text-center">
                                                Aucun projet sur cet accord
                                            </li>
                                        @endforelse
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>



            <div class="row mt-3">
                <div class="col-12">
                    <div class="card">


                        <div class="card-header d-flex align-items-center">
                            <h3 class="h4"> Liste des activités hors projets </h3>
                        </div>

                        <div class="card-body">

                            <div class="row">

                                <div class="col-12">

                                    <ul class="ma-liste row">

                                        @forelse ($activites_hors_projet_concernes  as $activite_hors_projet)
                                            @if (Auth::user()->isAuthorized('activite_hors_projet', 'read'))
                                                <li class="col-12 col-sm-6 col-md-4">
                                                    <a
                                                        href="{{ route('activitehorsprojet.show', $activite_hors_projet->id) }}">{{ $activite_hors_projet->intitule_activite }}</a>
                                                </li>
                                            @endif
                                        @empty
                                            <li class="alert alert-warning col-12 text-center">
                                                Aucune activité hors projet sur cet accord
                                            </li>
                                        @endforelse
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
@endsection
