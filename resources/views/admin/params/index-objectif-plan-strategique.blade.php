@extends('admin.index')


@section('content')

<section class="section-bg">

    <div class="container-fluid">



        <div class="row mb-2 ">

            <div class="col-12 ">

                @if (Auth::user()->hasPermission('plan_strategique', 'create'))

                    <a href="#" class="btn btn-primary float-right" id="creer-objectif-plan-strategique">

                            <i class="fa fa-book">&nbsp;</i> Ajouter un nouvel objectif du plan stratégique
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
                                            <th class="" >Intitulé de l'objectif</th>
                                            <th class="" >Cet objectif est-il encore utilisé ?</th>
                                            <th class="" >Supprimer</th>


                                        </tr>

                                    </thead>

                                    <tbody>

                                        @forelse ($all_objectif_plan_strategique as $obj)
                                            <tr>
                                                <td>
                                                    {{ $obj->intitule }}

                                                    @if (Auth::user()->hasPermission('plan_strategique', 'edit'))

                                                    &nbsp;
                                                    <a href="#" data-id-objectif-plan="{{ $obj->id }}" data-intitule="{{ $obj->intitule }}"  data-active="{{ $obj->active }}"  data-toggle="tooltip" title="Modifier cet  objectif du plan stratégique" class=" btn-sm btn btn-outline-success pull-right btn-change-objectif-plan ">
                                                        <i class="fa fa-edit"></i>
                                                    </a>
                                                    @endif

                                                </td>
                                                <td>
                                                    {{ $obj->active }}

                                                    @if (Auth::user()->hasPermission('plan_strategique', 'edit'))

                                                        &nbsp;

                                                        <a href="#" data-toggle="tooltip" title="{{ $obj->active=="oui"?"Désactiver cet  objectif  du plan stratégique":"Activer cet  objectif du plan stratégique " }}" data-id-objectif-plan="{{ $obj->id }}" data-active="{{ $obj->active }}" class=" btn-sm btn-activer-desactiver-objectif-plan btn {{ $obj->active=="oui"?"btn-outline-warning":"btn-success" }}">
                                                                <i class="fa {{ $obj->active=="oui"?"fa-times":"fa-check" }}"></i>
                                                        </a>
                                                    @endif
                                                </td>

                                                <td>
                                                    @if (Auth::user()->hasPermission('plan_strategique', 'delete'))

                                                        <a href="#" data-id-objectif-plan="{{ $obj->id }}" data-intitule-objectif-plan="{{ $obj->intitule }}" data-toggle="tooltip" title="Supprimer cet objectif du plan stratégique" class="btn btn-sm btn-outline-danger pull-right btn-supprimer-objectif-plan">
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
                                            <th class="" >Intitulé de l'objectif</th>
                                            <th class="" >Cet objectif objectif-plan est-il encore utilisé ?</th>
                                            <th class="" >Supprimer</th>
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
