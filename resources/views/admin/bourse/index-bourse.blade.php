@extends('admin.index')


@section('title')
    Gestion des bourses 
@endsection


@section('css')
@endsection

@section('header-title')
    Gestion des bourses 
@endsection


@section('content')
<section class="section-bg">

    <div class="container-fluid">

        <div class="row mtop-40 mb-2 ">

            <div class="col-12 ">

                @if (Auth::user()->isAuthorized('bourses', 'create'))

                    <a href="{{ route("bourse.create") }}" class="btn btn-primary float-right">
                        <i class="fa fa-user-plus">&nbsp;</i> Nouvelle bourse
                    </a>
                @endif
            </div>
        </div>


        <div class="card-header d-flex align-items-center has-shadow">
            <h3 class="h4">Liste des bourses</h3>
        </div>

        <div class="card-body bg-white has-shadow">
            <div class="table-responsive">   
              <table class="table table-striped table-bordered table-sm  " id="table-bourses" >
                <thead>
                    <tr>
                        <th>#</th>
                        <th data-toggle="tooltip" content="Titre de la bourse">Titre de la bourse</th>
                        <th nowrap class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>


                    @forelse ($all_bourses as $bourse)


                    <tr class="ligne-tableau-bourse" data-id-bourse="{{ $bourse->id }}">
                        <th scope="row">{{ $bourse->id }}</th>
                            <td>{{ $bourse->intitule_bourse }}</td>
                            <td nowrap class="text-center">

                                @if (Auth::user()->isAuthorized('bourses', 'edit'))

                                    <a href="{{ route("bourse.edit",$bourse->id) }}" class="btn bg-orange btn-sm mt-1" data-toggle="tooltip" title="Modifier cette bourse">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                @endif


                                @if (Auth::user()->isAuthorized('bourses', 'delete'))

                                    <a href="#" class="btn bg-red btn-supprimer-bourse btn-sm mt-1" data-id-bourse="{{ $bourse->id }}" data-toggle="tooltip" title="Supprimer cette bourse">
                                        <i class="fa fa-trash"></i>
                                    </a>
                                @endif

                                @if (Auth::user()->isAuthorized('bourses', 'read'))

                                    <a href="{{ route("bourse.show",$bourse->id) }}" class="btn bg-green btn-sm mt-1" data-toggle="tooltip" title="Visualiser cette bourse">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                @endif
                            </td>
                    </tr>
                    @empty
                        
                    
                    @endforelse
                </tbody>

                <tfoot>
                        <tr>
                            <th>#</th>
                        <th data-toggle="tooltip" content="Titre de la bourse">Titre de la bourse</th>
                        <th nowrap class="text-center">Actions</th>
                        </tr>
                </tfoot>

              </table>
            </div>
          </div>

    </div>
</section>


@endsection