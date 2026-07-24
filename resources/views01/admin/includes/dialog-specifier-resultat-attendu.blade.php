<div class="modal" tabindex="-1" role="dialog" id="modal-specifier-resultat-attendu">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Renseigner les objectifs spécifiques</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">

            <form action="" method="post" id="form-add-specifier-resultat-attendu">

                @csrf


                <div class="row mt-2">


                    <div class="col-12 form-group">
                        <label for="resultat_attendu">L'intitulé du résultat attendu</label>

                        <input type="text" required name="resultat_attendu" id="resultat_attendu" class="form-control">
                    </div>


                    <div class="col-12 col-sm-6 form-group">

                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-plus">&nbsp;</i> Ajouter ce résultat
                        </button>
                    </div>
                    <div class="col-12 col-sm-6  form-group" id="zone_message_resultat">

                    
                    </div>

                    <div class=" table-responsive  col-12  mt-5">
                        <table class="table table-bordered table-striped table-sm" id="table-list-resultats-attendus">
                            <thead>
                                <th>#</th>
                                <th>Intitulé du résultat</th>
                                <th>Action</th>
                            </thead>

                            <tbody>

                                @if (session()->has("list_resultats_attendus"))
                                    
                                @php
                                    $compteur=0;
                                @endphp
                                        @forelse (session()->get("list_resultats_attendus") as $resultat)
                                            
                                        <tr >
                                                <td>{{ $compteur }}</td>
                                                <td>{{ $resultat }}</td>
                                                <td class="text-center">
                                                    <a href='#' class='btn btn-outline-primary btn-remove-resultat-attendu' data-id-ligne='{{ $compteur++ }}'> <i class='fa fa-trash'></i></a>

                                                </td>
                                        </tr>
                                        @empty
                                            
                                        @endforelse

                                @endif
                                
                            
                            
                            </tbody>

                            <tfoot>
                                <th>#</th>
                                <th>Intitulé du résultat</th>
                                <th>Action</th>
                            </tfoot>
                        </table>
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