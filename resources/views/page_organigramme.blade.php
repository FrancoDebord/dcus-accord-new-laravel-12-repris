@extends('index')

@section('title', 'DCUS --Organigramme')


@section('content')
    <section class="hero_mini clrear-fix align-items-top ">
        <figure class=" fill_mini">
            <img src="{{ asset('storage/assets/img/classeur.JPG') }}" class="home_cover_img">
        </figure>

        <div class="mask_mini"></div>
        <div class=" container">
            <div class="row">
                <div class="col-md-12">
                    <h1 class="top_title text-white text-center">Organigramme de la DCUS</h1>
                </div>
            </div>
        </div>
        </div>
    </section>
    <div class="bge">
        <div class="container  py-0 mt-n4" data-aos="zoom-in">

            <div class="row">
                <div class="col-md-9 mx-auto col-lg-10  p-md-5 py-5 bg-white shadow-sm">
                    <img src="{{ asset('storage/dcus/organigramme_dcus.jpg') }}" alt="Organigramme"
                        class="img-fluid w-100">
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

{{-- <p>Le Secrétariat administratif est chargé de :</p>
<ul>
    <li>La gestion du courrier à l’arrivée et au départ ;</li>
    <li>L’organisation matérielle et du suivi des différentes réunions ;</li>
    <li>
        La rédaction des comptes rendus ou rapports de réunion et de mission ;

    </li>
    <li>
        La coordination des travaux de secrétariat des autres services techniques de la direction ;

    </li>
    <li>
        La reprographie et l’archivage de documents ;

    </li>
    <li>
        La recherche de l’information et de la documentation utiles au Directeur de la
        coopération universitaire et scientifique ;
    </li>
    <li>
        L’élaboration de projets de lettres et de communications ;

    </li>
    <li>
        L’exécution de toutes autres tâches administratives à lui confiées par le Directeur.

    </li>
</ul>

<p>Le Chef du Secrétariat administratif de la Direction de la coopération universitaire et
    scientifique à rang de Chef de service.</p>

    <p class="mt-2">
        Le Secrétariat administratif de la Direction de la coopération universitaire et scientifique
comprend deux (02) divisions :
    </p>
<ul>
    <li>
        Division courrier arrivée ;
    </li>
    <li>
        Division courrier départ.
    </li>
</ul> --}}


{{-- <p>
    Le Service administratif et financier est chargé :
</p>
<ul>
    <li>
        de l’élaboration des outils de gestion de la direction et du suivi de leur mise en
        œuvre ;
    </li>

    <li>
        De la coordination des travaux de secrétariat des services techniques de la
        direction ;
    </li>
    <li>
        De la préparation du budget et de la tenue de la comptabilité ;
    </li>
    <li>
        De la gestion de la logistique et du matériel ;
    </li>
    <li>
        De la gestion et du suivi de la carrière du personnel en collaboration avec la
        direction de la planification de l’administration et des finances ;
    </li>
    <li>
        De l’exécution de toutes autres tâches à lui confiées par le directeur
    </li>
</ul>
<p class="mt-2">
    Le Service administratif et financier comprend trois (03) divisions :
</p>
<ul>
    <li>
        Une Division des affaires administratives et du personnel ;

    </li>
    <li>
        Une Division des affaires financières ;
    </li>
    <li>
        Une Division du matériel

    </li>
</ul> --}}


{{-- <p>
    Le Service de la stratégie de coopération et des partenariats est chargé :

</p>
<ul>
    <li>
        D’élaborer et de faire valider les projets de politique nationale et de plans
        stratégiques de développement de la coopération universitaire, en collaboration
        avec le ministère en charge des affaires étrangères, les directions techniques du
        ministère de l’enseignement supérieur et de la recherche scientifique, les
        institutions de formation et de recherche de l’enseignement supérieur ;
    </li>

    <li>
        De proposer les domaines et axes prioritaires de coopération universitaires ;
    </li>
    <li>
        De proposer un cadre institutionnel de concertation avec les directions techniques
du ministère de l’enseignement supérieur et de la recherche scientifique, les
établissements de recherche et d’enseignement supérieur, le ministère en charge
des affaires étrangères, les ambassades et les partenaires techniques et financiers,
pour la cohérence du secteur de la coopération universitaire ;
    </li>
    <li>
        De coordonner les programmes de l’assistance technique bilatérale et multilatérale
en matière de coopération universitaire ;
    </li>
    <li>
        De préparer les dossiers de coopération à soumettre aux partenaires techniques et
        financiers ;
    </li>
    <li>
        D’assurer le suivi et l’évaluation des interventions des partenaires techniques et
financiers dans le cadre de la coopération universitaire ;
    </li>
    <li>
        De préparer, en liaison avec les autres structures compétentes du ministère chargé
de l’enseignement supérieur et de la recherche scientifique et les autres ministères
concernés, les tables rondes, les revues et autres consultations sectorielles en
matière de coopération interuniversitaire ;
    </li>
</ul>
<p>
    Le Service de la stratégie de coopération et des partenariats comprend quatre (04)
divisions :
</p>

<ul>
    <li>
        Une Division de la coopération nationale ;
    </li>
    <li>
Une Division de la coopération bilatérale et multilatérale ;

    </li>
    <li>
        Une Division de l’analyse juridique et de la traduction ;
    </li>
    <li>
        Une Division de la prospection du financement et de la mobilisation
    </li>
</ul> --}}



{{-- <p>
    Le Service de l’information, du suivi des activités de coopération universitaire et des
accords de partenariat est chargé de coordonner les activités relatives à la collecte et à la
diffusion des informations sur la coopération universitaire.
Il assure, en outre, le pré-archivage des protocoles d’accords de coopération et des
documents de partenariat.

</p>

<p>
    Le Service de l’information, du suivi des activités de coopération universitaire et des
accords de partenariat comprend deux (02) divisions :
</p>

<ul>
    <li>
        Une Division de l’information, de la documentation et du pré-archivage ;
    </li>
    <li>
        une Division de gestion de la plateforme du suivi des accords, des programmes et
    projets de coopération universitaire et scientifique.
    </li>
</ul> --}}

