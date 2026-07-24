<div class="modal" tabindex="-1" role="dialog" id="modal-modifier-user-name">
    <div class="modal-dialog modal-md" role="document">
      <div class="modal-content">
        <div class="modal-header bg-primary">
          <h5 class="modal-title text-white " id="titre_dialog_modifier_user_name">Modifier le nom de cet utilisateur</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">

            <form action="#" method="POST" id="form-modifier-user-name">

                @csrf

                <div class="row mt-2">


                    <div class="col-12 form-group">
                        <label for="user_name_edit">Donnez le nouveau nom</label>
                        <input type="text" required name="user_name_edit" id="user_name_edit" class="form-control"/>
                        <input type="hidden" required name="user_id_edit" id="user_id_edit" class="form-control"/>
                    </div>


                    <div class="col-12 col-sm-6 form-group">

                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save">&nbsp;</i> Valider
                        </button>
                    </div>
                    <div class="col-12 col-sm-6  form-group" id="zone_message_user_name_edit">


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
