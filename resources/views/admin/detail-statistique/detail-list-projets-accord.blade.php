@extends('admin.index')

@section('title')
    Les détails des projets pour un accord de coopération
@endsection
@section('header-title')
    Les détails des projets pour un accord de coopération
@endsection



@section('content')
    <section class="section-bg">

        <div class="container-fluid">

            <div class="card-header d-flex align-items-center has-shadow">
                <h3 class="h4">Liste des projets relatifs aux accords de coopération</h3>
            </div>
              <div class="card-body bg-white has-shadow">
                <div class="table-responsive">   
                  <table class="table table-striped table-bordered table-sm  " id="table-projets-details" >
                    <thead>
                        <tr>
                            <th>#</th>
                            <th data-toggle="tooltip" content="Nom du projet">Nom du projet</th>
                            <th data-toggle="tooltip" content="Nombre d'objectifs spécifiques">Nb. objectifs spéc.</th>
                            <th data-toggle="tooltip" content="Nombre de résultats attendus">Nb. Résultats attendus</th>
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

                        @forelse ($list_projets as $projet)


                        <tr class="ligne-tableau-projet" data-id-projet="{{ $projet->id }}">
                            <th scope="row">{{ $compteur++ }}</th>
                                <td>
                                    <a href="{{ route("projet.show", $projet->id) }}">
                                        {{ $projet->intitule_projet }}
                                    </a>
                                    
                                </td>
                                <td>
                                    {{ count($projet->list_objectifs_specifiques) }}
                                    <br>
                                    <a href="{{ route("detailObjectifsSpecifiquesProjetAccord",["id_projet"=>$projet->id]) }}">Détails</a>
                                </td>
                                <td>
                                    {{ count($projet->list_resultats_attendus) }}
                                    <br>
                                    <a href="#">Détails</a>
                                </td>


                                <td>
                                    {{ $projet->count_actions }}
                                    <br>
                                    <a href="{{ route("detailActionsObjectifSpecifiqueProjetAccord",['id_projet'=>$projet->id]) }}">Détails</a>
                                </td>
                            
                                <td>
                                    {{ $projet->count_activites }}
                                    <br>
                                    <a href="{{ route("detailActivitesActionsObjectifSpecifiqueProjetAccord",["id_projet"=>$projet->id]) }}">Détails</a>
                                </td>
                                <td>
                                    {{ $projet->count_taches }}
                                    <br>
                                    <a href="{{ route("detailTachesActivitesActionsObjectifSpecifiqueProjetAccord",["id_projet"=>$projet->id]) }}">Détails</a>
                                </td>
                                <td>
                                    {{ $projet->pourcentage_execution }}%
                                    <br>
                                    <a href="{{ route("detailTachesActivitesActionsObjectifSpecifiqueProjetAccord",["id_projet"=>$projet->id]) }}">Détails</a>
                                </td>
                                <td>
                                    {{ $projet->etat_execution }}
                                
                                </td>
                        
                        </tr>
                        @empty
                            
                        
                        @endforelse
                    </tbody>

                    <tfoot>
                        <tr>
                            <th>#</th>
                            <th data-toggle="tooltip" content="Nom du projet">Nom du projet</th>
                            <th data-toggle="tooltip" content="Nombre d'objectifs spécifiques">Nb. objectifs spéc.</th>
                            <th data-toggle="tooltip" content="Nombre de résultats attendus">Nb. Résultats attendus</th>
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

        var id_accord = {{ $id_accord }};


        var ctx = document.getElementById('myChart').getContext('2d');


        $.get("/admin/accord-cooperation/"+id_accord+"/detail-projets",function(data, status){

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