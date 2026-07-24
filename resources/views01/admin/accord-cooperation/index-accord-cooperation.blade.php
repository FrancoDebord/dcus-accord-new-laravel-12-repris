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


                    @if (Auth::user()->isAuthorized('accord_cooperation', 'create'))
                        <a href="{{ route('accord-cooperation.create') }}" class="btn btn-primary float-right">

                            <i class="fa fa-user-plus">&nbsp;</i> Ajouter un nouvel accord
                        </a>
                    @endif
                </div>
            </div>


            <div class="card-header d-flex align-items-center has-shadow">
                <h3 class="h4">Liste des accords de coopération </h3>
            </div>

            <div class="col-12 mt-3 mb-3 text-center">

                <form action="#" class="col-12 " id="form-universite-user" method="GET"
                    style="background: white; padding:15px;">
                    @csrf

                    <div class="row">

                        <div class="col-12 col-md-5 form-group-sm">
                            <label for="universite_user">
                                Voir pour l'université
                            </label>
                            <select name="universite_user" id="universite_user" class="form-control select_universite_user">
                                <option value="">--Sélectionner une université--</option>

                                @foreach (Auth::user()->universites() as $universite_user)
                                    <option value="{{ $universite_user->id }}"
                                        {{ Request::get('universite_user') == $universite_user->id ? 'selected' : '' }}>
                                        {{ $universite_user->intitule }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        @php
                            
                            $list_etablissements_user = null;
                            $id_partenaire = Request::get('universite_user');
                            if (!empty($id_partenaire)) {
                                $partenaire = App\Partenaire::find($id_partenaire);
                            
                                if (!empty($partenaire)) {
                                    if (!empty(Auth::user()->structure_affiliee_id)) {
                                        $list_etablissements_user = App\StructureAffilieePartenaire::where('partenaire_id', $partenaire->id)
                                            ->whereIn('id', explode(',', Auth::user()->structure_affiliee_id))
                                            ->get();
                                    } else {
                                        $list_etablissements_user = App\StructureAffilieePartenaire::where('partenaire_id', $partenaire->id)->get();
                                    }
                                }
                            }
                            
                            if (empty($list_etablissements_user)) {
                                $list_etablissements_user = Auth::user()->structuresAffiliees();
                            }
                        @endphp


                        <div class="col-12 col-md-5 form-group-sm">
                            <label for="structure_affiliee_user">
                                Voir pour la structure affiliée
                            </label>
                            <select name="structure_affiliee_user" id="structure_affiliee_user"
                                class="form-control select_structure_affiliee_user">
                                <option value="">--Sélectionner une structure--</option>

                                @foreach ($list_etablissements_user as $structure)
                                    <option value="{{ $structure->id }}"
                                        {{ Request::get('structure_affiliee_user') == $structure->id ? 'selected' : '' }}>
                                        {{ $structure->nom_structure }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 col-md-2 form-group-sm" style="margin-top : 30px">
                            <button type="submit" class="btn btn-outline-info ">
                                <i class="fa fa-check">&nbsp;</i>
                                Valider
                            </button>
                        </div>
                    </div>

                </form>


            </div>

            <div class="card-body bg-white has-shadow">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-sm  " id="table-accord">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Date signature</th>
                                <th data-toggle="tooltip" content="Intitulé de l'accord">Intitulé</th>
                                <th data-toggle="tooltip" content="Partenaire Béninois">Part. Bénin</th>
                                <th data-toggle="tooltip" content="Etablissement cible">Etabl. cible</th>
                                <th data-toggle="tooltip" content="Partenaires de l'accord">Partenaires</th>
                                <th nowrap class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>


                            @php
                                // $id_universites_admin == [0], cela suppose que c'est un super administrateur; il gère tous les sites.
                                $id_universites_admin = Auth::user()->id_universites_couvertes_array(); //Ici dans un tableau, le ou les Ids des universités que cet administrateur connecté couvre
                                
                            @endphp

                            @forelse ($list_accord_cooperation as $accord)
                                @php
                                    $partenaire_ayant_cree_accord = explode(',', $accord->partenaire_ayant_cree_accord); //Ceci contient l'id ou les IDs des universités que l'administrateur ayant créé cet accord courvrait.
                                    
                                    //Dans cette variable, nous essayons de voir s'il y a au moins un partenaire en commun entre l'administrateur ayant créé l'accord et l'administrateur
                                    // présentement connecté. Si c'est oui, alors on permet à celui qui est connecté de pouvoir apporter quelques modifications mineures à l'accord comme
                                    // par exemple, ajout de partenaire, d'établissement cible. Mais il ne pourra pas supprimer l'accord ni un partenaire ni un établissement cible
                                    $droit_de_modifier_accord = count(array_intersect($partenaire_ayant_cree_accord, $id_universites_admin)) > 0 || empty($partenaire_ayant_cree_accord) || $id_universites_admin == [0];
                                    
                                @endphp

                                <tr class="ligne-tableau-accord" data-id-accord-cooperation="{{ $accord->id }}">
                                    <td scope="row">{{ '' }}</td>
                                    <td scope="row">{{ $accord->date_signature . ' (' . $accord->id . ')' }}</td>
                                    <td>{{ $accord->intitule }}</td>
                                    {{-- <td>{{ $accord->reference_accord }}</td> --}}
                                    <td>{{ $accord->partenaire_beninois->intitule ?? 'Partenaire béninois supprimé' }}</td>
                                    <td nowrap class="text-center">
                                        <ul class="list-unstyled">

                                            @forelse ($accord->etablissement_cible_accord_cooperation as $etablissement)
                                                <li class="mt-2 li-etablissement-cible"
                                                    data-id-accord-cooperation="{{ $accord->id }}"
                                                    data-id-partenaire="{{ $etablissement->pivot->partenaire_id }}"
                                                    data-id-etablissement-cible="{{ $etablissement->id }}">

                                                    @if ($etablissement->pivot->structure_affiliee_partenaire_id == 0)
                                                        @if ($etablissement->pivot->partenaire_id != 0)
                                                            <a href="#">
                                                                {{ $etablissement->pivot->appellation ?? 'Tous établissements' }}
                                                                ({{ $etablissement->PartenaireAffilie->intitule ?? '' }})</a>
                                                        @else
                                                            <a href="#">
                                                                {{ $etablissement->pivot->appellation ?? 'Tous établissements' }}
                                                                (Tous les partenaires)</a>
                                                        @endif
                                                    @else
                                                        <a
                                                            href="{{ $etablissement->id ? route('structure-partenaire.show', $etablissement->id) : '#' }}">
                                                            {{ $etablissement->nom_structure ?? 'Etablissement supprimé' }}
                                                        </a>
                                                    @endif

                                                    &nbsp;

                                                    @if (Auth::user()->isAuthorized('accord_cooperation', 'edit') &&
                                                            (Auth::user()->id == $accord->user_created || empty($accord->user_created)))
                                                        <a href="#"
                                                            class=" btn-supprimer-etablissement-cible  btn-outline-danger d-inline-flex btn-sm pull-right"
                                                            data-toggle="tooltip" title="Supprimer cet établissement cible "
                                                            data-id-accord-cooperation="{{ $accord->id }}"
                                                            data-id-partenaire="{{ $etablissement->pivot->partenaire_id }}"
                                                            data-id-etablissement-cible="{{ $etablissement->id }}">
                                                            <i class="fa fa-trash"></i>
                                                        </a>
                                                    @endif
                                                </li>
                                            @empty
                                                <li>Aucun établissement cible...</li>
                                            @endforelse

                                            @if (Auth::user()->isAuthorized('accord_cooperation', 'edit') && $droit_de_modifier_accord)
                                                {{-- // Que ce soit un admin qui couvre une université partenaire de cet accord --}}

                                                <li class="mt-2">
                                                    <a href="#"
                                                        class="btn btn-outline-info btn-sm btn-add-etablissements-cibles-accord"
                                                        data-id-accord-cooperation="{{ $accord->id }}">
                                                        <i class="fa fa-user-plus">&nbsp;</i> Ajout Etabl. Cible
                                                    </a>


                                                </li>
                                            @endif
                                        </ul>


                                    </td>
                                    {{-- <td>{{ $accord->nature_accord->intitule_nature ??"Nature accord supprimé" }}</td> --}}
                                    {{-- <td>{{ $accord->domaine }}</td> --}}
                                    {{-- <td>{{ $accord->type_accord }}</td> --}}
                                    {{-- <td>{{ $accord->document }}</td> --}}
                                    <td>
                                        <ul class="list-unstyled">
                                            @forelse ($accord->partenaires as $partenaire)
                                                <li class="mt-2 li-partenaire-accord"
                                                    data-id-accord-cooperation="{{ $accord->id }}"
                                                    data-id-partenaire="{{ $partenaire->id }}">

                                                    @php
                                                        $route_show_partenaire = '#';
                                                    @endphp
                                                    @if (Auth::user()->isAuthorized('partenaires', 'read'))
                                                        @php
                                                            $route_show_partenaire = route('partenaire.show', $partenaire->id);
                                                        @endphp
                                                    @endif
                                                    <a href="{{ $route_show_partenaire }}">{{ $partenaire->intitule }}</a>

                                                    &nbsp;
                                                    @if (Auth::user()->isAuthorized('accord_cooperation', 'edit') &&
                                                            (Auth::user()->id == $accord->user_created || empty($accord->user_created)))
                                                        <a href="#"
                                                            class=" btn-supprimer-partenaire-accord  btn-outline-danger d-inline-flex btn-sm pull-right"
                                                            data-toggle="tooltip"
                                                            title="Supprimer le partenaire {{ $partenaire->intitule }}"
                                                            data-id-accord-cooperation="{{ $accord->id }}"
                                                            data-id-partenaire="{{ $partenaire->id }}">
                                                            <i class="fa fa-trash"></i>
                                                        </a>
                                                    @endif
                                                </li>
                                            @empty
                                            @endforelse

                                            @if (Auth::user()->isAuthorized('accord_cooperation', 'edit') && $droit_de_modifier_accord)
                                                {{-- // Que ce soit un admin qui couvre une université partenaire de cet accord --}}

                                                <li class="mt-2">
                                                    <a href="#"
                                                        class="btn btn-outline-info btn-sm btn-add-partenaires-accord"
                                                        data-id-accord-cooperation="{{ $accord->id }}">
                                                        <i class="fa fa-user-plus">&nbsp;</i> Ajouter partenaire
                                                    </a>
                                                </li>
                                            @endif

                                        </ul>
                                    </td>
                                    <td nowrap class="text-center">

                                        @if (Auth::user()->isAuthorized('accord_cooperation', 'edit') &&
                                                (Auth::user()->id == $accord->user_created || empty($accord->user_created)))
                                            <a href="{{ route('accord-cooperation.edit', $accord->id) }}"
                                                class="btn bg-orange btn-sm mt-1" data-toggle="tooltip"
                                                title="Modifier cet accord">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                        @endif

                                        @if (Auth::user()->isAuthorized('accord_cooperation', 'delete') &&
                                                (Auth::user()->id == $accord->user_created || empty($accord->user_created)))
                                            <a href="#" class="btn bg-red btn-supprimer-accord btn-sm mt-1"
                                                data-id-accord-cooperation="{{ $accord->id }}" data-toggle="tooltip"
                                                title="Supprimer cet accord">
                                                <i class="fa fa-trash"></i>
                                            </a>
                                        @endif

                                        @if (Auth::user()->isAuthorized('accord_cooperation', 'read'))
                                            <a href="{{ route('accord-cooperation.show', $accord->id) }}"
                                                class="btn bg-green btn-sm mt-1" data-toggle="tooltip"
                                                title="Visualiser cet accord">
                                                <i class="fa fa-eye"></i>
                                            </a>

                                            {{-- <a href="{{ route("genererPDFAccord",["id_accord"=>$accord->id]) }}" target="_blank" class="btn btn-outline-warning btn-sm mt-1" data-toggle="tooltip" title="Imprimer cet accord">
                                            <i class="fa fa-print"></i>
                                        </a> --}}
                                        @endif
                                    </td>
                                </tr>
                            @empty
                            @endforelse
                        </tbody>

                        <tfoot>
                            <tr>
                                <th>#</th>
                                <th>Date de signature</th>
                                <th data-toggle="tooltip" content="Intitulé de l'accord">Intitulé</th>
                                {{-- <th data-toggle="tooltip" content="Référence de l'accord">Réf.</th> --}}
                                <th data-toggle="tooltip" content="Partenaire Béninois">Part. Bénin</th>
                                <th data-toggle="tooltip" content="Etablissement cible">Etabl. cible</th>
                                {{-- <th data-toggle="tooltip" content="Nature de l'accord">Nature</th> --}}
                                {{-- <th data-toggle="tooltip" content="Domaine de l'accord">Domaine</th>
                            <th data-toggle="tooltip" content="Type de l'accord">Type</th>
                            <th data-toggle="tooltip" content="Document de l'accord">Doc</th> --}}
                                <th data-toggle="tooltip" content="Document de l'accord">Partenaires</th>
                                <th nowrap class="text-center">Actions</th>
                            </tr>
                        </tfoot>

                    </table>
                </div>
            </div>

        </div>
    </section>
@endsection
