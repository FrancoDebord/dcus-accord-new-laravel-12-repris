<div class="modal" tabindex="-1" role="dialog" id="modal-modifier-pourcentage-execution-tache">
    <div class="modal-dialog modal-md" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Modifier le pourcentage d'exécution de la tâche</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">

            <form action="" method="post" id="form-modifier-pourcentage-execution-tache">

                @csrf

                <div class="row mt-2">

                    <input type="hidden" required name="tache_id_edit" id="tache_id_edit" class="form-control"/>

                

                    <div class="form-group col-12">
                        <label class="form-control-label">Pourcentage d'exécution de cette tâche</label>

                        <div class="w-100 mtop-10">

                           
                            <input type="range" min="0" max="100" step="0.25" 
                                id="pourcentage_execution2" name="pourcentage_execution"
                                class="  form-control-range @error('pourcentage_execution') is-invalid @enderror">

                            <div class="input-group">

                                <input type="number" id="textInput2" class="form-control"  min="0" max="100" step="0.25">

                                <div class="input-group-append">
                                    <span class="input-group-text">%</span>
                                </div>
                            </div>
                        </div>


                        @error('pourcentage_execution')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>

                        @enderror
                    </div>
                    
                    <div class="form-group col-12">
                        <label class="form-control-label">Etat d'exécution de cette tâche</label>

                        <select name="etat_execution" id="etat_execution2" data-live-search="true"
                            data-selected-text-format="count > 4"
                            class="form-control selectpicker show-tick  @error('etat_execution') is-invalid @enderror">

                            <option value="">Sélectionner un état </option>
                            @php
                            $etat_execution_tache= [
                            "en cours","terminé","abandonné"
                            ];

                            @endphp

                            @forelse ($etat_execution_tache as $key=>$etat_execution)

                               
                                    <option value="{{ $etat_execution }}">{{ ucfirst($etat_execution) }}
                                    </option>

                            @empty

                            @endforelse
                        </select>

                        @error('etat_execution')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>

                        @enderror
                    </div>


                    <div class="col-12 col-sm-6 form-group">

                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save">&nbsp;</i> Valider
                        </button>
                    </div>
                    <div class="col-12 col-sm-6  form-group" id="zone_message_tache2">

                    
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