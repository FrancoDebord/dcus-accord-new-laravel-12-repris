@extends('admin.index')


@section('title')
    Statistique des accords
@endsection


@section('css')
    <link rel="stylesheet" href="{{ asset('storage/assets/css/css_interrogation_accord.css') }}">
@endsection

@section('css_vendor')
    <link rel="stylesheet" href="{{ asset('storage/assets/dataTables/Buttons-1.6.5/css/buttons.dataTables.min.css') }}">
@endsection

@section('js_vendor')
    <script src="{{ asset('storage/assets/dataTables/Buttons-1.6.5/js/dataTables.buttons.js') }}"></script>
    <script src="{{ asset('storage/assets/dataTables/Buttons-1.6.5/js/buttons.html5.min.js') }}"></script>
    <script src="{{ asset('storage/assets/dataTables/JSZip-3.10.1/jszip.min.js') }}"></script>
    <script src="{{ asset('storage/assets/dataTables/pdfmake-0.2.7/pdfmake.min.js') }}"></script>
    <script src="{{ asset('storage/assets/dataTables/pdfmake-0.2.7/vfs_fonts.js') }}"></script>
@endsection

@section('header-title')
    Statistique des accords
@endsection

@section('content')
    <section class="section-bg">

        <div class="container-fluid">



            @include('admin.includes.criteres-recherche-accords', [
                'route_name' => 'rechercherAccordByCriteria',
            ])

            <ul class="nav nav-tabs">
                <li class="nav-item">
                    <a class="nav-link active" data-toggle="tab" href="#home">Résultats de recherche</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#menu1">Rapports et graphiques</a>
                </li>
                {{-- <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#menu2">Statistiques générales</a>
                                </li> --}}
            </ul>

            <!-- Tab panes -->
            <div class="card-header d-flex align-items-center has-shadow">

                <div class="tab-content w-100">
                    <div class="tab-pane  active" id="home">

                        @include('admin.interrogation-accord.resultats-recherche')
                    </div>
                    <div class="tab-pane container fade" id="menu1">
                        @include('admin.interrogation-accord.statistiques-generales')

                    </div>
                    {{-- <div class="tab-pane container fade" id="menu2">
                                        
                                        @include('admin.interrogation-accord.statistiques-generales')
                                    </div> --}}
                </div>

            </div>


        </div>


    </section>
@endsection
