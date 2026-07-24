<div class="modal" tabindex="-1" role="dialog" id="modal-specifier-activites">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="title-dialog">Renseigner les activités de l'action </h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">

            <form action="" method="post" id="form-add-specifier-activites">

                @csrf


                <div class="row mt-2">

                    <input type="hidden" name="action_id" id="action_id">

                    <div class="col-12 form-group">
                        <label for="activite">L'intitulé de l'activité à mener</label>

                        <input type="text" required name="activite" id="activite" class="form-control">
                    </div>


                    <div class="col-12 col-sm-6 form-group">

                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-plus">&nbsp;</i> Ajouter cette activité
                        </button>
                    </div>
                    <div class="col-12 col-sm-6  form-group" id="zone_message_activite">

                    
                    </div>

                    <div class=" table-responsive  col-12  mt-5">
                        <table class="table table-bordered table-striped table-sm" id="table-list-activites">
                            <thead>
                                <th>#</th>
                                <th>Intitulé de l'activité</th>
                                <th>Action</th>
                            </thead>

                            <tbody>

                                @if (session()->has("list_activites_actions"))
                                    
                                @php
                                    $compteur=0;
                                @endphp
                                        @forelse (session()->get("list_activites_actions") as $activite)
                                            
                                        <tr >
                                                <td>{{ $compteur }}</td>
                                                <td>{{ $activite }}</td>
                                                <td class="text-center">
                                                    <a href='#' class='btn btn-outline-primary btn-remove-activite-action' data-id-ligne='{{ $compteur++ }}'> <i class='fa fa-trash'></i></a>

                                                </td>
                                        </tr>
                                        @empty
                                            
                                        @endforelse

                                @endif
                                
                               
                            
                            </tbody>

                            <tfoot>
                                <th>#</th>
                                <th>Intitulé de l'activité</th>
                                <th>Action</th>
                            </tfoot>
                        </table>
                    </div>

                
                </div>

                <div class="row">

                    <div class="col-12 form-group">
                        <button class="btn btn-primary" type="button" id="save_activites">
                            <i class="fa fa-save">&nbsp;</i>

                            Enregistrer les activités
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