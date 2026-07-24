@extends('admin.index')


@section('content')

<section class="section-bg">

    <div class="container-fluid">



        <div class="row mb-2 ">

            <div class="col-12 ">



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
                                            <th class="" >Nom du village</th>
                                            <th class="" >Nom de l'arrondissement</th>
                                            <th class="" >Nom de la commune</th>
                                            <th class="" >Département</th>


                                        </tr>

                                    </thead>

                                    <tbody>

                                        @forelse ($all_villages as $village)
                                            <tr>
                                                <td>{{ $village->nom_village }}</td>
                                                <td>{{ $village->arrondissement->nom_arrondissement }}</td>
                                                <td>{{ $village->arrondissement->commune->nom_commune }}</td>
                                                <td>{{ $village->arrondissement->commune->departement->nom_departement }}</td>



                                            </tr>
                                        @empty

                                        @endforelse
                                    </tbody>

                                    <tfoot>
                                        <tr>
                                            <th class="" >Nom du village</th>
                                            <th class="" >Nom de l'arrondissement</th>
                                            <th class="" >Nom de la commune</th>
                                            <th class="" >Département</th>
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
