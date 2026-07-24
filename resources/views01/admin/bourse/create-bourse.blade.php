@extends('admin.index')

@php
        $route=route("bourse.store");
        $method="POST";

        if($bourse->id){

            $route=route("bourse.update",$bourse->id);
            $method = "PUT";
        }
@endphp


@section('title')
    Créer une bourse 
@endsection


@section('css')
    <link rel="stylesheet" href="{{ asset('assets/summernote/summernote.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/fileinput/css/fileinput.min.css') }}">
@endsection

@section('js')

    <script src="{{ asset('assets/summernote/summernote.min.js') }}"></script>
    <script src="{{ asset('assets/fileinput/js/fileinput.min.js') }}"></script>

    <script>
        $(function(){

            $('#description').summernote({
                placeholder: "Description de la bourse",
                tabsize: 2,
                height: 500
                });


        })
    </script>

@endsection

@section('header-title')
    Enregistrer une bourse
@endsection


@section('content')
<section class="section-bg">

    <div class="container-fluid">

        @if (session("message"))
                
            <div class="row mb-2">

                <div class="col-12 alert alert-success text-center">
                    {{ session("message") }}
                </div>
            </div>
            @endif

            @if ($errors->any())
            <div class="alert alert-danger row mb-2">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row mb-2 mtop-20">
            <div class="col-12">

                <a href="{{ route("bourse.index") }}" class="btn btn-primary">Retour</a>
            </div>
        </div>

        <div class="card-header d-flex align-items-center has-shadow">
            <h3 class="h4">Enregistrer une nouvelle bourse</h3>
        </div>

        <div class="card-body bg-white has-shadow">

            <form action="{{ $route }}" method="POST" class="w-100" enctype="multipart/form-data">

                @csrf

                <input type="hidden" name="_method" value="{{ $method }}">
                <div class="row">

                    <div class="form-group col-12">
                        <label for="intitule_bourse">Intitulé de la bourse</label>
                        <input type="text" name="intitule_bourse" value="{{ old("intitule_bourse")??$bourse->intitule_bourse??"" }}" class="form-control" id="intitule_bourse"/>
                    </div>

                    <div class="form-group col-12 col-sm-6">
                        <label for="provenance">Qui octroie cette bourse ? (Ex : Université de Paris (France)) </label>
                        <input type="text" name="provenance" value="{{ old("provenance")??$bourse->provenance??"" }}" class="form-control" id="provenance"/>
                    </div>
                    <div class="form-group col-12 col-sm-6">
                        <label for="date_heure_cloture">Date de clôture </label>

                        @php
                            $value = old("date_heure_cloture")??$bourse->date_heure_cloture??"";
                            $date_heure_cloture = implode("T", explode(" ",$value));
                        @endphp
                        <input type="datetime-local" name="date_heure_cloture" value="{{ $date_heure_cloture }}" class="form-control" id="date_heure_cloture"/>
                    </div>

                    <div class="form-group col-12">
                        <label for="description">Description de la bourse</label>
                        <textarea name="description" id="description" cols="30" rows="10" class="form-control">{{ old("description")??$bourse->description??"" }}</textarea>
                    </div>

                    <div class="form-group col-12">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save">&nbsp;</i>
                            Enregistrer la bourse
                        </button>
                    </div>
                </div>

            </form>
        </div>

    </div>
</section>


@endsection