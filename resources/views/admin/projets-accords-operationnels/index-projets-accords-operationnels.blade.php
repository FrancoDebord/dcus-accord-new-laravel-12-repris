@extends('admin.index')


@section('css')
    <link rel="stylesheet" href="{{ asset('storage/assets/css/css_interrogation_accord.css') }}">
@endsection

@section('css_vendor')
    <link rel="stylesheet" href="{{ asset('storage/assets/dataTables/Buttons-1.6.5/css/buttons.dataTables.min.css') }}">
@endsection

@section('js')
    <script src="{{ asset("storage/assets/js/javascript_projets_accords_operationnels.js") }}"></script>
@endsection

@section('js_vendor')
    <script src="{{ asset('storage/assets/dataTables/Buttons-1.6.5/js/dataTables.buttons.js') }}"></script>
    <script src="{{ asset('storage/assets/dataTables/Buttons-1.6.5/js/buttons.html5.min.js') }}"></script>
    <script src="{{ asset('storage/assets/dataTables/JSZip-3.10.1/jszip.min.js') }}"></script>
    <script src="{{ asset('storage/assets/dataTables/pdfmake-0.2.7/pdfmake.min.js') }}"></script>
    <script src="{{ asset('storage/assets/dataTables/pdfmake-0.2.7/vfs_fonts.js') }}"></script>
@endsection

@section('header-title')
    Statistique des accords opérationnalisés
@endsection

@section('content')
<section class="section-bg">

    <div class="container-fluid">



     <form action="#" method="get">
        <div class=" col-12 mt-2" id='div_accord_cooperation'>

            <fieldset>
                <legend>Sélectionner un accord de coopération </legend>
                <div class="row ">

                    @php
                        $accord_cooperation_id = request('accord_cooperation_id') ?? '';

                    @endphp

                    <div class="col-12 p-3">

                        <select name="accord_cooperation_id" id="accord_cooperation_id"
                            class="form-control selectpicker show-tick" data-live-search="true">
                            
                            <option value="">-- Sélectionner un accord--</option>
                            @forelse ($list_accord_cooperation??[] as $accord_cooperation)
                                <option value="{{ $accord_cooperation->id }}" {{ $accord_cooperation->id == $accord_cooperation_id ?"selected":""}}>
                                    {{ $accord_cooperation->intitule }}
                                </option>
                            @empty
                                
                            @endforelse
                        </select>
                    </div>

                   
                </div>
            </fieldset>
        </div>

        <div class="col-12 mt-4">

            <button type="submit" class="btn btn-outline-primary pull-right"> <i class="fa fa-search">
                    &nbsp;</i> Voir les projets liés à cet accord</button>
        </div>
     </form>

        <ul class="nav nav-tabs mt-5">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#home">Résultats de projets</a>
            </li>
          
        </ul>

        <!-- Tab panes -->
        <div class="card-header d-flex align-items-center has-shadow">

            <div class="tab-content w-100">
                <div class="tab-pane  active" id="home">

                    @include('admin.projets-accords-operationnels.resultats-projets_accords_operationnels')
                </div>
                
              
            </div>

        </div>


    </div>


</section>
@endsection