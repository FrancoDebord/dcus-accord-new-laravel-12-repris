<div class="modal" tabindex="-1" role="dialog" id="modal-creer-modify-organe-tutelle">
    <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
        <div class="modal-header bg-primary">
        <h5 class="modal-title text-white ">Créer ou modifier un organe de tutelle</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        </div>
        <div class="modal-body">

            <form action="#" method="GET" id="form-creer-modify-organe-tutelle">


                <div class="row mt-2">


                    <input type="hidden" name="id_organe" id="id_organe"/>

                    <div class="col-12 form-group">
                        <label for="intitule_organe">Dénomination de l'organe de tutelle</label>
                        <input type="text" required name="intitule_organe" id="intitule_organe" class="form-control" required/>
                    </div>

                    <div class="form-group col-12">

                        <label for="active_use">Cet organe de tuelle est-il encore utilisé ? </label>
                        <div class="form-check-inline">
                            <label class="form-check-label">
                            <input type="radio" class="form-check-input active_organe" id="active_organe_oui" required value="oui" name="active_organe">Oui
                            </label>
                        </div>
                        <div class="form-check-inline">
                            <label class="form-check-label">
                            <input type="radio" class="form-check-input active_organe" id="active_organe_non" required value="non" name="active_organe">Non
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
