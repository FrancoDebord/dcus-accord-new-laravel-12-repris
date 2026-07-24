<div class="modal" tabindex="-1" role="dialog" id="modal-ajouter-list-besoin">
    <div class="modal-dialog modal-xl" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Choisir les besoins et leur description</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">

            <form action="" method="post" id="form-add-partenaire-potentiel">

                @csrf


                <div class="row mt-2">

                    <div class="form-group col-12 col-sm-6 col-md-6">
                        <label class="form-control-label">Type besoins</label>

                        @php
                            //  $pays_actuel = old("pays_id")??$etudiantsInternationaux->pays_id??"";
                        @endphp
                        <select name="libelle_besoin" id="libelle_besoin" class="form-control   @error('libelle_besoin') is-invalid @enderror" >
                            {{-- <option value="">Sélectionner un type de besoins</option> --}}


                            if()
                            @forelse ($all_types_besoins as $types_besoins)
                                <option value="{{ $types_besoins->libelle_besoin }}" >{{ $types_besoins->libelle_besoin }}</option>

                                {{-- @if ($pays_actuel == $pays->id)
                                    <option value="{{ $pays->id }}" selected>{{ $pays->nom_pays." (".$pays->code_indicatif.")" }}</option>
                                @else
                                    <option value="{{ $pays->id }}">{{ $pays->nom_pays." (".$pays->code_indicatif.")" }}</option>
                                @endif --}}
                            @empty

                            @endforelse
                            <option value="autre" >Autre</option>

                        </select>

                        @error('libelle_besoin')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>

                      @enderror
                    </div>
                    <div class="form-group  col-12 col-sm-6 col-md-6">
                        <label class="form-control-label">Description</label>
                        <input type="text" value="" name="description_besoin" id="description_besoin" placeholder="Ajouter la description" class="form-control  @error('description_besoin') is-invalid @enderror">

                        @error('description_besoin')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>

                      @enderror
                    </div>
                    <div class="form-group hides col-12 col-sm-6 col-md-6">
                        <label class="form-control-label">Autre besoin</label>
                        <input type="text" value="" name="autre_besoin" id="autre_besoin" placeholder="Ajouter un autre besoin" class="form-control  @error('autre_besoin') is-invalid @enderror">

                        @error('autre_besoin')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>

                      @enderror
                    </div>



                    <div class="col-12 col-sm-6 form-group">

                        <button type="button" class="btn btn-primary" id="ajouter_besoin_form">
                            <i class="fa fa-plus">&nbsp;</i> Ajouter besoin
                        </button>
                    </div>
                    <div class="col-12 col-sm-6  form-group" id="zone_message_besoin">


                    </div>

                    <div class=" table-responsive  col-12  mt-5">
                        <table class="table table-bordered table-striped table-sm" id="tablelistbesoins">
                            <thead>
                                {{-- <th>#</th> --}}
                                <th>Type besoin</th>
                                <th>Description</th>
                                <th>Action</th>
                            </thead>

                            <tbody>
                                @if (session()->has("besoin_description"))

                                @php
                                    $compteur=0;
                                @endphp
                                        @forelse (session()->get("besoin_description") as $besoin_desc)

                                        <tr >
                                                {{-- <td>{{ $compteur }}</td> --}}
                                                <td>{{ $besoin_desc["besoin"] }}</td>
                                                <td>{{ $besoin_desc["description"] }}</td>
                                                <td class="text-center">
                                                    <a href='#' class='btn btn-outline-primary btn-remove-typebesoin-action' data-id-ligne='{{ $compteur++ }}'> <i class='fa fa-trash'></i></a>

                                                </td>
                                        </tr>
                                        @empty

                                        @endforelse

                                @endif


                            </tbody>

                            <tfoot>
                                {{-- <th>#</th> --}}
                                <th>Type besoin</th>
                                <th>Description</th>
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
