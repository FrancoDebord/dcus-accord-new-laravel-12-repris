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

                    @if (Auth::user()->isAuthorized('projet', 'create'))

                        <a href="{{ route("projet.create") }}" class="btn btn-primary float-right">
                            
                                <i class="fa fa-book">&nbsp;</i> Ajouter un nouveau projet
                        </a>
                    @endif
                    
                </div>
            </div>

            @php
            // $id_universites_admin == [0], cela suppose que c'est un super administrateur; il gère tous les sites.
            $id_universites_admin = Auth::user()->id_universites_couvertes_array(); //Ici dans un tableau, le ou les Ids des universités que cet administrateur connecté couvre
            
        @endphp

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
                            <th data-toggle="tooltip" content="Document du projet">Axe</th>
                            <th data-toggle="tooltip" content="Document du projet">Secteur </th>
                            <th data-toggle="tooltip" content="Document du projet">Organe tutelle </th>
                            <th data-toggle="tooltip" content="Document du projet">Accord concerné </th>
                            <th data-toggle="tooltip" content="Document du projet">ODD </th>
                            <th data-toggle="tooltip" content="Document du projet">PND </th>
                            <th data-toggle="tooltip" content="Document du projet">Obj Strat. </th>
                            <th nowrap class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>


                        @forelse ($list_projets_accord as $projet)

                            @php
                                $partenaires_impliques_dans_projet = explode(',', $projet->partenaires_impliques); //Ceci contient l'id ou les IDs des universités que l'administrateur ayant créé ce projet courvrait.
                                
                                //Dans cette variable, nous essayons de voir s'il y a au moins un partenaire en commun entre l'administrateur ayant créé le projet et l'administrateur
                                // présentement connecté. Si c'est oui, alors on permet à celui qui est connecté de pouvoir apporter quelques modifications mineures à au projet comme
                                // par exemple, ajout de partenaire, d'établissement cible. Mais il ne pourra pas supprimer l'accord ni un partenaire ni un établissement cible
                                $droit_de_modifier_projet = count(array_intersect($partenaires_impliques_dans_projet, $id_universites_admin)) > 0 || empty($partenaires_impliques_dans_projet) || $id_universites_admin == [0];
                            
                            @endphp

                        <tr class="ligne-tableau-projet" data-id-projet="{{ $projet->id }}">
                            <th scope="row">{{ $projet->id }}</th>
                                <td>{{ $projet->intitule_projet }}</td>
                                <td>{{ $projet->nature_projet }}</td>
                                <td>
                                    <a href="#" data-toggle="tooltip" title=" {{ $projet->pilier->intitule_pilier ??""}}">
                                        Pilier N° {{ $projet->pilier->id ?? "Inexistant" }}
                                    </a>
                                
                                </td>
                                <td>
                                    <a href="#" data-toggle="tooltip" title=" {{ $projet->axe->intitule_axe ??"" }}">
                                        Axe N° {{ $projet->axe->id  ?? "Inexistant"}}
                                    </a>
                                
                                </td>
                                <td>
                                    {{ $projet->secteurActiviteProjet->intitule_secteur??"" }}
                                </td>
                                <td>
                                    {{ $projet->organeTutelle->intitule_organe??"" }}
                                </td>
                            
                            <td>
                                <a href="#" data-toggle="tooltip" title=" {{ $projet->accordConcerne->intitule ?? ""}}">
                                Accord N° {{ $projet->accordConcerne->id ??"Inexistant" }}
                                </a>
                            
                            </td>
                                
                            <td>
                                <a href="#" data-toggle="tooltip" title=" {{ $projet->arrimageOdd->intitule_objectif ?? ""}}">
                                Arrimage ODD N° {{ $projet->arrimageOdd->id ??"Inexistant" }}
                                </a>
                            
                            </td>
                            <td>
                                <a href="#" data-toggle="tooltip" title=" {{ $projet->arrimagePnd->intitule_pnd ??""}}">
                                Arrimage PND N° {{ $projet->arrimagePnd->id ?? "Inexistant"}}
                                </a>
                            
                            </td>
                                
                            <td>
                                <a href="#" data-toggle="tooltip" title=" {{ $projet->objectifPlanStrategiqueStructure->intitule??"" }}">
                                    Objectif Stratégique N° {{ $projet->objectifPlanStrategiqueStructure->id ??"Inexistant" }}
                                </a>
                            
                            </td>
                                
                            <td nowrap class="text-center">


                                @if (Auth::user()->isAuthorized('projet', 'edit'))

                                    <a href="{{ route("projet.edit",$projet->id) }}" class="btn bg-orange btn-sm mt-1" data-toggle="tooltip" title="Modifier ce projet">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                @endif
                                

                                @if (Auth::user()->isAuthorized('projet', 'delete'))

                                    <a href="#" class="btn bg-red btn-supprimer-projet btn-sm mt-1" data-id-projet="{{ $projet->id }}" data-toggle="tooltip" title="Supprimer ce projet">
                                        <i class="fa fa-trash"></i>
                                    </a>
                                @endif

                                @if (Auth::user()->isAuthorized('projet', 'read'))

                                <a href="{{ route("projet.show",$projet->id) }}" class="btn bg-green btn-sm mt-1" data-toggle="tooltip" title="Visualiser ce projet">
                                    <i class="fa fa-eye"></i>
                                </a>
                                
                                {{-- <a href="{{ route("genererPDFProjet",["id_projet"=>$projet->id]) }}" target="_blank" class="btn btn-outline-warning btn-sm mt-1" data-toggle="tooltip" title="Imprimer ce projet">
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
                            <th data-toggle="tooltip" content="Intitulé du projet">Intitulé</th>
                            <th data-toggle="tooltip" content="Nature du projet">Nature du projet</th>
                            <th data-toggle="tooltip" content="Pilier concerné">Pilier</th>
                            <th data-toggle="tooltip" content="Document du projet">Axe</th>
                            <th data-toggle="tooltip" content="Document du projet">Secteur </th>
                            <th data-toggle="tooltip" content="Document du projet">Organe tutelle </th>
                            <th data-toggle="tooltip" content="Document du projet">Accord concerné </th>
                            <th data-toggle="tooltip" content="Document du projet">ODD </th>
                            <th data-toggle="tooltip" content="Document du projet">PND </th>
                            <th data-toggle="tooltip" content="Document du projet">Obj Strat. </th>
                            <th nowrap class="text-center">Actions</th>
                            </tr>
                    </tfoot>
  
                  </table>
                </div>
              </div>

        </div>
    </section>
@endsection