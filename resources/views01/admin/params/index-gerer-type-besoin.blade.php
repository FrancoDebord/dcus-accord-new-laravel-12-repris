@extends('admin.index')


@section('content')

<section class="section-bg">

    <div class="container-fluid">



        <div class="row mb-2 ">

            <div class="col-12 ">


                @if (Auth::user()->isAuthorized('type_besoin', 'create'))

                    <a href="#" class="btn btn-outline-info float-right" id="creer-type-besoin-par-defaut">

                            <i class="fa fa-book">&nbsp;</i> Sauvegarder les types de besoin par défaut
                    </a>
                    &nbsp; &nbsp;
                    <a href="#" class="btn btn-primary float-right" id="creer-type-besoin">

                            <i class="fa fa-book">&nbsp;</i> Ajouter un type de besoin
                    </a>
                @endif
            </div>
        </div>


        <div class="row">
            <div class="col-12">
                <div class="card">

                    <div class="card-close">
                        <div class="dropdown">
                            <button type="button" id="closeCard1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-ellipsis-v"></i></button>
                            <div aria-labelledby="closeCard1" class="dropdown-menu dropdown-menu-right has-shadow"><a href="#" class="dropdown-item remove"> <i class="fa fa-times"></i>Close</a><a href="#" class="dropdown-item edit"> <i class="fa fa-gear"></i>Edit</a></div>
                        </div>
                    </div>

                    <div class="card-header d-flex__ align-items-center">
                        <div class="row">

                            <div class="col-12 table-responsive">

                                <table class="table table-striped table-condensed table-bordered mx-auto"  id="table-accord">
                                    <thead>
                                        <tr>
                                            <th class="" >Intitulé du type de besoin</th>
                                            <th class="" >Ce type de besoin est-il encore utilisé ?</th>
                                            <th>Supprimer</th>


                                        </tr>

                                    </thead>

                                    <tbody>

                                        @forelse ($list_types_besoins as $type_besoin)
                                            <tr>
                                                <td>
                                                    {{ $type_besoin->libelle_besoin }}

                                                    @if (Auth::user()->isAuthorized('type_besoin', 'edit'))
                                                        &nbsp;
                                                        <a href="#" data-id-type_besoin="{{ $type_besoin->id }}" data-intitule="{{ $type_besoin->libelle_besoin }}"  data-active="{{ $type_besoin->active_besoin }}"  data-toggle="tooltip" title="Modifier ce type de besoin" class=" btn-sm btn btn-outline-success pull-right btn-change-type_besoin ">
                                                            <i class="fa fa-edit"></i>
                                                        </a>
                                                    @endif

                                                </td>
                                                <td nowrap class="text-center">
                                                    {{ $type_besoin->active_besoin }}


                                                    @if (Auth::user()->isAuthorized('type_besoin', 'edit'))
                                                        &nbsp;

                                                        <a href="#" data-toggle="tooltip" title="{{ $type_besoin->active_besoin=="oui"?"Désactiver ce type besoin":"Activer ce type de besoin" }}" data-id-type_besoin="{{ $type_besoin->id }}" data-active="{{ $type_besoin->active_besoin }}" class=" btn-sm btn-activer-desactiver-type_besoin btn {{ $type_besoin->active_besoin=="oui"?"btn-outline-warning":"btn-success" }}">
                                                                <i class="fa {{ $type_besoin->active_besoin=="oui"?"fa-times":"fa-check" }}"></i>
                                                        </a>
                                                    @endif

                                                </td>

                                                <td>

                                                    @if (Auth::user()->isAuthorized('type_besoin', 'delete'))
                                                        <a href="#" data-id-type_besoin="{{ $type_besoin->id }}" data-intitule-type_besoin="{{ $type_besoin->libelle_besoin }}" data-toggle="tooltip" title="Supprimer cet type_besoin" class="btn btn-sm btn-outline-danger pull-right btn-supprimer-type_besoin">
                                                            <i class="fa fa-trash"></i>
                                                        </a>
                                                    @endif
                                                </td>




                                            </tr>
                                        @empty

                                        @endforelse
                                    </tbody>

                                    <tfoot>
                                        <tr>
                                            <th class="" >Intitulé du type de besoin </th>
                                            <th class="" >Ce type de besoin est-il encore utilisé ?</th>
                                            <th>Supprimer</th>



                                        </tr>

                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
