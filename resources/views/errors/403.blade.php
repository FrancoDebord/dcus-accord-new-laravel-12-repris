@extends('admin.index')


@section('content')
    
<section class="section-bg">

    <div class="container-fluid">


        <div class="row">

            <div class="col-12 col-sm-12 col-md-6 offset-md-3  border mx-auto p-2">

                <h2 class="text-danger text-center">
                    403 : Forbidden (accès refusé)
                </h2>
        
                <p class="alert alert-danger text-center mt-3">
                    Oops! Vous n'avez pas droit d'accès à cette ressource. <br> Veuillez contacter votre administrateur pour qu'il vous attribue les droits d'accès.
                </p>

            </div>
        </div>
        
    </div>
</section>
@endsection