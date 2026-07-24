<div class="modal" tabindex="-1" role="dialog" id="modal-edit-intitule-objectif">
    <div class="modal-dialog modal-md" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Editer l'intitulé d'un objectif spécifique</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">

            <form action="" method="post" id="form-edit-intitule-objectif">

                @csrf

                <div class="row mt-2">


                    <div class="col-12 form-group">
                        <label for="objectif_specifique">L'intitulé de l'objectif spécifique</label>

                        <input type="hidden" required name="objectif_specifique_id_edit" id="objectif_specifique_id_edit" class="form-control"/>
                        <input type="text" required name="objectif_specifique_intitule_edit" id="objectif_specifique_intitule_edit" class="form-control"/>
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