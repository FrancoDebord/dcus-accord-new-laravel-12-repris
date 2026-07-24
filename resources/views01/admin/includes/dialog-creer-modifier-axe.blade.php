<div class="modal" tabindex="-1" role="dialog" id="modal-creer-modify-axe">
    <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
        <div class="modal-header bg-primary">
        <h5 class="modal-title text-white ">Créer ou modifier un axe</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        </div>
        <div class="modal-body">

            <form action="#" method="GET" id="form-creer-modify-axe">


                <div class="row mt-2">


                    <input type="hidden" name="id_axe" id="id_axe"/>

                    <div class="col-12 form-group">
                        <label for="intitule_axe">Dénomination de l'axe</label>
                        <input type="text" required name="intitule_axe" id="intitule_axe" class="form-control" required/>
                    </div>

                    <div class="form-group col-12">

                        <label for="active_use">Cet axe est-il encore utilisé ? </label>
                        <div class="form-check-inline">
                            <label class="form-check-label">
                            <input type="radio" class="form-check-input active_axe" id="active_axe_oui" required value="oui" name="active_axe">Oui
                            </label>
                        </div>
                        <div class="form-check-inline">
                            <label class="form-check-label">
                            <input type="radio" class="form-check-input active_axe" id="active_axe_non" required value="non" name="active_axe">Non
                            </label>
                        </div>

                    </div>


                    <div class="col-12 col-sm-6 form-group">

                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save">&nbsp;</i> Valider
                        </button>
                    </div>
                    <div class="col-12 col-sm-6  form-group" id="zone_message_organe">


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
