@extends('index')

@section("title",'Nos actualités')

@section('content')
 <section  class="hero_mini clrear-fix align-items-top mb-0">
            <figure class=" fill_mini">
                <img src="{{asset('storage/assets/img/classeur.JPG')}}" class="home_cover_img">
            </figure>
            
            <div class="mask_mini"></div>
            <div class=" container">
                <div class="row">
                    <div class="col-md-12 m-t-md-4">
                    <h1 class="top_title text-white text-center">Actualités</h1>
                    </div>
                    <div class="mt-2 container">
             </div>
                </div>
             </div>
        </div>
</section>
<section id="actualites" class="cta2 section-bg py-0">
    <div class="container bg-white_p-3" data-aos="zoom-in">

        <div class="row">
        @if(isset($actualites))
             
            @foreach($actualites as $key => $news)
                        
                    @php
                    $class="col-md-4 ";
                    $class_img="card-img-mini";
                    $nb_cut_top=100;
                    $nb_cut=50;
                   
                    
                    if($key%2==0){$class_card="news_card1";$class_head="card-h-title1";}else{ $class_card="news_card2";$class_head="card-h-title2";}
                    if($key<1){$class="col-md-12 ";$class_img="card-img";$nb_cut=70;}

                        $images = explode(",",$news->images);

                        $image = $images[0] != ""?$images[0]:"default_news.jpg";
                       // dd($news);
                    @endphp
              @if($key<1)
                 <div class="col-md-12 mb-4">
                <div class="card {{$class_card}} ">
                    <div class="row">
                    <div class="col-md-6 card-img">
                       <div class="p-2">
                        <a href="{{ route("viewNews",["id"=>$news->id,"slug"=>$news->slug]) }}">
                            <img class="img-responsive rounded img-fluid" src="{{ asset($image) }}" alt="{{ $news->titre_actualite }}">
                        </a>
                       </div>
                    </div>
                    <div class="col-md-6 card-body">
                        <ul class="list-inline text-sm text-uppercase bgf3_border_bold px-2 py-1 text-muted">
                        
                            <li class="list-inline-item"><span class="icon-calendar"></span> &nbsp;{{date('d/m/Y h\H:i',strtotime($news->created_at))}}</li>
                              @if($news->publisher)
                            <!--li class="list-inline-item"><span class="icon-people"></span>  &nbsp;Par {{($news->publisher?$news->publisher->name:'-')}}</li-->
                            @endif
                          
                        </ul>
                       <div class="card-h-title {{$class_head}}">
                        <a href="{{ route("viewNews",["id"=>$news->id,"slug"=>$news->slug]) }}">                        
                             <h4 class="mb-4 bold">   {{substr($news->titre_actualite,0,$nb_cut) }}{{strlen($news->titre_actualite)>$nb_cut_top?'...':''}}</h4>
                        </a>
                        </div>
                        
                         <div class="card-d-title text-justify text-muted mb-3 resume_actu_list">
                                        {{ substr($news->resume_actu,0, 60) }}
                             </div>
                    
                   
                    <span class="text-uppercase bold"> <a href="{{ route("viewNews",["id"=>$news->id,"slug"=>$news->slug]) }}">LIRE LA SUITE <i class="icon-arrow-right"></i></a></span>
                    </div>
                    </div>
                </div>
            </div>
              @else       
            <div class="{{$class}} mb-4">
                <div class="card {{$class_card}} shadow-sm">
                    <div class="{{$class_img}}">
                        <a href="{{ route("viewNews",["id"=>$news->id,"slug"=>$news->slug]) }}">
                            <img class="img-responsive img-fluid" src="{{ asset($image) }}" alt="{{ $news->titre_actualite }}">
                        </a>
                    </div>
                    <div class="card-body">
                        <ul class="list-inline text-sm text-uppercase bgf3_border_bold  py-1 text-muted">
                        
                            <li class="list-inline-item"><span class="icon-calendar"></span> &nbsp;{{date('d/m/Y h\H:i',strtotime($news->created_at))}}</li>
                              @if($news->publisher)
                            <!--li class="list-inline-item"><span class="icon-people"></span>  &nbsp;Par {{($news->publisher?$news->publisher->name:'-')}}</li-->
                            @endif
                          
                        </ul>
                       <div class="card-h-title {{$class_head}}">
                        <a href="{{ route("viewNews",["id"=>$news->id,"slug"=>$news->slug]) }}">                        
                             <h4 class="mb-4 bold">   {{substr($news->titre_actualite,0,$nb_cut) }}{{strlen($news->titre_actualite)>$nb_cut?'...':''}}</h4>
                        </a>
                        </div>
                        
                         <div class="card-d-title text-justify text-muted mb-3 resume_actu_list">
                                        {{ substr($news->resume_actu,0, 60) }}
                             </div>
                    
                   
                    <span class="text-uppercase bold"> <a href="{{ route("viewNews",["id"=>$news->id,"slug"=>$news->slug]) }}">LIRE LA SUITE <i class="icon-arrow-right"></i></a></span>
                    </div>
                </div>
            </div> 
            @endif 
            @endforeach  
            <div class="col-md-12">
                <div class="w-100 mt-4 text-center ">
                     @if (method_exists($actualites,"links"))

                        {{ $actualites->fragment("actualites")->links() }}
                    @endif
                </div>        
            </div>
            @else
            <div class="col-md-6 mx-auto">
                <div class="card bg-white rounded shadow-sm border text-center p-5">
                <h1> <i class="icon-notebook"></i><h1>
                    <h2>Aucune actualité !</h2>
                    <small>Aucune actualité n'a été enrégistrée pour le moment, veuillez réssayer plus tard </small>
                </div>
            </div>
            @endif

             
            

            <div class="col-12 text-center mt-4">

                @if (method_exists($actualites,"links"))
                    {{ $actualites->fragment("actualites")->links() }}
                @endif
            </div>


           
        </div>
        
    </div>
</section>
@endsection
