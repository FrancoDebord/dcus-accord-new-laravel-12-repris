@extends('admin.index')

@section('title')
    Les détails des tâches sur un projet
@endsection
@section('header-title')
Les détails des tâches sur un projet
@endsection



@section('content')
    <section class="section-bg">

        <div class="container-fluid">

            <div class="card-header d-flex align-items-center has-shadow">
                <h3 class="h4">
                    <a href="#">

                    {{ 
                        (($activite) ? "Liste des tâches liées à l'activité : ".$activite->intitule:
                        (($action) ? "Liste des tâches liées à l'action : ".$action->intitule:
                        (($objectif_specifique) ? "Liste des tâches liées à l'objectif spécifique : ".$objectif_specifique->intitule:
                        (($projet)?"Liste des tâches liées au projet : ".$projet->intitule_projet:"Aucune liste" )))) 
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
                            <th data-toggle="tooltip" content="Intitulé de la tâche">Intitulé de la tâche</th>
                            <th data-toggle="tooltip" content="Pourcentage d'exécution">% exécution </th>
                            <th data-toggle="tooltip" content="Etat de l'exécution">Etat de l'exécution </th>
                        </tr>
                    </thead>
                    <tbody>

                        @php
                            $compteur=1;
                        @endphp

                        @forelse ($list_taches_obj_projets as $tache)


                        <tr class="ligne-tableau-tache" data-id-tache="{{ $tache->id }}">
                            <th scope="row">{{ $compteur++ }}</th>
                                <td>
                                    <a href="{{ route("taches-activites.show", $tache->id) }}">
                                        {{ $tache->intitule }}
                                    </a>
                                    
                                </td>
                            
                            
                            
                                <td>
                                    {{ $tache->pourcentage_execution }}%
                                   
                                </td>
                                <td>
                                    {{ $tache->etat_execution }}
                                
                                </td>
                        
                        </tr>
                        @empty
                            
                        
                        @endforelse
                    </tbody>

                    <tfoot>
                        <tr>
                            <th>#</th>
                            <th data-toggle="tooltip" content="Intitulé de la tâche">Intitulé de la tâche</th>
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
        var id_accord = {{ $id_accord ??0 }};
        var id_obj_specifique = {{ $id_obj_specifique ?? 0}};
        var id_action = {{ $id_action ?? 0}};
        var id_activite = {{ $id_activite ?? 0}};



        var ctx = document.getElementById('myChart').getContext('2d');


        $.get("/admin/detail-taches", {id_accord, id_projet,id_obj_specifique,id_action,id_activite}, function(data, status){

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