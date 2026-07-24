@extends('index')

@section('title', 'Accord de coopération - Missions et attributions de la DCUS ')


@section('content')
    <section class="hero_mini clrear-fix align-items-top ">
        <figure class=" fill_mini">
            <img src="{{ asset('storage/assets/img/classeur.JPG') }}" class="home_cover_img">
        </figure>

        <div class="mask_mini"></div>
        <div class=" container">
            <div class="row">
                <div class="col-md-12">
                    <h1 class="top_title text-white text-center">Missions et attributions de la DCUS</h1>
                </div>
            </div>
        </div>
        </div>
    </section>
    <div class="bge">
        <div class="container  py-0 mt-n4" data-aos="zoom-in">

            <div class="row">
                <div class="col-md-9 mx-auto col-lg-10  p-md-5 py-5 bg-white shadow-sm">
                    <h3 class="font-bold bold">Mission</h3>
                    <div class="fs-20">
                        <p> La Direction de la coopération universitaire et scientifique (DCUS) a pour mission la
                            conception,
                            la coordination de la mise en œuvre, le suivi-évaluation de la politique et des programmes de
                            l’Etat en matière de coopération entre les établissements d’enseignement supérieur et de
                            recherche
                            du Bénin et ceux des pays étrangers, en relation avec le Ministère en charge des affaires
                            étrangères.</p>

                        <h3 class="font-bold bold mb-4">Attributions</h3>

                        <ul class="ul_list_attribution">
                            <li>Elaborer et faire valider les projets de politique nationale et de plans stratégiques de
                                développement de la coopération universitaire, en collaboration avec les directions
                                techniques
                                du Ministère de l’enseignement supérieur et de la recherche scientifique, les institutions
                                de
                                formation et de recherche de l’enseignement supérieur ;</li>

                            <li>Proposer les domaines et axes prioritaires de coopération universitaires </li>

                            <li>Proposer un cadre institutionnel de concertation avec les directions techniques du Ministère
                                de
                                l’enseignement supérieur et de la recherche scientifique (MESRS), les établissements de
                                recherche et d’enseignement supérieur, le Ministère en charge des affaires étrangères, les
                                ambassades et les Partenaires techniques et financiers, pour la cohérence du secteur de la
                                coopération universitaire </li>

                            <li>Coordonner les programmes de l’assistance technique bilatérale et multilatérale en matière
                                de
                                coopération universitaire </li>

                            {{-- Suite --}}

                            <li>Préparer les dossiers de coopération à soumettre aux Partenaires techniques et financiers
                            </li>
                            <li>Assurer le suivi des interventions des Partenaires techniques et financiers dans le cadre de
                                la
                                coopération universitaire</li>


                            <li>Préparer, en liaison avec les autres structures compétentes du Ministère chargé de
                                l’enseignement supérieur et de la recherche scientifique et les autres ministères concernés,
                                les tables rondes, les revues et autres consultations sectorielles en matière de coopération
                                interuniversitaire </li>

                            <li>Assurer, en collaboration avec la Direction de la programmation et de la prospective, le
                                suivi-évaluation des plans stratégiques de coopération universitaire</li>

                        </ul>

                        <h3 class="font-bold bold mb-4">Composition</h3>

                        <p>
                            La Direction de la coopération universitaire et scientifique (DCUS) comprend :
                        </p>
                        <ul class="ul_list_attribution">
                            <li>
                                un Secrétariat administratif ;
                            </li>
                            <li>
                                un Service administratif et financier ;
                            </li>
                            <li>
                                un Service de la stratégie de coopération et du partenariat ;
                            </li>
                            <li>
                                un Service de l’information et du suivi des activités de coopération universitaire et des
                                accords de partenariat.

                            </li>

                        </ul>

                        <p>
                            Le Secrétariat administratif est chargé de :
                        </p>

                        <ul>
                            <li>
                                la gestion du courrier à l’arrivée et au départ ;
                            </li>
                            <li>
                                l’organisation matérielle et du suivi des différentes réunions ;

                            </li>
                            <li>
                                la rédaction des comptes rendus ou rapports de réunion et de mission ;

                            </li>
                            <li>
                                la coordination des travaux de secrétariat des autres services techniques de la direction ;

                            </li>
                            <li>
                                la reprographie et l’archivage de documents ;

                            </li>
                        </ul>

                        <p>
                            <a href="{{ asset("storage/dcus/aof-dcus.pdf") }}" class="text-primary" target="_blank">Télécharger l'AOF de la DCUS</a>
                        </p>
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
