<div class="modal" tabindex="-1" role="dialog" id="modal-creer-role-user">
    <div class="modal-dialog modal-md" role="document">
      <div class="modal-content">
        <div class="modal-header bg-primary">
          <h5 class="modal-title text-white ">Créer un nouveau rôle ou sélectionner un ancien</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">

            <form action="{{ route("createUserRightsForm") }}" method="GET" id="form-creer-role">

                {{-- @csrf --}}

                <div class="row mt-2">


                    <div class="col-12 form-group">
                        <label for="activite">Comment voulez-vous nommer le nouveau rôle ?</label>

                        <select name="intitule_role" id="intitule_role" class="form-control">
                            <option value=""></option>

                            @forelse ($all_roles as $role)
                                <option value="{{ $role->name }}">{{ ucfirst($role->name) }}</option>
                            @empty

                            @endforelse
                        </select>
                        {{-- <input type="text" required name="intitule_role" id="intitule_role" class="form-control"/> --}}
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
