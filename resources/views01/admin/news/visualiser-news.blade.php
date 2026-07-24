@extends('admin.index')


@section('title')
    visualiser une actualité 
@endsection


@section('header-title')
    visualiser une actualité
@endsection

@section('content')
<section class="section-bg">

    <div class="container-fluid">

        <div class="card-header d-flex align-items-center has-shadow">
            <h3 class="h4">Visualisation de l'actualité</h3>
        </div>

        <div class="card-body bg-white has-shadow">

            {{--  <h1>{{ $actualite->titre_actualite }}</h1>  --}}

            @if (Auth::user()->isAuthorized('actualite', 'edit'))

                <a href="{{ route("news.edit",$actualite->id) }}" class="btn btn-primary">
                    <i class="fa fa-pencil"> </i>
                </a>

            @endif
            

            <div class="w-100">
                {!! $actualite->contenu !!}
            </div>
        </div>
    </div>
</section>
@endsection
