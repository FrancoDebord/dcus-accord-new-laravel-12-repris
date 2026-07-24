    <!DOCTYPE html>
    <html lang="fr">

    <head>
        <meta charset="utf-8">
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#255f95" />
        <meta name="app_url" content="{{ \Request::getSchemeAndHttpHost() }}/">


        <title>
            @yield('title', 'Accueil') - DCUS Bénin
        </title>

        <meta name="robots" content="index, follow">
        <meta content="Ministère de l'enseignement supérieur et de la recherche scientifique" name="author">
        <meta
            content="Accord cadre, accord de coopération universitaire, univeristé, accord de coopération, partenaires, accord multi latéral, accord bilatéral, mémorandum d'entente"
            name="keywords">
        <meta name="description"
            content="Cette plateforme concerne tous les accords cadres, accords de coopération inter-universitaires entre des universités béninoises et étrangères, des institutions béninoises avec d'autres pays ou institutions multi-latérales." />
        <meta name="copyright"
            content="MESRS, Ministère de l'Enseignement Supérieur et de la Recherche Scientifique, Direction technique des accords de coopération" />

        <meta property="og:type" content="article" />

        <meta property="og:title"
            content="Ministère de l'enseignement supérieur : Accord de coopération universitaire" />

        <meta property="og:description"
            content="Cette plateforme concerne tous les accords cadres, accords de coopération inter-universitaires entre des universités béninoises et étrangères, des institutions béninoises avec d'autres pays ou institutions multi-latérales." />

        <meta property="og:image" content="{{ asset('storage/assets/img/armoiries.png') }}" />

        <meta property="og:url" content="https://cooperation-universitaire.bj/public/" />

        <meta property="og:site_name" content="Plateforme des accords de coopération inter universitaires" />


        <meta name="twitter:title"
            content="Ministère de l'enseignement supérieur : Accords de coopération universitaire">

        <meta name="twitter:description"
            content="Cette plateforme concerne tous les accords cadres, accords de coopération inter-universitaires entre des universités béninoises et étrangères, des institutions béninoises avec d'autres pays ou institutions multi-latérales.">

        <meta name="twitter:image" content="{{ asset('storage/assets/img/armoiries.png') }}">

        <meta name="twitter:site" content="https://cooperation-universitaire.bj/public/">

        <meta name="twitter:creator" content="Ministère de l'enseignement supérieur et de la recherche scientifique">


        @yield('meta_facebook')
        <!-- Favicons -->
        <link href="{{ asset('storage/assets/img/armoiries.png') }}" rel="icon">
        <link href="{{ asset('storage/assets/img/armoiries.png') }}" rel="armoiries">
        <link rel="canonical" href="https://cooperation-universitaire.bj/public/" />
        <!-- Google Fonts -->
        <!-- Vendor CSS Files -->
        <link href="{{ asset('storage/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">

        <link href="{{ asset('storage/assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
        <link href="{{ asset('storage/assets/vendor/remixicon/remixicon.css') }}" rel="stylesheet">
        <link href="{{ asset('storage/assets/vendor/venobox/venobox.css') }}" rel="stylesheet"-->

        <link href="{{ asset('storage/assets/vendor/simplelineicons/css/simple-line-icons.css') }}" rel="stylesheet">
        <link href="{{ asset('storage/assets/font-awesome/css/font-awesome.css') }}" rel="stylesheet">
        <link href="{{ asset('storage/assets/vendor/owl.carousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
        <link href="{{ asset('storage/assets/vendor/aos/aos.css') }}" rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('storage/assets/chartjs/Chart.min.css') }}" id="theme-stylesheet">
        <link rel="stylesheet" href="{{ asset('storage/assets/bootstrap_select/css/bootstrap-select.min.css') }}">

        <link rel="stylesheet" href="{{ asset('storage/assets/dataTables/datatables.min.css') }}">
        <link rel="stylesheet"
            href="{{ asset('storage/assets/dataTables/DataTables-1.10.22/css/dataTables.bootstrap4.min.css') }}">
        <link rel="stylesheet"
            href="{{ asset('storage/assets/dataTables/Buttons-1.6.5/css/buttons.bootstrap4.min.css') }}">

        <!-- Template Main CSS File -->
        {{-- <link href="{{ asset('storage/assets/css/style_actualite_accueil.css') }}" rel="stylesheet"> --}}
        <link href="{{ asset('storage/assets/css/style.css') }}" rel="stylesheet">
        <link href="{{ asset('storage/assets/css/style_frontend_add.css') }}" rel="stylesheet">
        @yield('css')


    </head>

    <body>

        <!-- ======= Header ======= -->
        @include('includes.flash-message')
        <header id="header" class="fixed-top">
            <div class="container d-flex_align-items-center">

                <div class="row">

                    <div class="col-12 col-sm-12 col-md-12 col-lg-3 col-xl-4 ">

                        <a href="{{ url('/') }}" class="logo mr-auto">
                            <img src="{{ asset('storage/assets/img/logo-mesrs-benin.png') }}" alt=""
                                class="img-fluid">
                        </a>


                    </div>

                    <div class="sm-none md-block cl-sm-4 col-md-6 col-lg-9 col-xl-8">
                        <div class="d-flex justify-content-between">
                            <nav class="nav-menu nav d-none pull-right d-lg-block show" id="menu">
                                <ul>

                                    @php
                                        $page = \Request::segment(1);
                                    @endphp
                                    <li>
                                        <a class="  {{ isset($page) && $page == 'home' ? 'text-warning' : '' }}"
                                            href="{{ url('/') }}">
                                            <i class="d-none d-lg-inline fa fa-home d-xs-none"
                                                style="font-size: 1.2em"></i>
                                            <span class="d-md-inline d-lg-none">Accueil</span></a>
                                    </li>

                                    <li class="dropdown">

                                        <a class=" dropdown-toggle {{ isset($page) && $page == 'dcus' ? 'active' : '' }}"
                                            id="dropdownMenu2" data-toggle="dropdown" aria-haspopup="true"
                                            aria-expanded="false" href="{{ url('/accords') }}#accord">DCUS</a>

                                        <div class="dropdown-menu" aria-labelledby="dropdownMenu2"
                                            style="background-color: rgb(23 133 189)">
                                            @php
                                                $second_level = \Request::segment(2);
                                            @endphp
                                            <a class="dropdown-item {{ isset($second_level) && $second_level == 'mot-bienvenue' ? 'active' : '' }}" href="{{ route("motDirectrice") }}">Mot de Directrice</a>
                                            <a class="dropdown-item {{ isset($second_level) && $second_level == 'missions-attributions' ? 'active' : '' }}" href="{{ route('missionAttribution') }}">Mission
                                                et attributions de la DCUS</a>
                                                <a class="dropdown-item {{ isset($second_level) && $second_level == 'services-dcus' ? 'active' : '' }}" href="{{ route("pageServicesDCUS") }}">Les services au sein de la DCUS
                                                </a>
                                                <a class="dropdown-item {{ isset($second_level) && $second_level == 'organigramme' ? 'active' : '' }}" href="{{ route("organigramme") }}">Organigramme</a>
                                        </div>

                                    </li>
                                    <li> <a class="  {{ isset($page) && $page == 'accords' ? 'active' : '' }}"
                                            href="{{ url('/accords') }}#accord">ACCORDS</a></li>
                                    <li><a class="{{ isset($page) && $page == 'cartographie' ? 'active' : '' }}"
                                            href="{{ route('map_accord') }}">CARTOGRAPHIE</a></li>
                                    <li><a class=" {{ isset($page) && $page == 'partenaires' ? 'active' : '' }}"
                                            href="{{ route('getListPartenaires') }}">PARTENAIRES</a></li>
                                    <li><a class="{{ isset($page) && $page == 'actualites' ? 'active' : '' }}"
                                            href="{{ url('/actualites') }}">Actualités</a></li>

                                    <li><a class="{{ isset($page) && $page == 'contact' ? 'active' : '' }}"
                                            href="{{ url('contact') }}">Contact</a></li>
                                    <li> <a href="{{ route('rechercher_accord') }}"
                                            class="get-started-btn scrollto btn_search ">
                                            <i class="fafa-search_ icon-magnifier">&nbsp;</i>
                                            <span class="d-md-inline d-lg-none">rechercheR</span></a></li>

                                </ul>
                            </nav><!-- .nav-menu -->

                        </div>

                    </div>

                </div>

            </div>
        </header><!-- End Header -->


        <main id="main">
            @include('includes.flash-message');
            @yield('content')


        </main><!-- End #main -->

        <!-- ======= Footer ======= -->
        <footer id="footer">

            <div class="footer-newsletter shadow">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-6">
                            <h4 class="text-uppercase bold">S'abonner à notre newsletter</h4>
                            <p>Renseignez votre adresse email pour recevoir notre actualité</p>
                            @if ($errors->has('email'))
                                <div class="text-white rounded-4 p-2 bg-danger text-sm">{{ $errors->first('email') }}
                                </div>
                            @endif
                            <form action="{{ route('accueil_frontend') }}#footer" method="post">
                                {{ csrf_field() }}
                                <input type="email" autocomplete="OFF"
                                    placeholder="Saisissez votre adresse email ici ..." value="{{ old('email') }}"
                                    name="email"><input type="submit" value="Souscrire">
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="footer-top">
                <div class="container">
                    <div class="row">

                        <div class="col-lg-3 bg-warning rounded col-md-6 shadow footer-contact">
                            <h3>DCUS</h3>
                            <p>
                                Immeuble DBAU <br>
                                3ème étage<br>
                                Abomey-Calavi<br><br>
                                <strong>Téléphone:</strong> (00229) 21 30 53 93<br>
                                <strong>Email:</strong> <a target="_blank"
                                    href="mailto:secretariat.dcus@gouv.bj?subject=Au sujet de la plateforme des accords&body=">secretariat.dcus@gouv.bj</a><br>
                            </p>
                        </div>

                        <div class="col-lg-3 col-md-6 footer-links ">
                            <h4>Liens Utiles</h4>
                            <ul>
                                <li><i class="bx bx-chevron-right"></i> <a target="_blank"
                                        href="https://enseignementsuperieur.gouv.bj/">MESRS</a></li>
                                <li><i class="bx bx-chevron-right"></i> <a target="_blank"
                                        href="https://bourses.enseignementsuperieur.gouv.bj/">DBSU</a></li>
                                <li><i class="bx bx-chevron-right"></i> <a target="_blank"
                                        href="https://service-public.bj/">Services Publiques</a></li>
                                <li><i class="bx bx-chevron-right"></i> <a target="_blank"
                                        href="https://www.gouv.bj/">Le site du gouvernement</a></li>
                                <li><i class="bx bx-chevron-right"></i> <a target="_blank"
                                        href="https://www.gouv.bj/coronavirus/">Infos covid</a></li>
                                <li><i class="bx bx-chevron-right"></i> <a target="_blank"
                                        href="{{ route('login') }}"> Se connecter</a></li>
                            </ul>
                        </div>

                        <div class="col-lg-3 col-md-6 footer-links">
                            <h4>Plan du site</h4>
                            <ul>
                                <li><i class="bx bx-chevron-right"></i>
                                    <a href="{{ route('missionAttribution') }}">Mission et attributions</a>
                                </li>
                                <li><i class="bx bx-chevron-right"></i>
                                    <a href="{{ route('accords') }}">Accords</a>
                                </li>
                                <li>
                                    <i class="bx bx-chevron-right"></i>
                                    <a href="{{ route('map_accord') }}">Cartographie </a>
                                </li>
                                <li><i class="bx bx-chevron-right"></i>
                                    <a href="{{ route('getListPartenaires') }}">Partenaires</a>
                                </li>
                                <li><i class="bx bx-chevron-right"></i>
                                    <a href="{{ route('actualites') }}">Actualités</a>
                                </li>
                                <li><i class="bx bx-chevron-right"></i>
                                    <a href="{{ route('contact') }}">Nous contacter</a>
                                </li>
                            </ul>
                        </div>
                        <!--div class="col-lg-3 col-md-6 footer-links">
                            <h4>Mission et attributions</h4>
                            <ul>
                                <li><i class="bx bx-chevron-right"></i> <a href="#">Coopération entre universités Béninoises et étrangères</a></li>
                                <li><i class="bx bx-chevron-right"></i> <a href="#">Coopération entre structures de recherches Béninoises et universités étrangères</a></li>
                                <li><i class="bx bx-chevron-right"></i> <a href="#">Evaluation de la politique et des programmes de l’Etat </a></li>
                                <li><i class="bx bx-chevron-right"></i> <a href="#">Programme de mobilités</a></li>
                                <li><i class="bx bx-chevron-right"></i> <a href="#">Suivi des accords et des programmes de coopérations universitaires</a></li>
                            </ul>
                        </div-->

                        <div class="col-lg-3 col-md-6 footer-links">
                            <h4>Réseaux sociaux</h4>
                            <p></p>
                            <div class="social-links mt-3">
                                <a href="https://twitter.com/intent/tweet?url={{ url('/') }}" class="twitter"><i
                                        class="icon-social-twitter"></i></a>
                                <a target="_blank"
                                    href="https://www.facebook.com/sharer/sharer.php?u={{ url('/') }}"
                                    class="facebook"><i class="icon-social-facebook"></i></a>
                                <a href="#" class="instagram"><i class="icon-social-instagram"></i></a>
                                <a href="#" class="google-plus"><i class="icon-social-skype"></i></a>
                                <a href="#" class="linkedin"><i class="icon-social-linkedin"></i></a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="container footer-bottom clearfix">
                <div class="copyright">
                    &copy; Copyright <strong><span>DCUS</span></strong>. Tous droits réservés
                </div>
                <div class="credits">
                    <!-- All the links in the footer should remain intact. -->
                    <!-- You can delete the links only if you purchased the pro version. -->
                    <!-- Licensing information: https://bootstrapmade.com/license/ -->
                    <!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/arsha-free-bootstrap-html-template-corporate/ -->
                    {{-- Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a> --}}
                </div>
            </div>
            <div class="w-100 row m-0">
                <div class="footerdrapeau1 flag col-4"></div>
                <div class=" footerdrapeau2 flag col-4"></div>
                <div class="footerdrapeau3 flag col-4"></div>
            </div>
        </footer><!-- End Footer -->

        <a href="#" class="back-to-top "><i class="icon-arrow-up"></i></a>
        <!--div id="preloader"></div-->

        <div id="fb-root"></div>

        <!-- Vendor JS Files -->
        <script src="{{ asset('storage/assets/vendor/jquery/jquery.min.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/jquery.easing/jquery.easing.min.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/php-email-form/validate.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/waypoints/jquery.waypoints.min.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/venobox/venobox.min.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/owl.carousel/owl.carousel.min.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/aos/aos.js') }}"></script>
        <script src="{{ asset('storage/assets/vendor/counterup/counterup.min.js') }}"></script>
        <script src="{{ asset('storage/assets/chartjs/Chart.min.js') }}"></script>
        <script src="{{ asset('storage/assets/bootstrap_select/js/bootstrap-select.min.js') }}"></script>
        <script src="{{ asset('storage/assets/bootstrap_select/js/i18n/defaults-fr_FR.min.js') }}"></script>
        <script src="{{ asset('storage/assets/dataTables/datatables.min.js') }}"></script>
        <script src="{{ asset('storage/assets/dataTables/DataTables-1.10.22/js/dataTables.bootstrap4.min.js') }}"></script>
        <script src="{{ asset('storage/assets/dataTables/Buttons-1.6.5/js/buttons.bootstrap4.min.js') }}"></script>


        <!-- Template Main JS File -->
        <script src="{{ asset('storage/assets/js/main.js') }}"></script>
        {{-- <script src="{{ asset('storage/assets/js/javascript_actualite_accueil.js') }}"></script> --}}
        <script src="{{ asset('storage/assets/js/javascript_frontend.js') }}"></script>

        <!-- Load Facebook SDK for JavaScript -->
        <script>
            (function(d, s, id) {
                var js, fjs = d.getElementsByTagName(s)[0];
                if (d.getElementById(id)) return;
                js = d.createElement(s);
                js.id = id;
                js.src = "https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v3.0";
                fjs.parentNode.insertBefore(js, fjs);
            }(document, 'script', 'facebook-jssdk'));
        </script>


        <script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_US/sdk.js#xfbml=1
                    &version={graph-api-version}
                    &appId={your-facebook-app-id}
                    &autoLogAppEvents=1" nonce="FOKrbAYI"></script>


        <script type="text/javascript" async src="https://platform.twitter.com/widgets.js"></script>
        <script>
            $(function() {
                var options = null;
                $('.tooltipe').tooltip(options)
            })
        </script>

        @yield('js')
        @yield('scripts')

    </body>

    </html>
