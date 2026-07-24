<div class="modal" tabindex="-1" role="dialog" id="modal-gerer-tache">
    <div class="modal-dialog modal-md" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Gérer les tâches des projets</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">

            <form action="" method="post" id="form-gerer-tache">

                @csrf

                <div class="row mt-2">


                    <div class="col-12 form-group">
                        <label for="activite">L'intitulé de la tâche</label>

                        <input type="hidden" required name="activite_id_edit" id="activite_id_edit" class="form-control"/>
                        <input type="text" required name="intitule" id="activite_intitule_edit" class="form-control"/>
                    </div>


                    <div class="col-12 col-sm-6 form-group">

                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save">&nbsp;</i> Valider
                        </button>
                    </div>
                    <div class="col-12 col-sm-6  form-group" id="zone_message">

                    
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