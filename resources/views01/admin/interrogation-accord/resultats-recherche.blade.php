<div class="card-body bg-white has-shadow row">
    <div class="table-responsive col-12">
        <table class="table table-striped table-bordered table-sm  w-100" id="table-accord">
            <thead>
                <tr>
                    <th>#</th>
                    <th data-toggle="tooltip" content="Intitulé de l'accord">Intitulé</th>
                    <th data-toggle="tooltip" content="Partenaire Béninois">Part. Bénin</th>
                    <th data-toggle="tooltip" content="Etablissement cible">Etabl. initiateur</th>
                    <th data-toggle="tooltip" content="Partenaires de l'accord">Nature</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>


                @forelse (session()->get("list_resultats")??[] as $accord)


                    <tr class="ligne-tableau-accord" data-id-accord-cooperation="{{ $accord->id }}">
                        <th scope="row">{{ $accord->id }}</th>
                        <td>{{ $accord->intitule }}</td>
                        <td>{{ $accord->partenaire_beninois ?? 'Partenaire béninois supprimé' }}</td>
                        <td>{{ $accord->etablissement_initiateur ?? 'Tous les établissements' }}</td>
                        <td>{{ ucfirst($accord->nature_accord) }}</td>
                        
                        <td>
                        
                            <a href="{{ route('accord-cooperation.show', $accord->id) }}"
                                class="btn bg-green btn-sm mt-1" data-toggle="tooltip"
                                title="Visualiser cet accord">
                                <i class="fa fa-eye"></i>
                            </a>

                            &nbsp;
                            <a href="{{ route('genererPDFAccord', ["id_accord"=>$accord->id]) }}"
                                class="btn btn-outline-warning btn-sm mt-1" data-toggle="tooltip"
                                target="_blank"
                                title="Imprimer cet accord">
                                <i class="fa fa-print"></i>
                            </a>
                        </td>
                    </tr>
                @empty


                @endforelse

            

                @forelse (session()->get("list_resultats_accord_cadre")??[] as $accord)


                    <tr class="ligne-tableau-accord-cadre" data-id-accord-cadre="{{ $accord->id }}">
                        <th scope="row">{{ $accord->id }}</th>
                        <td>{{ $accord->intitule_accord_cadre }}</td>
                        <td>{{ "Etat béninois" }}</td>
                        <td>{{ $accord->identifiant_partie." (".$accord->type_partie.")" }}</td>
                        <td>{{ "Accord cadre"}}</td>
                        
                        <td>
                        
                            <a href="{{ route('accord-cadre.show', $accord->id) }}"
                                class="btn bg-green btn-sm mt-1" data-toggle="tooltip"
                                title="Visualiser cet accord">
                                <i class="fa fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                @empty


                @endforelse
            </tbody>

            <tfoot>
                <tr>
                    <th>#</th>
                    <th data-toggle="tooltip" content="Intitulé de l'accord">Intitulé</th>
                    <th data-toggle="tooltip" content="Partenaire Béninois">Part. Bénin</th>
                    <th data-toggle="tooltip" content="Etablissement cible">Etabl. initiateur</th>
                    <th data-toggle="tooltip" content="Document de l'accord">Nature</th>
                    <th>Actions</th>
                </tr>
            </tfoot>

        </table>
    </div>
</div>