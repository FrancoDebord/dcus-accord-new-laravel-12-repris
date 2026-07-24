<div class="modal" tabindex="-1" role="dialog" id="modal-specifier-resultat-attendu-bdd">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Renseigner les objectifs spécifiques</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">

            <form action="" method="post" id="form-add-specifier-resultat-attendu-bdd">

                @csrf


                <div class="row mt-2">


                    <div class="col-12 form-group">
                        <label for="objectif_specifique">L'intitulé du résultat attendu</label>

                        <input type="hidden" required name="projet_id" id="projet_id" class="form-control"/>
                        <input type="text" required name="resultat_attendu2" id="resultat_attendu2" class="form-control"/>
                    </div>


                    <div class="col-12 col-sm-6 form-group">

                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-plus">&nbsp;</i> Ajouter cet objectif
                        </button>
                    </div>
                    <div class="col-12 col-sm-6  form-group" id="zone_message_resultat_attendu2">

                    
                    </div>

                    <div class=" table-responsive  col-12 ">
                        <table class="table table-bordered table-striped table-sm" id="table-list-resultats-attendus2">
                            <thead>
                                <th>#</th>
                                <th>Intitulé du résultat attendu</th>
                                <th>Action</th>
                            </thead>

                            <tbody>

                                @if (session()->has("list_resultats_attendus_bdd"))
                                    
                                @php
                                    $compteur=0;
                                @endphp
                                        @forelse (session()->get("list_resultats_attendus_bdd") as $objectif)
                                            
                                        <tr >
                                                <td>{{ $compteur }}</td>
                                                <td>{{ $objectif }}</td>
                                                <td class="text-center">
                                                    <a href='#' class='btn btn-outline-primary btn-remove-resultat-attendu-dialog' data-id-ligne='{{ $compteur++ }}'> <i class='fa fa-trash'></i></a>

                                                </td>
                                        </tr>
                                        @empty
                                            
                                        @endforelse

                                @endif
                                
                               
                            
                            </tbody>

                            <tfoot>
                                <th>#</th>
                                <th>Intitulé du résultat attendu</th>
                                <th>Action</th>
                            </tfoot>
                        </table>
                    </div>

                
                </div>

                <div class="row">

                    <div class="col-12 form-group">
                        <button class="btn btn-primary" type="button" id="save_resultats_attendus">
                            <i class="fa fa-save">&nbsp;</i>

                            Enregistrer les résultats attendus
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