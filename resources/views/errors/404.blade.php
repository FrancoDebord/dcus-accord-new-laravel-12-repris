
@extends('index')

@section('content')
    <section  class="hero_mini d-flex align-items-center mb-5">
            <figure class="relative fill_mini">
                <img src="{{asset('storage/assets/img/classeur.JPG')}}" class="home_cover_img">
            </figure>
            
            <div class="mask_mini"></div>
            <div class=" container">
                <div class="row">
                    <div class="col-md-12 mt-4">
                    <h1 class="top_title text-white text-center">Erreur 404 !</h1>
                    </div>
                </div>
             </div>
        </div>
    </section>
<section class="section-bg">

    <div class="container-fluid">

        {{-- <h2>{{ $exception->getMessage() }}</h2> --}}

        <div class="row ">

            <div class="col-12 col-sm-12 col-md-6 offset-md-3 bg-white p-5 border mx-auto ">

                <h2 class="text-danger text-center">
                    404 : Page ou ressource non trouvée
                </h2>
        
                <p class="alert alert-danger text-center mt-3">
                    Oops! La page que vous demandez à voir n'existe pas ou a été déplacé... 
                </p>

            </div>
        </div>
        
    </div>
</section>
@endsection