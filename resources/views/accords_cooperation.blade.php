@extends('index')

@section('title', 'Les accords signés ')

@section('content')
    <section class="hero_mini clrear-fix align-items-top mb-0">
        <figure class=" fill_mini">
            <img src="{{ asset('storage/assets/img/classeur.JPG') }}" class="home_cover_img">
        </figure>

        <div class="mask_mini"></div>
        <div class=" container">
            <div class="row">
                <div class="col-md-12 m-t-md-4">
                    <h1 class="top_title text-white text-center">Les accords signés</h1>
                </div>
                <div class="mt-2 container">

                </div>
            </div>
        </div>
        </div>
    </section>

    <section id="list-partenaires-presentations" class="cta2 mt-n3 py-0 section-bg ">

        <div class="container" data-aos="zoom-in">

            <div class="row">
                <div class="col-md-12">
                    <div class=" bg-white shadow-sm rounded  border" id="accords">
                        <div class="  py-3">

                            <form action="{{ request()->url() }}" id="accord-search" method="get">
                                <div class="d-flex_ row mx-4">
                                    @php
                                        $section = request()->get('section');
                                        $c_cop = $c_part = '';

                                        if ($section == 'partenariat') {
                                            $c_part = 'bold';
                                        } else {
                                            $section = 'cooperation';
                                            $c_cop = 'bold';
                                        }
                                    @endphp
                                    <div class="col-auto px-md-4 my-2 my-md-0 mt-md-1  px-md-4 my-2 my-md-0 col-xs-6 form-check mt-1 ">
                                        <input class="form-check-input" type="radio" name="type" id="type"
                                            value="option1" {{ $section == 'cooperation' ? 'checked' : '' }}>
                                        <label class="form-check-label {{ $c_cop }}" for="type"
                                            value="cooperation">
                                            <a href="{{ url('accords') }}?section=cooperation"> Accords de coopération</a>
                                        </label>
                                    </div>
                                    <div class="col-auto px-md-4 my-2 my-md-0  mt-md-1 px-md-4 my-2 my-md-0 col-xs-6  form-check">
                                        <input class="form-check-input" type="radio" name="type" id="type"
                                            value="partenariat" {{ $section == 'partenariat' ? 'checked' : '' }}>
                                        <label class="form-check-label {{ $c_part }}" for="type">
                                            <a href="{{ url('accords') }}?section=partenariat"> Accords de partenariat</a>
                                        </label>
                                    </div>
                                    <div class="col-auto px-md-4 px-0 my-2 my-md-0 mt-md-1  text-start text-md-right col-xs-12">
                                        <div class="d-flex">
                                            <div class="px-2"> Trier par: </div>
                                            <div>

                                                <select onchange="this.form.submit()" name="sortby"
                                                    class="form-control input-select form-control-sm">
                                                    <option value="">Tier par</option>
                                                    <option {{ request('sortby') == 'asc' ? 'selected' : '' }} value="asc">Plus
                                                        récent</option>
                                                    <option value="desc" {{ request('sortby') == 'desc' ? 'selected' : '' }}>
                                                        Plus anciens</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col px-md-4 px-2 my-2 my-md-0  text-start text-md-right col-xs-12">
                                        @php
                                        $type= $section=="cooperation"?'accord_cooperation':'accord_cadre';
                                        @endphp
                                        <a href="{{url('search-accord?type_document='.$type)}}" class="btn d-block d-md-inline-block btn-sm btn-primary rounded-sm"><i class="icon-magnifier"></i> Rechercher</a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
            <div class="py-3">
                <div class="">
                    @php
                        $section = request('section');
                    @endphp
                    @if (isset($accords_cooperation) && $section != 'partenariat')
                        <div class="row" id="accords">

                            @forelse ($accords_cooperation as $accord)
                                @include('includes.section_accord')
                            @empty
                                
                                <div class="col-12">
                                    <div class=" bg-white shadow-sm rounded  border mx-1 mb-2 p-2  p-md-4">
                                        <div class="text-center  alert alert-warning col-md-10 mx-auto mb-0">
                                            <h1> <i class="icon-layers"></i></h1>
                                                <h2>0 Accord de coopération disponible !</h2>
                                                <small>
                                                    Aucun accord n'a été enrégistré pour le moment,
                                                    veuillez réssayer plus tard.
                                                </small>
                                        </div>
                                    </div>
                                   
                                </div>
                            @endforelse

                        </div>
                        <div class="row  mt-4 ">
                            <div class="mx-auto text-center col-md-12 overflow-auto">
                                @if (method_exists($accords_cooperation, 'links'))
                                    {{ $accords_cooperation->fragment('accords')->links() }}
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
                <div class="row">

                @if (isset($accords) && $section == 'partenariat')
                    @foreach ($accords as $key => $accord_cadre)

                        @include('includes.section_accord_cadre',['accord_cadre' => $accord_cadre])
                    @endforeach
                    <div class="col-12 text-center mt-4 overflow-auto">

                        {{ $accords->fragment('partenariat')->links() }}
                    </div>
                @else
                @endif
                </div>
                
            </div>
        </div>
    </section>
@endsection
