<div class="modal" tabindex="-1" role="dialog" id="modal-attribuer-role-user">
    <div class="modal-dialog modal-md" role="document">
      <div class="modal-content">
        <div class="modal-header bg-primary">
          <h5 class="modal-title text-white " id="titre_dialog_attribuer_droit">Attribuer un rôle à un utilisateur</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">

            <form action="#" method="POST" id="form-attribuer-role">

                @csrf

                <div class="row mt-2">


                    <div class="col-12 form-group">
                        <label for="activite">Choisissez le rôle à attribuer</label>

                        <select name="attribuer_droit_intitule_role" id="attribuer_droit_intitule_role" class="form-control">
                            <option value=""></option>

                            @forelse ($all_roles as $role)
                                <option value="{{ $role->id }}">{{ ucfirst($role->name) }}</option>
                            @empty

                            @endforelse
                        </select>
                        <input type="hidden" required name="attribuer_role_id_user" id="attribuer_role_id_user" class="form-control"/>
                    </div>


                    <div class="col-12 col-sm-6 form-group">

                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save">&nbsp;</i> Valider
                        </button>
                    </div>
                    <div class="col-12 col-sm-6  form-group" id="zone_message_role">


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
