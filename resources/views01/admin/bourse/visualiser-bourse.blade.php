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

            @if (Auth::user()->isAuthorized('bourses', 'edit'))
                
                <a href="{{ route("bourse.edit",$bourse->id) }}" class="btn btn-primary">
                    <i class="fa fa-pencil"> </i>
                </a>

            @endif


            @if ($bourse == null)
                                    

            <div class="col-12 alert alert-danger">
                La bourse étrangère que vous voulez visualiser n'existe pas.
            </div>
        @else
            
                <div class="col-12 col-sm-6 mt-3">
                    <h4>Intitulé de la bourse : </h4>  
                    {{ $bourse->intitule_bourse }}

                </div>

                <div class="col-12 col-sm-6  mt-3">
                    <h4>Provenance de la bourse : </h4>  
                    {{ $bourse->provenance }}

                </div>
                <div class="col-12  mt-3">
                    <h4>Description de la bourse : </h4>  
                    {!! $bourse->description !!}

                </div>
                <div class="col-12  mt-3">
                    <h4>Date et heure de clôture de la bourse : </h4>  
                    {{ $bourse->date_heure_cloture }}

                </div>
        @endif

        </div>
    </div>
</section>
@endsection
