@extends('admin.index')


@section('content')

<section class="section-bg">

    <div class="container-fluid">



        <div class="row mb-2 ">

            <div class="col-12 ">

                @if (Auth::user()->hasPermission('pilier', 'create'))

                    <a href="#" class="btn btn-primary float-right" id="creer-pilier">

                            <i class="fa fa-book">&nbsp;</i> Ajouter un pilier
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

                    <div class="card-header d-flex_ align-items-center">
                        <div class="row">

                            <div class="col-12 table-responsive">

                                <table class="table table-striped table-condensed table-bordered mx-auto"  id="table-accord">
                                    <thead>
                                        <tr>
                                            <th class="" >Intitulé du pilier</th>
                                            <th class="" >Ce pilier est-il encore utilisé ?</th>
                                            <th>Supprimer</th>


                                        </tr>

                                    </thead>

                                    <tbody>

                                        @forelse ($all_piliers as $pil)
                                            <tr>
                                                <td>
                                                    {{ $pil->intitule_pilier }}

                                                    @if (Auth::user()->hasPermission('pilier', 'edit'))
                                                        &nbsp;
                                                        <a href="#" data-id-pilier="{{ $pil->id }}" data-intitule="{{ $pil->intitule_pilier }}"  data-active="{{ $pil->active }}"  data-toggle="tooltip" title="Modifier ce pilier" class=" btn-sm btn btn-outline-success pull-right btn-change-pilier ">
                                                            <i class="fa fa-edit"></i>
                                                        </a>
                                                    @endif

                                                </td>
                                                <td>
                                                    {{ $pil->active }}


                                                    @if (Auth::user()->hasPermission('pilier', 'edit'))
                                                    &nbsp;

                                                    <a href="#" data-toggle="tooltip" title="{{ $pil->active=="oui"?"Désactiver ce pilier":"Activer ce pilier" }}" data-id-pilier="{{ $pil->id }}" data-active="{{ $pil->active }}" class=" btn-sm btn-activer-desactiver-pilier btn {{ $pil->active=="oui"?"btn-outline-warning":"btn-success" }}">
                                                            <i class="fa {{ $pil->active=="oui"?"fa-times":"fa-check" }}"></i>
                                                    </a>
                                                    @endif

                                                </td>

                                                <td>

                                                    @if (Auth::user()->hasPermission('pilier', 'delete'))
                                                        <a href="#" data-id-pilier="{{ $pil->id }}" data-intitule-pilier="{{ $pil->intitule_pilier }}" data-toggle="tooltip" title="Supprimer ce pilier" class="btn btn-sm btn-outline-danger pull-right btn-supprimer-pilier">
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
                                            <th class="" >Intitulé du pilier</th>
                                            <th class="" >Ce pilier est-il encore utilisé ?</th>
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
