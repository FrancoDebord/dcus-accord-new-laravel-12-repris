@extends('index')


@section('title', 'Rechercher --Coopération Universitaire et scientifique')

@section('content')
    <section class="hero_mini d-flex align-items-top mb-0">
        <figure class="relative fill_mini">
            <img src="{{ asset('storage/assets/img/classeur.JPG') }}" alt="Accords" class="home_cover_img">
        </figure>

        <div class="mask_mini"></div>
        <div class=" container">
            <div class="row">
                <div class="col-md-12">
                    <h1 class="top_title text-white text-center">Rechercher</h1>
                </div>

            </div>
        </div>
        </div>
    </section>
    <section id="accord" class="py-0 section-bg ">
    @include('form_rechercher')
        <div class="container" data-aos="fade-up">

            <div class="bg-white shadow-sm ">
                <div class="row">
                    <div class="col-md-12 pt-5">
                        <div class="section-title ">
                            <h2>Résultats de la recherche :
                                <br>
                                <span class="text-warning text-sm">
                                @if(isset($type) && $type=="cooperation")
                                Accords de Coopération
                                @else
                                Accords cadres
                                @endif
                            </span>


                            </h2>
                        </div>
                    </div>
                </div>
                <div>
                    {{-- d-flex flex-column justify-content-center align-items-stretch  order-2 order-lg-1 --}}
                    <div class="col-md-11  mx-auto pb-4">

                        @if(isset($type) && $type=="cooperation")
                        @forelse ($all_recherche_resultats as $k=>$accord)
                            @php
                                $border_t = '';
                                if ($k == '') {
                                    // $border_t="border-top";
                                }
                            @endphp


                            <div class="row  border-bottom {{ $border_t }} bg-white pl-2pr-3 py-3 ">

                                <div class="col-md-3 col-lg-2 text-center colsign_ text-uppercase border-right ">
                                    <i class="icon-doc py-4 display-1 text-muted2 d-none d-md-inline py-2"></i>


                                </div>
                                <div class="col-md-6 colintitule_ pl-1">

                                    <div class="row">

                                        <div class="col-12">
                                            <div class="px-3">
                                                <ul class="list-inline text-uppercase text-sm  py-1">
                                                    <li class="list-inline-item tooltipe" data-toggle="tooltip"
                                                        data-placement="top" title=""
                                                        data-original-title="Date de signature"><span
                                                            class=" text-muted icon-calendar"></span> Signé le
                                                        {{ date('d/m/Y', strtotime($accord->date_signature)) }}</li>
                                                    <li class="list-inline-item tooltipe" data-toggle="tooltip"
                                                        data-placement="top" title=""
                                                        data-original-title="Nombre de vues"><span
                                                            class="icon-eye text-muted "></span> {{ $accord->nb_vues }}
                                                    </li>
                                                    <li class="list-inline-item tooltipe" data-toggle="tooltip"
                                                        data-placement="top" title=""
                                                        data-original-title="Nombre de téléchargements"><span
                                                            class="  text-muted icon-arrow-down-circle"></span> <span
                                                            class='bold'> {{ $accord->nb_download }}</span>
                                                        Téléchargements </li>
                                                    <li class="list-inline-item tooltipe" data-toggle="tooltip"
                                                        data-placement="top" title=""
                                                        data-original-title="Nombre de partenaires"><span
                                                            class=" text-muted icon-organization"></span>
                                                        {{ $accord->partenaires->count() }} </li>
                                                    @if ($accord->nature_accord)
                                                        <li class="list-inline-item tooltipe" data-toggle="tooltip"
                                                            data-placement="top" title=""
                                                            data-original-title="Type d'accord"><span
                                                                class=" text-muted icon-tag"></span>
                                                            <div class="bold">{{ $accord->nature_accord }}</div></a>
                                                        </li>
                                                        <li class="list-inline-item tooltipe" data-toggle="tooltip"
                                                            data-placement="top" title=""
                                                            data-original-title="Type d'accord"><span
                                                                class=" text-muted icon-tag"></span>
                                                            <div class="bold"><a
                                                                    href="{{ route('view_type_accord', ['id' => $accord->id, 'slug' => $accord->slug]) }}">
                                                                    {{ $accord->type_accord }}</a></div></a>
                                                        </li>
                                                    @endif
                                                </ul>

                                            </div>

                                            <h6 class="h5_intitule">
                                                <a href="{{ route('view_accord', ['id' => $accord->id, 'slug' => $accord->slug]) }}"
                                                    class="btn-view-accord" data-id-accord="{{ $accord->id }}">
                                                    {{ Str::limit($accord->intitule, 100) }}
                                                </a>
                                            </h6>
                                        </div>

                                        <div class="col-12 d-none  d-sm-none_  d-md-block">

                                            <p class="text-justify text-description-accord-list ">
                                                {{ substr($accord->description_complete_accord, 0, 100) }}
                                            </p>
                                        </div>
                                    </div>

                                </div>
                                <div class="col-md-4 coltel_ mt-3">
                                    <div class="row">
                                        @php
                                            if (!empty($accord->document)) {
                                                $file_name = asset('storage/files/accord_cooperation/'
                                                . $accord->document);
                                            } else {
                                                $file_name = '#';
                                            }

                                        @endphp
                                        <div class="col-12 col-md-8 text-nowrap">
                                            {{-- @if ($file_name !== '#')
                                                <a href="{{url('download_accord',
                                                    ['id'=>$accord->id,'slug'=>$accord->slug])}}"
                                                    class="btn btn-secondary btn-download-accord__">
                                                    TELECHARGER <i class="icon-doc"></i>
                                                </a>
                                            @else
                                                <a href="{{ route('view_accord', ['id' => $accord->id, 'slug' => $accord->slug]) }}"
                                                    class="btn btn-default btn-warning border font-bold btn-download-accord__">
                                                    CONSULTER <i class="icon-arrow-right"></i>
                                                </a>
                                            @endif --}}
                                            <a href="{{ route('view_accord', ['id' => $accord->id, 'slug' => $accord->slug]) }}"
                                                class="btn btn-default btn-warning border font-bold btn-download-accord__">
                                                CONSULTER <i class="icon-arrow-right"></i>
                                            </a>

                                        </div>
                                    </div>
                                </div>

                            </div>

                        @empty

                            <div class="row">
                                <p class="col-12 text-center alert alert-warning">
                                    Aucun accord de coopération comme résultat. Cet accord n'a jamais existé ou a été supprimé de la base.
                                </p>
                            </div>
                        @endforelse
                        <div class="col-md-12 py-4">
                            {{$all_recherche_resultats->appends(request()->except(['page','_token']))->links()}}
                        </div>
                        @elseif($type=="cadre" && isset($all_recherche_cadres))
                            @forelse ($all_recherche_cadres as $k=>$accord)
                                @php
                                    $border_t = '';
                                    if ($k == '') {
                                        // $border_t="border-top";
                                    }
                                @endphp


                                <div class="row  border-bottom {{ $border_t }} bg-white pl-2pr-3 py-3 ">

                                    <div class="col-md-3 col-lg-2 text-center colsign_ text-uppercase border-right ">
                                        <i class="icon-doc py-4 display-1 text-muted2 d-none d-md-inline py-2"></i>


                                    </div>
                                    <div class="col-md-6 colintitule_ pl-1">

                                        <div class="row">

                                            <div class="col-12">
                                                <div class="px-3">
                                                    <ul class="list-inline text-uppercase text-sm  py-1">
                                                        <li class="list-inline-item tooltipe" data-toggle="tooltip"
                                                            data-placement="top" title=""
                                                            data-original-title="Date de signature"><span
                                                                class=" text-muted icon-calendar"></span> Signé le
                                                            {{ date('d/m/Y', strtotime($accord->date_signature)) }}</li>
                                                        <li class="list-inline-item tooltipe" data-toggle="tooltip"
                                                            data-placement="top" title=""
                                                            data-original-title="Nombre de vues"><span
                                                                class="icon-eye text-muted "></span> {{ $accord->nb_vues }}
                                                        </li>
                                                        <li class="list-inline-item tooltipe" data-toggle="tooltip"
                                                            data-placement="top" title=""
                                                            data-original-title="Nombre de téléchargements"><span
                                                                class="  text-muted icon-arrow-down-circle"></span> <span
                                                                class='bold'> {{ $accord->nb_download }}</span>
                                                            Téléchargements </li>

                                                        @if ($accord->nature_accord)
                                                            <li class="list-inline-item tooltipe" data-toggle="tooltip"
                                                                data-placement="top" title=""
                                                                data-original-title="Type d'accord"><span
                                                                    class=" text-muted icon-tag"></span>
                                                                <div class="bold">{{ $accord->nature_accord }}</div></a>
                                                            </li>
                                                            <li class="list-inline-item tooltipe" data-toggle="tooltip"
                                                                data-placement="top" title=""
                                                                data-original-title="Type d'accord"><span
                                                                    class=" text-muted icon-tag"></span>
                                                                <div class="bold"><a
                                                                        href="{{ route('view_type_accord', ['id' => $accord->id, 'slug' => $accord->slug]) }}">
                                                                        {{ $accord->type_accord }}</a></div></a>
                                                            </li>
                                                        @endif
                                                    </ul>

                                                </div>

                                                <h6 class="h5_intitule">
                                                    <a href="{{ route('view_accord_cadre', ['id' => $accord->id]) }}"
                                                        class="btn-view-accord" data-id-accord="{{ $accord->id }}">
                                                        {{ Str::limit($accord->intitule_accord_cadre, 100) }}
                                                    </a>
                                                </h6>
                                            </div>

                                            <div class="col-12 d-none  d-sm-none_  d-md-block">

                                                <p class="text-justify text-description-accord-list ">
                                                    {{ substr($accord->description_complete_accord, 0, 100) }}
                                                </p>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="col-md-4 coltel_ mt-3">
                                        <div class="row">

                                            @php
                                                if (!empty($accord->document)) {
                                                    $file_name = asset('storage/files/accord_cooperation/'
                                                    . $accord->document);
                                                } else {
                                                    $file_name = '#';
                                                }
                                            @endphp
                                            <div class="col-12 col-md-8 text-nowrap">
                                                @if ($file_name !== '#')
                                                    <a href="{{url('download_accord_cadre',['id'=>$accord->id])}}"
                                                        class="btn btn-secondary btn-download-accord__">
                                                        TELECHARGER <i class="icon-doc"></i>
                                                    </a>
                                                @else
                                                    <a href="{{ route('view_accord_cadre', ['id' => $accord->id]) }}"
                                                        class="btn btn-default btn-warning border
                                                        font-bold btn-download-accord__">
                                                        CONSULTER <i class="icon-arrow-right"></i>
                                                    </a>
                                                @endif

                                            </div>
                                        </div>
                                    </div>

                                </div>

                            @empty

                                <div class="row">
                                    <p class="col-12 text-center alert alert-warning">
                                        Aucun accord de coopération comme résultat.
                                    </p>
                                </div>
                            @endforelse
                            <div class="col-md-12 py-4">
                                {{$all_recherche_cadres->appends(request()->except(['page','_token']))->links()}}
                            </div>
                            @else
                            <div class="row">
                                <p class="col-10 mx-auto text-center alert alert-info py-4 mb-4 ">
                                   Veuillez saisir vos critères de recherche. Les résultats apparaissent ici.
                                </p>
                            </div>
                        @endif
                    </div>
                </div>


            </div>

        </div>
    </section>

@endsection
