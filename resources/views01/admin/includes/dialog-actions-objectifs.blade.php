<div class="modal" tabindex="-1" role="dialog" id="modal-specifier-actions">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="title-dialog">Renseigner les actions de l'objectif </h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">

            <form action="" method="post" id="form-add-specifier-actions">

                @csrf


                <div class="row mt-2">

                    <input type="hidden" name="objectif_specifique_id" id="objectif_specifique_id">

                    <div class="col-12 form-group">
                        <label for="action">L'intitulé de l'action à mener</label>

                        <input type="text" required name="action" id="action" class="form-control">
                    </div>


                    <div class="col-12 col-sm-6 form-group">

                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-plus">&nbsp;</i> Ajouter cette action
                        </button>
                    </div>
                    <div class="col-12 col-sm-6  form-group" id="zone_message">

                    
                    </div>

                    <div class=" table-responsive  col-12  mt-5">
                        <table class="table table-bordered table-striped table-sm" id="table-list-actions">
                            <thead>
                                <th>#</th>
                                <th>Intitulé de l'action</th>
                                <th>Action</th>
                            </thead>

                            <tbody>

                                @if (session()->has("list_actions_objectifs_specifiques"))
                                    
                                        @php
                                            $compteur=0;
                                        @endphp
                                        @forelse (session()->get("list_actions_objectifs_specifiques") as $action)
                                            
                                        <tr >
                                                <td>{{ $compteur }}</td>
                                                <td>{{ $action }}</td>
                                                <td class="text-center">
                                                    <a href='#' class='btn btn-outline-primary btn-remove-action' data-id-ligne='{{ $compteur++ }}'> <i class='fa fa-trash'></i></a>

                                                </td>
                                        </tr>
                                        @empty
                                            
                                        @endforelse

                                @endif
                                
                               
                            
                            </tbody>

                            <tfoot>
                                <th>#</th>
                                <th>Intitulé de l'action</th>
                                <th>Action</th>
                            </tfoot>
                        </table>
                    </div>

                
                </div>

                <div class="row">

                    <div class="col-12 form-group">
                        <button class="btn btn-primary" type="button" id="save_actions">
                            <i class="fa fa-save">&nbsp;</i>

                            Enregistrer les actions
                        </button>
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