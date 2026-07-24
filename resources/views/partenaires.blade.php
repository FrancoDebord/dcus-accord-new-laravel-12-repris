   <!-- ======= Cliens Section ======= -->
   @if(isset($partenaires_a_la_une) && $partenaires_a_la_une->count())
   <section id="partenaires" class="cliens mt-5 py-5 ">
        <div class="container">

        <div class="section-title pb-0 mt-1">
            <h2 class="mb-0 mb-0">Les Partenaires</h2>
        </div>
        <div class="row mtop-40" data-aos="zoom-in">
            @foreach($partenaires_a_la_une as $partenaire)
            <div class="col-lg-2 col-md-3 col-6 d-flex align-items-center justify-content-center">
                <a href="{{ route("presentationDetailleePartenaire",
            ["id"=>$partenaire->id,"slug"=>$partenaire->slug?$partenaire->slug:'-'])}}"><img src="{{ asset($partenaire->logo) }}" class="img-fluid" alt=""></a>
            </div>
            @endforeach
            <!--div class="col-lg-2 col-md-3 col-6 d-flex align-items-center justify-content-center">
                <a href="#"><img src="{{ asset('storage/assets/img/clients/uac.png') }}" class="img-fluid" alt=""></a>
                </div>
    
                <div class="col-lg-2 col-md-3 col-6 d-flex align-items-center mb-4 justify-content-center">
                <a href="#"><img src="{{ asset('storage/assets/img/clients/universite-de-parakou.jpeg') }}" class="img-fluid" alt=""></a>
                </div>
    
                <div class="col-lg-2 col-md-3 col-6 d-flex align-items-center justify-content-center">
                <a href="#"><img src="{{ asset('storage/assets/img/clients/afd.png') }}" class="img-fluid" alt=""></a>
                </div>
    
                <div class="col-lg-2 col-md-3 col-6 d-flex align-items-center mb-4 justify-content-center">
                
                <a href="#"><img src="{{ asset('storage/assets/img/clients/abevrit.png') }}" class="img-fluid" alt=""></a>
                </div> 
    
                <div class="col-lg-2 col-md-3 col-6 d-flex align-items-center  justify-content-center">
                <a href="#"><img src="{{ asset('storage/assets/img/clients/cbsrst.jpg') }}" class="img-fluid" alt=""></a>
                </div>
    
                <div class="col-lg-2 col-md-3 col-6 d-flex align-items-center mb-4 justify-content-center">
                <a href="#"><img src="{{ asset('storage/assets/img/clients/fnrsit.png') }}" class="img-fluid" alt=""></a>
                </div>
               
                <div class="col-lg-2 col-md-3 col-6 d-flex align-items-center justify-content-center">
                    <a href="#"><img src="{{ asset('storage/assets/img/clients/unstim.jpg') }}" class="img-fluid" alt=""></a>
                </div>
                <div class="col-lg-2 col-md-3 col-6 d-flex align-items-center mb-4 justify-content-center">
                    <a href="#"><img src="{{ asset('storage/assets/img/clients/ird.png') }}" class="img-fluid" alt=""></a>
                </div>
                <div class="col-lg-2 col-md-3 col-6 d-flex align-items-center justify-content-center">
                    <a href="#"><img src="{{ asset('storage/assets/img/clients/una.png') }}" class="img-fluid" alt=""></a>
                </div>
                <div class="col-lg-2 col-md-3 col-6 d-flex align-items-center mb-4 justify-content-center">
                    <a href="#"><img src="{{ asset('storage/assets/img/clients/inrab.jpg') }}" class="img-fluid" alt=""></a>
                </div>
                <div class="col-lg-2 col-md-3 col-6 d-flex align-items-center mb-4 justify-content-center">
                    <a href="#"><img src="{{ asset('storage/assets/img/clients/auf.png') }}" class="img-fluid" alt=""></a>
                </div>
                <div class="col-lg-2 col-md-3 col-6 d-flex align-items-center mb-4 justify-content-center">
                    <a href="#"><img src="{{ asset('storage/assets/img/clients/banquemondiale.png') }}" class="img-fluid" alt=""></a>
                </div-->

        </div>

        <div class="col-12 col-sm-6 offset-sm-3 mx-auto text-center mt-4">

            <a href="{{ route("getListPartenaires") }}" class="btn rounded btn-primary bold text-uppercase mt-4  px-4" >
                <i class="fa fa-plus-circe"></i>
                En savoir plus <span class="icon-arrow-right"></span>
            </a>
        </div>

        </div>
    </section>
@endif
