@extends('admin.index')


@section('content')
    
<section class="section-bg">

    <div class="container-fluid">


        <div class="row">

            <div class="col-12 col-sm-12 col-md-6 offset-md-3  border mx-auto ">

                <h2 class="text-danger text-center">
                    401 : Utilisateur non authentifié
                </h2>
        
                <p class="alert alert-danger text-center mt-3">
                    Oops! Vous n'êtes pas authentifié. Veuillez vous connecter.

                    <a href="{{ route("login") }}">Me connecter</a>
                </p>

            </div>
        </div>
        
    </div>
</section>
@endsection