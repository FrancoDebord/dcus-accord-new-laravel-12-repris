$(function(e){



    var construire_bar_chat=function(id_canvas, labels, data){

        if($('#'+id_canvas).length > 0){

            new Chart(document.getElementById(id_canvas), {
                type: 'bar',
                data: {
                // labels: ["Africa", "Asia", "Europe", "Latin America", "North America"],
                labels: labels,
                datasets: [
                    {
                    label: "Nombre",
                    backgroundColor: ["#3e95cd", "#8e5ea2","#3cba9f","#e8c3b9","#c45850"],
                    data: data
                    // data: [2478,5267,734,784,433]
                    }
                ]
                },
                options: {
                legend: { display: false },
                title: {
                    display: true,
                    text: 'Bilan par rapport à une variable des accords de coopération'
                }
                }
            });
        }

        // Bar chart
    };


    var construire_line_chart=function(id_canvas, labels, data, options=null){

        new Chart(document.getElementById(id_canvas), {
            type: 'line',
            data: {
              labels: labels,
            //   labels: [1500,1600,1700,1750,1800,1850,1900,1950,1999,2050],
              datasets:data
              //  [{
              //     data: [86,114,106,106,107,111,133,221,783,2478],
              //     label: "Africa",
              //     borderColor: "#3e95cd",
              //     fill: false
              //   }, {
              //     data: [282,350,411,502,635,809,947,1402,3700,5267],
              //     label: "Asia",
              //     borderColor: "#8e5ea2",
              //     fill: false
              //   }, {
              //     data: [168,170,178,190,203,276,408,547,675,734],
              //     label: "Europe",
              //     borderColor: "#3cba9f",
              //     fill: false
              //   }, {
              //     data: [40,20,10,16,24,38,74,167,508,784],
              //     label: "Latin America",
              //     borderColor: "#e8c3b9",
              //     fill: false
              //   }, {
              //     data: [6,3,2,2,7,26,82,172,312,433],
              //     label: "North America",
              //     borderColor: "#c45850",
              //     fill: false
              //   }
              // ]
            },
            options: {
              title: {
                display: true,
                text: 'Point sur les accords de coopération'
              }
            }
          });
    };


    var construire_pie_chart=function(id_canvas, labels, data,){


        new Chart(document.getElementById(id_canvas), {
            type: 'pie',
            data: {
              labels:labels,
              // labels: ["Africa", "Asia", "Europe", "Latin America", "North America"],
              datasets: [{
                label: "Nombre",
                backgroundColor: ["#3e95cd", "#8e5ea2","#3cba9f","#e8c3b9","#c45850"],
                data: data
                // data: [2478,5267,734,784,433]
              }]
            },
            options: {
              title: {
                display: true,
                text: 'Bilan par rapport à une variable des accords de coopération'
              }
            }
        });
    };


    var construire_radar_chart=function(){

        new Chart(document.getElementById("radar-chart"), {
            type: 'radar',
            data: {
              labels: ["Africa", "Asia", "Europe", "Latin America", "North America"],
              datasets: [
                {
                  label: "1950",
                  fill: true,
                  backgroundColor: "rgba(179,181,198,0.2)",
                  borderColor: "rgba(179,181,198,1)",
                  pointBorderColor: "#fff",
                  pointBackgroundColor: "rgba(179,181,198,1)",
                  data: [8.77,55.61,21.69,6.62,6.82]
                }, {
                  label: "2050",
                  fill: true,
                  backgroundColor: "rgba(255,99,132,0.2)",
                  borderColor: "rgba(255,99,132,1)",
                  pointBorderColor: "#fff",
                  pointBackgroundColor: "rgba(255,99,132,1)",
                  pointBorderColor: "#fff",
                  data: [25.48,54.16,7.61,8.06,4.45]
                }
              ]
            },
            options: {
              title: {
                display: true,
                text: 'Distribution in % of world population'
              }
            }
        });
    };


    var construire_polararea_chart=function(){
        new Chart(document.getElementById("polar-chart"), {
            type: 'polarArea',
            data: {
              labels: ["Africa", "Asia", "Europe", "Latin America", "North America"],
              datasets: [
                {
                  label: "Nombre",
                  backgroundColor: ["#3e95cd", "#8e5ea2","#3cba9f","#e8c3b9","#c45850"],
                  data: [2478,5267,734,784,433]
                }
              ]
            },
            options: {
              title: {
                display: true,
                text: 'Bilan par rapport à une variable des accords de coopération'
              }
            }
        });
    };


    var construire_doughnut_chart=function(id_canvas, labels,data){

        new Chart(document.getElementById(id_canvas), {
            type: 'doughnut',
            data: {
              labels: labels,
              // labels: ["Africa", "Asia", "Europe", "Latin America", "North America"],
              datasets: [
                {
                  label: "Nombre",
                  backgroundColor: ["#3e95cd", "#8e5ea2","#3cba9f","#e8c3b9","#c45850"],
                  data:data
                  // data: [2478,5267,734,784,433]
                }
              ]
            },
            options: {
              title: {
                display: true,
                text: 'Bilan par rapport à une variable des accords de coopération'
              }
            }
        });
    }


    var construire_horizontal_bar_chart = function(id_canvas, labels, data){

        new Chart(document.getElementById(id_canvas), {
            type: 'horizontalBar',
            data: {
              labels: labels,
              // labels: ["Africa", "Asia", "Europe", "Latin America", "North America"],
              // datasets: [
              //   {
              //     label: "Nombre",
              //     backgroundColor: ["#3e95cd", "#8e5ea2","#3cba9f","#e8c3b9","#c45850"],
              //     data: [2478,5267,734,784,433]
              //   }
              // ]
              datasets : data,
            },
            options: {
              legend: { display: false },
              title: {
                display: true,
                text: 'Bilan par rapport à une variable des accords de coopération'
              }
            }
        });
    };


    var construire_groupedbar_chart=function(){

        new Chart(document.getElementById("bar-chart-grouped"), {
            type: 'bar',
            data: {
              labels: ["1900", "1950", "1999", "2050"],
              datasets: [
                {
                  label: "Africa",
                  backgroundColor: "#3e95cd",
                  data: [133,221,783,2478]
                }, {
                  label: "Europe",
                  backgroundColor: "#8e5ea2",
                  data: [408,547,675,734]
                }
              ]
            },
            options: {
              title: {
                display: true,
                text: 'Population growth (millions)'
              }
            }
        });
    };


    var construire_mixedbar_chart=function(){

        new Chart(document.getElementById("mixed-chart"), {
            type: 'bar',
            data: {
              labels: ["1900", "1950", "1999", "2050"],
              datasets: [{
                  label: "Europe",
                  type: "line",
                  borderColor: "#8e5ea2",
                  data: [408,547,675,734],
                  fill: false
                }, {
                  label: "Africa",
                  type: "line",
                  borderColor: "#3e95cd",
                  data: [133,221,783,2478],
                  fill: false
                }, {
                  label: "Europe",
                  type: "bar",
                  backgroundColor: "rgba(0,0,0,0.2)",
                  data: [408,547,675,734],
                }, {
                  label: "Africa",
                  type: "bar",
                  backgroundColor: "rgba(0,0,0,0.2)",
                  backgroundColorHover: "#3e95cd",
                  data: [133,221,783,2478]
                }
              ]
            },
            options: {
              title: {
                display: true,
                text: 'Population growth (millions): Europe & Africa'
              },
              legend: { display: false }
            }
        });
    }


    var construire_bubble_chart=function(){


        new Chart(document.getElementById("bubble-chart"), {
            type: 'bubble',
            data: {
              labels: "Africa",
              datasets: [
                {
                  label: ["China"],
                  backgroundColor: "rgba(255,221,50,0.2)",
                  borderColor: "rgba(255,221,50,1)",
                  data: [{
                    x: 21269017,
                    y: 5.245,
                    r: 15
                  }]
                }, {
                  label: ["Denmark"],
                  backgroundColor: "rgba(60,186,159,0.2)",
                  borderColor: "rgba(60,186,159,1)",
                  data: [{
                    x: 258702,
                    y: 7.526,
                    r: 10
                  }]
                }, {
                  label: ["Germany"],
                  backgroundColor: "rgba(0,0,0,0.2)",
                  borderColor: "#000",
                  data: [{
                    x: 3979083,
                    y: 6.994,
                    r: 15
                  }]
                }, {
                  label: ["Japan"],
                  backgroundColor: "rgba(193,46,12,0.2)",
                  borderColor: "rgba(193,46,12,1)",
                  data: [{
                    x: 4931877,
                    y: 5.921,
                    r: 15
                  }]
                }
              ]
            },
            options: {
              title: {
                display: true,
                text: 'Bilan par rapport à une variable des accords de coopération'
              }, scales: {
                yAxes: [{
                  scaleLabel: {
                    display: true,
                    labelString: "Happiness"
                  }
                }],
                xAxes: [{
                  scaleLabel: {
                    display: true,
                    labelString: "GDP (PPP)"
                  }
                }]
              }
            }
        });
    };



    var app_url = $('meta[name="app_url"]').attr('content');


    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });





    var lancer_requete_ajax_graphique = function(){

        var type_graphique = $("#type_graphique").val();

        var url_action = "getInformationsStatistiquesBar";

        var methode_a_utiliser = construire_bar_chat;

        if(type_graphique == "pie"){

          url_action = "getInformationsStatistiquesPie";
          methode_a_utiliser = construire_pie_chart;

        }
        else if(type_graphique =="doughnut"){

          url_action = "getInformationsStatistiquesPie";
          methode_a_utiliser = construire_doughnut_chart;
        }

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.get(app_url + "admin/ajax/"+url_action+"", { "_token":$('meta[name="csrf-token"]').attr('content') }, function(data, status) {


            var tab_labels_natures_accord = data.tab_labels_natures_accord;
            var tab_nombre_accord_nature = data.tab_nombre_accord_nature;

            methode_a_utiliser("bar-chart-nature",tab_labels_natures_accord,tab_nombre_accord_nature );


            var tab_labels_pays_accord = data.tab_labels_pays_accord;
            var tab_nombre_accord_pays = data.tab_nombre_accord_pays;

            methode_a_utiliser("bar-chart-pays",tab_labels_pays_accord,tab_nombre_accord_pays );


            var tab_labels_domaine_accord = data.tab_labels_domaine_accord;
            var tab_nombre_accord_domaine = data.tab_nombre_accord_domaine;

            methode_a_utiliser("bar-chart-domaine",tab_labels_domaine_accord,tab_nombre_accord_domaine );



            var tab_labels_annee_accord = data.tab_labels_annee_accord;
            var tab_nombre_accord_annee = data.tab_nombre_accord_annee;

            methode_a_utiliser("bar-chart-annee",tab_labels_annee_accord,tab_nombre_accord_annee );


        }, "json");
    }

    lancer_requete_ajax_graphique();

    $("#type_graphique").on("change",function(e){

      // $("canvas").destroy();
      lancer_requete_ajax_graphique();

    });

});
