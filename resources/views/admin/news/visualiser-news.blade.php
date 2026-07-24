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

             <h1>{{ $actualite->titre_actualite }}</h1> 

            @if (Auth::user()->isAuthorized('actualite', 'edit'))

                <a href="{{ route("news.edit",$actualite->id) }}" class="btn btn-primary mt-3">
                    <i class="fa fa-pencil"> </i>
                </a>

            @endif
            

            <div class="w-100 mt-3">
                {!! $actualite->contenu !!}
            </div>

            <div class="w-100 ">
                @php
                    $images = explode(",",$actualite->images);

                @endphp

                <div class="row mt-3">

                    @forelse ($images as $image_actu)
                        
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3">

                        <img src="{{ asset($image_actu) }}" alt="Image de l'actualité" class="img-thumbnail img-fluid " style="height : 200px; width:200px"/>
                    </div>
                    @empty
                        
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
