@extends('index')

@if ($service_selectionne)
    @section('title', 'DCUS Service - ' . $service_selectionne->nom_service)
@else
    @section('title', 'DCUS Service - Détail de service ')
@endif


@section('content')
    <section class="hero_mini clrear-fix align-items-top ">
        <figure class=" fill_mini">
            <img src="{{ asset('storage/assets/img/classeur.JPG') }}" class="home_cover_img">
        </figure>

        <div class="mask_mini"></div>
        <div class=" container">
            <div class="row">
                <div class="col-md-12">
                    <h1 class="top_title text-white text-center">
                        {{ $service_selectionne ? 'DCUS : ' . $service_selectionne->nom_service . ' (' . $service_selectionne->sigle . ')' : 'Détail de service' }}
                    </h1>
                </div>
            </div>
        </div>
        </div>
    </section>
    <div class="bge">
        <div class="container  py-0 mt-n4" data-aos="zoom-in">

            <div class="row">
                @if (!$service_selectionne)
                    <div class="col-12 text-center alert alert-info p-2">
                        <i class="fa fa-exclamation-circle ">&nbsp;</i>
                        Vous n'avez choisi acun service ou le service que vous avez sélectionné n'existe pas...
                    </div>
                @else
                    <div class="col-md-9 mx-auto col-lg-10  p-md-5 py-5 bg-white shadow-sm">
                        <div class="row">

                            {{-- <div class="col-12 col-sm-12 col-md-6 col-lg-6">

                                <img src="{{ asset('storage/dcus/' . $service_selectionne->photo_dirigeant) }}"
                                    alt="Photo du chef de service" class="img-fluid w-100">
                            </div> --}}
                            <div class="col-12 ">
                                {{-- <p>Chef du service : {{ $service_selectionne->nom_service }}</p> --}}

                                {{-- <h3 class="font-bold bold text-center"> --}}
                                    {{-- {{ $service_selectionne->titre . ' ' . $service_selectionne->nom_prenom_dirigeant }}</h3> --}}

                                {{-- <p class="mt-4">
                                    <i class="fa fa-calendar">&nbsp;</i> En poste depuis le
                                    {{ date('d/m/Y', strtotime($service_selectionne->date_depuis)) }}
                                </p> --}}

                                <div class="col-12 text-justify mt-2 border-top p-2">
                                    {!! $service_selectionne->mission_attribution !!}
                                </div>


                            </div>

                            <div class="col-12 mt-3">
                                <h3 class="font-bold bold text-center">Tous les services au sein de la DCUS</h3>
                            </div>

                            <div class="col-12">

                                <div class="row">
                                    @forelse ($services_dcus as $service)
                                        <div class="col-12 col-sm-6 col-md-6 service-dcus card">
                                            <div class="row m-2"
                                                style="background-color:  #eee; height : 190px; margin-top:5px">

                                                <p class="text-uppercase col-12 card-body text-center bold"
                                                    style="display: inline-block; vertical-align : middle">
                                                    <a
                                                        href="{{ route('serviceDCUSDetail', ['service_id' => $service->id, 'slug' => \Str::slug($service->nom_service)]) }}">{{ $service->nom_service . ' (' . $service->sigle . ')' }}</a>

                                                </p>
                                                <div class="col-12">
                                                    <a href="{{ route('serviceDCUSDetail', ['service_id' => $service->id, 'slug' => \Str::slug($service->nom_service)]) }}"
                                                        class="btn btn-outline-warning"
                                                        style="float: right; position: relative; bottom:3px;"
                                                        title="En savoir plus">
                                                        <i class="fa fa-chevron-circle-right">&nbsp;</i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>

                                    @empty
                                        <div class="col-12 p-2 text-center alert alert-info">Aucun service de la DCUS n'est
                                            encore enregistré..</div>
                                    @endforelse
                                </div>
                            </div>
                @endif



            </div>

        </div>
        <div class="container " data-aos="zoom-in">
            <div class="row">
                <div class="col-12 ">
                    <section class="section-title">
                        <h2>Explorer nos actualités</h2>
                    </section>
                    @include('autres_actualites')
                </div>
            </div>
        </div>
    </div>
    </div>
    </section>
@endsection
