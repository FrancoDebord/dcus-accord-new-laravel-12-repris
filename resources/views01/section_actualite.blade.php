<section class="section-bg">    
    <div class="container" data-aos="zoom-in">
        <div class="row ">
            <div class="col-md-12 section-title bg-gr mt-3">
                <h2>Nos actualités</h2>
            </div>    
               
            @foreach($all_actualites_affichees as $key => $news)
                        
                    @php
                    $class="col-md-6 col-lg-4 col-xs-12 col-sm-12";
                    $class_img="card-img-mini";
                    $nb_cut=50;
                   
                    
                    if($key%2==0){$class_card="news_card1";$class_head="card-h-title1";}else{ $class_card="news_card2";$class_head="card-h-title2";}
                    if($key<=1){$class="col-md-6 col-sm-12";$class_img="card-img";$nb_cut=70;}

                        $images = explode(",",$news->images);

                        $image = $images[0] != ""?$images[0]:"default_news.jpg";
                       // dd($news);
                    @endphp
            <div class="{{$class}} mb-4">
                <div class="card {{$class_card}} shadow-sm">
                    <div class="{{$class_img}}">
                        <a href="{{ route("viewNews",["id"=>$news->id,"slug"=>$news->slug]) }}">
                            <img class="img-responsive_img-fluid" src="{{ asset($image) }}" alt="{{ $news->titre_actualite }}">
                        </a>
                    </div>
                    <div class="card-body">
                        <ul class="list-inline text-sm text-uppercase bgf3_border_bold px-2 py-1 text-muted">
                        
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
            @endforeach  
            <div class="col-md-12">
                <div class="w-100 mt-4 text-center ">
                    <a href="{{ route("actualites") }}" class="btn btn-warning bold rounded-sm" id="explorer_news">
                        <i class="fa fa-plus">&nbsp;</i>
                        Explorer plus d'actualités
                    </a>
                </div>        
            </div>
        </div>
    </div>

</section>
