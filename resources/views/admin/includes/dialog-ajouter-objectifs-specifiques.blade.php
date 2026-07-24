<div class="modal" tabindex="-1" role="dialog" id="modal-specifier-objectif-specifique-bdd">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Renseigner les objectifs spécifiques</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">

            <form action="" method="post" id="form-add-specifier-objectif-specifique-bdd">

                @csrf


                <div class="row mt-2">


                    <div class="col-12 form-group">
                        <label for="objectif_specifique">L'intitulé de l'objectif spécifique</label>

                        <input type="hidden" required name="projet_id" id="projet_id" class="form-control"/>
                        <input type="text" required name="objectif_specifique2" id="objectif_specifique2" class="form-control"/>
                    </div>


                    <div class="col-12 col-sm-6 form-group">

                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-plus">&nbsp;</i> Ajouter cet objectif
                        </button>
                    </div>
                    <div class="col-12 col-sm-6  form-group" id="zone_message">

                    
                    </div>

                    <div class=" table-responsive  col-12  mt-5">
                        <table class="table table-bordered table-striped table-sm" id="table-list-objectifs-specifiques2">
                            <thead>
                                <th>#</th>
                                <th>Intitulé objectif</th>
                                <th>Action</th>
                            </thead>

                            <tbody>

                                @if (session()->has("list_objectifs_specifiques_bdd"))
                                    
                                @php
                                    $compteur=0;
                                @endphp
                                        @forelse (session()->get("list_objectifs_specifiques_bdd") as $objectif)
                                            
                                        <tr >
                                                <td>{{ $compteur }}</td>
                                                <td>{{ $objectif }}</td>
                                                <td class="text-center">
                                                    <a href='#' class='btn btn-outline-primary btn-remove-objectif-specifique-dialog' data-id-ligne='{{ $compteur++ }}'> <i class='fa fa-trash'></i></a>

                                                </td>
                                        </tr>
                                        @empty
                                            
                                        @endforelse

                                @endif
                                
                               
                            
                            </tbody>

                            <tfoot>
                                <th>#</th>
                                <th>Intitulé objectif</th>
                                <th>Action</th>
                            </tfoot>
                        </table>
                    </div>

                
                </div>

                <div class="row">

                    <div class="col-12 form-group">
                        <button class="btn btn-primary" type="button" id="save_objectifs_specifiques">
                            <i class="fa fa-save">&nbsp;</i>

                            Enregistrer les objectifs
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