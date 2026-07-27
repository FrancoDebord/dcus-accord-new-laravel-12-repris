@extends('admin.index')


@section('content')

<section class="section-bg">

    <div class="container-fluid">



        <div class="row mb-2 ">

            <div class="col-12 ">

                @if (Auth::user()->hasPermission('nature_accord', 'create'))

                    <a href="#" class="btn btn-primary float-right" id="creer-nature">

                            <i class="fa fa-book">&nbsp;</i> Ajouter une nouvelle nature d'accord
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
                                            <th class="" >Intitulé de la nature</th>
                                            <th class="" >Cette nature est-elle encore utilisée ?</th>
                                            <th class="" >Supprimer</th>

                                        </tr>

                                    </thead>

                                    <tbody>

                                        @forelse ($all_natures_accord as $nature)
                                            <tr>
                                                <td>
                                                    {{ $nature->intitule_nature }}

                                                    @if (Auth::user()->hasPermission('nature_accord', 'edit'))

                                                        &nbsp;
                                                        <a href="#" data-id-nature="{{ $nature->id }}" data-intitule="{{ $nature->intitule_nature }}"  data-active="{{ $nature->active }}"  data-toggle="tooltip" title="Modifier cette nature" class=" btn-sm btn btn-outline-success pull-right btn-change-nature ">
                                                            <i class="fa fa-edit"></i>
                                                        </a>
                                                    @endif
                                                </td>
                                                <td>
                                                    {{ ucfirst($nature->active) }}

                                                    @if (Auth::user()->hasPermission('nature_accord', 'edit'))

                                                        &nbsp;

                                                        <a href="#" data-toggle="tooltip" title="{{ $nature->active=="oui"?"Désactiver cette nature":"Activer cette nature" }}" data-id-nature="{{ $nature->id }}" data-active="{{ $nature->active }}" class=" btn-sm btn-activer-desactiver-nature btn {{ $nature->active=="oui"?"btn-outline-warning":"btn-success" }}">
                                                                <i class="fa {{ $nature->active=="oui"?"fa-times":"fa-check" }}"></i>
                                                        </a>
                                                    @endif
                                                </td>

                                                <td>
                                                    @if (Auth::user()->hasPermission('nature_accord', 'delete'))

                                                    <a href="#" data-id-nature="{{ $nature->id }}" data-intitule-nature="{{ $nature->intitule_nature }}" data-toggle="tooltip" title="Supprimer cette nature" class="btn btn-sm btn-outline-danger pull-right btn-supprimer-nature">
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
                                            <th class="" >Intitulé de la nature</th>
                                            <th class="" >Cette nature est-elle encore utilisée ?</th>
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
