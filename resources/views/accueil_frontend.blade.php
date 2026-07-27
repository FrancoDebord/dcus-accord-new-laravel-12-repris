@extends('index')


@section('title', 'Coopération Universitaire et Scientifique')


@section('content')
<style type="text/css">
  .card-img a img{
	max-height:280px;
  }
</style>
    <!-- ======= Hero Section ======= -->
    <section id="hero" class="align-items-center py-0">
        <figure class=" fill">
            <img src="{{ asset('storage/assets/img/cover_home.jpg') }}" class="home_cover_img">
        </figure>
        <div class="mask"></div>

        <div class="container mt-md-2" id="bloc_carrousel">
            <div class="row">
                <div class="col-md-10 mx-auto">
                    <h5 class="text-center text-md-left_ top-msg text-white">
                        <small class="fs-15 text-warning">Bienvenue sur la <br></small>
                       <span class="text-uppercase">Plateforme de gestion des accords de
                         coopération Universitaire et scientifique</span></h5>
                </div>
                <div class="col-lg-9 col-xl-10 col-12 order-md-0 order-1">
                    <div class="tp_carrousel">

                        <div id="carouselExampleInterval" class="carousel slide" data-ride="carousel">
                            <div class="carousel-inner">
                                @foreach ($top_accords as $key => $t)
                                    @php
                                        $tm = '<li class="dropdown active">
                                    <a class=" dropdown-toggle" href="#" role="button"
                                    id="dropdownMenuLink" data-toggle="dropdown"
                                    aria-haspopup="true" aria-expanded="false">
                                        ACCORDS
                                    </a>
                                    <ul class="dropdown-menu"
                                    aria-labelledby="dropdownMenuLink"
                                    style="">
                                        <li> <a class="dropdown-item"
                                            href="http://127.0.0.1:8000#accord">LISTE DES ACCORDS</a></li>
                                        <li><a class="dropdown-item"
                                            href="http://127.0.0.1:8000/map-accord">CARTE DES ACCORDS</a></li>

                                    </ul>
                                </li>';
                                        $classe = $key == 0 ? 'active' : '';
                                    @endphp
                                    <div class="carousel-item {{ $classe }}" data-interval="5000">
                                        <div class="title-top-accord mb-md-4">

                                            @if ($t->type === \App\Enums\AccordType::Cooperation)
                                            <a title="{{$t->intitule}}" class="mb-md-4"
                                                href="{{ route('view_accord', ['id' => $t->id, 'slug' => \Str::slug($t->intitule)]) }}">
                                                <h1>{{ Str::limit($t->intitule, 100, '...') }} </h1>
                                            </a>
                                            @else
                                                <h1>{{ Str::limit($t->intitule, 100, '...') }} </h1>
                                            @endif
                                           
                                        </div>
                                        <div class="car_info mt-md-4">
                                            <ul class="list-inline">
                                                <li class="list-inline-item" title="Date de signature"><span
                                                        class="icon-calendar col-jaune"></span> Signé le
                                                    {{ date('d/m/Y', strtotime($t->date_signature)) }}
                                                </li>
                                                
                                                    
                                                    <li class="list-inline-item tooltipe" data-toggle="tooltip"
                                                    data-placement="top" title="Nombre de vues">
                                                    <span class="icon-eye col-jaune icon"></span>
                                                    {{$t->nb_vues}} </li>
                                                    <li class="list-inline-item tooltipe" data-toggle="tooltip"
                                                    data-placement="top" title="Nombre de téléchargements">
                                                    <span class=" col-jaune icon-arrow-down-circle"></span>
                                                    {{$t->nb_telechargements}} </li>
                                                    {{-- <li class="list-inline-item tooltipe" data-toggle="tooltip"
                                                    data-placement="top" title="Nombre de partenaires">
                                                    <span class="col-jaune icon-organization"></span>
                                                    {{$t->partenaires->count()}}  </li> --}}
                                                    <li class="list-inline-item tooltipe" data-toggle="tooltip"
                                                    data-placement="top" title="Type d'accord">
                                                    <span class="icon-tag col-jaune"></span>
                                                    {{$t->type->label()}}  </li>
                                            </ul>
                                        </div>
                                        <div class="row mt-2">
                                            
                                            <div class="col-lg-2 col-12 d-sm-none d-xs-none  col-md-3 pr-0">
                                                <div class="after_line mt-3 aline_3x mx-auto"> </div>
                                            </div>
                                            
                                            <div class="col-lg-6 col-12  p-0 ">
                                                <div class="caption_carrousel sm-text-center">
                                                    <div class="px-2 xs-text-center md-text-start">
                                                        <a href="{{ route('view_accord', ['id' => $t->id,
                                                        'slug' => \Str::slug($t->intitule)]) }}"
                                                            class="btn-view-accord"
                                                            data-id-accord="{{ $t->id }}">Consulter <span
                                                                class="icon-arrow-right"></span></a>
                                                    </div>
                                                    @php
                                                        // $file_name = '#';
                                                        // if (!empty($t->document)) {
                                                        //     $file_name = asset('storage/files/accord_cooperation/' .
                                                        //     $t->document);
                                                        // }

                                                    @endphp
                                                    {{-- @if ($t->document != '')
                                                        <!--div  class="pr-3">
                                                    <a href="{{ route('download_accord', ['id' => $t->id, 'slug' => $t->slug]) }}">Télécharger</a>
                                                    </div-->
                                                    @endif --}}
                                                </div>
                                            </div>

                                        </div>

                                    </div>
                                @endforeach


                            </div>
                        </div>
                    </div>

                </div>
                <div class="col-lg-3 col-xl-2  mt-md-4">
                    <div class=" mx-auto mt-md-4">
                        <div class=" d-flex justify-content-center">
                            <div class="btn_carousel btn_cprev ">
                                <a class="carousel-control-prevs" href="#carouselExampleInterval" role="button"
                                    data-slide="prev">
                                    <span class="carousel-control-prev-icon_ s-icon icon-arrow-left"
                                        aria-hidden="true"></span>
                                    <span class="sr-only">Previous</span>
                                </a>
                            </div>
                            <div class="btn_carousel btn_next">
                                <a class="carousel-control-nexts" href="#carouselExampleInterval" role="button"
                                    data-slide="next">
                                    <span class="carousel-control-next-icon_ s-icon icon-arrow-right"
                                        aria-hidden="true"></span>
                                    <span class="sr-only">Next</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>


    </section><!-- End Hero -->
    @include('partenaires')
    @include('section_actualite')
    @include('attribution_mission')
    @include('statistiques_accueil')
    <div class="container">
        <div class="col-12 col-lg-12 mb-5  p-0 p-md-4  col-sm-12">
            <canvas id="line-chart" class="shadow-sm border w-100"  height="400"></canvas>
        </div>
    </div>
    <!-- End Cta Section -->
@endsection
