<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>
      @section('title')
      DCUS Admin Panel
      @show
    </title>
    <meta name="description" content="">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="app_url" content="{{ \Request::getSchemeAndHttpHost() }}/">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="robots" content="noindex,nofollow">
    <!-- Bootstrap CSS-->
    <link rel="stylesheet" href="{{ asset("storage/vendor/bootstrap/css/bootstrap.min.css")}}">
    <link rel="stylesheet" href="{{ asset("storage/assets/bootstrap_select/css/bootstrap-select.min.css")}}">
    <link rel="stylesheet" href="{{ asset("storage/assets/dataTables/datatables.min.css")}}">
    <link rel="stylesheet" href="{{ asset("storage/assets/dataTables/DataTables-1.10.22/css/dataTables.bootstrap4.min.css")}}">
    <link rel="stylesheet" href="{{ asset("storage/assets/dataTables/Buttons-1.6.5/css/buttons.bootstrap4.min.css")}}">

    @yield('css_vendor')
    <!-- Font Awesome CSS-->
    <link rel="stylesheet" href="{{ asset("storage/vendor/font-awesome/css/font-awesome.min.css")}}"/>
    <!-- Fontastic Custom icon font-->
    <!--link rel="stylesheet" href="{{ asset("storage/vendor/css/fontastic.css")}}"-->
    <!-- Google fonts - Poppins -->
    <!-- link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,700"-->
    <!-- theme stylesheet-->
    <link rel="stylesheet" href="{{ asset("storage/vendor/css/style.default.css")}}" id="theme-stylesheet">
    <link rel="stylesheet" href="{{ asset("storage/assets/alertify/alertify.css")}}" id="theme-stylesheet" >

    {{-- <link rel="stylesheet" href="{{ asset("storage/assets/summernote/summernote.min.css")}}" id="theme-stylesheet"> --}}
    <link rel="stylesheet" href="{{ asset("storage/assets/chartjs/Chart.min.css")}}" id="theme-stylesheet">
    <link rel="stylesheet" href="{{ asset("storage/assets/jquery-editable-select/jquery-editable-select.min.css")}}" id="theme-stylesheet">

    <!-- Custom stylesheet - for your changes-->
    <!-- <link rel="stylesheet" href="{{ asset("storage/vendor/css/custom.css")}}"> -->
    <!--link rel="stylesheet" href="{{ asset("storage/assets/css/custom_css_admin.css")}}" -->

    @yield('css')
    <!-- Favicon-->
    <link rel="shortcut icon" href="{{ asset("storage/assets/img/armoiries.png")}}"/>
    
    <!-- Tweaks for older IEs--><!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script><![endif]-->
  </head>
  <body>
    <div class="page">
      <!-- Main Navbar-->
      @include('admin.includes.header')


     <div class="page-content d-flex align-items-stretch">
      <!-- Side Navbar -->
        @include('admin.includes.sidebar')
        @include('admin.includes.dialog-select-patenaires')
        @include('admin.includes.dialog-select-etablissements-cibles')
        @include('admin.includes.dialog-objectifs-specifiques')
        @include('admin.includes.dialog-actions-objectifs')
        @include('admin.includes.dialog-ajouter-objectifs-specifiques')
        @include('admin.includes.dialog-edit-objectif-specifique')
        @include('admin.includes.dialog-edit-intitule-action')
        @include('admin.includes.dialog-activites-actions')
        @include('admin.includes.dialog-edit-intitule-activite')
        @include('admin.includes.dialog-edit-intitule-tache')
        @include('admin.includes.dialog-modifier-evoluer-tache')
        @include('admin.includes.dialog-specifier-resultat-attendu')
        @include('admin.includes.dialog-ajouter-resultat-attendu')
        @include('admin.includes.dialog-ajouter-partenaires-aux-accords')
        @include('admin.includes.dialog-ajouter-etablissements-cibles')
        @include('admin.includes.dialog-create-role-user')
        @include('admin.includes.loading-dialog')
        @include('admin.includes.dialog-attribuer-role')
        @include('admin.includes.dialog-modifier-user-name')
        @include('admin.includes.dialog-creer-modifier-etape')
        @include('admin.includes.dialog-creer-modifier-nature')
        @include('admin.includes.dialog-creer-modifier-objectif-plan')
        @include('admin.includes.dialog-creer-modifier-organe-tutelle')
        @include('admin.includes.dialog-creer-modifier-pilier')
        @include('admin.includes.dialog-creer-modifier-axe')
        @include('admin.includes.dialog-creer-modifier-odd')
        @include('admin.includes.dialog-creer-modifier-pnd')
        @include('admin.includes.dialog-creer-modifier-secteur')
        @include('admin.includes.dialog-creer-modifier-type-besoin')

        @include('admin.includes.dialog-ajouter-partenaires-potentiels')
        @include('admin.includes.dialog-list-besoin')

        <div class="content-inner">
          <!-- Page Header-->
          <header class="page-header">
            <div class="container-fluid">
              <h2 class="no-margin-bottom">

                @section('header-title')
                Tableau de bord
                @show

              </h2>
            </div>
          </header>
          <!-- Dashboard Counts Section-->

          @yield('dashboard-header')
          {{-- @section('dashboard-header')

          @include('admin.includes.dashboard_header')
         @show --}}


         @yield('content')



         <!-- Page Footer-->
         <footer class="main-footer">
           <div class="container-fluid">
              <div class="row">
                <div class="col-sm-6">
                  <p>DCUS ACCORD APP &copy; {{ date("Y") }}</p>
                </div>
                {{--  <div class="col-sm-6 text-right">
                  <p>Design by <a href="https://bootstrapious.com/p/admin-template" class="external">Bootstrapious</a></p>
                  <!-- Please do not remove the backlink to us unless you support further theme's development at https://bootstrapious.com/donate. It is part of the license conditions. Thank you for understanding :)-->
                </div>  --}}
              </div>
            </div>
          </footer>
        </div>
      </div>
    </div>
    <!-- JavaScript files-->
    <script src="{{ asset("storage/vendor/jquery/jquery.min.js")}}"></script>
    <script src="{{ asset("storage/vendor/popper.js/umd/popper.min.js")}}"> </script>
    <script src="{{ asset("storage/vendor/bootstrap/js/bootstrap.min.js")}}"></script>
    <script src="{{ asset("storage/assets/dataTables/datatables.min.js")}}"></script>
    <script src="{{ asset("storage/assets/dataTables/DataTables-1.10.22/js/dataTables.bootstrap4.min.js")}}"></script>
    <script src="{{ asset("storage/assets/dataTables/Buttons-1.6.5/js/buttons.bootstrap4.min.js")}}"></script>
    <script src="{{ asset("storage/vendor/jquery.cookie/jquery.cookie.js")}}"> </script>
    <script src="{{ asset("storage/vendor/jquery-validation/jquery.validate.min.js")}}"></script>
    <script src="{{ asset("storage/assets/alertify/alertify.js")}}"></script>
    <script src="{{ asset("storage/assets/bootstrap_select/js/bootstrap-select.min.js")}}"></script>
    <script src="{{ asset("storage/assets/bootstrap_select/js/i18n/defaults-fr_FR.min.js")}}"></script>
    {{-- <script src="{{ asset("storage/assets/summernote/summernote.min.js")}}"></script>
    <script src="{{ asset("storage/assets/summernote/lang/summernote-fr-FR.min.js")}}"></script> --}}

    <script src="{{ asset("storage/vendor/chart.js/Chart.min.js")}}"></script>
    <script src="{{ asset("storage/vendor/js/charts-home.js")}}"></script>

    <script src="{{ asset("storage/assets/jquery-editable-select/jquery-editable-select.min.js")}}"></script>

    @yield('js_vendor')

    <!-- Main File-->
    <script src="{{ asset("storage/vendor/js/front.js")}}"></script>
    <script src="{{ asset("storage/assets/js/javascript_admin.js")}}"></script>
    <script src="{{ asset("storage/assets/js/javascript_projets_v2.js")}}"></script>
    <script src="{{ asset("storage/assets/js/javascript_admin2.js")}}"></script>
    <script src="{{ asset("storage/assets/js/javascript_tache.js")}}"></script>
    <script src="{{ asset("storage/assets/js/javascript_admin3.js")}}"></script>
    <script src="{{ asset("storage/assets/js/javascriptplus_admin.js")}}"></script>
    <script src="{{ asset("storage/assets/js/javascript_besoin.js")}}"></script>
    <script src="{{ asset("storage/assets/js/javascript_accord_cadre.js")}}"></script>
    <script src="{{ asset("storage/assets/js/javascript_statistique.js")}}"></script>
    <script src="{{ asset("storage/assets/js/javascript_news.js")}}"></script>
    <script src="{{ asset("storage/assets/js/javascript_gerer_utilisateur.js")}}"></script>
    <script src="{{ asset("storage/assets/js/javascript_etape.js")}}"></script>
    <script src="{{ asset("storage/assets/js/javascript_nature.js")}}"></script>
    <script src="{{ asset("storage/assets/js/javascript_obj_plan.js")}}"></script>
    <script src="{{ asset("storage/assets/js/javascript_organe_tutelle.js")}}"></script>
    <script src="{{ asset("storage/assets/js/javascript_pilier.js")}}"></script>
    <script src="{{ asset("storage/assets/js/javascript_axe.js")}}"></script>
    <script src="{{ asset("storage/assets/js/javascript_odd.js")}}"></script>
    <script src="{{ asset("storage/assets/js/javascript_pnd.js")}}"></script>
    <script src="{{ asset("storage/assets/js/javascript_secteur.js")}}"></script>
    <script src="{{ asset("storage/assets/js/javascript_type_besoin.js")}}"></script>
    <script src="{{ asset("storage/assets/js/javascript_gerer_utilisateur.js")}}"></script>
    <script src="{{ asset("storage/assets/js/javascript_supplementaire.js")}}"></script>
   

    @yield('js')
    </body>
    </html>
