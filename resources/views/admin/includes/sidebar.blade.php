@if(Auth::user())
<nav class="side-navbar">

    <!-- Sidebar Header-->
    <div class="sidebar-header d-flex align-items-center">
        <div class=" mt-0">
        <img src="{{ asset("storage/vendor/img/avatar-default.png")}}" height='40px' alt="..." class=" rounded-circle">
        </div>
        <div class="title">
            <h1 class="h4">{{ Auth::user()->name??"" }}</h1>
            <p>

                @php
                $roles = [];
                @endphp
                @forelse (Auth::user()->roles as $role)

                @php
                $roles [] =ucfirst($role->name);
                @endphp

                @empty

                @endforelse
                {{ implode(",",$roles) }}
            </p>
        </div>
    </div>
    @if (Auth::user()->hasPermission("admin","read"))
    <a class="btn d-flex mx-2 mb-1 text-sm py-0" href="{{ url("/") }}" class="btn" target="_blank"> <i class="fa fa-mail-reply-all"></i>Retour sur le site </a>

    <!-- Sidebar Navidation Menus--><span class="heading mb-0">Menu</span>
    <div class="main_menu">
        <ul class="list-unstyled">

            <li class="{{ Request::segment(2)=="dashboard" ? 'active' : '' }}"><a href="{{ route("dashboard") }}"> <i class="fa fa-home"></i>Accueil </a></li>

            <li class="{{ (Request::segment(2) == 'partenaire' || Request::segment(2) == 'structure-partenaire' ) ? 'active' : '' }}">
                <a href="#gestion_structure" @if(Request::segment(2)=='partenaire' || Request::segment(2)=='structure-partenaire' ) aria-expanded='true' @else aria-expanded='false' class="collapsed" @endif data-toggle="collapse">

                    <i class="fa fa-address-book"></i>Gérer les structures </a>
                <ul id="gestion_structure" class="collapse list-unstyled @if(Request::segment(2) == 'partenaire' ||  Request::segment(2) == 'structure-partenaire')  show  @endif">

                    <li class="{{ Request::segment(2) == 'partenaire' ? 'active' : '' }}"><a href="{{ route("partenaire.index") }}"> <i class="fa fa-university"></i>Gérer les universités et les structures partenaires </a></li>
                    {{-- <li class="{{ Request::segment(2) == 'structure-partenaire' ? 'active' : '' }}"><a href="{{ route("structure-partenaire.index") }}"> <i class="fa fa-book"></i>Gérer les établissements et les structures liées </a></li> --}}
                    {{-- <li class="{{ Request::segment(2) == 'rechercher-partenaire' ? 'active' : '' }}"><a href="{{ route("rechercherPartenaire") }}"> <i class="fa fa-book"></i>Rechercher un partenaire </a>
            </li> --}}

        </ul>
        </li>
		  
		  @if(Auth::user()->user_type != "simple")
        <li class="{{ (Request::segment(2) == 'news' || Request::segment(2) == 'bourse' ) ? 'active' : '' }}">
            <a href="#exampledropdownDropdown" @if(Request::segment(2)=='news' || Request::segment(2)=='bourse' ) aria-expanded="true" @else aria-expanded="false" @endif data-toggle="collapse">
                <i class="fa fa-globe"></i>Admin site </a>
            <ul id="exampledropdownDropdown" class="collapse list-unstyled @if(Request::segment(2) == 'news' ||  Request::segment(2) == 'bourse')  show  @endif">

                <li class="{{ Request::segment(2) == 'news' ? 'active' : '' }}">
                    <a href="{{ route("news.index") }}">
                        <i class="fa fa-newspaper-o"></i>Gérer les actualités
                    </a>
                </li>
                {{-- <li class="{{ Request::segment(2) == 'bourse' ? 'active' : '' }}">
                    <a href="{{ route("bourse.index") }}">
                        <i class="fa fa-flag-o"></i>Gérer les bourses
                    </a>
                </li> --}}
            </ul>
        </li>
		  
		  @endif
		  
        <li class="{{ (Request::segment(2) == 'accord-cadre' || Request::segment(2) == 'accord-cooperation' ) ? 'active' : '' }}">
            <a href="#gestion_accord" @if(Request::segment(2)=='recueil-accord' || Request::segment(2)=='accord-cooperation' || Request::segment(2)=='accord-cadre' ) aria-expanded="true" @else aria-expanded="false" @endif data-toggle="collapse">

                <i class="fa fa-cog"></i>Gérer les accords </a>
            <ul id="gestion_accord" class="collapse list-unstyled @if(Request::segment(2) == 'recueil-accord' || Request::segment(2) == 'accord-cooperation' ||  Request::segment(2) == 'accord-cadre') show @endif">

                {{-- <li class="{{ Request::segment(2) == 'accord-cadre' ? 'active' : '' }}"><a href="{{ route("accord-cadre.index") }}"> <i class="fa fa-users"></i>Les accords cadres</a></li> --}}
                <li class="{{ Request::segment(2) == 'accord-cooperation' ? 'active' : '' }}"><a href="{{ route("accord-cooperation.index") }}"> <i class="fa fa-address-book"></i>Gérer les accords de coopération</a></li>
                {{-- <li class="{{ Request::segment(2) == 'recueil-accord' ? 'active' : '' }}"><a href="{{ route("recueilAccord") }}"> <i class="fa fa-book"></i>Recueil des accords</a></li> --}}

            </ul>
        </li>
        <li class="{{ Request::segment(2) == 'projet' ? 'active' : '' }}"><a href="{{ route("projet.index") }}"> <i class="fa fa-folder-o"></i>Les projets </a></li>
        {{-- <li class="{{ (Request::segment(2) == 'activitehorsprojet' || Request::segment(2) == 'participant' ) ? 'active' : '' }}">
            <a href="#activitehorsprojet" @if(Request::segment(2)=='activitehorsprojet' || Request::segment(2)=='participant' ) aria-expanded="true" @else aria-expanded="false" @endif data-toggle="collapse">

                <i class="fa fa-cog"></i>Les activités hors projets </a>
            <ul id="activitehorsprojet" class="collapse list-unstyled @if(Request::segment(2) == 'activitehorsprojet' ||  Request::segment(2) == 'participant') show @endif">

                <li class="{{ Request::segment(2) == 'activitehorsprojet' ? 'active' : '' }}"><a href="{{ route("activitehorsprojet.index") }}"> <i class="fa fa-black-tie"></i>Les activités hors projets </a></li>
                <li class="{{ Request::segment(2) == 'participant' ? 'active' : '' }}"><a href="{{ route('participant.index') }}"> <i class="fa fa-themeisle"></i>Les Participants </a></li>
            </ul>
        </li> --}}
        <li class="{{ (Request::segment(2) == 'actions' || Request::segment(2) == 'activites' || Request::segment(2) == 'taches-activites' ) ? 'active' : '' }}">
            <a href="#suivi_projets" @if(Request::segment(2)=='actions' ||(Request::segment(2)=='taches-activites' || Request::segment(2)=='activites' )) aria-expanded="true" @else aria-expanded="false" @endif data-toggle="collapse">

                <i class="fa fa-sliders"></i>Suivi des projets </a>
            <ul id="suivi_projets" class="collapse list-unstyled  @if(Request::segment(2) == 'actions' ||(Request::segment(2) == 'taches-activites' ||  Request::segment(2) == 'activites')) show @endif">

                <li class="{{ Request::segment(2) == 'actions' ? 'active' : '' }}"><a href="{{ route("actions.index") }}"> <i class="fa fa-bullseye"></i>Les objectifs spécifiques et les actions des projets </a></li>
                <li class="{{ Request::segment(2) == 'activites' ? 'active' : '' }}"><a href="{{ route("activites.index") }}"> <i class="fa fa-braille"></i>Les activités liées aux actions des projets </a></li>
                <li class="{{ Request::segment(2) == 'taches-activites' ? 'active' : '' }}"><a href="{{ route("taches-activites.index") }}"> <i class="fa fa-tasks"></i>Les tâches liées aux projets </a></li>
                <li class="{{ Request::segment(2) == 'accords-operationnels' ? 'active' : '' }}"><a href="{{ route("projets_accords_operationnels") }}"> <i class="fa fa-tasks"></i>Projets Accords Opérationnalisés </a></li>
            </ul>
        </li>
        <li class="{{ Request::segment(2) == 'interrogation-accord' ? 'active' : '' }}">
            <a href="{{ route("interrogation-accord.index") }}"> <i class="fa fa-question-circle-o"></i>Requêteur d'accords </a>
        </li>
        

        <!-- <li class="{{ (Request::segment(2) == 'enseignant' || Request::segment(2) == 'etudiant') ? 'active' : '' }}">
            <a href="#gerer_internationaux" @if(Request::segment(2)=='etudiant' || Request::segment(2)=='enseignant' ) aria-expanded="true" @else aria-expanded="false" @endif data-toggle="collapse">

                <i class="fa fa-graduation-cap"></i>Gérer les internationaux </a>
            <ul id="gerer_internationaux" class="collapse list-unstyled @if(Request::segment(2) == 'etudiant' ||  Request::segment(2) == 'enseignant') show @endif ">

                <li class="{{ Request::segment(2) == 'etudiant' ? 'active' : '' }}"><a href="{{ route('etudiant.index') }}"> <i class="fa fa-user-o"></i>Etudiants internationaux </a></li>
                <li class="{{ Request::segment(2) == 'enseignant' ? 'active' : '' }}"><a href="{{ route('enseignant.index') }}"> <i class="fa fa-user-circle-o"></i>Enseignants internationaux </a></li>
            </ul>

        </li> -->
        <!-- <li class="{{ Request::segment(2) == 'besoin' ? 'active' : '' }}"><a href="{{ route('besoin.create') }}"> <i class="fa fa-themeisle"></i>Les Besoins des universités </a></li>
        <li class="{{ Request::segment(3) == 'gerer-besoin' ? 'active' : '' }}">
            <a href="{{ route("getListTypeBesoins") }}">
                <i class="fa fa-umbrella"></i>Gérer les types de besoins
            </a>
        </li>
         -->
		  
		   @if(Auth::user()->user_type != "simple")
        <li class="{{ (Request::segment(2) == 'parametrages') ? 'active' : '' }}">
            <a href="#parametrages"  @if(in_array(Request::segment(3),["list-pays","list-etapes-accords","list-departements","list-communes","list-arrondissements","list-nature-accords","list-objectif-plan-strategique","list-organes-tutelle","list-piliers","list-axes","list-odd","list-pnd","list-secteur-activite","gerer-utilisateur","gerer-droits-utilisateur","list-villages"]) ) aria-expanded="true" @else aria-expanded="false" @endif data-toggle="collapse">

                <i class="fa fa-wrench"></i>Paramétrages </a>
            <ul id="parametrages" class="collapse list-unstyled  @if(in_array(Request::segment(3),["list-pays","list-etapes-accords","list-departements","list-communes","list-arrondissements","list-nature-accords","list-objectif-plan-strategique","list-organes-tutelle","list-piliers","list-axes","list-odd","list-pnd","list-secteur-activite","gerer-utilisateur","gerer-droits-utilisateur","list-villages"]) ) show @endif">
                <li class="{{ Request::segment(3) == 'list-pays' ? 'active' : '' }}"><a href="{{ route("getListPays") }}">
                        <i class="fa fa-flag"></i>Gérer les pays</a></li>

                <li class="{{ Request::segment(3) == 'list-departements' ? 'active' : '' }}">
                    <a href="{{ route("getListDepartement") }}">
                        <i class="fa fa-wpforms"></i>Gérer les départements</a>
                </li>

                <li class="{{ Request::segment(3) == 'list-communes' ? 'active' : '' }}">
                    <a href="{{ route("getListCommunes") }}">
                        <i class="fa fa-building"></i>Gérer les communes</a>
                </li>
                <li class="{{ Request::segment(3) == 'list-arrondissements' ? 'active' : '' }}">
                    <a href="{{ route("getListArrondissemnts") }}">
                        <i class="fa fa-venus-mars"></i>Gérer les arrondissements</a>
                </li>

                <li class="{{ Request::segment(3) == 'list-villages' ? 'active' : '' }}">
                    <a href="{{ route("getListVillages") }}">
                        <i class="fa fa-umbrella"></i>Gérer les villages</a></li>

                <li class="{{ Request::segment(3) == 'list-etapes-accords' ? 'active' : '' }}"><a href="{{ route("getListEtapeAccord") }}"> <i class="fa fa-step-forward"></i> Gérer les étapes d'accord</a></li>
                <li class="{{ Request::segment(3) == 'list-nature-accords' ? 'active' : '' }}"><a href="{{ route("getListNatureAccord") }}"> <i class="fa fa-vcard"></i> Gérer les natures d'accord</a></li>
                <li class="{{ Request::segment(3) == 'list-objectif-plan-strategique' ? 'active' : '' }}"><a href="{{ route("getListObjectifPlanStrategique") }}"> <i class="fa fa-vine"></i> Objectifs plan stratégiques</a></li>
                <li class="{{ Request::segment(3) == 'list-organes-tutelle' ? 'active' : '' }}"><a href="{{ route("getListOrganesTutelle") }}"> <i class="fa fa-won"></i> Organes de tutelle</a></li>
                <li class="{{ Request::segment(3) == 'list-piliers' ? 'active' : '' }}"><a href="{{ route("getListPiliers") }}"> <i class="fa fa-wrench"></i> Piliers</a></li>
                <li class="{{ Request::segment(3) == 'list-axes' ? 'active' : '' }}"><a href="{{ route("getListAxes") }}"> <i class="fa fa-yc-square"></i> Les axes</a></li>
                <li class="{{ Request::segment(3) == 'list-odd' ? 'active' : '' }}"><a href="{{ route("getListODD") }}"> <i class="fa fa-yoast"></i> Les ODD</a></li>
                <li class="{{ Request::segment(3) == 'list-pnd' ? 'active' : '' }}"><a href="{{ route("getListPND") }}"> <i class="fa fa-yelp"></i> Les PND</a></li>
                <li class="{{ Request::segment(3) == 'list-secteur-activite' ? 'active' : '' }}"><a href="{{ route("getListSecteurActivite") }}"> <i class="fa fa-xing"></i> Les Secteurs d'activité</a></li>
                <li class="{{ Request::segment(3) == 'creer-utilisateur' ? 'active' : '' }}"><a href="{{ route("createUtilisateur") }}" class="btn btn-block btn-danger"> <i class="fa fa-user-md"></i> Créer un compte utilisateur</a></li>
                <li class="{{ Request::segment(3) == 'gerer-utilisateur' ? 'active' : '' }}"><a href="{{ route("listUtilisateur") }}"> <i class="fa fa-user-md"></i> Gérer les utilisateurs</a></li>
                <li class="{{ Request::segment(3) == 'gerer-droits-utilisateur' ? 'active' : '' }}"><a href="{{ route("index_gerer_utilisateur") }}"> <i class="fa fa-user-md"></i> Gérer les droits d'accès</a></li>
            </ul>
        </li>

        <li class="{{ Request::segment(2) == 'message-contact' ? 'active' : '' }}">
            <a href="{{ route("ContactMessageController") }}"> <i class="fa fa-mail-reply-all"></i>Messages de contact </a>
        </li>
		  @endif
        </ul>
    </div>
    @endif
</nav>
@endif
