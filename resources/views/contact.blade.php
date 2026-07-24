@extends('index')

@section("title",'Nous contacter ')

@section('content')
<section class="hero_mini clrear-fix align-items-top mb-0">
    <figure class=" fill_mini">
        <img src="{{asset('storage/assets/img/classeur.JPG')}}" class="home_cover_img">
    </figure>

    <div class="mask_mini"></div>
    <div class=" container">
        <div class="row">
            <div class="col-md-12 m-t-md-4">
                <h1 class="top_title text-white text-center">Nous contacter</h1>
            </div>
            <div class="mt-2 container">
            </div>
        </div>
    </div>
    </div>
</section>
<section id="list-partenaires-presentations" class="cta2 mt-n2 py-0 section-bg ">
    <div class="container bg-white_p-3" data-aos="zoom-in">

        <div class="row">

            <div class="col-md-9 mx-auto border rounded-top bg-white shadow-sm p-md-5 pt-5 py-8 ">
                <div class="mb-4">
                    @php
                        $send=request('send');
                    @endphp
                    @if($send=='yes')
                    <p class=" rounded w-responsive text-muted mb-3 rounded px-4 py-2 alert alert-success">
                        <b> <i class="fa fa-envelope"></i> Message </b> <br>Votre message a été envoyé avec succès.<br>
                        <b>Nous vous remercions pour la confiance !</b>
                    </p>
                    <div class="py-4">
                        <a href="{{url('/')}}" class="btn rounded-3 btn-default text-sm border">
                            <i class="fa fa-arrow-left"></i> Retour à l'accueil</a>
                    </div>

                    @else
                    <div class="row">

                        <!--Grid column-->
                        <div class="col-md-10 mx-auto mb-md-0 ">
                    <p class="text-center rounded w-responsive text-muted mb-3 rounded px-4 py-2 alert alert-primary">
                        <b>Avez-vous des questions? </b> <br>N'hésitez pas à nous contacter directement.
                        Notre équipe reviendra vers vous dans les heures qui suivent pour vous aider.</p>

                        <form id="contact-form" action="{{url('/contact')}}" method="POST">
                                {{csrf_field()}}
                                <!--Grid row-->
                                <div class="row">
                                        <div class="col-md-12 mb-1">
                                            <h5>Laissez-nous un message</h5>
                                        </div>
                                    <!--Grid column-->
                                    <div class="col-md-6">
                                        <div class="md-form mb-0">
                                            <label for="nom" class="text-ms text-muted">Nom et prénom(s) :</label>
                                            <input type="text" id="nom" name="nom"
                                            value="{{old('nom')}}" class="form-control">
                                            @if($errors->has('nom'))
                                                <div class="error text-xs text-danger">{{ $errors->first('nom') }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <!--Grid column-->

                                    <!--Grid column-->
                                    <div class="col-md-6">
                                        <div class="md-form mb-0">
                                            <label for="email" class="text-ms text-muted">Adresse e-mail :</label>
                                            <input type="text" id="email" name="email"
                                            value="{{old('email')}}" class="form-control">

                                            @if($errors->has('email'))
                                                <div class="error text-xs text-danger">
                                                    {{ $errors->first('email') }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <!--Grid column-->

                                </div>
                                <!--Grid row-->

                                <!--Grid row-->
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="md-form mb-0 mt-1 mb-2">
                                            <label for="objet" class="text-ms text-muted">Objet : </label>
                                            <select name="objet" class="form-control ">
                                                <option value="">Choisir...</option>
                                                <option value="Partenariat">Partenariat</option>
                                                <option value="Reseignement">Reseignement</option>
                                                <option value="Suggestion">Suggestion</option>
                                                <option value="Autres">Autres</option>
                                            </select>
                                            @if($errors->has('objet'))
                                            <div class="error text-xs text-danger">
                                                {{ $errors->first('objet') }}
                                            </div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <!--Grid row-->

                                <!--Grid row-->
                                <div class="row">
                                    <!--Grid column-->
                                    <div class="col-md-12">
                                        <div class="md-form">
                                            <label for="message" class="text-ms text-muted">Votre message :</label>
                                            <textarea type="text" id="message" name="message" rows="6"
                                            class="form-control md-textarea">{{old('message')}}</textarea>
                                            @if($errors->has('message'))
                                                <div class="error text-xs text-danger">
                                                    {{ $errors->first('message') }}
                                                </div>
                                            @enderror
                                        </div>

                                    </div>
                                </div>
                                <!--Grid row-->


                                <div class="text-center text-md-left my-4">
                                    <button class="btn btn-primary px-4 rounded text-white"
                                    >
                                    Envoyer <i class="icon-paper-plane"></i>
                                </button>
                            </div>
                            <div class="status"></div>
                        </form>
                        </div>
                        <!--Grid column-->



                    </div>
                    @endif
                </div>
            </div>

        </div>

    </div>
</section>
@endsection
