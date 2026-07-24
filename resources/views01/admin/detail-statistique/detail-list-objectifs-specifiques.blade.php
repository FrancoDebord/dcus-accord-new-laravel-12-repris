@extends('admin.index')

@section('title')
    Les détails des objectifs spécifiques sur un projet
@endsection
@section('header-title')
Les détails des objectifs spécifiques sur un projet
@endsection



@section('content')
    <section class="section-bg">

        <div class="container-fluid">

            <div class="card-header d-flex align-items-center has-shadow">
                <h3 class="h4">Liste des objectifs spécifiques liés au projet</h3>
            </div>
              <div class="card-body bg-white has-shadow">
                <div class="table-responsive">   
                  <table class="table table-striped table-bordered table-sm  " id="table-projets-details" >
                    <thead>
                        <tr>
                            <th>#</th>
                            <th data-toggle="tooltip" content="Intitulé de l'objectif spécifique">Intitulé de l'objectif spécifique</th>
                            <th data-toggle="tooltip" content="Nombre d'actions au total">Nb. actions</th>
                            <th data-toggle="tooltip" content="Nombre d'activités">Nb. activités</th>
                            <th data-toggle="tooltip" content="Nombre de tâches au total">Nb. tâches </th>
                            <th data-toggle="tooltip" content="Pourcentage d'exécution">% exécution </th>
                            <th data-toggle="tooltip" content="Etat de l'exécution">Etat de l'exécution </th>
                        </tr>
                    </thead>
                    <tbody>

                        @php
                            $compteur=1;
                        @endphp

                        @forelse ($list_objectifs_specifiques_projets as $obj)


                        <tr class="ligne-tableau-obj-spec" data-id-objectif-specifique="{{ $obj->id }}">
                            <th scope="row">{{ $compteur++ }}</th>
                                <td>
                                    <a href="{{ route("objectif-specifique.show", $obj->id) }}">
                                        {{ $obj->intitule }}
                                    </a>
                                    
                                </td>
                              
                            


                                <td>
                                    {{ $obj->count_actions }}
                                    <br>
                                    <a href="{{ route("detailActionsObjectifSpecifiqueProjetAccord",["id_obj_specifique"=>$obj->id]) }}">Détails</a>
                                </td>
                            
                                <td>
                                    {{ $obj->count_activites }}
                                    <br>
                                    <a href="{{ route("detailActivitesActionsObjectifSpecifiqueProjetAccord",['id_obj_specifique'=>$obj->id]) }}">Détails</a>
                                </td>
                                <td>
                                    {{ $obj->count_taches }}
                                    <br>
                                    <a href="{{ route("detailTachesActivitesActionsObjectifSpecifiqueProjetAccord",["id_obj_specifique"=>$obj->id]) }}">Détails</a>
                                </td>
                                <td>
                                    {{ $obj->pourcentage_execution }}%
                                    <br>
                                    <a href="{{ route("detailTachesActivitesActionsObjectifSpecifiqueProjetAccord",["id_obj_specifique"=>$obj->id]) }}">Détails</a>
                                </td>
                                <td>
                                    {{ $obj->etat_execution }}
                                
                                </td>
                        
                        </tr>
                        @empty
                            
                        
                        @endforelse
                    </tbody>

                    <tfoot>
                        <tr>
                            <th>#</th>
                            <th data-toggle="tooltip" content="Intitulé de l'objectif spécifique">Intitulé de l'objectif spécifique</th>
                            <th data-toggle="tooltip" content="Nombre d'actions au total">Nb. actions</th>
                            <th data-toggle="tooltip" content="Nombre d'activités">Nb. activités</th>
                            <th data-toggle="tooltip" content="Nombre de tâches au total">Nb. tâches </th>
                            <th data-toggle="tooltip" content="Pourcentage d'exécution">% exécution </th>
                            <th data-toggle="tooltip" content="Etat de l'exécution">Etat de l'exécution </th>
                        </tr>
                    </tfoot>
  
                  </table>
                </div>
              </div>


                <div class="card-header d-flex align-items-center has-shadow">
                    <h3 class="h4">Présentation en graphique</h3>
                </div>
                <div class="card-body bg-white has-shadow">
                
                    <canvas id="myChart" width="400" height="200"></canvas>
                </div>
        </div>

    </section>
@endsection


@section('js')
    
<script>

    $(function(e){

        var bg_colors = [
                'rgba(255, 99, 132, 0.2)',
                'rgba(54, 162, 235, 0.2)',
                'rgba(255, 206, 86, 0.2)',
                'rgba(75, 192, 192, 0.2)',
                'rgba(153, 102, 255, 0.2)',
                'rgba(255, 159, 64, 0.2)'
            ];


        var border_colors = [
                'rgba(255, 99, 132, 1)',
                'rgba(54, 162, 235, 1)',
                'rgba(255, 206, 86, 1)',
                'rgba(75, 192, 192, 1)',
                'rgba(153, 102, 255, 1)',
                'rgba(255, 159, 64, 1)'
            ];

        var id_projet = {{ $id_projet ?? 0}};
        var id_accord = {{ $id_accord ?? 0}};


        var ctx = document.getElementById('myChart').getContext('2d');



        $.get("/admin/detail-objectifs-specifiques",{id_accord, id_projet}, function(data, status){

            var list_projets_statistiques = data.list_projets_statistiques;
            var list_projets_composantes_statistiques = data.list_projets_composantes_statistiques;
            var list_pourcentages_execution = data.list_pourcentages_execution;
           


            var myChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: list_projets_statistiques,
        // labels: ['Red', 'Blue', 'Yellow', 'Green', 'Purple', 'Orange'],
        datasets: [
            {
                label: 'Nombre de composantes',
                data: list_projets_composantes_statistiques,
                // data: [12, 19, 3, 5, 2, 3],
                backgroundColor: bg_colors,
                borderColor:border_colors,
                borderWidth: 1
            },
            {
                label: 'Pourcentage d\'exécution',
                data: list_pourcentages_execution,
                // data: [12, 19, 3, 5, 2, 3],
                backgroundColor: border_colors,
                borderColor:bg_colors,
                borderWidth: 1
            },
        ]
    },
    legend : {
        display:true
    },
    options: {
        scales: {
            yAxes: [{
                ticks: {
                    beginAtZero: true
                }
            }]
        }
    }
});


        }),"json";
    });
</script>

@endsection