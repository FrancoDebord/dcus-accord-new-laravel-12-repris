@extends('admin.index')


@section('title')
    Gestion des actualités 
@endsection


@section('css')
@endsection

@section('header-title')
    Gestion des actualités 
@endsection


@section('content')
<section class="section-bg">

    <div class="container-fluid">

        <div class="row mtop-40 mb-2 ">

            <div class="col-12 ">

                @if (Auth::user()->isAuthorized('actualite', 'create'))
                    
                    <a href="{{ route("news.create") }}" class="btn btn-primary float-right">
                        
                            <i class="fa fa-user-plus">&nbsp;</i> Nouvelle actualité
                    </a>
                @endif
            </div>
        </div>


        <div class="card-header d-flex align-items-center has-shadow">
            <h3 class="h4">Liste des actualités</h3>
        </div>

        <div class="card-body bg-white has-shadow">
            <div class="table-responsive">   
              <table class="table table-striped table-bordered table-sm  " id="table-news" >
                <thead>
                    <tr>
                        <th>#</th>
                        <th data-toggle="tooltip" content="Titre de l'actualité">Titre de l'actualité</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>


                    @forelse ($all_news as $news)


                    <tr class="ligne-tableau-news" data-id-news="{{ $news->id }}">
                        <th scope="row">{{ $news->id }}</th>
                            <td>{{ $news->titre_actualite }}</td>
                            <td nowrap class="text-center">
                                @if (Auth::user()->isAuthorized('actualite', 'edit'))

                                    <a href="{{ route("news.edit",$news->id) }}" class="btn bg-orange btn-sm mt-1" data-toggle="tooltip" title="Modifier cet news">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                @endif

                                @if (Auth::user()->isAuthorized('actualite', 'delete'))

                                    <a href="#" class="btn bg-red btn-supprimer-news btn-sm mt-1" data-id-news="{{ $news->id }}" data-toggle="tooltip" title="Supprimer cet news">
                                        <i class="fa fa-trash"></i>
                                    </a>
                                @endif

                                @if (Auth::user()->isAuthorized('actualite', 'read'))

                                    <a href="{{ route("news.show",$news->id) }}" class="btn bg-green btn-sm mt-1" data-toggle="tooltip" title="Visualiser cet news">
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
                        <th data-toggle="tooltip" content="Titre du news">Titre de l'actualité</th>
                        <th>Actions</th>
                        </tr>
                </tfoot>

              </table>
            </div>
          </div>

    </div>
</section>


@endsection