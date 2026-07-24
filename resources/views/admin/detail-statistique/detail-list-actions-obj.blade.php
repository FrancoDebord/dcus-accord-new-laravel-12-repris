@extends('admin.index')

@section('title')
    Les détails des actions sur un projet ou sur un objectif spécifique
@endsection
@section('header-title')
Les détails des actions sur un projet ou sur un objectif spécifique
@endsection



@section('content')
    <section class="section-bg">

        <div class="container-fluid">

            <div class="card-header d-flex align-items-center has-shadow">
                <h3 class="h4">
                    <a href="#">

                    {{ 
                        (($objectif_specifique) ? "Liste des actions liées à l'objectif spécifique : ".$objectif_specifique->intitule:
                        (($projet)?"Liste des actions liées au projet : ".$projet->intitule_projet:
                        (($accord_cooperation)?"Liste des actions liées au projet : ".$accord_cooperation->intitule:"Aucune liste")))
                    }}
                    </a>
                </h3>
            </div>
              <div class="card-body bg-white has-shadow">
                <div class="table-responsive">   
                  <table class="table table-striped table-bordered table-sm  " id="table-projets-details" >
                    <thead>
                        <tr>
                            <th>#</th>
                            <th data-toggle="tooltip" content="Intitulé de l'action">Intitulé de l'action</th>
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

                        @forelse ($list_actions_obj_projets as $action)


                        <tr class="ligne-tableau-actions" data-id-action="{{ $action->id }}">
                            <th scope="row">{{ $compteur++ }}</th>
                                <td>
                                    <a href="{{ route("actions.show", $action->id) }}">
                                        {{ $action->intitule }}
                                    </a>
                                    
                                </td>
                            
                                <td>
                                    {{ $action->count_activites }}
                                    <br>
                                    <a href="{{ route("detailActivitesActionsObjectifSpecifiqueProjetAccord",["id_action"=>$action->id]) }}">Détails</a>
                                </td>
                                <td>
                                    {{ $action->count_taches }}
                                    <br>
                                    <a href="{{ route("detailTachesActivitesActionsObjectifSpecifiqueProjetAccord",["id_action"=>$action->id]) }}">Détails</a>
                                </td>
                                <td>
                                    {{ $action->pourcentage_execution }}%
                                    <br>
                                    <a href="{{ route("detailTachesActivitesActionsObjectifSpecifiqueProjetAccord",["id_action"=>$action->id]) }}">Détails</a>
                                </td>
                                <td>
                                    {{ $action->etat_execution }}
                                
                                </td>
                        
                        </tr>
                        @empty
                            
                        
                        @endforelse
                    </tbody>

                    <tfoot>
                        <tr>
                            <th>#</th>
                            <th data-toggle="tooltip" content="Intitulé de l'action">Intitulé de l'action</th>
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

        var id_projet = {{ $id_projet ??0 }};
        var id_obj_specifique = {{ $id_obj_specifique ?? 0}};
        var id_accord = {{ $id_accord ??0 }};



        var ctx = document.getElementById('myChart').getContext('2d');


        $.get("/admin/detail-actions", {id_accord, id_projet,id_obj_specifique}, function(data, status){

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


        });
    });
</script>

@endsection