@extends('index')


@if (!empty($news))
    @section('title', $news->titre_actualite . '')
@else
    @section('title', 'Coopération Universitaires et scientifique')
@endif

@section('content')
<style type="text/css">
  .carousel-inner .carousel-item{
	padding:0;	
    background-color: #cfcfcf;
	margin-top:0px;
  }
  
  .carousel-inner {
    position: relative;
    width: 100%;
    overflow: hidden;
    height: 500px;
    border-radius: 10px;
}
 .carousel-item{
	height:100%;
	overflow:hidden;
  }
  
.carousel-item img {
	justify-content: center;
    align-items: center;
    height: 100%;
    margin: auto;
    width: 100%;
    border-radius: 0px;
    object-fit: contain;
}
</style>
    <section class="section-bg py-0">
        <section class="hero_mini clrear-fix align-items-top mb-0">
            <figure class=" fill_mini">
                <img src="{{ asset('storage/assets/img/classeur.JPG') }}" class="home_cover_img">
            </figure>

            <div class="mask_mini"></div>
            <div class=" container">
                <div class="row">
                    <div class="col-md-12 m-t-md-4">
                        <div class="text-center text-xs pb-2">
                            <span class="px-2 py-1 bg-warning rounded font-weight-bold text-dark z10"><i
                                    class="icon-book-open"></i> Actualité</span>
                        </div>
                        <h1 class="top_title_min1 text-white text-center" title="{{ $news->titre_actualite }}">
                            {{ Str::limit($news->titre_actualite, 80) }}</h1>

                    </div>

                    <div class="mt-2 container">

                    </div>
                </div>
            </div>
        </section>



        <section id="view_actualite" class="view_actualite section-bg py-0 mt-n3">
            <div class="container" data-aos="fade-up">

                <div class="row   ">

                    <div class="col-md-9 mx-auto border bg-white shadow-sm p-md-5 pt-5 ">
                        <div class="">
                            @if ($news == null)
                                <div class="row">

                                    <p class="col-6 offset-3 alert alert-warning text-center">
                                        Cette actualité n'existe pas. Continuez votre navigation...
                                    </p>
                                    <div class="py-3">
                                        <a class="btn btn-primary rounded" href='{{ url('') }}'>Retour à l'accueil</a>
                                    </div>

                                </div>
                            @else
                                <div class="row">



                                    <div class="col-12 text-petit">
                                        <div class="row">

                                            <div class="col-12 px-md-4">
                                                Partager sur
                                                <span class="border p-1 pl-2 mx-2 bg-primary text-white">
                                                    <a class="" target="_blank"
                                                        href="https://www.facebook.com/sharer/sharer.php?u={{ route('viewNews', ['id' => $news->id, 'slug' => $news->slug]) }}"
                                                        class="taille_icon_2  mr-3">
                                                        <i class="fa fa-facebook rounded"></i>
                                                    </a>
                                                </span>

                                                <span class="border p-1 pl-2 mx-2 bg-info text-white">
                                                    <a target="_blank"
                                                        href="https://twitter.com/intent/tweet?url={{ route('viewNews', ['id' => $news->id, 'slug' => $news->slug]) }}"
                                                        class="taille_icon_2 ">
                                                        <i class="fa fa-twitter rounded"></i>
                                                    </a>
                                                </span>
                                                <span class="border p-1 pl-2 mx-2 bg-success text-white">
                                                    <a target="_blank"
                                                        href="https://wa.me/?text={{ route('viewNews', ['id' => $news->id, 'slug' => $news->slug]) }}"
                                                        class="taille_icon_2 ">
                                                        <i class="fa fa-whatsapp rounded"></i> </a>
                                                </span>
                                                <span class="border p-1 pl-2 mx-2 bge">
                                                    <a target="_blank"
                                                        href="mailto:?subject={{ $news->titre_actualite }}&body=Bonjour, je vous invite à lire cette actualité sur les accords de coopération inter universitaire. Voici le lien {{ route('viewNews', ['id' => $news->id, 'slug' => $news->slug]) }}"
                                                        class="taille_icon_2 mr-1">
                                                        <i class="fa fa-envelope rounded"></i>
                                                    </a>
                                                </span>
                                            </div>

                                            <div class="col-12 mt-2  px-4">

                                                <p class="text-gray-200 bge my-3 p-2 text-muted"><b>Publié le </b>
                                                    {{ date('d/m/Y à H:i', strtotime($news->created_at)) }}
                                                    | &nbsp;&nbsp;&nbsp; <b>Date de l'Evenement :</b>
                                                    {{ date('d/m/Y', strtotime($news->date_actu)) }}
                                                </p>
                                            </div>




                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">

                                </div>


                                <div class="col-12 px-2">

                                    <div class="">

                                        <div class="">



                                            @if (!(count($list_images) == 1 && $list_images[0] == ''))
                                                <div class=" ">



                                                    @php
                                                        $i = 0;
                                                    @endphp
                                                    @if (count($list_images) > 1)



                                                        <div class="carousel slide" id="main-carousel" data-ride="carousel">
                                                            <ol class="carousel-indicators">

                                                                @php
                                                                    $i = 0;
                                                                @endphp

                                                                @forelse ($list_images as $item)
                                                                    <li data-target="#main-carousel"
                                                                        data-slide-to="{{ $i }}"
                                                                        class="{{ $i++ == 0 ? 'active' : '' }}"></li>
                                                                @empty
                                                                @endforelse
                                                            </ol><!-- /.carousel-indicators -->
                                                            @php
                                                                $i = 0;
                                                            @endphp
                                                            <div class="carousel-inner">
                                                                @foreach ($list_images as $image)
                                                                    <div
                                                                        class="carousel-item {{ $i++ == 0 ? 'active' : '' }}">
                                                                        <img class="d-block image-caroussel2 rounded-lg border shadow-lg"
                                                                            src="{{ asset($image) }}"
                                                                            alt="{{ $news->titre_actualite }}">

                                                                    </div>
                                                                @endforeach


                                                            </div><!-- /.carousel-inner -->
                                                            <a href="#main-carousel" class="carousel-control-prev"
                                                                data-slide="prev">
                                                                <span class="carousel-control-prev-icon"></span>
                                                                <span class="sr-only" aria-hidden="true">Prev</span>
                                                            </a>
                                                            <a href="#main-carousel" class="carousel-control-next"
                                                                data-slide="next">
                                                                <span class="carousel-control-next-icon"></span>
                                                                <span class="sr-only" aria-hidden="true">Next</span>
                                                            </a>
                                                        </div><!-- /.carousel -->
                                                    @else
                                                        @foreach ($list_images as $image)
                                                            <div class="text-center">
                                                                <img class="rounded-lg  img-fluid shadow-lg"
                                                                    src="{{ asset($image) }}"
                                                                    alt="{{ $news->titre_actualite }}">
                                                            </div>
                                                        @endforeach
                                                    @endif



                                                </div><!-- /.container -->
                                            @endif

                                            <p class="mt-4 text-justify text-actualite">

                                                {{ $news->contenu }}
                                            </p>

                                        </div>
                                    </div>
                                </div>


                        </div>
                        @endif
                    </div>

                    <div class="col-12 mt-2 px-2 px-md-0 mt-3">

                        <section class="section-title">
                            <h2>Explorer d'autres actualités</h2>
                        </section>
                        @include('autres_actualites')
                    </div>
                </div>
            </div>
        </section>

    @endsection
