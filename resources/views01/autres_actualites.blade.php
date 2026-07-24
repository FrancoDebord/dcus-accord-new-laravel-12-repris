
    <div class="row">

          @if(isset($autres_actualites))

            @foreach($autres_actualites as $key => $news)

                    @php
                    $class="col-md-4";
                    $class_img="card-img-mini";
                    $nb_cut=50;

                    if($key%2==0){$class_card="news_card1";$class_head="card-h-title1";}else{ $class_card="news_card2";$class_head="card-h-title2";}


                        $images = explode(",",$news->images);

                        $image = $images[0] != ""?$images[0]:"default_news.jpg";
                       // dd($news);
                    @endphp

            <div class="{{$class}} mb-4">
                <div class="card {{$class_card}} shadow-sm">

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

                         <!--div class="card-d-title text-justify text-muted mb-3 resume_actu_list">
                                        {{ substr($news->resume_actu,0, 60) }}
                             </div-->


                      </div>
                    <div class="{{$class_img}}">
                        <a href="{{ route("viewNews",["id"=>$news->id,"slug"=>$news->slug]) }}">
                            <img class="img-responsive img-fluid" src="{{ asset($image) }}" alt="{{ $news->titre_actualite }}">
                        </a>
                    </div>
                    <div class="card-body">
                    <span class="text-uppercase bold"> <a href="{{ route("viewNews",["id"=>$news->id,"slug"=>$news->slug]) }}">LIRE LA SUITE <i class="icon-arrow-right"></i></a></span>

                    </div>
                </div>
            </div>
            @endforeach
            <div class="col-12 col-sm-12 text-center_ mt-2 mb-5">

                <a href="{{ route("allNews") }}" class="btn bold rounded-sm btn-warning" style="font-size: 1.2em">
                    Explorer toutes nos actualités &nbsp;
                    <i class="icon-arrow-right"></i>
                </a>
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
    </div>
