<section id="accord" class="why-us section-bg">
        <div class="container-fluid" data-aos="fade-up">

        <div class="row ">

            <div class="container bg-white p-3  div_quelq_accords">
            {{-- <div class="col-lg-12 d-flex flex-column justify-content-center align-items-stretch  order-2 order-lg-1 div_quelq_accords"> --}}

            <div class="content">
                <h3><strong>Les accords de coopérations les plus récents</strong></h3>

            </div>
            @forelse ($all_accords_pagin as $accord)

                <div class="row un_accord  ">

                    <div class="col-3 col-md-2 colsign border-right ">
                        <span><i class="fa fa-calendar"></i>  :  {{ date("d/m/Y", strtotime($accord->date_signature)) }} </span> <br>
                        <span><i class="fa fa-file"></i>  : Néant</span><br>
                        <span><i class="fa fa-eye"></i> : {{ $accord->nb_vues }}</span><br>
                        <span><i class="fa fa-download"></i> : {{ $accord->nb_download }}</span>
                    </div>
                    <div class="col-6 colintitule pl-1">

                    <div class="row">

                        <div class="col-12">
                            <h6 class="h5_intitule">
                                <a href="{{ route("view_accord",["id"=>$accord->id,"slug"=>$accord->slug]) }}" class="btn-view-accord" data-id-accord="{{ $accord->id }}">
                                    {{ $accord->intitule }}
                                </a>
                            </h6>
                        </div>

                        <div class="col-12 d-none  d-sm-none  d-md-block">

                            <p class="text-justify text-description-accord-list ">
                                {{ substr($accord->description_complete_accord,0,100) }}
                            </p>
                        </div>
                    </div>

                    </div>
                    <div class="col-3 coltel">
                        <div class="row">
                            <div class="col-md-4 d-none d-sm-none d-md-block"><a href="#" data-id-accord="{{ $accord->id }}" class="btn-view-accord">LIRE</a>
                            </div>

                            @php
                                if(!empty($accord->document)){

                                    $file_name = asset("files/accord_cooperation/".$accord->document);

                                }
                                else {
                                    $file_name = "#";
                                }

                            @endphp
                            <div class="col-12 col-md-8">
                            <a href="{{$file_name}}" download data-id-accord="{{ $accord->id }}"  target="_blank" class="btn-download-accord">
                                {{ $file_name !="#"?"TELECHARGER":"Aucun fichier" }}
                            </a
                        ></div>
                        </div>
                    </div>

                </div>

            @empty
            <div class="row">
                <p class="col-6 offset-3 text-center alert alert-warning">
                    Aucun accord de coopération comme résultat.
                </p>
            </div>
            @endforelse
            </div>

        </div>
        <div class="row mt-5">
            <div class="col-12 text-center">

            @php
                if(method_exists($all_accords_pagin,"links")){

                    echo $all_accords_pagin->fragment("accord")->links();
                }
            @endphp

            </div>
        </div>


        </div>
    </section>

