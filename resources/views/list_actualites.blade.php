@extends('index')

@section('title', 'Accord de coopération --Liste de nos actualités')

@section('content')
    <section class="hero_mini d-flex align-items-top mb-0">
        <figure class="relative fill_mini">
            <img src="{{ asset('storage/assets/img/classeur.JPG') }}" class="home_cover_img">
        </figure>

        <div class="mask_mini"></div>
        <div class=" container">
            <div class="row">
                <div class="col-md-12">
                    <h1 class="top_title text-white text-center">Toute l'actualité</h1>
                </div>

            </div>
        </div>
        </div>
    </section>
    <section class="section-bg py-0" id="list_actualite">

        <div class="container ">
            <div class="row">
                <div class="col-md-12">
                    <div class="shadow-sm bg-white p-4">
                        @if ($last_news_a_la_une != null)

                            <div class="row">

                                <div class="col-12 section-title mt-2">
                                    <h2>A la une</h2>
                                </div>

                                <div class="col-12 col-md-12 mx-auto  mb-4">

                                    @php
                                        $image_principale = 'default_news.jpg';

                                        $images = explode(',', $last_news_a_la_une->images);

                                        if (count($images) > 1 || (count($images) == 1 && $images[0] != '')) {
                                            $image_principale = $images[0];
                                        }
                                    @endphp

                                    <div class="row border mx-md-2">
                                        <div class="col-md-6 px-0">

                                            <a
                                                href="{{ route('viewNews', ['id' => $last_news_a_la_une->id, 'slug' => $last_news_a_la_une->slug]) }}">

                                                <img src="{{ asset($image_principale) }}"
                                                    alt="{{ $last_news_a_la_une->titre_actualite }}"
                                                    class="img-responsive img-fluid d-block" />
                                            </a>
                                        </div>
                                        <div class=" col-md-6 mt-3">
                                            <div class="w-100 text-petit my-2 ">
                                                Partager sur
                                                <a target="_blank"
                                                    href="https://www.facebook.com/sharer/sharer.php?u={{ route('viewNews', ['id' => $last_news_a_la_une->id, 'slug' => $last_news_a_la_une->slug]) }}"
                                                    class="taille_icon mr-2">
                                                    <i class="fa fa-facebook rounded-circle"></i>
                                                </a>

                                                <a target="_blank"
                                                    href="https://twitter.com/intent/tweet?url={{ route('viewNews', ['id' => $last_news_a_la_une->id, 'slug' => $last_news_a_la_une->slug]) }}"
                                                    class="taille_icon mr-2">
                                                    <i class="fa fa-twitter rounded-circle"></i>
                                                </a>

                                                <a target="_blank"
                                                    href="https://wa.me/?text={{ route('viewNews', ['id' => $last_news_a_la_une->id, 'slug' => $last_news_a_la_une->slug]) }}"
                                                    class="taille_icon mr-2">
                                                    <i class="fa fa-whatsapp rounded-circle"></i>
                                                </a>

                                                <a target="_blank"
                                                    href="mailto:?subject={{ $last_news_a_la_une->titre_actualite }}&body=Bonjour, je vous invite à lire cette actualité sur les accords de coopération inter universitaire. Voici le lien {{ route('viewNews', ['id' => $last_news_a_la_une->id, 'slug' => $last_news_a_la_une->slug]) }}"
                                                    class="taille_icon mr-2">
                                                    <i class="fa fa-envelope rounded-circle"></i>
                                                </a>
                                            </div>


                                            <h3
                                                class="actu_ala_une font-weight-bold border-yellow border-l-4 pl-3 ml-md-n3">

                                                <a
                                                    href="{{ route('viewNews', ['id' => $last_news_a_la_une->id, 'slug' => $last_news_a_la_une->slug]) }}">
                                                    {{ $last_news_a_la_une->titre_actualite }}
                                                </a>

                                            </h3>
                                            <p>
                                                <a class="text-muted"
                                                    href="{{ route('viewNews', ['id' => $last_news_a_la_une->id, 'slug' => $last_news_a_la_une->slug]) }}">

                                                    {{ substr($last_news_a_la_une->resume_actu, 0, 250) }}...
                                                </a>
                                            </p>
                                        </div>
                                    </div>

                                </div>

                                <div class="col-12 ">
                                    <div class="row">

                                        @forelse ($five_last_actualites as $key => $news)
                                            @php
                                                $class = 'col-md-6 col-lg-4 col-xs-12 col-sm-12';
                                                $class_img = 'card-img-mini';
                                                $nb_cut = 50;

                                                if ($key % 2 == 0) {
                                                    $class_card = 'news_card1';
                                                    $class_head = 'card-h-title1';
                                                } else {
                                                    $class_card = 'news_card2';
                                                    $class_head = 'card-h-title2';
                                                }
                                                // if($key<=1){$class="col-md-6 col-sm-12";$class_img="card-img";$nb_cut=70;}

                                                $images = explode(',', $news->images);

                                                $image = $images[0] != '' ? $images[0] : 'default_news.jpg';
                                                // dd($news);
                                            @endphp
                                            @if ($key > 0)
                                                <div class="{{ $class }} d-none mb-4">
                                                    <div class="card {{ $class_card }} shadow-sm">
                                                        <div class="{{ $class_img }}">
                                                            <a
                                                                href="{{ route('viewNews', ['id' => $news->id, 'slug' => $news->slug]) }}">
                                                                <img class="img-responsive_img-fluid"
                                                                    src="{{ asset($image) }}"
                                                                    alt="{{ $news->titre_actualite }}">
                                                            </a>
                                                        </div>
                                                        <div class="card-body">
                                                            <ul
                                                                class="list-inline text-sm text-uppercase bgf3_border_bold px-2 py-1 text-muted">

                                                                <li class="list-inline-item"><span
                                                                        class="icon-calendar"></span>
                                                                    &nbsp;{{ date('d/m/Y h\H:i', strtotime($news->created_at)) }}
                                                                </li>
                                                                @if ($news->publisher)
                                                                    <!--li class="list-inline-item"><span class="icon-people"></span>  &nbsp;Par {{ $news->publisher ? $news->publisher->name : '-' }}</li-->
                                                                @endif

                                                            </ul>
                                                            <div class="card-h-title {{ $class_head }}">
                                                                <a
                                                                    href="{{ route('viewNews', ['id' => $news->id, 'slug' => $news->slug]) }}">
                                                                    <h4 class="mb-4 bold">
                                                                        {{ substr($news->titre_actualite, 0, $nb_cut) }}{{ strlen($news->titre_actualite) > $nb_cut ? '...' : '' }}
                                                                    </h4>
                                                                </a>
                                                            </div>

                                                            <div
                                                                class="card-d-title text-justify text-muted mb-3 resume_actu_list">
                                                                {{ substr($news->resume_actu, 0, 60) }}
                                                            </div>


                                                            <span class="text-uppercase bold"> <a
                                                                    href="{{ route('viewNews', ['id' => $news->id, 'slug' => $news->slug]) }}">LIRE
                                                                    LA SUITE <i class="icon-arrow-right"></i></a></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        @empty
                                        @endforelse


                                    </div>

                                </div>

                            </div>
                        @endif

                        <div class="row px-md-3">

                            @forelse ($all_actualites as $k=> $news)
                                @php
                                    $images = explode(',', $news->images);

                                    $image = 'default_news.jpg';

                                    if (count($images) > 1 || (count($images) == 1 && $images[0] != '')) {
                                        $image = $images[0];
                                    }
                                @endphp
                                @if ($k > 0)
                                    <div class="col-sm-6 col-md-4 col-lg-3 mb-2  px-0">

                                        <div class="w-auto actualite-div card shadow-ms">
                                            <div class=" min-h-actu-img">

                                                <a
                                                    href="{{ route('viewNews', ['id' => $news->id, 'slug' => $news->slug]) }}">
                                                    <img title="{{ $news->titre_actualite }}" src="{{ asset($image) }}"
                                                        alt="{{ $news->titre_actualite }}"
                                                        class="img-fluid  img-autre-actu img-scale mx-auto" />
                                                </a>

                                            </div>
                                            <div class="card-body">
                                                <small
                                                    class="text-muted text-xs">{{ date('d/m/Y H:i', strtotime($news->created_at)) }}</small>
                                                <div title="{{ $news->titre_actualite }}" class=" font-weight-bold mb-4">
                                                    <a
                                                        href="{{ route('viewNews', ['id' => $news->id, 'slug' => $news->slug]) }}">
                                                        {{ substr($news->titre_actualite, 0, 60) }}...
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                            @empty

                                <p class="alert alert-warning w-50 mx-auto">
                                    Aucune actualité pour le moment. Veuillez continuer votre navigation...
                                </p>
                            @endforelse

                            <div class="col-12  text-center overflow-auto">
                                {!! $all_actualites->fragment('list_actualites')->render() !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
