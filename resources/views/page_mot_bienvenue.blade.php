@extends('index')

@section('title', 'DCUS --Mot de bienvenue de la Directrice ')


@section('content')
    <section class="hero_mini clrear-fix align-items-top ">
        <figure class=" fill_mini">
            <img src="{{ asset('storage/assets/img/classeur.JPG') }}" class="home_cover_img">
        </figure>

        <div class="mask_mini"></div>
        <div class=" container">
            <div class="row">
                <div class="col-md-12">
                    <h1 class="top_title text-white text-center">Mot de bienvenue de la Directrice de la DCUS</h1>
                </div>
            </div>
        </div>
        </div>
    </section>
    <div class="bge">
        <div class="container  py-0 mt-n4" data-aos="zoom-in">

            <div class="row">
                <div class="col-md-9 mx-auto col-lg-10  p-md-5 py-5 bg-white shadow-sm">
                    <div class="row">

                        {{-- <div class="col-12 col-sm-12 col-md-6 col-lg-6">

                            <img src="{{ asset("storage/dcus/directrice_dcus.jpg") }}" alt="Photo de la Directrice DCUS" class="img-fluid w-100">
                        </div> --}}
                        <div class="col-12 ">
                            {{-- <p>Directrice de la Direction de la Coopération Universitaire et Scientifique</p> --}}

                            {{-- <h3 class="font-bold bold text-center">Prof. Fifamin Judith AHOUNOU, Epse AÏKPE</h3> --}}

                            {{-- <p class="mt-4">
                                <i class="fa fa-calendar">&nbsp;</i> En poste depuis le XX/XX/XXXX
                            </p> --}}


                            <p class="text-justify mt-2">
                                Je souhaite à tous les acteurs universitaires et utilisateurs, la bienvenue sur le site web de la Direction de la Coopération Universitaire et scientifique (DCUS).
                            </p>

                            <p class=" mt-1 text-justify">
                                Nous sommes une direction technique du Ministère de l’Enseignement Supérieur et de la Recherche Scientifique et avons pour mission, la conception, la coordination de la mise en œuvre et le suivi-évaluation de la politique de l’Etat en matière de coopération entre les établissements d’enseignement supérieur et de recherche du Bénin et ceux des pays étrangers.
                            </p>
                            <p class="mt-2 text-justify">
                                La présente plateforme est destinée à assurer la coordination et le suivi des accords de coopération des Universités et structures de recherche. Elle a été conçue dans le but de rendre accessible les informations sur la coopération universitaire. Cette interface est parfaitement en harmonie avec la réforme de dématérialisation de l’administration publique et les réformes engagées par le Ministère de l’Enseignement Supérieur et de la Recherche Scientifique (MESRS) depuis 2016. Elle permettra d’améliorer la gouvernance du sous-secteur à travers entre autres la promotion de la coopération universitaire et scientifique. 
                            </p>

                            <p class="mt-2 text-justify">
                                J’invite tous les acteurs impliqués dans les partenariats collaboratifs pour le développement de l’enseignement supérieur et de la recherche scientifique à contribuer à sa bonne gestion et à son animation. 
                            </p>
                            <p class="mt-2 text-justify">
                                Je souhaite qu’ils trouvent à travers cette plateforme, l’engagement d’une équipe déterminée à œuvrer pour le développement de la coopération qui est une priorité pour le Ministère car elle permet à nos universités et à leurs partenaires de s’enrichir mutuellement.
                            </p>
                               
                            <p class=" mt-3">
                                <strong>
                                    Prof. Judith Fifamin AHOUNOU AÏKPE
                                </strong>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container " data-aos="zoom-in">
            <div class="row">
                <div class="col-12 ">
                    <section class="section-title">
                        <h2>Explorer nos actualités</h2>
                    </section>
                    @include('autres_actualites')
                </div>
            </div>
        </div>
    </div>
    </div>
    </section>
@endsection
