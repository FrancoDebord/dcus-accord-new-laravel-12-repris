<div class="card-body bg-white has-shadow row">

    @php
        $type_graphiques = [
            "bar"=>"Bar",
            "pie"=>"Pie",
            "doughnut"=>"Doughnut",
            // "line"=>"Courbes",
            // "bubble"=>"Bubble",
            // "groupedbar"=>"Barres groupées",
            // "horizontalBar"=>"Barres horizontales",
            // "mixedBar"=>"Barres et courbes",
            // "polaarea"=>"Aires polaires",
            // "radar"=>"Radar",

];
    @endphp
    <div class="row">

        <div class="col-12 col-sm-6">
            
            <h5>Statistiques par nature d'accord</h5>
        </div>
        <div class="col-12 col-sm-6 mtop-20 mb-2">
            <label for="">Type de graphique</label>
            <select name="type_graphique" id="type_graphique" class="form-control">

                @foreach ($type_graphiques as $key=>$chart)
                    
                    <option value="{{ $key }}">{{ $chart }}</option>

                @endforeach

            </select>
        </div>

        <div class="col-12">

            <canvas id="bar-chart-nature" width="800" height="450"></canvas>
        </div>

    </div>


    <div class="row mt-5">
        
        <div class="col-12 col-sm-6">
            
            <h5>Statistiques par pays</h5>
        </div>

        {{-- <div class="col-12 col-sm-6 mtop-20 mb-2">
            <label for="">Type de graphique</label>
            <select name="type_graphique" id="type_graphique_pays" class="form-control">

                @foreach ($type_graphiques as $key=>$chart)
                    
                    <option value="{{ $key }}">{{ $chart }}</option>

                @endforeach

            </select>
        </div> --}}

        <div class="col-12">

            <canvas id="bar-chart-pays" width="800" height="450"></canvas>
        </div>

    </div>


    <div class="row mt-5">
        
        <div class="col-12 col-sm-6">
            
            <h5>Statistiques par domaine de coopération</h5>
            
        </div>

        {{-- <div class="col-12 col-sm-6 mtop-20 mb-2">
            <label for="">Type de graphique</label>
            <select name="type_graphique" id="type_graphique_domaine" class="form-control">

                @foreach ($type_graphiques as $key=>$chart)
                    
                    <option value="{{ $key }}">{{ $chart }}</option>

                @endforeach

            </select>
        </div> --}}

        <div class="col-12">

            <canvas id="bar-chart-domaine" width="800" height="450"></canvas>
        </div>

    </div>

    <div class="row mt-5">
        <div class="col-12 col-sm-6">
            <h5>Statistiques par année</h5>
            
        </div>

        {{-- <div class="col-12 col-sm-6 mtop-20 mb-2">
            <label for="">Type de graphique</label>
            <select name="type_graphique" id="type_graphique_annee" class="form-control">

                @foreach ($type_graphiques as $key=>$chart)
                    
                    <option value="{{ $key }}">{{ $chart }}</option>

                @endforeach

            </select>
        </div>
         --}}

        <div class="col-12">

            <canvas id="bar-chart-annee" width="800" height="450"></canvas>
        </div>

    </div>
</div>