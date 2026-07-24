$(function(e){


    $("#table-accord").DataTable();

    var app_url = $('meta[name="app_url"]').attr('content');


    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });


    var center = [9.63085981923104, 2.4159203333851176]; //Benin

    $.post(app_url + "ajax/pays-visualise", {"_token": $('meta[name="csrf-token"]').attr('content') }, function(data, status2) {


        if(data.pays_visualise !== null){

            center = [data.pays_visualise.latitude, data.pays_visualise.longitude];
        }

    },"json");

        var mymap = L.map('mapid').setView(center, 2);



        L.tileLayer('http://{s}.tile.osm.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="http://osm.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(mymap);


        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });


        $.post(app_url + "ajax/nb_accord_par_pays", {"_token": $('meta[name="csrf-token"]').attr('content') }, function(data, status2) {

            var all_accord_pays = data.all_accords_pays;


            for(var key in all_accord_pays){

                var nom_pays = all_accord_pays[key].nom_pays;
                var total_accord = all_accord_pays[key].total_accord;
                var latitude = all_accord_pays[key].latitude;
                var longitude = all_accord_pays[key].longitude;

                console.log({latitude,longitude, total_accord});
                var marker = L.marker([latitude, longitude]).addTo(mymap);
                // marker.bindTooltip("my tooltip text").openTooltip();

                marker.bindPopup("<b>"+nom_pays+"</b><br>"+total_accord+" accord(s)").openPopup();
            }

        }, "json");


    });
