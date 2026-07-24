<div class="card-body bg-white has-shadow row">
    <div class="table-responsive col-12">
        <table class="table table-striped table-bordered table-sm  w-100" id="table-accord-resultats">
            <thead>
                <tr>
                    {{-- <th>#</th> --}}
                    <th data-toggle="tooltip" title="Intitulé de l'accord">Intitulé</th>
                    <th data-toggle="tooltip" title="Partenaire Béninois">Part. Bénin</th>
                    <th data-toggle="tooltip" title="Etablissement cible">Etabl. initiateur</th>
                    <th data-toggle="tooltip" title="Etablissements bénéficiaires">Etablissements bénéficiaires</th>
                    <th data-toggle="tooltip" title="Pays">Pays d'appartenance du partenaire</th>
                    <th data-toggle="tooltip" title="Pays">Continent</th>
                    <th data-toggle="tooltip" title="Nature">Nature</th>
                    <th data-toggle="tooltip" title="Domaine">Domaine d'intervention</th>
                    <th data-toggle="tooltip" title="Domaine">Date de signature</th>
                    <th data-toggle="tooltip" title="Durée de l'accord">Durée de l'accord</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>


                @forelse (session()->get("list_resultats")??[] as $accord)
                    <tr class="ligne-tableau-accord" data-id-accord-cooperation="{{ $accord->id }}">
                        {{-- <th scope="row">{{ $accord->id }}</th> --}}
                        <td>{{ $accord->intitule }}</td>
                        <td>{{ $accord->partenaire_beninois ?$accord->partenaire_beninois->nom_structure: 'Partenaire béninois supprimé' }}</td>
                        <td>{{ $accord->relationship_etablissement_partenaire_beninois ? $accord->relationship_etablissement_partenaire_beninois->nom_structure: 'Tous les établissements' }}</td>
                        @php
                            $beneficiaires = $accord->etablissement_cible_accord_cooperation;

                            $list_beneficiaires = [];

                            if (!empty($beneficiaires)) {
                                foreach ($beneficiaires ?? [] as $key => $beneficiaire) {
                                    $list_beneficiaires[] = $beneficiaire->nom_structure;
                                }
                            }
                        @endphp
                        <td>
                            {{ !empty($list_beneficiaires) ? implode('- ', $list_beneficiaires) : 'Non spécifié' }}
                        </td>

                        @php
                            $partenaires = $accord->partenaires;

                            $list_partenaires = [];
                            $list_continents = [];

                            if (!empty($partenaires)) {
                                foreach ($partenaires ?? [] as $key => $partenaire) {
                                    $list_partenaires[] = $partenaire->pays->nom_pays . ' ( ' . $partenaire->nom_structure . ' )';

                                    $pays = $partenaire->pays;

                                    if (!in_array($pays->continent, $list_continents)) {
                                        $list_continents[] = $pays->continent;
                                    }
                                }
                            }
                        @endphp
                        <td> {{ !empty($list_partenaires) ? implode('- ', $list_partenaires) : 'Non spécifié' }}</td>
                        <td>{{ !empty($list_continents) ? implode('- ', $list_continents) : 'Non spécifié' }}</td>

                        @php
                            $natures_accord = $accord->nature_accord;

                            // $list_natures = [];
                            // if(!empty($natures_accord)){

                            //     foreach ($natures_accord??[] as $key => $nature_accord) {

                            //         $list_natures[] = $nature_accord->intitule_nature;

                            //     }
                            // }
                        @endphp
                        <td>{{ !empty($natures_accord) ? $natures_accord : 'Non spécifié' }}</td>
                        <td>{{ $accord->domaine }}</td>
                        <td>{{ $accord->date_signature }}</td>
                        <td>{{ $accord->duree_accord_annee ? $accord->duree_accord_annee . ' an (s)' : 'Non spécifié' }}</td>

                        <td>

                            <a href="{{ route('accord-cooperation.show', $accord->id) }}"
                                class="btn bg-green btn-sm mt-1" data-toggle="tooltip" title="Visualiser cet accord">
                                <i class="fa fa-eye"></i>
                            </a>

                            {{-- &nbsp; --}}
                            {{-- <a href="{{ route('genererPDFAccord', ["id_accord"=>$accord->id]) }}"
                                class="btn btn-outline-warning btn-sm mt-1" data-toggle="tooltip"
                                target="_blank"
                                title="Imprimer cet accord">
                                <i class="fa fa-print"></i>
                            </a> --}}
                        </td>
                    </tr>
                @empty
                @endforelse



                @forelse (session()->get("list_resultats_accord_cadre")??[] as $accord_cadre)

               
                    <tr class="ligne-tableau-accord-cadre" data-id-accord-cadre="{{ $accord_cadre->id }}">
                        {{-- <th scope="row">{{ $accord_cadre->id }}</th> --}}
                        <td>{{ $accord_cadre->intitule_accord_cadre }}</td>
                        <td>{{ 'Etat béninois' }}</td>
                        {{-- <td>{{ $accord_cadre->identifiant_partie . ' (' . $accord_cadre>->type_partie . ')' }}</td> --}}
                        <td>{{ "N/A" }}</td>
                        <td>Tous les pays concernés</td>
                        @php

                            $partenaire_accord_cadre = '';
                            $continent = 'Continent Non spécifié';

                            if ($accord_cadre->type_partie == 'institution') {
                                $partenaire = $accord_cadre->partenaireAccordCadre;

                                if ($partenaire) {
                                    $partenaire_accord_cadre = $partenaire->pays->nom_pays . ' (' . $partenaire->nom_structure . ' )';

                                    $continent = $partenaire->pays->continent;
                                } else {
                                    $partenaire_accord_cadre = 'Partenaire non spécifié';
                                }
                            } else {
                                $partenaire_pays = $accord_cadre->partenaireAccordCadre;

                                if ($partenaire_pays) {
                                    $partenaire_accord_cadre = $partenaire_pays->nom_pays;
                                    $continent = $partenaire_pays->continent;
                                } else {
                                    $partenaire_accord_cadre = 'Partenaire Pays non spécifié';
                                }
                            }
                        @endphp
                        <td>{{ $partenaire_accord_cadre }}</td>
                        <td>{{ $continent }}</td>
                        <td>{{ 'Accord cadre' }}</td>
                        <td>{{ $accord_cadre->domaine_accord_cadre??"Coopération bilatérale/multilatérale"  }}</td>
                        <td>{{ $accord_cadre->date_signature }}</td>
                        <td>{{ $accord_cadre->duree_accord_cadre_annee?$accord_cadre->duree_accord_cadre_annee." an(s)":"Durée non spécifiée" }}</td>

                        <td>

                            <a href="{{ route('accord-cadre.show', $accord_cadre->id) }}" class="btn bg-green btn-sm mt-1"
                                data-toggle="tooltip" title="Visualiser cet accord">
                                <i class="fa fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                @endforelse
            </tbody>

            <tfoot>
                <tr>
                    <th data-toggle="tooltip" title="Intitulé de l'accord">Intitulé</th>
                    <th data-toggle="tooltip" title="Partenaire Béninois">Part. Bénin</th>
                    <th data-toggle="tooltip" title="Etablissement cible">Etabl. initiateur</th>
                    <th data-toggle="tooltip" title="Etablissements bénéficiaires">Etablissements bénéficiaires</th>
                    <th data-toggle="tooltip" title="Pays">Pays d'appartenance du partenaire</th>
                    <th data-toggle="tooltip" title="Pays">Continent</th>
                    <th data-toggle="tooltip" title="Nature">Nature</th>
                    <th data-toggle="tooltip" title="Domaine">Domaine d'intervention</th>
                    <th data-toggle="tooltip" title="Domaine">Date de signature</th>
                    <th data-toggle="tooltip" title="Durée de l'accord">Durée de l'accord</th>
                    <th>Actions</th>
                </tr>
            </tfoot>

        </table>
    </div>
</div>
