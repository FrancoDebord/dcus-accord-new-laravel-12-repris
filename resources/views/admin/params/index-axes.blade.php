@extends('admin.index')


@section('content')

<section class="section-bg">

    <div class="container-fluid">



        <div class="row mb-2 ">

            <div class="col-12 ">


                @if (Auth::user()->hasPermission('axe', 'create'))

                    <a href="#" class="btn btn-primary float-right" id="creer-axe">

                            <i class="fa fa-book">&nbsp;</i> Ajouter un axe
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
                                            <th class="" >Intitulé de l'axe</th>
                                            <th class="" >Cet axe est-il encore utilisé ?</th>
                                            <th nowrap class="text-center">Supprimer</th>


                                        </tr>

                                    </thead>

                                    <tbody>

                                        @forelse ($all_axes as $axe)
                                            <tr>
                                                <td>
                                                    {{ $axe->intitule_axe }}

                                                    &nbsp;
                                                    <a href="#" data-id-axe="{{ $axe->id }}" data-intitule="{{ $axe->intitule_axe }}"  data-active="{{ $axe->active }}"  data-toggle="tooltip" title="Modifier cet axe" class=" btn-sm btn btn-outline-success pull-right btn-change-axe ">
                                                        <i class="fa fa-edit"></i>
                                                    </a>

                                                </td>
                                                <td>
                                                    {{ $axe->active }}

                                                    &nbsp;

                                                    <a href="#" data-toggle="tooltip" title="{{ $axe->active=="oui"?"Désactiver cet axe":"Activer cet axe" }}" data-id-axe="{{ $axe->id }}" data-active="{{ $axe->active }}" class=" btn-sm btn-activer-desactiver-axe btn {{ $axe->active=="oui"?"btn-outline-warning":"btn-success" }}">
                                                            <i class="fa {{ $axe->active=="oui"?"fa-times":"fa-check" }}"></i>
                                                    </a>
                                                </td>

                                                <td nowrap class="text-center">
                                                    <a href="#" data-id-axe="{{ $axe->id }}" data-intitule-axe="{{ $axe->intitule_axe }}" data-toggle="tooltip" title="Supprimer cet axe" class="btn btn-sm btn-outline-danger pull-right btn-supprimer-axe">
                                                        <i class="fa fa-trash"></i>
                                                    </a>
                                                </td>



                                            </tr>
                                        @empty

                                        @endforelse
                                    </tbody>

                                    <tfoot>
                                        <tr>
                                            <th class="" >Intitulé de l'axe</th>
                                            <th class="" >Cet axe est-il encore utilisé ?</th>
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
