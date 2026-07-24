<div class="modal" tabindex="-1" role="dialog" id="modal-creer-modify-etape">
    <div class="modal-dialog modal-md" role="document">
      <div class="modal-content">
        <div class="modal-header bg-primary">
          <h5 class="modal-title text-white ">Créer ou modifier une étape d'accord</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">

            <form action="#" method="GET" id="form-creer-modify-etape">

                {{-- @csrf --}}

                <div class="row mt-2">


                    <input type="hidden" name="id_etape" id="id_etape"/>
                    {{-- <input type="hidden" name="action_etape" id="action_etape"/> --}}

                    <div class="col-12 form-group">
                        <label for="intitule_etape">Dénomination de l'étape</label>
                        <input type="text" required name="intitule_etape" id="intitule_etape" class="form-control" required/>
                    </div>


                    <div class="col-12 form-group">
                        <label for="information_additionnelle"></label>
                        <select name="information_additionnelle" id="information_additionnelle" class="form-control" required>
                            <option value=""></option>

                            @forelse ($all_information_additionnelle_type as $type=> $info)
                                <option value="{{ $type }}">{{ ucfirst($info) }}</option>
                            @empty

                            @endforelse
                        </select>
                    </div>
                    <div class="form-group col-12">

                        <label for="active_use">Cette étape est-elle encore utilisée ? </label>
                        <div class="form-check-inline">
                            <label class="form-check-label">
                            <input type="radio" class="form-check-input active_use" id="active_use_oui" required value="oui" name="active_use">Oui
                            </label>
                        </div>
                        <div class="form-check-inline">
                            <label class="form-check-label">
                            <input type="radio" class="form-check-input active_use" id="active_use_non" required value="non" name="active_use">Non
                            </label>
                        </div>

                    </div>


                    <div class="col-12 col-sm-6 form-group">

                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save">&nbsp;</i> Valider
                        </button>
                    </div>
                    <div class="col-12 col-sm-6  form-group" id="zone_message_etape">


                    </div>

                </div>
            </form>
        </div>
        <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
        </div>
    </div>
    </div>
</div>
