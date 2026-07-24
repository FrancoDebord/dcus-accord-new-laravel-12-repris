@extends('index')

@section("title",'Accord de coopération - liste de nos partenaires ')

@section('content')
<section  class="hero_mini clrear-fix align-items-top mb-0">
    <figure class=" fill_mini">
        <img src="{{asset('storage/assets/img/classeur.JPG')}}" alt="Armoirie" class="home_cover_img">
    </figure>
    <div class="mask_mini"></div>
    <div class=" container">
        <div class="row">
            <div class="col-md-12 m-t-md-4">
                <h1 class="top_title text-white text-center">Nos partenaires</h1>
            </div>
            <div class="mt-2 container">
            </div>
        </div>
    </div>
</section>
<section id="list-partenaires-presentations" class="cta2s p-0  mt-n3 section-bg">
    <div class="container bg-white_p-3" data-aos="zoom-in">

        <div class="row">
            <div class="col-md-12">
                <div class=" bg-white shadow-sm rounded  border mx-1 mb-2" id="accords">
                    <div class="  py-3">
                        <form action="{{request()->url()}}" id="accord-search" method="get">
                        <div class="d-flex_ row mx-4">
                            @php
                            $section = request()->get('section');
                            $c_cop=$c_part="";

                            if($section=="partenariat"){
                            $c_part="bold";
                            }else{
                            $section="cooperation";
                            $c_cop="bold";
                            }
                            @endphp
                            <div class="col-auto px-md-4 my-2 my-md-0 col-xs-6 form-check mt-1 ">
                                <b>Liste des partenaires</b>
                            </div>
                            
                            <div class="col-auto px-md-4 my-2 my-md-0 text-md-right col-xs-12">
                                <div class="d-flex pull-md-right_">
                                    <div class="px-2"> Trier par: </div>
                                    <div>

                                        <select onchange="this.form.submit()"
                                        name="sortby" class="form-control input-select form-control-sm">
                                        <option value="">Tier par</option>
                                        <option {{request('sortby')=="asc"?'selected':''}}
                                        value="asc">Plus récent</option>
                                        <option value="desc" {{request('sortby')=="desc"?'selected':''}}>
                                            Plus anciens</option>
                                    </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col px-md-4 text-md-right my-2 my-md-0 col-xs-12">
                                
                                <label class="sr-only" for="search_accord">Rechercher</label>
                                <div class="input-group mb-2">
                                    <input type="text" name="search" value="{{request()->get('search')}}"
                                    class="form-control form-control-sm rounded-0"
                                    id="search_accord" placeholder="Rechercher dans les partenaires..."/>
                                    <div class="input-group-prepend">
                                    <button type="submit" class="btn btn-sm btn-primary">
                                        <i class="d-md-none icon icon-magnifier"></i>
                                        <span class="d-none d-md-inline">Rechercher</span></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </form>
                    </div>
                </div>
            </div>
            @if(isset($list_partenaires))
            @forelse ($list_partenaires as $partenaire)
                @include('includes.section_partenaire',['partenaire' => $partenaire])
            @empty
                <div class="col-12">
                    <div class=" bg-white shadow-sm rounded  border mx-1 mb-2 p-2  p-md-4">
                        <div class="text-center  alert alert-warning col-md-10 mx-auto mb-0">
                            Aucun partenaire disponible pour le moment...
                        </div>
                    </div>
                   
                </div>
            @endforelse
            <div class="col-12 text-center mt-4 overflow-auto">
                @if (method_exists($list_partenaires,"links"))
                    {{ $list_partenaires->fragment("list-partenaires-presentations")->links() }}
                @endif
            </div>
            @endif
        </div>
        <div class="container">
            <div class="row bg-white p-md-5 border rounded-top shadow-sm mt-3">
                 <div class="col-12 col-lg-12 p-0">
                    <canvas id="line-chart2" class="w-100"  height="450"></canvas>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
