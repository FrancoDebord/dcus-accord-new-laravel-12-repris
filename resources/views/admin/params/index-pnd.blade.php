@extends('admin.index')


@section('content')

<section class="section-bg">

    <div class="container-fluid">



        <div class="row mb-2 ">

            <div class="col-12 ">

                @if (Auth::user()->hasPermission('pnd', 'create'))

                    <a href="#" class="btn btn-primary float-right" id="creer-pnd">

                            <i class="fa fa-book">&nbsp;</i> Ajouter un objectif PND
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
                                            <th class="" >Intitulé du PND</th>
                                            <th class="" >Ce PND est-il encore utilisé ?</th>
                                            <th nowrap class="text-center">Supprimer</th>


                                        </tr>

                                    </thead>

                                    <tbody>

                                        @forelse ($all_pnd as $pnd)
                                            <tr>
                                                <td>
                                                    {{ $pnd->intitule_pnd }}

                                                    @if (Auth::user()->hasPermission('pnd', 'edit'))
                                                        &nbsp;
                                                        <a href="#" data-id-pnd="{{ $pnd->id }}" data-intitule="{{ $pnd->intitule_pnd }}"  data-active="{{ $pnd->active }}"  data-toggle="tooltip" title="Modifier cet pnd" class=" btn-sm btn btn-outline-success pull-right btn-change-pnd ">
                                                            <i class="fa fa-edit"></i>
                                                        </a>
                                                    @endif

                                                </td>
                                                <td>
                                                    {{ $pnd->active }}


                                                    @if (Auth::user()->hasPermission('pnd', 'edit'))
                                                        &nbsp;

                                                        <a href="#" data-toggle="tooltip" title="{{ $pnd->active=="oui"?"Désactiver cet pnd":"Activer cet pnd" }}" data-id-pnd="{{ $pnd->id }}" data-active="{{ $pnd->active }}" class=" btn-sm btn-activer-desactiver-pnd btn {{ $pnd->active=="oui"?"btn-outline-warning":"btn-success" }}">
                                                                <i class="fa {{ $pnd->active=="oui"?"fa-times":"fa-check" }}"></i>
                                                        </a>
                                                    @endif

                                                </td>

                                                <td nowrap class="text-center">
                                                    @if (Auth::user()->hasPermission('pnd', 'delete'))
                                                        <a href="#" data-id-pnd="{{ $pnd->id }}" data-intitule-pnd="{{ $pnd->intitule_pnd }}" data-toggle="tooltip" title="Supprimer cet pnd" class="btn btn-sm btn-outline-danger pull-right btn-supprimer-pnd">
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
                                            <th class="" >Intitulé du PND</th>
                                            <th class="" >Ce PND est-il encore utilisé ?</th>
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
