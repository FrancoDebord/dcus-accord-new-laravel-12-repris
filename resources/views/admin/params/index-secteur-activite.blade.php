@extends('admin.index')


@section('content')

<section class="section-bg">

    <div class="container-fluid">



        <div class="row mb-2 ">

            <div class="col-12 ">

                @if (Auth::user()->hasPermission('secteur_activite', 'create'))

                    <a href="#" class="btn btn-primary float-right" id="creer-secteur">

                            <i class="fa fa-book">&nbsp;</i> Ajouter un secteur d'activité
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
                                            <th class="" >Intitulé du secteur</th>
                                            <th class="" >Ce secteur est-il encore utilisé ?</th>
                                            <th nowrap class="text-center">Supprimer</th>


                                        </tr>

                                    </thead>

                                    <tbody>

                                        @forelse ($all_secteur_activites as $secteur)
                                            <tr>
                                                <td>
                                                    {{ $secteur->intitule_secteur }}

                                                    @if (Auth::user()->hasPermission('secteur_activite', 'delete'))
                                                        &nbsp;
                                                        <a href="#" data-id-secteur="{{ $secteur->id }}" data-intitule="{{ $secteur->intitule_secteur }}"  data-active="{{ $secteur->active }}"  data-toggle="tooltip" title="Modifier ce secteur" class=" btn-sm btn btn-outline-success pull-right btn-change-secteur ">
                                                            <i class="fa fa-edit"></i>
                                                        </a>
                                                    @endif


                                                </td>
                                                <td>
                                                    {{ $secteur->active }}

                                                    @if (Auth::user()->hasPermission('secteur_activite', 'edit'))
                                                        &nbsp;

                                                        <a href="#" data-toggle="tooltip" title="{{ $secteur->active=="oui"?"Désactiver ce secteur":"Activer ce secteur" }}" data-id-secteur="{{ $secteur->id }}" data-active="{{ $secteur->active }}" class=" btn-sm btn-activer-desactiver-secteur btn {{ $secteur->active=="oui"?"btn-outline-warning":"btn-success" }}">
                                                                <i class="fa {{ $secteur->active=="oui"?"fa-times":"fa-check" }}"></i>
                                                        </a>
                                                    @endif

                                                </td>

                                                <td nowrap class="text-center">
                                                    @if (Auth::user()->hasPermission('secteur_activite', 'delete'))
                                                        <a href="#" data-id-secteur="{{ $secteur->id }}" data-intitule-secteur="{{ $secteur->intitule_secteur }}" data-toggle="tooltip" title="Supprimer ce secteur" class="btn btn-sm btn-outline-danger pull-right btn-supprimer-secteur">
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
                                            <th class="" >Intitulé du secteur</th>
                                            <th class="" >Ce secteur est-il encore utilisé ?</th>
                                            <th nowrap class="text-center">Supprimer</th>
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
