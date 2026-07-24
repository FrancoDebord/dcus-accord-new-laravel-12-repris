@extends('admin.index')


  @section('dashboard-header')

      @include('admin.includes.dashboard_header')
  @endsection

@section('content')
    
  {{-- @include('admin.includes.dashboard_header') --}}
     <!-- Dashboard Header Section    -->
     <section class="dashboard-header">
        <div class="container-fluid">
          <div class="row">
            <!-- Statistics -->
            <div class="statistics col-lg-3 col-12">
              <div class="statistic d-flex align-items-center bg-white has-shadow">
                <div class="icon bg-red"><i class="fa fa-tasks"></i></div>
                <div class="text"><strong>{{ $nb_accords_cooperation }}</strong><br><small>Accord(s) de coopération</small></div>
              </div>
              <div class="statistic d-flex align-items-center bg-white has-shadow">
                <div class="icon bg-green"><i class="fa fa-calendar-o"></i></div>
                <div class="text"><strong>{{ $nb_accords_cadre }}</strong><br><small>Accord(s) cadre(s)</small></div>
              </div>
              <div class="statistic d-flex align-items-center bg-white has-shadow">
                <div class="icon bg-orange"><i class="fa fa-user-md"></i></div>
                <div class="text"><strong>{{ $nb_etudiants_internationaux }}</strong><br><small>Etudiants internationaux</small></div>
              </div>
            </div>
            <!-- Line Chart            -->
            <div class="chart col-lg-6 col-12">
              <div class="line-chart bg-white d-flex align-items-center justify-content-center has-shadow">
                <canvas id="lineCahrt"></canvas>
              </div>
            </div>
            <div class="chart col-lg-3 col-12">
              <!-- Bar Chart   -->
              <div class="bar-chart has-shadow bg-white">
                <div class="title"><strong class="text-violet">{{ round($nb_accords_cooperation/($nb_accords_cooperation + $nb_accords_cadre ) * 100,2) }}%</strong><br><small>Accords de coopération</small></div>
                <canvas id="barChartHome"></canvas>
              </div>
              <!-- Numbers-->
              <div class="statistic d-flex align-items-center bg-white has-shadow">
                <div class="icon bg-green"><i class="fa fa-line-chart"></i></div>
                <div class="text"><strong>{{ round($nb_accords_cadre/($nb_accords_cooperation + $nb_accords_cadre ) * 100,2) }}%</strong><br><small>accords cadres</small></div>
              </div>
            </div>
          </div>
        </div>
      </section>


 <!-- Projects Section-->

      <section class="projects no-padding-top">
        <div class="container-fluid">
          <!-- Project-->

          @forelse ($quelques_accords_en_cours as $accord)
            
            <div class="project">
                <div class="row bg-white has-shadow">
                <div class="left-col col-12 d-flex align-items-center justify-content-between">
                    <div class="project-title d-flex align-items-center">
                    <div class="image has-shadow"><img src="{{ asset("vendor/img/project-1.jpg")}}" alt="..." class="img-fluid"></div>
                    <div class="text">
                        <h3 class="h4">
                            <a href="{{ route("accord-cooperation.show", $accord->id) }}">
                                {{ $accord->intitule }}
                            </a> 
                        </h3>
                        <small>Signé le {{ date("d/m/Y", strtotime($accord->date_signature)) }}</small>
                    </div>
                    </div>
                    <div class="project-date">
                        <span class="hidden-sm-down">
                            Enregistré le {{ date("d/m/Y à H:i", strtotime($accord->created_at)) }}
                        </span>
                    </div>
                </div>
                {{--  <div class="right-col col-lg-6 d-flex align-items-center">
                    <div class="time"><i class="fa fa-clock-o"></i>12:00 PM </div>
                    <div class="comments"><i class="fa fa-comment-o"></i>20</div>
                    <div class="project-progress">
                    <div class="progress">
                        <div role="progressbar" style="width: 45%; height: 6px;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100" class="progress-bar bg-red"></div>
                    </div>
                    </div>
                </div>  --}}
                </div>
            </div>
          @empty
              
          @endforelse
          
          <!-- Project-->

          <div class="row">

            <div class="col-12 mx-auto text-center">
              {{ $quelques_accords_en_cours->links()  }}
            </div>
          </div>
          
        </div>
      </section>

@endsection