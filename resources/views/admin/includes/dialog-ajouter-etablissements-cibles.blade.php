<div class="modal" tabindex="-1" role="dialog" id="modal-ajouter-etablissements-cibles">
    <div class="modal-dialog modal-xl" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Sélectionner les établissements cibles</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">

            <form action="" method="post" id="form-add-ajouter-etablissements-cibles">

                @csrf


                <input type="hidden" name="accord_cooperation_id_ajouter_etabl_cible" id="accord_cooperation_id_ajouter_etabl_cible"/>

                <div class="row mt-2">

                    <div class="col-12 col-sm-4 form-group">
                        <label for="etablissement_id_ajouter">Selectionner un partenaire</label>

                        <select name="partenaire_id" id="partenaire_beninois_id_ajouter_cible"  data-live-search="true" class=" selectpicker2 show-tick form-control @error('partenaire_id') is-invalid @enderror" >

                            <option value="">Tous les partenaires</option>
                            @if (session()->has("list_partenaires_accord_objet"))

                                @forelse (session()->get("list_partenaires_accord_objet") as $partenaire_accord)
                                    
                                        <option value="{{ $partenaire_accord->id }}">{{ $partenaire_accord->intitule }}</option>
                                @empty
                                    
                                @endforelse

                            @endif
                        </select>

                    </div>


                    <div class="col-12 col-sm-4 form-group">
                        <label for="etablissement_id_ajouter">Selectionner un établissement cible</label>

                        <select name="etablissement_id_ajouter" id="etablissement_cible_ajouter"  data-live-search="true" class=" selectpicker2 show-tick form-control @error('etablissement_id_ajouter') is-invalid @enderror" >
                            <option value="">Tous les établissements</option>

                            @forelse ($list_etablissements as $key=>$etablissement)
                                
                                    <option value="{{ $etablissement->id }}">{{ $etablissement->nom_structure }}</option>
                            @empty
                                
                            @endforelse
                        </select>

                    </div>

                    <div class="col-12 col-sm-4 form-group">
                        <label for="date_signature">Mettez une appellation plus appropriée</label>

                        <input type="text" name="appellation" id="appellation_ajouter_cible" class="form-control">
                    </div>

                    <div class="col-12 col-sm-6 form-group">

                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-plus">&nbsp;</i> Ajouter cet etablissement
                        </button>
                    </div>
                    <div class="col-12 col-sm-6  form-group" id="zone_message2_cible">

                    
                    </div>

                    <div class=" table-responsive  col-12  mt-5">
                        <table class="table table-bordered table-striped table-sm" id="table-list-etablissements-accord-ajouter">
                            <thead>
                                {{-- <th>#</th> --}}
                                <th>Intitulé etablissement</th>
                                <th>Partenaire responsable</th>
                                <th>Appellation appropriée.</th>
                                <th>Action</th>
                            </thead>

                            <tbody>

                                
                                @if (session()->has("list_etablissements_accord_objet"))

                                    @php
                                        $compteur=0;
                                    @endphp
                                    @forelse (session()->get("list_etablissements_accord_objet") as $etablissement_accord)
                                        
                                    <tr>
                                        {{-- <td>{{ $etablissement_accord->id }}</td> --}}
                                        <td>{{ $etablissement_accord->nom_structure??"Tous les établissements" }}</td>
                                        <td>{{ $etablissement_accord->partenaireAffilie->intitule ?? "Tous les partenaires" }}</td>
                                        <td>{{ $etablissement_accord->appellation }}</td>
                                        <td class="text-center">
                                            <a href='#' class="btn btn-outline-primary btn-remove-etablissement-cible-accord" data-id-ligne="{{ $compteur++ }}"> 
                                                <i class='fa fa-trash'></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @empty
                                        
                                    @endforelse
                                    
                                @endif
                            </tbody>

                            <tfoot>
                                {{-- <th>#</th> --}}
                                <th>Intitulé etablissement</th>
                                <th>Partenaire responsable</th>
                                <th>Appellation appropriée.</th>
                                <th>Action</th>
                            </tfoot>
                        </table>
                    </div>

                
                </div>

                <div class="row">

                    <div class="col-12 form-group">
                        <button class="btn btn-primary" type="button" id="save_etablissements_cibles">
                            <i class="fa fa-save">&nbsp;</i>

                            Enregistrer les établissements cibles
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