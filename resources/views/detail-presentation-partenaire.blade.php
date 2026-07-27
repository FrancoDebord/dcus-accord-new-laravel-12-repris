@extends('index')

@section('title',"Partenaire : ".$partenaire->intitule)


@section('content')
    <section  class="hero_mini d-flex align-items-center mb-0">
            <figure class="relative fill_mini">
                <img src="{{asset('storage/assets/img/classeur.JPG')}}" class="home_cover_img">
            </figure>

            <div class="mask_mini"></div>
            <div class=" container">
                <div class="row">
                    <div class="col-md-12">
                    <div class="text-center text-xs pb-2">
             <span class="px-2 py-1 bg-warning rounded font-weight-bold text-dark z10" ><i class="icon-organization"></i> Partenaire</span>
             </div>
                    <h1 class="top_title text-white text-center" title="{{$partenaire->intitule." (".$partenaire->sigle.")"}}">{{ Str::limit($partenaire->intitule." (".$partenaire->sigle.")",70) }}</h1>
                    </div>
                </div>
             </div>
        
</section>

<section id="presentation-detaillee-partenaire" class="cta2 section-bg border  py-0">
    <div class="container" data-aos="zoom-in">
        <div class="row ">
        <div class="col-md-11 col-lg-10 mx-auto  bg-white  pt-5 p-md-5 shadow-sm">

            <!--div class="section-title col-12 text-center">
                <h2>{{ $partenaire->intitule."( ".$partenaire->sigle.")" }}</h2>
            </div-->
             <div class="section-title col-12 text-center mt-2 mb-2" id="list-partenaires-presentations">
               <h2>Détails sur  <span class="text-warning">{{$partenaire->intitule}}</span></h2>
            
           <div class="row">
            <div class="col-md-4 col-lg-3 mx-auto">
                @if($partenaire->logo)
                <a href="{{ route("presentationDetailleePartenaire",
                ["id"=>$partenaire->id,"slug"=>$partenaire->slug?$partenaire->slug:'-']) }}">
                    <img src="{{ asset($partenaire->logo) }}" class=" img-fluid float-md-right" alt="{{$partenaire->logo}}">
                </a>
                @endif
            </div>
           </div>
        </div>
            <div class="p-md-3 bge col-md-12 text-center">
            <ul class="list-inline text-uppercase m-0">
                <li class="list-inline-item"><span class="text-bold bold"> Pays </span> : {{$partenaire->pays?$partenaire->pays->nom_pays:'-'}}</li>
                <li class="list-inline-item"><span class="text-bold bold"> Statut </span> : {{$partenaire->categorie_institution->label()}}</li>
                <li class="list-inline-item"><span class="text-bold bold"> Partenaire agréé ? </span> : {{$partenaire->agree?'Oui':'Non'}}</li>
                <li class="list-inline-item"><span class="text-bold bold"> Type de partenariat </span> : {{$partenaire->categorie_partenariat?->label() ?? '-'}}</li>
            </ul>
            </div>

            <p class="col-12 mt-2">
                {{ $partenaire->breve_presentation }}
            </p>

            <div class=" col-12 ">
                <h4 class="sect_title">Les structures associées à ce partenaire</h4>
            </div>

            <div class="px-4">

                <ul class="list-unstyled">
                    @forelse ($partenaire->structuresAffiliees as $structure)

                    <li>
                        <a href="#">
                         <i class="icon-arrow-right"></i>&nbsp;
                         {{ $structure->intitule." (".$structure->sigle.")" }}
                        </a>
                    </li>
                    @empty
                    <li class=" p-2 "><span class="icon-info"></span> Aucune structure associée pour le moment...</li>
                    @endforelse
                </ul>
            </div>


           
            
            <div class=" border p-md-4 py-2 bge mb-4 rounded-sm mt-4">
                <h4 class="sect_title mb-3 mt-2">Les accords de coopération associés à ce partenaire</h4>
                @include('autres_accords',compact('autres_accords'))
            </div>
        </div>
        </div>
            <div class="row bg-white_ mt-4 shadow-smp-5 py-4"  id="list-partenaires-presentations">
            <div class="section-title col-12 text-center mt-2">
               <h2>Autres partenaires</h2>
            </div>

            <div class="col-12 p-0">

                <div class="row">
                    @forelse ($autres_partenaires as $partenaire)
                    @include('includes.section_partenaire',['partenaire' =>$partenaire])
            @empty
                <div class="col-12">

                    <p class="p-2">
                      <span class="icon-info"></span>  Aucun partenaire disponible pour le moment...
                    </p>
                </div>
            @endforelse

                    <div class="col-md-9 text-center mt-4 overflow-auto">

                        @if (method_exists($autres_partenaires,"links"))
                            {{ $autres_partenaires->fragment("list-partenaires-presentations")->links() }}
                        @endif
                    </div>
                    <div class="col-md-3 text-md-right px-4 px-md-3">
                        <a href="{{url('accords')}}" class="btn btn-primary rounded-sm my-3">Tous les partenaires <i class='icon-arrow-right'></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

