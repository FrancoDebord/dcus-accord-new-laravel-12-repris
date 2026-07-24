@extends('admin.index')



@section('content')
<section class="section-bg">
    <div class="container-fluid">

        <div class="row mb-2 mtop-20">
            <div class="col-12">

              <a href="{{ route("dashboard") }}" class="btn btn-primary">Aller à l'accueil</a>
            </div>
        </div>

        <div class="card-header d-flex align-items-center has-shadow">
            <h3 class="h4">Télécharger le recueil des accords sur critères</h3>
        </div>

        @include('admin.includes.criteres-recherche-accords',["route_name"=>"rechercherAccordByCriteria"])

        <ul class="nav nav-tabs">
            <li class="nav-item">
            <a class="nav-link active" data-toggle="tab" href="#home">Recueil des accords de coopération</a>
            </li>
            <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#menu1">Recueil des accords cadres</a>
            </li>
           
        </ul>

           <!-- Tab panes -->
           <div class="card-header d-flex align-items-center has-shadow" >

            <div class="tab-content w-100" >
                <div class="tab-pane  active" id="home">
            
                    @include('admin.recueil-accord.recueil-accord-cooperation')
                </div>
                <div class="tab-pane container fade" id="menu1">
                    @include('admin.recueil-accord.recueil-accord-cadre')
                    
                </div>
               
            </div>

        </div>

    </div>
</section>
@endsection