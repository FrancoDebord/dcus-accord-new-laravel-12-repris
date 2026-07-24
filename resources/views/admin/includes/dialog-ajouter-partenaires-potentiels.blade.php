<div class="modal" tabindex="-1" role="dialog" id="modal-ajouter-partenaire-potenciel">
    <div class="modal-dialog modal-xl" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Choisir les partenaires potentiels</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">

            <form action="" method="post" id="form-add-partenaire-potentiel">

                @csrf


                <div class="row mt-2">

                    <div class="form-group col-12 col-sm-6 col-md-6">
                        <label class="form-control-label">Région du partenaire potentiel</label>

                        <select name="region_part_potentiel" id="region_part_potentiel" class="form-control @error('region_part_potentiel') is-invalid @enderror" >
                            <option value="">Sélectionner la région</option>

                            @php
                                $regions = [
                                    "Afrique"=>"Afrique",
                                    "Amerique"=>"Amerique",
                                    "Asie"=>"Asie",
                                    "Antarctique"=>"Antarctique",
                                    "Europe"=>"Europe",
                                    "Oceanie"=>"Océanie",
                                    "Universités béninoises",
                                    "Universités japonaises",
                                    "Universités chinoises",
                                    "Institutions non universitaires",

                        ];

                            @endphp

                            @forelse ($regions as $key=>$region)

                                    <option value="{{ $key }}">{{ $region }}</option>

                            @empty

                            @endforelse
                        </select>

                        @error('region_part_potentiel')
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $message }}</strong>
                        </span>
                      @enderror
                    </div>

                    <div class="form-group col-12 col-sm-6 col-md-6">
                        <label class="form-control-label">Partenaires Potentiels</label>

                        <select name="part_potentiel[]" id="part_potentiel" class="form-control selectpicker @error('part_potentiel') is-invalid @enderror" multiple data-live-search="true" >
                            {{-- <option value="">Sélectionner les partenaires</option> --}}
                        </select>
                        @error('part_potentiel')
                        <span class="invalid-feedback" role="alert">
                          <strong>{{ $message }}</strong>
                        </span>
                      @enderror
                    </div>

                    <div class="col-12 col-sm-6 form-group">

                        <button type="button" class="btn btn-primary" id="ajouter_partenaire_potentiel_form">
                            <i class="fa fa-plus">&nbsp;</i> Ajouter cet partenaire
                        </button>
                    </div>
                    <div class="col-12 col-sm-6  form-group" id="zone_message_besoin">


                    </div>

                    <div class=" table-responsive  col-12  mt-5">
                        <table class="table table-bordered table-striped table-sm" id="table-list-partenaires-potentiels-besoins">
                            <thead>
                                {{-- <th>#</th> --}}
                                <th>Intitulé du partenaire</th>
                                <th>Action</th>
                            </thead>

                            <tbody>

                                @if (session()->has("list_partenaires_potentiels_objet"))

                                @php
                                    $compteur=0;
                                @endphp
                                        @forelse (session()->get("list_partenaires_potentiels_objet") as $partenaire)

                                        <tr >
                                                {{-- <td>{{ $compteur }}</td> --}}
                                                <td>{{ $partenaire->nom_structure }}</td>
                                                <td class="text-center">
                                                    <a href='#' class='btn btn-outline-primary btn-remove-partenaire-potentiel' data-id-partenaire='{{ $partenaire->id }}'> <i class='fa fa-trash'></i></a>

                                                </td>
                                        </tr>
                                        @empty

                                        @endforelse

                                @endif



                            </tbody>

                            <tfoot>
                                {{-- <th>#</th> --}}
                                <th>Intitulé objectif</th>
                                <th>Action</th>
                            </tfoot>
                        </table>
                    </div>


                </div>
                {{-- <div class="row">

                    <div class="col-12 form-group">
                        <button class="btn btn-primary" type="button" id="save_activites">
                            <i class="fa fa-save">&nbsp;</i>

                            Enregistrer les partenaires potentiels
                        </button>
                    </div>
                </div> --}}

            </form>
        </div>
        <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
        </div>
    </div>
    </div>
</div>
