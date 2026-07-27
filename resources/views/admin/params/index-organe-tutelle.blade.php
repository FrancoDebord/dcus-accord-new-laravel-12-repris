@extends('admin.index')


@section('content')

<section class="section-bg">

    <div class="container-fluid">



        <div class="row mb-2 ">

            <div class="col-12 ">

                @if (Auth::user()->hasPermission('organe_tutelle', 'create'))

                    <a href="#" class="btn btn-primary float-right" id="creer-organe-tutelle">

                            <i class="fa fa-book">&nbsp;</i> Ajouter un organe de tutelle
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
                                            <th class="" >Intitulé de l'organe</th>
                                            <th class="" >Cet organe est-il encore utilisé ?</th>
                                            <th  nowrap class="text-center" >Supprimer</th>

                                        </tr>

                                    </thead>

                                    <tbody>

                                        @forelse ($organes_tutelle as $org)
                                            <tr>
                                                <td>
                                                    {{ $org->intitule_organe }}


                                                    @if (Auth::user()->hasPermission('organe_tutelle', 'edit'))
                                                        &nbsp;
                                                        <a href="#" data-id-organe-tutelle="{{ $org->id }}" data-intitule="{{ $org->intitule_organe }}"  data-active="{{ $org->active }}"  data-toggle="tooltip" title="Modifier cet organe de tutelle" class=" btn-sm btn btn-outline-success pull-right btn-change-organe-tutelle ">
                                                            <i class="fa fa-edit"></i>
                                                        </a>
                                                    @endif

                                                </td>
                                                <td>
                                                    {{ $org->active }}

                                                    @if (Auth::user()->hasPermission('organe_tutelle', 'edit'))
                                                        &nbsp;

                                                        <a href="#" data-toggle="tooltip" title="{{ $org->active=="oui"?"Désactiver cet organe de tutelle":"Activer cet organe de tutelle " }}" data-id-organe-tutelle="{{ $org->id }}" data-active="{{ $org->active }}" class=" btn-sm btn-activer-desactiver-organe-tutelle btn {{ $org->active=="oui"?"btn-outline-warning":"btn-success" }}">
                                                                <i class="fa {{ $org->active=="oui"?"fa-times":"fa-check" }}"></i>
                                                        </a>
                                                    @endif
                                                </td>

                                                <td nowrap class="text-center">
                                                    @if (Auth::user()->hasPermission('organe_tutelle', 'delete'))
                                                        <a href="#" data-id-organe-tutelle="{{ $org->id }}" data-intitule-organe-tutelle="{{ $org->intitule_organe }}" data-toggle="tooltip" title="Supprimer cet organe de tutelle" class="btn btn-sm btn-outline-danger pull-right btn-supprimer-organe-tutelle">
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
                                            <th class="" >Intitulé de l'organe</th>
                                            <th class="" >Cet organe nature est-il encore utilisé ?</th>
                                            <th nowrap class="text-center" >Supprimer</th>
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
