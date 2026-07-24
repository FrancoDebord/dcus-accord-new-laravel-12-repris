<div class="modal" tabindex="-1" role="dialog" id="modal-creer-modify-secteur">
    <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
        <div class="modal-header bg-primary">
        <h5 class="modal-title text-white ">Créer ou modifier un secteur</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        </div>
        <div class="modal-body">

            <form action="#" method="GET" id="form-creer-modify-secteur">


                <div class="row mt-2">


                    <input type="hidden" name="id_secteur" id="id_secteur"/>

                    <div class="col-12 form-group">
                        <label for="intitule_secteur">Dénomination du  secteur</label>
                        <input type="text" required name="intitule_secteur" id="intitule_secteur" class="form-control" required/>
                    </div>

                    <div class="form-group col-12">

                        <label for="active_use">Ce secteur est-il encore utilisé ? </label>
                        <div class="form-check-inline">
                            <label class="form-check-label">
                            <input type="radio" class="form-check-input active_secteur" id="active_secteur_oui" required value="oui" name="active_secteur">Oui
                            </label>
                        </div>
                        <div class="form-check-inline">
                            <label class="form-check-label">
                            <input type="radio" class="form-check-input active_secteur" id="active_secteur_non" required value="non" name="active_secteur">Non
                            </label>
                        </div>

                    </div>


                    <div class="col-12 col-sm-6 form-group">

                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save">&nbsp;</i> Valider
                        </button>
                    </div>
                    <div class="col-12 col-sm-6  form-group" id="zone_message_secteur">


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
