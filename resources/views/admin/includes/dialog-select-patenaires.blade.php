<div class="modal" tabindex="-1" role="dialog" id="modal-select-partenaires">
    <div class="modal-dialog modal-xl" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Choisir des partenaires</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">

            <form action="" method="post" id="form-add-select-partenaires">

                @csrf


                <div class="row mt-2">

                    <div class="col-12 col-sm-6 form-group">
                        <label for="partenaire_id_partenaire_dialog">Selectionner un partenaire</label>

                        <select name="partenaire_id" id="partenaire_id_partenaire_dialog" data-live-search="true" required class=" selectpicker2 show-tick form-control @error('partenaire_id') is-invalid @enderror" >

                            @forelse ($list_partenaires as $key=>$partenaire)
                                
                                    <option value="{{ $partenaire->id }}">{{ $partenaire->nom_structure }}</option>
                            @empty
                                
                            @endforelse
                        </select>

                    </div>

                    <div class="col-12 col-sm-6 form-group">
                        <label for="date_signature">Renseignez la date de signature</label>

                        <input type="date" required name="date_signature" id="date_signature" class="form-control">
                    </div>

                    <div class="col-12 col-sm-6 form-group">
                        <label for="etape_accord">Etape de l'accord pour ce partenaire</label>
                        
                        <select name="etape_accord" id="etape_accord" data-live-search="true" required class=" selectpicker show-tick form-control @error('etape_accord') is-invalid @enderror" >
                            
                            @forelse ($all_etapes_accords as $key=>$etape)
                            
                            <option value="{{ $etape->id }}">{{ $etape->intitule }}</option>
                            @empty
                            
                            @endforelse
                        </select>
                        
                    </div>

                    {{-- zone de texte dependant de l'etape  --}}
                    <div class="col-12 col-sm-6 form-group" id="zone_dependant_etape">
                        
                    </div>

                    <div class="col-12 col-sm-6 form-group">

                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-plus">&nbsp;</i> Ajouter ce partenaire
                        </button>
                    </div>
                    <div class="col-12 col-sm-6  form-group" id="zone_message">

                    
                    </div>

                    <div class=" table-responsive  col-12  mt-5">
                        <table class="table table-bordered table-striped table-sm" id="table-list-partenaires-accord">
                            <thead>
                                <th>#</th>
                                <th>Intitulé partenaire</th>
                                <th>Etape accord</th>
                                <th>Information additionnelle</th>
                                <th>Catégorie</th>
                                <th>Type</th>
                                <th>Date signature</th>
                                <th>Action</th>
                            </thead>

                            <tbody>

                                
                                @if (session()->has("list_partenaires_accord_objet"))

                                    @php
                                        $compteur=0;
                                    @endphp
                                    @forelse (session()->get("list_partenaires_accord_objet") as $partenaire_accord)
                                        
                                    <tr>
                                        <td>{{ $partenaire_accord->id }}</td>
                                        <td>{{ $partenaire_accord->intitule }}</td>
                                        <td>{{ $partenaire_accord->etape_accord->intitule }}</td>
                                        <td>{{ $partenaire_accord->information_additionnelle }}</td>
                                        <td>{{ $partenaire_accord->categorie_partenaire }}</td>
                                        <td>{{ $partenaire_accord->type_partenaire }}</td>
                                        <td>{{ date("d/m/Y", strtotime($partenaire_accord->date_signature)) }}</td>
                                        <td class="text-center">
                                            <a href='#' class="btn btn-outline-primary btn-remove-partenaire-accord" data-id-partenaire="{{ $partenaire_accord->id }}" data-id-ligne="{{ $compteur++ }}"> 
                                                <i class='fa fa-trash'></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @empty
                                        
                                    @endforelse
                                    
                                @endif
                            </tbody>

                            <tfoot>
                                <th>#</th>
                                <th>Intitulé partenaire</th>
                                <th>Etape accord</th>
                                <th>Information additionnelle</th>
                                <th>Catégorie</th>
                                <th>Type</th>
                                <th>Date signature</th>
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