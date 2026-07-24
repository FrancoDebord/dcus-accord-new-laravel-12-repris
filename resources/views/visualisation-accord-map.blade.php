@extends('index')

@section('title', 'Cartographie des accords signés - visualiser les accords sur la carte')

@section('css')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css"
        integrity="sha512-xodZBNTC5n17Xt2atTPuE1HxjVMSvLVW9ocqUKLsCC5CXdbqCmblAshOMAS6/keqq/sMZMZ19scR4PsZChSR7A=="
        crossorigin="" />

    <style>
        #mapid {
            height: 500px;
        }
    </style>
@endsection

@section('js')
    <!-- Make sure you put this AFTER Leaflet's CSS -->
    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"
        integrity="sha512-XQoYMqMTK8LvdxXYG3nZ448hOEQiglfqkJs1NOQV44cWnUrBc8PkAOcXy20w0vlaXaVUearIOBhiXZ5V3ynxwA=="
        crossorigin=""></script>

    <script src="{{ asset('storage/assets/js/javascript_accord_map.js') }}"></script>
@endsection


@section('content')

    <section class="hero_mini clrear-fix align-items-top mb-0">
        <figure class=" fill_mini">
            <img src="{{ asset('storage/assets/img/classeur.JPG') }}" class="home_cover_img">
        </figure>

        <div class="mask_mini"></div>
        <div class=" container">
            <div class="row">
                <div class="col-md-12 m-t-md-4">
                    <h1 class="top_title text-white text-center">CARTOGRAPHIE DES ACCORDS</h1>
                </div>
                <div class="mt-2 container">

                </div>
            </div>
        </div>
        </div>
    </section>

    <div class="container bg-white  rounded border shadow-sm px-4 p-md-3 py-0" data-aos="zoom-in">
        <div class="row">
            <div class="col-12 col-sm-12 col-md-8 col-lg-9">
                <div class="row m-md-2 py-4">
                    <div class="col-12" id="bande-stat-accord  mb-3">
                        <span><strong>Pays ou région visualisé : </strong>
                            <span>{{ $pays_ou_region_visualise ?? 'Aucun' }}</span><br>
                            <strong>Total des accords : </strong> <span>{{ $total_accord }}</span> |
                            <strong>Total des accords avec ce pays ou cette région : </strong>
                            <span>{{ $total_accord_avec_pays_visualise }}</span>
                    </div>
                    <hr>
                    <div class='col-12 mt-3' id="mapid"></div>

                    <div class="mt-4 col-12 px-2">

                        <div class="card_ bgf3 ">
                            <div class="p-md-3 ">
                                Détail des accords : <br />
                                <strong>{{ count(session()->get('list_accord_visualises') ?? []) }} accord(s) au
                                    total</strong>
                            </div>
                            <div class="p-md-4 ">
                                <div class="row">

                                    <div class="col-12 table-responsive w-100 w-full">

                                        <table class="table table-striped  bg-white table-bordered_" id="table-accord">

                                            <thead>
                                                <th>Intitulé de l'accord</th>
                                                <th class="dxs-none d-sm-none d-md-table-cell">Domaine</th>
                                                {{-- <th>Partenaire(s)</th> --}}
                                                {{-- <th class="d-none d-sm-none d-md-table-cell"></th>
                                                <th>
                                                    <i class="fa fa-download"></i>
                                                </th> --}}
                                            </thead>

                                            <tbody>

                                                @forelse (session()->get("list_accord_visualises")??[] as $accord)
                                                    <tr>
                                                        <td>
                                                            {{-- <a
                                                                href="{{ route('view_accord',
                                                                ['id' => $accord->id, 'slug' => $accord->slug]) }}"> --}}
                                                                {{ $accord->intitule }}
                                                            {{-- </a> --}}
                                                        </td>
                                                        <td class="dxs-none d-sm-none d-md-table-cell">
                                                            {{ $accord->domaine }}</td>
                                                        {{-- <td> --}}

                                                        {{-- @php
                                                            $list_partenaires = [];
                                                        @endphp
                                                        @forelse ($accord->partenaires as $partenaire)

                                                        @php
                                                            $list_partenaires [] =$partenaire->intitule;
                                                        @endphp

                                                        @empty

                                                        @endforelse

                                                        {{ implode(",",$list_partenaires) }}
                                                    </td> --}}
                                                        {{-- <td class="d-none d-sm-none d-md-table-cell"></td> --}}
                                                        {{-- <td nowrap>
                                                            @php
                                                            $file_name = '#';
                                                            if (!empty($accord->document)) {
                                                                $file_name = asset('storage/files/accord_cooperation/' . $accord->document);
                                                            }
                                                            @endphp
                                                            @if($file_name!="#")
                                                            <a href="{{ route('download_accord',
                                                            ['id' => $accord->id, 'slug' => $accord->slug]) }}"
                                                                target="_blank" class="btn-download-accord">

                                                                <i class="fa fa-download">&nbsp;</i>
                                                            </a>
                                                            @endif
                                                            <span class="badge ">({{ $accord->nb_download }})</span>
                                                        </td> --}}
                                                    </tr>

                                                @empty
                                                @endforelse
                                            </tbody>
                                            <tfoot>
                                                <th>Intitulé de l'accord</th>
                                                <th class="d-xs-none d-sm-none d-md-table-cell">Domaine</th>
                                                {{-- <th>
                                                    <i class="fa fa-download"></i>
                                                </th> --}}
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-12 col-md-4 col-lg-3 mt-5 mt-md-0">

                <form action="#" method="GET" class="w-100" id="form-accord-map">

                    <div class="row">

                        <div class="form-group col-12">

                            <label for="pays" class="bold">Choisir un pays </label>
                            <select name="pays_visualise" id="pays_visualise"
                                onchange="document.getElementById('form-accord-map').submit();"
                                class="form-control selectpicker border" data-live-search="true">
                                <option value="">Sélectionner un pays</option>

                                @forelse ($all_pays as $key=> $pays)
                                    <option value="{{ $pays->nom_pays }}"
                                        {{ $pays->nom_pays == Request::get('pays_visualise') ? 'selected' : '' }}>
                                        {{ $pays->nom_pays }}
                                    </option>
                                @empty
                                @endforelse
                            </select>
                        </div>
                        <div class="form-group col-12">

                            <label for="pays" class="bold">Choisir un partenaire</label>

                            <select name="partenaire_visualise" id="partenaire_visualise"
                                onchange="document.getElementById('form-accord-map').submit();"
                                class="form-control selectpicker border" data-live-search="true">
                                <option value="">Sélectionner un partenaire</option>

                                @forelse (session()->get("partenaires_a_visualiser")??[] as $key=> $partenaire)
                                    <option value="{{ $partenaire->id }}"
                                        {{ $partenaire->id == Request::get('partenaire_visualise') ? 'selected' : '' }}>
                                        {{ $partenaire->nom_structure }}
                                        {{-- <span class="badge badge-primary pull-right">{{ $partenaire->total_accord }}</span> --}}
                                    </option>
                                @empty
                                @endforelse
                            </select>
                        </div>

                        <div class="form-group col-12">

                            <div id="accordionExample" class="accordion ">

                                <!-- Accordion item 1 -->
                                <div class="card">
                                    <div id="headingOne" class="card-header_ bge px-2  border-top">
                                        <h6 class="mb-0 font-weight-bold d-flex justify-content-between"><a href="#" data-toggle="collapse"
                                                data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne"
                                                class="d-table-cell position-relative text-dark text-uppercase collapsible-link py-2">Répartition
                                                par pays</a><i class="icon icon-plus mt-2 mx-2"></i></h6>
                                    </div>
                                    <div id="collapseOne" aria-labelledby="headingOne" data-parent="#accordionExample"
                                        class="collapse show">
                                        <div class="card-body p-0 list_country">

                                            <ul class="list-group list-unstyled">
                                                @forelse ($all_accords_pays as $pays)
                                                    <li class="border-bottom p-2">
                                                        <a href="?pays_visualise={{ $pays->nom_pays }}">
                                                            {{ $pays->nom_pays }}

                                                            <span class="badge badge-primary pull-right">
                                                                {{ $pays->total_accord }}
                                                            </span>
                                                        </a>
                                                    </li>
                                                @empty
                                                @endforelse
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <!-- Accordion item 2 -->
                                <div class="card">
                                    <div id="headingTwo" class="card-header_ bge px-2  border-top">
                                        <h6 class="mb-0 font-weight-bold d-flex justify-content-between"><a href="#" data-toggle="collapse"
                                                data-target="#collapseTwo" aria-expanded="false"
                                                aria-controls="collapseTwo"
                                                class="d-table-cell position-relative
                                                collapsed text-dark text-uppercase collapsible-link py-2">
                                                Répartition par région</a><i class="icon icon-plus mt-2 mx-2"></i></i></h6>
                                    </div>
                                    <div id="collapseTwo" aria-labelledby="headingTwo" data-parent="#accordionExample"
                                        class="collapse">
                                        <div class="card-body p-0 list_country">

                                            <ul class="list-group list-unstyled">
                                                @forelse ($all_accords_continent as $continent)
                                                    <li class="border-bottom p-2">
                                                        <a href="?region={{ $continent->continent }}">
                                                            {{ $continent->continent }}

                                                            <span class="badge badge-primary pull-right">
                                                                {{ $continent->total_accord }}
                                                            </span>
                                                        </a>
                                                    </li>
                                                @empty
                                                @endforelse
                                            </ul>

                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>





    </div>

    </section>
@endsection
