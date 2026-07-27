@extends('admin.index')


@section('content')

<section class="section-bg">

    <div class="container-fluid">



        <div class="row mb-2 ">

            <div class="col-12 ">


                @if (Auth::user()->hasPermission('etape_accord', 'create'))

                        <a href="#" class="btn btn-primary float-right" id="creer-etape">

                                <i class="fa fa-book">&nbsp;</i> Ajouter une nouvelle étape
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
                                            <th class="" >Intitulé de l'étape</th>
                                            <th class="" >Type de l'information additionnelle requise</th>
                                            <th class="" >Actif</th>
                                            <th nowrap class="text-center" >Supprimer</th>


                                        </tr>

                                    </thead>

                                    <tbody>

                                        @forelse ($all_etapes_accords as $etape_accord)
                                            <tr>
                                                <td>
                                                    {{ ucfirst($etape_accord->intitule) }}

                                                    @if (Auth::user()->hasPermission('etape_accord', 'edit'))

                                                        &nbsp;
                                                        <a href="#" data-id-etape="{{ $etape_accord->id }}" data-intitule="{{ $etape_accord->intitule }}" data-type-info="{{ $etape_accord->type_information_additionnelle }}" data-active="{{ $etape_accord->active_use }}"  data-toggle="tooltip" title="Modifier cette étape" class=" btn-sm btn btn-outline-success pull-right btn-change-etape ">
                                                            <i class="fa fa-edit"></i>
                                                        </a>
                                                    @endif
                                                </td>
                                                <td>{{ $etape_accord->type_information_additionnelle }}</td>
                                                <td>
                                                    {{ ucfirst($etape_accord->active_use) }}

                                                    @if (Auth::user()->hasPermission('etape_accord', 'edit'))

                                                    &nbsp;

                                                    <a href="#" data-toggle="tooltip" title="{{ $etape_accord->active_use=="oui"?"Désactiver cette étape":"Activer cette étape" }}" data-id-etape="{{ $etape_accord->id }}" data-active="{{ $etape_accord->active_use }}" class=" btn-sm btn-activer-desactiver btn {{ $etape_accord->active_use=="oui"?"btn-outline-warning":"btn-success" }}">
                                                            <i class="fa {{ $etape_accord->active_use=="oui"?"fa-times":"fa-check" }}"></i>
                                                    </a>

                                                    @endif
                                                </td>

                                                <td nowrap class="text-center">
                                                    @if (Auth::user()->hasPermission('etape_accord', 'delete'))

                                                    <a href="#" data-id-etape="{{ $etape_accord->id }}" data-intitule-etape="{{ $etape_accord->intitule }}" data-toggle="tooltip" title="Supprimer cette étape" class="btn btn-sm btn-outline-danger pull-right btn-supprimer-etape">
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
                                            <th class="" >Intitulé de l'étape</th>
                                            <th class="" >Type de l'information additionnelle requise</th>
                                            <th class="" >Actif</th>
                                            <th class="text-center" >Supprimer</th>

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
