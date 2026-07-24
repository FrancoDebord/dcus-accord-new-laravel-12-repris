<div class="card-body bg-white has-shadow row">
    <div class="table-responsive col-12">
        <table class="table table-striped table-bordered table-sm  w-100" id="table-accord">
            <thead>
                <tr>
                    <th>#</th>
                    <th data-toggle="tooltip" content="Intitulé de l'accord">Intitulé de l'accord cadre</th>
                    <th data-toggle="tooltip" content="Pays ou Institution">Pays ou Institution</th>
                    <th data-toggle="tooltip" content="Date de signature">Date de signature</th>
                    <th data-toggle="tooltip" content="url_download">URL de téléchargement</th>
                </tr>
            </thead>
            <tbody>


                @forelse ($list_accords_cadres??[] as $accord)


                    <tr class="ligne-tableau-accord-cadre" data-id-accord-cadre="{{ $accord->id }}">
                        <th scope="row">{{ $accord->id }}</th>
                        <td>{{ $accord->intitule_accord_cadre }}</td>
                        <td>{{ $accord->identifiant_partie." (".$accord->type_partie.")" }}</td>
                        <td>{{ $accord->date_signature }}</td>
                        <td>
                            <a href="{{ asset($accord->url_download_accord)}}" target="_blank">

                                {{ asset($accord->url_download_accord)}}
                            </a>
                        </td>
                        
                    </tr>
                @empty


                @endforelse

                           
            </tbody>

            <tfoot>
                <tr>
                    <th>#</th>
                    <th data-toggle="tooltip" content="Intitulé de l'accord">Intitulé de l'accord cadre</th>
                    <th data-toggle="tooltip" content="Pays ou Institution">Pays ou Institution</th>
                    <th data-toggle="tooltip" content="Date de signature">Date de signature</th>
                    <th data-toggle="tooltip" content="url_download">URL de téléchargement</th>
                </tr>
            </tfoot>

        </table>
    </div>

    <div class="row mt-2">
        <a href="{{ route("imprimerRecueilAccordCadre")}}" target="_blank" rel="noopener noreferrer" class="btn btn-sm pull-right btn-outline-warning">
            <i class="fa fa-print"></i>
            Télécharger le recueil des accord cadres
        </a>
    </div>
</div>