<section class="dashboard-counts no-padding-bottom">
    <div class="container-fluid">
        <div class="row ">
            <div class="col-12">
                <h3 class="page-header2">Stats rapides des accords de coopération des universités et autres organismes
                    béninois</h3>
            </div>
        </div>
        <div class="row bg-white has-shadow bg-  ">
            <!-- Item -->

            @php
                $classes = [
                    'bg-violet',
                    'bg-red',
                    'bg-green',
                    'bg-orange',
                    'bg-blue',
                    'bg-gray',
                    'bg-info',
                    'bg-primary',
                    'bg-warning',
                    'bg-danger',
                    'bg-success',
                    'bg-yellow',
                    'bg-secondary',
                    'bg-primary-2',
                ];

                $total_partenaires = $all_partenaires_beninois_avec_accords->count();
                $total_classes = count($classes);
                $compteur = 0;
            @endphp

            <table class="table table-striped table-bordered table-condensed " id="table-partenaires-beninois-accord" style="border : 2px solid black;" >
                <thead>
                    <tr>
                        <th>Sigle de l'entité</th>
                        <th>Nom complet</th>
                        <th>Nombre Total d'accords</th>
                        <th>Partenaires concernés</th>
                        <th>Nbre de projets</th>
                        <th>Détails</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($all_partenaires_beninois_avec_accords as $partenaire)
                        <tr>
                            <td>
                                    <strong>
                                        {{ $partenaire->sigle }}
                                    </strong>
                            </td>
                            <td>
                                <strong>
                                    {{ ucfirst($partenaire->nom_structure) }}
                                </strong>
                            </td>
                            <td>{{ $partenaire->accordsCooperations->count() }}</td>

                            @php
                                $list_accords = $partenaire->accordsCooperations ?? [];

                                $total_projets = 0;

                                foreach ($list_accords as $key => $accord) {
                                    $total_projets += $accord->listProjetsAccord->count();
                                }
                            @endphp

                            <td> 
                                    @php
                                        $list_partenaires_avec_ce_partenaire = $partenaire->listPartenairesCooperation();

                                     
                                    @endphp

                                    <ul class="list-partenaires-accords-ul">
                                        @forelse ($list_partenaires_avec_ce_partenaire as $partenaire_accord)
                                            <li>
                                                <a href="" data-partenaire_principal_id="{{ $partenaire->id }}" data-partenaire_secondaire_id="{{ $partenaire_accord->id }}" class="lien-accords-entre-deux-partenaires">
                                                {{ $partenaire_accord->sigle }}, {{ $partenaire_accord->pays->nom_pays }} ({{ $partenaire_accord->accordsCooperationsAvecUnPartenaireSpecifique($partenaire->id)->count() }})

                                                </a>
                                            </li>
                                        @empty
                                            
                                        @endforelse
                                    </ul>
                                   
                            </td>
                            <td>{{ $total_projets }}</td>
                            <td>
                                <a href="#" data-partenaire_principal_id="{{ $partenaire->id }}"  class="btn btn-link btn-voir-accord-un-seul-partenaire">
                                    <i class="fa fa-eye">&nbsp;</i>
                                    Voir

                                </a>
                            </td>

                        </tr>

                    @empty
                    @endforelse
                </tbody>
            </table>



        </div>
    </div>
</section>

@include('admin.includes.dialog-view-accords-deux-partenaires')
