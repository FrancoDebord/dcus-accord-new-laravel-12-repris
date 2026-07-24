@extends('admin.index')


@section('dashboard-header')
    @include('admin.includes.dashboard_header')
@endsection

@section('content')
    {{-- @include('admin.includes.dashboard_header') --}}
    <!-- Dashboard Header Section    -->
    <section class="dashboard-header">
        <div class="container-fluid">
            <div class="row">
                <!-- Statistics -->
                <div class="statistics col-lg-3 col-12">

                    @php
                        $classes = [
                            'bg-violet',
                            'bg-red',
                            'bg-green',
                            'bg-orange',
                            'bg-blue',
                            // 'bg-gray',
                            'bg-info',
                            'bg-primary',
                            'bg-warning',
                            'bg-danger',
                            'bg-success',
                            'bg-yellow',
                            'bg-secondary',
                            'bg-primary-2',
                        ];

                        $classes_icon = ['fa-tasks', 'fa-calendar-o', 'fa-user-md', 'fa-book', 'fa-book-open','fa-book-reader', "fa-line-chart", "fa-chart-area", "fa-chart-bar", "fa-chart-pie", "fa-chart-line", "fa-eye"];
                        $total_classes = count($classes);
                        $total_classes_icon = count($classes_icon);
                        $compteur = 0;
                    @endphp
                    @forelse ($list_natures_accord_groupby as $nature_accord_total)
                        <div class="statistic d-flex align-items-center bg-white has-shadow  " >
                            <div class="icon {{ $classes[$compteur%$total_classes] }}"><i class="fa {{ $classes_icon[$compteur++%$total_classes_icon] }} "></i></div>
                            <div class="text">
                                <strong>{{ $nature_accord_total->total_accord }}</strong><br><small>{{ $nature_accord_total->nature_accord }}</small>
                            </div>
                        </div>
                    @empty
                    @endforelse

                  
                </div>
                <!-- Line Chart            -->
                <div class="chart col-lg-6 col-12">
                    <div class="line-chart bg-white d-flex align-items-center justify-content-center has-shadow">
                        <canvas id="lineCahrt"></canvas>
                    </div>
                </div>
                <div class="chart col-lg-3 col-12">
                    <!-- Bar Chart   -->
                    {{-- <div class="bar-chart has-shadow bg-white">
                        <div class="title"><strong
                                class="text-violet">{{ round((($nb_accords_cooperation - $nb_accords_cadre) / $nb_accords_cooperation) * 100, 2) }}%</strong><br><small>Accords
                                spécifiques</small></div>
                        <canvas id="barChartHome"></canvas>
                    </div> --}}
                    <!-- Numbers-->


                    @forelse ($list_natures_accord_groupby as $nature_accord_total)
                   

                    <div class="statistic d-flex align-items-center bg-white has-shadow">
                      <div class="icon {{ $classes[$compteur%$total_classes] }}"><i class="fa {{ $classes_icon[$compteur++%$total_classes_icon] }}"></i></div>
                      <div class="text">
                          <strong>{{ round(($nature_accord_total->total_accord  / $nb_accords_cooperation) * 100, 2) }}%</strong><br><small>{{ $nature_accord_total->nature_accord }}</small>
                      </div>
                  </div>
                @empty
                @endforelse


                   
                </div>
            </div>
        </div>
    </section>


    <!-- Projects Section-->

    {{-- <section class="projects no-padding-top">
        <div class="container-fluid">

            <div class="row">
                <div class="col-12" id="map_accord" style="height : 600px"></div>
            </div>
        </div>
    </section> --}}

    {{-- <section class="projects no-padding-top">
        <div class="container-fluid">
            <!-- Project-->

            @forelse ($quelques_accords_en_cours as $accord)
                <div class="project">
                    <div class="row bg-white has-shadow">
                        <div class="left-col col-12 d-flex align-items-center justify-content-between">
                            <div class="project-title d-flex align-items-center">
                                <div class="image has-shadow"><img src="{{ asset('storage/assets/img/accords1.jpg') }}"
                                        alt="..." class="img-fluid"></div>
                                <div class="text">
                                    <h3 class="h4">
                                        <a href="{{ route('accord-cooperation.show', $accord->id) }}">
                                            {{ $accord->intitule }}
                                        </a>
                                    </h3>
                                    <small>Signé le {{ date('d/m/Y', strtotime($accord->date_signature)) }}</small>
                                </div>
                            </div>
                            <div class="project-date">
                                <span class="hidden-sm-down">
                                    Enregistré le {{ date('d/m/Y à H:i', strtotime($accord->created_at)) }}
                                </span>
                            </div>
                        </div>
                     
                    </div>
                </div>
            @empty
            @endforelse

            <!-- Project-->

            <div class="row">

                <div class="col-12 mx-auto text-center">
                    {{ $quelques_accords_en_cours->links() }}
                </div>
            </div>

        </div>
    </section> --}}

    @include('admin.includes.dashboard_header_partenaires_benin')

@endsection

@section('js_vendor')
    <script src="{{ asset('storage/assets/leaflet/leaflet.js') }}"></script>
    <script src="{{ asset('storage/assets/leaflet/markerCluster/leaflet.markercluster.js') }}"></script>

    <script src="{{ asset('storage/assets/dataTables/Buttons-1.6.5/js/dataTables.buttons.js') }}"></script>
    <script src="{{ asset('storage/assets/dataTables/Buttons-1.6.5/js/buttons.html5.min.js') }}"></script>
    <script src="{{ asset('storage/assets/dataTables/JSZip-3.10.1/jszip.min.js') }}"></script>
    <script src="{{ asset('storage/assets/dataTables/pdfmake-0.2.7/pdfmake.min.js') }}"></script>
    <script src="{{ asset('storage/assets/dataTables/pdfmake-0.2.7/vfs_fonts.js') }}"></script>
@endsection

@section('js')
    <script src="{{ asset('storage/assets/js/javascript_admin_map.js') }}"></script>
@endsection
@section('css_vendor')
    <link rel="stylesheet" href="{{ asset('storage/assets/leaflet/leaflet.css') }}" />
    <link rel="stylesheet" href="{{ asset('storage/assets/leaflet/markerCluster/MarkerCluster.css') }}">

    <link rel="stylesheet" href="{{ asset('storage/assets/dataTables/Buttons-1.6.5/css/buttons.dataTables.min.css') }}">
@endsection

@section('css')
    <style>
        #table-partenaires-beninois-accord tr,
        #table-partenaires-beninois-accord td {

            border: 1px solid black;
        }

        .list-partenaires-accords-ul {

            list-style-type: disc;
        }
    </style>
@endsection
