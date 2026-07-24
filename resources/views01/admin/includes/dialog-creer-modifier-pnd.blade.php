<div class="modal" tabindex="-1" role="dialog" id="modal-creer-modify-pnd">
    <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
        <div class="modal-header bg-primary">
        <h5 class="modal-title text-white ">Créer ou modifier un pnd</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        </div>
        <div class="modal-body">

            <form action="#" method="GET" id="form-creer-modify-pnd">


                <div class="row mt-2">


                    <input type="hidden" name="id_pnd" id="id_pnd"/>

                    <div class="col-12 form-group">
                        <label for="intitule_pnd">Dénomination du  pnd</label>
                        <input type="text" required name="intitule_pnd" id="intitule_pnd" class="form-control" required/>
                    </div>

                    <div class="form-group col-12">

                        <label for="active_use">Ce pnd est-il encore utilisé ? </label>
                        <div class="form-check-inline">
                            <label class="form-check-label">
                            <input type="radio" class="form-check-input active_pnd" id="active_pnd_oui" required value="oui" name="active_pnd">Oui
                            </label>
                        </div>
                        <div class="form-check-inline">
                            <label class="form-check-label">
                            <input type="radio" class="form-check-input active_pnd" id="active_pnd_non" required value="non" name="active_pnd">Non
                            </label>
                        </div>

                    </div>


                    <div class="col-12 col-sm-6 form-group">

                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save">&nbsp;</i> Valider
                        </button>
                    </div>
                    <div class="col-12 col-sm-6  form-group" id="zone_message_pnd">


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
