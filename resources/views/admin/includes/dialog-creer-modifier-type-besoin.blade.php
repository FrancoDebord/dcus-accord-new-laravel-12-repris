<div class="modal" tabindex="-1" role="dialog" id="modal-creer-modify-type-besoin">
    <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
        <div class="modal-header bg-primary">
        <h5 class="modal-title text-white ">Créer ou modifier un type de besoin</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        </div>
        <div class="modal-body">

            <form action="#" method="GET" id="form-creer-modify-type-besoin">


                <div class="row mt-2">


                    <input type="hidden" name="id_type_besoin" id="id_type_besoin"/>

                    <div class="col-12 form-group">
                        <label for="libelle_besoin">Intitulé du besoin</label>
                        <input type="text" required name="libelle_besoin" id="libelle_besoin" class="form-control" required/>
                    </div>

                    <div class="form-group col-12">

                        <label for="active_use">Ce type de besoin est-il encore utilisé ? </label>
                        <div class="form-check-inline">
                            <label class="form-check-label">
                            <input type="radio" class="form-check-input active_besoin" id="active_besoin_oui" required value="oui" name="active_besoin">Oui
                            </label>
                        </div>
                        <div class="form-check-inline">
                            <label class="form-check-label">
                            <input type="radio" class="form-check-input active_besoin" id="active_besoin_non" required value="non" name="active_besoin">Non
                            </label>
                        </div>

                    </div>


                    <div class="col-12 col-sm-6 form-group">

                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save">&nbsp;</i> Valider
                        </button>
                    </div>
                    <div class="col-12 col-sm-6  form-group" id="zone_message_besoin">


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
