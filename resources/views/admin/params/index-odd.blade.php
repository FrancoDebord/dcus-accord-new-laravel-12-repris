@extends('admin.index')


@section('content')

<section class="section-bg">

    <div class="container-fluid">



        <div class="row mb-2 ">

            <div class="col-12 ">


                @if (Auth::user()->hasPermission('odd', 'create'))

                    <a href="#" class="btn btn-primary float-right" id="creer-odd">

                            <i class="fa fa-book">&nbsp;</i> Ajouter un objectif ODD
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
                                            <th class="" >Intitulé de l'ODD</th>
                                            <th class="" >Cet ODD est-il encore utilisé ?</th>
                                            <th nowrap class="text-center">Supprimer</th>


                                        </tr>

                                    </thead>

                                    <tbody>

                                        @forelse ($all_odd as $odd)
                                            <tr>
                                                <td>
                                                    {{ $odd->intitule_objectif }}

                                                    @if (Auth::user()->hasPermission('odd', 'edit'))
                                                        &nbsp;
                                                        <a href="#" data-id-odd="{{ $odd->id }}" data-intitule="{{ $odd->intitule_objectif }}"  data-active="{{ $odd->active }}"  data-toggle="tooltip" title="Modifier cet odd" class=" btn-sm btn btn-outline-success pull-right btn-change-odd ">
                                                            <i class="fa fa-edit"></i>
                                                        </a>
                                                    @endif

                                                </td>
                                                <td>
                                                    {{ $odd->active }}


                                                    @if (Auth::user()->hasPermission('odd', 'edit'))
                                                        &nbsp;

                                                        <a href="#" data-toggle="tooltip" title="{{ $odd->active=="oui"?"Désactiver cet odd":"Activer cet odd" }}" data-id-odd="{{ $odd->id }}" data-active="{{ $odd->active }}" class=" btn-sm btn-activer-desactiver-odd btn {{ $odd->active=="oui"?"btn-outline-warning":"btn-success" }}">
                                                                <i class="fa {{ $odd->active=="oui"?"fa-times":"fa-check" }}"></i>
                                                        </a>
                                                    @endif

                                                </td>

                                                <td nowrap class="text-center">

                                                    @if (Auth::user()->hasPermission('odd', 'delete'))
                                                        <a href="#" data-id-odd="{{ $odd->id }}" data-intitule-odd="{{ $odd->intitule_objectif }}" data-toggle="tooltip" title="Supprimer cet odd" class="btn btn-sm btn-outline-danger pull-right btn-supprimer-odd">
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
                                            <th class="" >Intitulé de l'ODD</th>
                                            <th class="" >Cet ODD est-il encore utilisé ?</th>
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
